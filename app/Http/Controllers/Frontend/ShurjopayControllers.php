<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Session;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;
use Toastr;

class ShurjopayControllers extends Controller
{
    public function payment_success(Request $request)
    {
        $spOrderId = $request->order_id;
        if (!$spOrderId) {
            Toastr::error('Invalid payment reference.', 'Failed!');
            return redirect()->route('home');
        }

        $shurjopay_service = new ShurjopayController();
        $json = $shurjopay_service->verify($spOrderId);
        $data = json_decode($json);

        if (empty($data[0]) || ($data[0]->sp_code ?? null) != 1000) {
            Toastr::error('Your payment verification failed', 'Failed!');
            return redirect()->route('customer.checkout');
        }

        $localOrderId = (int) ($data[0]->value1 ?? $data[0]->id ?? 0);
        $order = Order::where('id', $localOrderId)->first();

        if (!$order || (float) ($data[0]->amount ?? 0) < (float) $order->amount) {
            Toastr::error('Order amount verification failed.', 'Failed!');
            return redirect()->route('home');
        }

        $order->order_status = 2;
        $order->save();

        $payment = Payment::where(['order_id' => $order->id])->first();
        if ($payment) {
            $payment->payment_method = $data[0]->method ?? 'shurjopay';
            $payment->trx_id = $data[0]->bank_trx_id ?? $spOrderId;
            $payment->sender_number = $data[0]->phone_no ?? null;
            $payment->payment_status = $data[0]->bank_status ?? 'paid';
            $payment->save();
        }

        $allowed = (array) Session::get('allowed_order_ids', []);
        $allowed[] = $order->id;
        Session::put('allowed_order_ids', array_unique($allowed));

        Cart::instance('shopping')->destroy();
        Toastr::success('Thanks, Your order place successfully', 'Success!');

        return redirect()->to(URL::signedRoute('customer.order_success', ['id' => $order->id]));
    }

    public function payment_cancel(Request $request)
    {
        Toastr::error('Your payment cancelled', 'Cancelled!');
        return redirect()->route('home');
    }
}
