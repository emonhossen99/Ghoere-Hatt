<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courierapi;
use App\Models\PaymentGateway;
use App\Models\SmsGateway;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Toastr;

class ApiIntegrationController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Admin');
    }

    public function pay_manage()
    {
        $bkash = PaymentGateway::where('type', '=', 'bkash')->first();
        $shurjopay = PaymentGateway::where('type', '=', 'shurjopay')->first();
        return view('backEnd.apiintegration.pay_manage', compact('bkash', 'shurjopay'));
    }

    public function pay_update(Request $request)
    {
        $update_data = PaymentGateway::findOrFail($request->id);
        $data = $request->only(['app_key', 'app_secret', 'username', 'password', 'base_url', 'success_url', 'return_url', 'prefix']);
        $data['status'] = $request->status ? 1 : 0;
        $update_data->update($data);
        AppServiceProvider::clearSiteCache();

        Toastr::success('Data update successfully', 'Success');
        return redirect()->back();
    }

    public function sms_manage()
    {
        $sms = SmsGateway::first();
        return view('backEnd.apiintegration.sms_manage', compact('sms'));
    }

    public function sms_update(Request $request)
    {
        $update_data = SmsGateway::findOrFail($request->id);
        $data = $request->only(['url', 'api_key', 'serderid']);
        $data['status'] = $request->status ? 1 : 0;
        $data['order'] = $request->order ? 1 : 0;
        $data['forget_pass'] = $request->forget_pass ? 1 : 0;
        $data['password_g'] = $request->password_g ? 1 : 0;
        $update_data->update($data);

        Toastr::success('Data update successfully', 'Success');
        return redirect()->back();
    }

    public function courier_manage()
    {
        $steadfast = Courierapi::where('type', '=', 'steadfast')->first();
        $pathao = Courierapi::where('type', '=', 'pathao')->first();
        return view('backEnd.apiintegration.courier_manage', compact('steadfast', 'pathao'));
    }

    public function courier_update(Request $request)
    {
        $update_data = Courierapi::findOrFail($request->id);
        $data = $request->only(['api_key', 'secret_key', 'url', 'token']);
        if (isset($data['url'])) {
            $data['url'] = rtrim(trim((string) $data['url']), '/');
        }
        if (isset($data['token'])) {
            $data['token'] = trim((string) $data['token']);
        }
        $data['status'] = $request->status ? 1 : 0;
        $update_data->update($data);

        Toastr::success('Courier settings updated successfully', 'Success');
        return redirect()->back();
    }

    /**
     * Issue/refresh a Pathao Courier access token using client credentials.
     */
    public function issuePathaoToken(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:courierapis,id',
            'url' => 'required|url',
            'api_key' => 'required|string',
            'secret_key' => 'required|string',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $pathao = Courierapi::findOrFail($request->id);
        $base = rtrim(trim((string) $request->url), '/');
        $issueUrl = str_ends_with($base, '/aladdin')
            ? $base . '/api/v1/issue-token'
            : $base . '/aladdin/api/v1/issue-token';

        try {
            $response = Http::timeout(15)->acceptJson()->post($issueUrl, [
                'client_id' => trim((string) $request->api_key),
                'client_secret' => trim((string) $request->secret_key),
                'username' => trim((string) $request->username),
                'password' => (string) $request->password,
                'grant_type' => 'password',
            ]);

            $body = $response->json() ?? [];
            if (!$response->successful() || empty($body['access_token'])) {
                $errMsg = $body['message'] ?? ('Pathao rejected credentials (HTTP ' . $response->status() . ').');
                return response()->json(['status' => 'error', 'message' => $errMsg], 422);
            }

            $pathao->update([
                'url' => $base,
                'api_key' => trim((string) $request->api_key),
                'secret_key' => trim((string) $request->secret_key),
                'token' => $body['access_token'],
                'status' => 1,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pathao access token generated and saved successfully!',
                'token' => $body['access_token'],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Could not connect to Pathao API: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test Steadfast or Pathao API connectivity & credentials.
     */
    public function testCourier(Request $request)
    {
        $request->validate(['type' => 'required|in:steadfast,pathao']);
        $courier = Courierapi::where('type', $request->type)->first();

        if (!$courier) {
            return response()->json(['status' => 'error', 'message' => 'Courier configuration not found.'], 404);
        }

        if ($request->type === 'steadfast') {
            if (empty($courier->api_key) || empty($courier->secret_key) || empty($courier->url)) {
                return response()->json(['status' => 'error', 'message' => 'Please enter Steadfast API Key, Secret Key, and URL first.'], 422);
            }
            $base = preg_replace('#/create_order/?$#', '', rtrim((string) $courier->url, '/'));
            $base = str_ireplace('portal.steadfast.com.bd', 'portal.packzy.com', $base);
            try {
                $res = Http::timeout(10)->withHeaders([
                    'Api-Key' => $courier->api_key,
                    'Secret-Key' => $courier->secret_key,
                    'Accept' => 'application/json',
                ])->get($base . '/get_balance');

                $json = $res->json() ?? [];
                if ($res->successful() && isset($json['current_balance'])) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Steadfast connected! Current Balance: BDT ' . number_format((float) $json['current_balance'], 2),
                    ]);
                }

                return response()->json([
                    'status' => 'error',
                    'message' => $json['message'] ?? ('Steadfast returned HTTP ' . $res->status()),
                ], 422);
            } catch (\Throwable $e) {
                return response()->json(['status' => 'error', 'message' => 'Connection failed: ' . $e->getMessage()], 500);
            }
        }

        // Pathao test
        if (empty($courier->token) || empty($courier->url)) {
            return response()->json(['status' => 'error', 'message' => 'Please enter Pathao URL and Access Token (or generate a token) first.'], 422);
        }

        $base = rtrim((string) $courier->url, '/');
        $storesUrl = str_ends_with($base, '/aladdin')
            ? $base . '/api/v1/stores'
            : (str_ends_with($base, '/api/v1') ? $base . '/stores' : $base . '/aladdin/api/v1/stores');

        try {
            $res = Http::timeout(10)->withHeaders([
                'Authorization' => 'Bearer ' . $courier->token,
                'Accept' => 'application/json',
            ])->get($storesUrl);

            $json = $res->json() ?? [];
            if ($res->successful() && isset($json['data']['data'])) {
                $count = count($json['data']['data']);
                return response()->json([
                    'status' => 'success',
                    'message' => "Pathao connected! Found {$count} merchant store(s).",
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => $json['message'] ?? ('Pathao token invalid or expired (HTTP ' . $res->status() . ').'),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json(['status' => 'error', 'message' => 'Connection failed: ' . $e->getMessage()], 500);
        }
    }
}
