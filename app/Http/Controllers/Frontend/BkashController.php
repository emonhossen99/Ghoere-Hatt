<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Session;
use Toastr;

class BkashController extends Controller
{
    private $base_url;
    private $app_key;
    private $app_secret;
    private $username;
    private $password;

    public function __construct()
    {
        $bkash_gateway = PaymentGateway::where(['status' => 1, 'type' => 'bkash'])->first();
        if ($bkash_gateway) {
            $this->base_url = $bkash_gateway->base_url;
            $this->app_key = $bkash_gateway->app_key;
            $this->app_secret = $bkash_gateway->app_secret;
            $this->username = $bkash_gateway->username;
            $this->password = $bkash_gateway->password;
        } else {
            $this->base_url = 'https://tokenized.pay.bka.sh/v1.2.0-beta';
            $this->app_key = '';
            $this->app_secret = '';
            $this->username = '';
            $this->password = '';
        }
    }

    public function authHeaders()
    {
        return [
            'Content-Type:application/json',
            'Authorization:' . $this->grant(),
            'X-APP-Key:' . $this->app_key,
        ];
    }

    public function curlWithBody($url, $header, $method, $body_data_json)
    {
        $curl = curl_init($this->base_url . $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $body_data_json);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($curl, CURLOPT_TIMEOUT, 15);
        curl_setopt($curl, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        $response = curl_exec($curl);
        curl_close($curl);

        return $response;
    }

    public function grant()
    {
        $header = [
            'Content-Type:application/json',
            'username:' . $this->username,
            'password:' . $this->password,
        ];

        $body_data_json = json_encode([
            'app_key' => $this->app_key,
            'app_secret' => $this->app_secret,
        ]);

        $response = $this->curlWithBody('/tokenized/checkout/token/grant', $header, 'POST', $body_data_json);
        $decoded = json_decode((string) $response);

        return $decoded->id_token ?? '';
    }

    private function canAccessOrder(Order $order): bool
    {
        $allowed = array_map('intval', (array) Session::get('allowed_order_ids', []));
        $customerId = Auth::guard('customer')->id();

        return in_array((int) $order->id, $allowed, true)
            || ($customerId && (int) $order->customer_id === (int) $customerId);
    }

    public function create(Request $request)
    {
        $order_info = Order::where('id', (int) $request->order_id)->firstOrFail();
        if (!$this->canAccessOrder($order_info)) {
            abort(403, 'Unauthorized payment request.');
        }

        $amount = $order_info->amount;
        $orderId = $order_info->id;

        $header = $this->authHeaders();
        $body_data = [
            'mode' => '0011',
            'payerReference' => (string) $order_info->customer_id,
            'callbackURL' => route('url-callback', ['orderId' => $orderId]),
            'amount' => $amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => 'Inv' . Str::random(10),
        ];

        $response = $this->curlWithBody('/tokenized/checkout/create', $header, 'POST', json_encode($body_data));
        $decoded = json_decode((string) $response);

        $bkashUrl = (string) ($decoded->bkashURL ?? '');
        if (empty($decoded->paymentID) || !filter_var($bkashUrl, FILTER_VALIDATE_URL) || !str_starts_with($bkashUrl, 'https://')) {
            Toastr::error('Unable to initiate bKash payment. Please try again.', 'Failed!');
            return redirect()->to(URL::signedRoute('customer.order_success', ['id' => $orderId]));
        }

        Session::put('bkash_payment_id', $decoded->paymentID);
        Session::put('bkash_order_id', $orderId);

        return redirect()->away($bkashUrl);
    }

    public function execute($paymentID)
    {
        $header = $this->authHeaders();
        $body_data_json = json_encode(['paymentID' => $paymentID]);

        return $this->curlWithBody('/tokenized/checkout/execute', $header, 'POST', $body_data_json);
    }

    public function query($paymentID)
    {
        $header = $this->authHeaders();
        $body_data_json = json_encode(['paymentID' => $paymentID]);

        return $this->curlWithBody('/tokenized/checkout/payment/status', $header, 'POST', $body_data_json);
    }

    public function callback(Request $request)
    {
        $orderId = (int) $request->input('orderId');
        $paymentID = (string) $request->input('paymentID', '');
        $status = (string) $request->input('status', '');

        $order = Order::where('id', $orderId)->first();
        if (!$order) {
            Toastr::error('Order not found.', 'Failed!');
            return redirect()->route('home');
        }

        $redirectUrl = URL::signedRoute('customer.order_success', ['id' => $order->id]);

        if ($status === 'failure') {
            Toastr::error('Opps, Your bkash payment failed', 'Failed!');
            return redirect()->to($redirectUrl);
        }

        if ($status === 'cancel') {
            Toastr::error('Opps, Your bkash payment cancelled', 'Cancelled!');
            return redirect()->to($redirectUrl);
        }

        $expectedPaymentId = (string) Session::get('bkash_payment_id', '');
        $expectedOrderId = (int) Session::get('bkash_order_id', 0);

        if ($paymentID === '' || $expectedPaymentId === '' || !hash_equals($expectedPaymentId, $paymentID) || $expectedOrderId !== (int) $order->id) {
            Toastr::error('Payment verification mismatch.', 'Failed!');
            return redirect()->to($redirectUrl);
        }

        $response = $this->execute($paymentID);
        $arr = json_decode((string) $response, true);

        if (!is_array($arr) || ($arr['statusCode'] ?? '') !== '0000') {
            $queryResponse = json_decode((string) $this->query($paymentID), true);
            $arr = is_array($queryResponse) ? $queryResponse : [];
        }

        $isCompleted = ($arr['statusCode'] ?? '') === '0000'
            && ($arr['transactionStatus'] ?? '') === 'Completed'
            && (float) ($arr['amount'] ?? 0) >= (float) $order->amount;

        if (!$isCompleted) {
            Toastr::error('Opps, Your bkash payment could not be verified.', 'Failed!');
            return redirect()->to($redirectUrl);
        }

        $order->order_status = 2;
        $order->save();

        $payment = Payment::where('order_id', $order->id)->first();
        if ($payment) {
            $payment->trx_id = $arr['trxID'] ?? $paymentID;
            $payment->payment_status = 'paid';
            $payment->save();
        }

        Session::forget(['bkash_payment_id', 'bkash_order_id']);
        Toastr::success('Thanks, Your bkash payment successfully done', 'Success!');

        return redirect()->to($redirectUrl);
    }
}
