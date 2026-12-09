<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Courierapi;
use App\Models\Customer;
use App\Models\GeneralSetting;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\OrderStatus;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\ShippingCharge;
use App\Models\User;
use Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Session;
use Toastr;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Admin|Editor|Salesman');
        $this->middleware('role:Admin')->only(['destroy', 'bulk_destroy']);
    }

    /**
     * Normalize Bangladeshi phone numbers into 11-digit 01XXXXXXXXX format for couriers.
     */
    private function normalizePhoneBd(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($digits, '880') && strlen($digits) >= 13) {
            $digits = '0' . substr($digits, 3);
        }
        return $digits;
    }

    /**
     * Build a normalized Pathao endpoint URL from stored base URL.
     */
    private function pathaoEndpoint(string $baseUrl, string $path): string
    {
        $base = rtrim(trim($baseUrl), '/');
        $cleanPath = ltrim($path, '/');

        if (str_ends_with($base, '/api/v1')) {
            return $base . '/' . $cleanPath;
        }
        if (str_ends_with($base, '/aladdin')) {
            return $base . '/api/v1/' . $cleanPath;
        }
        return $base . '/aladdin/api/v1/' . $cleanPath;
    }

    /**
     * Build a normalized Steadfast create_order URL from stored base URL.
     */
    private function steadfastCreateOrderUrl(string $storedUrl): string
    {
        $base = rtrim(trim($storedUrl), '/');
        $base = str_ireplace('portal.steadfast.com.bd', 'portal.packzy.com', $base);
        return str_ends_with($base, '/create_order') ? $base : ($base . '/create_order');
    }

    /**
     * Mark orders as seen and sync any linked admin notifications as read.
     */
    private function markOrdersAsSeen(array $orderIds): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $orderIds))));
        if (empty($ids)) {
            return;
        }

        if (Schema::hasColumn('orders', 'is_seen')) {
            Order::whereIn('id', $ids)->where('is_seen', false)->update([
                'is_seen' => true,
                'seen_at' => now(),
            ]);
        }

        if (Schema::hasTable('admin_notifications')) {
            AdminNotification::where('reference_type', 'order')
                ->whereIn('reference_id', $ids)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
        }
    }

    /**
     * Live AJAX endpoint for sidebar unseen order badge count.
     */
    public function unseenCount()
    {
        $count = Schema::hasColumn('orders', 'is_seen')
            ? Order::where('is_seen', false)->count()
            : Order::where('order_status', 1)->count();

        return response()->json(['count' => $count]);
    }

    public function index($slug, Request $request)
    {
        $keyword = trim((string) $request->keyword);

        if ($slug === 'all') {
            $order_status = (object) [
                'name' => 'All',
                'orders_count' => Order::count(),
            ];
            $query = Order::latest()->with('shipping', 'status', 'user');
        } else {
            $order_status = OrderStatus::where('slug', $slug)->withCount('orders')->firstOrFail();
            $query = Order::where('order_status', $order_status->id)->latest()->with('shipping', 'status', 'user');
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->orWhere('invoice_id', 'LIKE', '%' . $keyword . '%')
                    ->orWhereHas('shipping', function ($subQuery) use ($keyword) {
                        $subQuery->where('phone', 'LIKE', '%' . $keyword . '%')
                            ->orWhere('name', 'LIKE', '%' . $keyword . '%');
                    });
            });
        }

        $show_data = $query->paginate(10)->withQueryString();

        // Capture unseen order IDs displayed on this page to highlight as NEW, then mark seen
        $unseenOrderIds = Schema::hasColumn('orders', 'is_seen')
            ? $show_data->getCollection()->where('is_seen', false)->pluck('id')->all()
            : [];
        if (!empty($unseenOrderIds)) {
            $this->markOrdersAsSeen($unseenOrderIds);
        }

        $users = User::get();
        $steadfast = Courierapi::where(['status' => 1, 'type' => 'steadfast'])->first();
        $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])->select('id', 'type', 'url', 'token', 'status')->first();

        $pathaocities = [];
        $pathaostore = [];
        $pathao_error = null;

        if ($pathao_info) {
            if (empty($pathao_info->url) || empty($pathao_info->token)) {
                $pathao_error = 'Pathao URL or access token is missing. Configure it under API Integration > Courier API.';
            } else {
                $headers = [
                    'Authorization' => 'Bearer ' . $pathao_info->token,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ];
                try {
                    $cityRes = Http::timeout(8)->withHeaders($headers)
                        ->get($this->pathaoEndpoint($pathao_info->url, 'countries/1/city-list'));
                    if ($cityRes->successful()) {
                        $pathaocities = $cityRes->json() ?? [];
                    } else {
                        $pathao_error = ($cityRes->json()['message'] ?? null) ?: ('Pathao API returned HTTP ' . $cityRes->status() . '. Token may be expired.');
                    }

                    $storeRes = Http::timeout(8)->withHeaders($headers)
                        ->get($this->pathaoEndpoint($pathao_info->url, 'stores'));
                    if ($storeRes->successful()) {
                        $pathaostore = $storeRes->json() ?? [];
                    } elseif (!$pathao_error) {
                        $pathao_error = ($storeRes->json()['message'] ?? null) ?: ('Unable to load Pathao stores (HTTP ' . $storeRes->status() . ').');
                    }
                } catch (\Throwable $e) {
                    $pathao_error = 'Could not reach Pathao API: ' . $e->getMessage();
                }
            }
        }

        return view('backEnd.order.index', compact(
            'show_data',
            'order_status',
            'users',
            'steadfast',
            'pathao_info',
            'pathaostore',
            'pathaocities',
            'pathao_error',
            'unseenOrderIds'
        ));
    }

    public function pathaocity(Request $request)
    {
        $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])->select('id', 'type', 'url', 'token', 'status')->first();
        if (!$pathao_info || empty($pathao_info->url) || empty($pathao_info->token) || !$request->city_id) {
            return response()->json(['data' => ['data' => []]]);
        }

        try {
            $response = Http::timeout(10)->withHeaders([
                'Authorization' => 'Bearer ' . $pathao_info->token,
                'Accept' => 'application/json',
            ])->get($this->pathaoEndpoint($pathao_info->url, 'cities/' . (int) $request->city_id . '/zone-list'));

            if (!$response->successful()) {
                return response()->json([
                    'error' => ($response->json()['message'] ?? null) ?: 'Failed to load Pathao zones.',
                    'data' => ['data' => []],
                ], $response->status());
            }

            return response()->json($response->json() ?? []);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage(), 'data' => ['data' => []]], 500);
        }
    }

    public function pathaozone(Request $request)
    {
        $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])->select('id', 'type', 'url', 'token', 'status')->first();
        if (!$pathao_info || empty($pathao_info->url) || empty($pathao_info->token) || !$request->zone_id) {
            return response()->json(['data' => ['data' => []]]);
        }

        try {
            $response = Http::timeout(10)->withHeaders([
                'Authorization' => 'Bearer ' . $pathao_info->token,
                'Accept' => 'application/json',
            ])->get($this->pathaoEndpoint($pathao_info->url, 'zones/' . (int) $request->zone_id . '/area-list'));

            if (!$response->successful()) {
                return response()->json([
                    'error' => ($response->json()['message'] ?? null) ?: 'Failed to load Pathao areas.',
                    'data' => ['data' => []],
                ], $response->status());
            }

            return response()->json($response->json() ?? []);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage(), 'data' => ['data' => []]], 500);
        }
    }

    public function order_pathao(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array|min:1',
            'order_ids.*' => 'integer|exists:orders,id',
            'pathaostore' => 'required|integer|min:1',
            'pathaocity' => 'nullable|integer',
            'pathaozone' => 'nullable|integer',
            'pathaoarea' => 'nullable|integer',
        ]);

        $pathao_info = Courierapi::where(['status' => 1, 'type' => 'pathao'])->select('id', 'type', 'url', 'token', 'status')->first();
        if (!$pathao_info || empty($pathao_info->url) || empty($pathao_info->token)) {
            $msg = 'Pathao Courier is not enabled or configured. Please configure it in API Integration > Courier API.';
            return response()->json(['status' => 'failed', 'message' => $msg], 422);
        }

        $setting = GeneralSetting::where('status', 1)->first();
        $contact = Contact::where('status', 1)->first();
        $senderName = $setting?->name ?: 'Emon';
        $senderPhone = $this->normalizePhoneBd($contact?->hotline ?: ($contact?->phone ?: ''));

        $endpoint = $this->pathaoEndpoint($pathao_info->url, 'orders');
        $headers = [
            'Authorization' => 'Bearer ' . $pathao_info->token,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        $successes = [];
        $failures = [];

        foreach ($request->order_ids as $orderId) {
            $order = Order::with(['shipping', 'customer', 'orderdetails'])->find($orderId);
            if (!$order) {
                $failures[] = "Order #{$orderId}: Not found.";
                continue;
            }

            $recipientName = trim((string) ($order->shipping?->name ?: ($order->customer?->name ?: 'Customer')));
            $recipientPhone = $this->normalizePhoneBd($order->shipping?->phone ?: ($order->customer?->phone ?: ''));
            $recipientAddress = trim((string) ($order->shipping?->address ?: ($order->customer?->address ?: '')));

            if ($recipientPhone === '' || strlen($recipientAddress) < 5) {
                $failures[] = "Order #{$order->invoice_id}: Missing valid recipient phone or address.";
                continue;
            }

            $itemQty = max(1, (int) $order->orderdetails->sum('qty'));
            $itemDesc = $order->orderdetails->pluck('product_name')->filter()->implode(', ');

            $payload = [
                'store_id' => (int) $request->pathaostore,
                'merchant_order_id' => (string) $order->invoice_id,
                'sender_name' => $senderName,
                'sender_phone' => $senderPhone ?: $recipientPhone,
                'recipient_name' => $recipientName,
                'recipient_phone' => $recipientPhone,
                'recipient_address' => $recipientAddress,
                'delivery_type' => 48,
                'item_type' => 2,
                'special_instruction' => $order->note ?: 'Please verify item upon delivery',
                'item_quantity' => $itemQty,
                'item_weight' => 0.5,
                'amount_to_collect' => max(0, (int) round($order->amount)),
                'item_description' => Str::limit($itemDesc ?: 'Order items', 200),
            ];

            if ($request->filled('pathaocity')) {
                $payload['recipient_city'] = (int) $request->pathaocity;
            }
            if ($request->filled('pathaozone')) {
                $payload['recipient_zone'] = (int) $request->pathaozone;
            }
            if ($request->filled('pathaoarea')) {
                $payload['recipient_area'] = (int) $request->pathaoarea;
            }

            try {
                $response = Http::timeout(15)->withHeaders($headers)->post($endpoint, $payload);
                $resBody = $response->json() ?? [];

                if ($response->successful() && !empty($resBody['data']['consignment_id'])) {
                    $consignmentId = (string) $resBody['data']['consignment_id'];
                    $order->order_status = 5; // In Courier
                    if (Schema::hasColumn('orders', 'courier_name')) {
                        $order->courier_name = 'Pathao';
                        $order->consignment_id = $consignmentId;
                        $order->tracking_code = $consignmentId;
                    }
                    if (Schema::hasColumn('orders', 'is_seen')) {
                        $order->is_seen = true;
                        $order->seen_at = $order->seen_at ?? now();
                    }
                    $order->save();
                    $successes[] = "#{$order->invoice_id} ({$consignmentId})";
                } else {
                    $errDetail = $resBody['message'] ?? 'Pathao rejected order';
                    if (!empty($resBody['errors']) && is_array($resBody['errors'])) {
                        $flat = collect($resBody['errors'])->flatten()->first();
                        if ($flat) {
                            $errDetail = $flat;
                        }
                    }
                    $failures[] = "Order #{$order->invoice_id}: {$errDetail}";
                }
            } catch (\Throwable $e) {
                $failures[] = "Order #{$order->invoice_id}: " . $e->getMessage();
            }
        }

        if (!empty($successes) && empty($failures)) {
            return response()->json([
                'status' => 'success',
                'message' => 'Sent to Pathao: ' . implode(', ', $successes),
            ]);
        }

        if (!empty($successes)) {
            return response()->json([
                'status' => 'success',
                'message' => 'Partial Pathao dispatch. Sent: ' . implode(', ', $successes) . ' | Failed: ' . implode('; ', $failures),
            ]);
        }

        return response()->json([
            'status' => 'failed',
            'message' => implode(' | ', $failures) ?: 'Pathao courier dispatch failed.',
        ], 422);
    }

    public function invoice($invoice_id)
    {
        $order = Order::where(['invoice_id' => $invoice_id])
            ->with('orderdetails', 'payment', 'shipping', 'customer')
            ->firstOrFail();

        $this->markOrdersAsSeen([$order->id]);

        return view('backEnd.order.invoice', compact('order'));
    }

    public function process($invoice_id)
    {
        $data = Order::where(['invoice_id' => $invoice_id])
            ->select('id', 'invoice_id', 'order_status', 'admin_note')
            ->with('orderdetails', 'shipping')
            ->firstOrFail();

        $this->markOrdersAsSeen([$data->id]);
        $shippingcharge = ShippingCharge::where('status', 1)->get();

        return view('backEnd.order.process', compact('data', 'shippingcharge'));
    }

    private function sendOrderToSteadfast(Order $order, Courierapi $courierInfo): array
    {
        if (empty($courierInfo->api_key) || empty($courierInfo->secret_key) || empty($courierInfo->url)) {
            return ['ok' => false, 'message' => 'Steadfast API credentials are incomplete.'];
        }

        $recipientName = trim((string) ($order->shipping?->name ?: ($order->customer?->name ?: 'Customer')));
        $recipientPhone = $this->normalizePhoneBd($order->shipping?->phone ?: ($order->customer?->phone ?: ''));
        $recipientAddress = trim((string) ($order->shipping?->address ?: ($order->customer?->address ?: '')));

        if (strlen($recipientPhone) < 10 || $recipientAddress === '') {
            return ['ok' => false, 'message' => "Order #{$order->invoice_id}: Missing valid phone or delivery address."];
        }

        $consignmentData = [
            'invoice' => (string) $order->invoice_id,
            'recipient_name' => Str::limit($recipientName, 100, ''),
            'recipient_phone' => $recipientPhone,
            'recipient_address' => Str::limit($recipientAddress, 250, ''),
            'cod_amount' => max(0, (int) round($order->amount)),
            'note' => Str::limit((string) ($order->note ?: ''), 480, ''),
        ];

        try {
            $response = Http::timeout(15)->withHeaders([
                'Api-Key' => $courierInfo->api_key,
                'Secret-Key' => $courierInfo->secret_key,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post($this->steadfastCreateOrderUrl($courierInfo->url), $consignmentData);

            $responseData = $response->json() ?? [];
            $statusCode = $responseData['status'] ?? $response->status();

            if ((int) $statusCode === 200 && !empty($responseData['consignment'])) {
                $consignmentId = (string) ($responseData['consignment']['consignment_id'] ?? '');
                $trackingCode = (string) ($responseData['consignment']['tracking_code'] ?? $consignmentId);

                if (Schema::hasColumn('orders', 'courier_name')) {
                    $order->courier_name = 'Steadfast';
                    $order->consignment_id = $consignmentId;
                    $order->tracking_code = $trackingCode;
                    $order->save();
                }

                return [
                    'ok' => true,
                    'consignment_id' => $consignmentId,
                    'tracking_code' => $trackingCode,
                    'message' => $responseData['message'] ?? 'Consignment created.',
                ];
            }

            $errMsg = $responseData['message'] ?? ('Steadfast returned status ' . $statusCode);
            if (!empty($responseData['errors']) && is_array($responseData['errors'])) {
                $firstErr = collect($responseData['errors'])->flatten()->first();
                if ($firstErr) {
                    $errMsg = $firstErr;
                }
            }
            return ['ok' => false, 'message' => "Order #{$order->invoice_id}: {$errMsg}"];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => "Order #{$order->invoice_id}: " . $e->getMessage()];
        }
    }

    public function order_process(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:orders,id',
            'status' => 'required|integer|exists:order_statuses,id',
            'area' => 'required|integer|exists:shipping_charges,id',
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:500',
        ]);

        $link = OrderStatus::findOrFail($request->status)->slug;
        $order = Order::with(['shipping', 'customer'])->findOrFail($request->id);
        $previousStatus = (int) $order->order_status;

        $order->order_status = (int) $request->status;
        $order->admin_note = $request->admin_note;

        $shippingfee = ShippingCharge::findOrFail($request->area);
        if ((int) $order->shipping_charge !== (int) $shippingfee->amount) {
            $diff = (int) $shippingfee->amount - (int) $order->shipping_charge;
            $order->shipping_charge = (int) $shippingfee->amount;
            $order->amount = max(0, (int) $order->amount + $diff);
        }

        if (Schema::hasColumn('orders', 'is_seen')) {
            $order->is_seen = true;
            $order->seen_at = $order->seen_at ?? now();
        }
        $order->save();

        $shipping_update = Shipping::where('order_id', $order->id)->first();
        if (!$shipping_update) {
            $shipping_update = new Shipping();
            $shipping_update->order_id = $order->id;
            $shipping_update->customer_id = $order->customer_id;
        }
        $shipping_update->name = $request->name;
        $shipping_update->phone = $request->phone;
        $shipping_update->address = $request->address;
        $shipping_update->area = $shippingfee->name;
        $shipping_update->save();

        $order->load('shipping');

        if ((int) $request->status === 5 && $previousStatus !== 5) {
            $courier_info = Courierapi::where(['status' => 1, 'type' => 'steadfast'])->first();
            if ($courier_info) {
                $sfResult = $this->sendOrderToSteadfast($order, $courier_info);
                if ($sfResult['ok']) {
                    Toastr::success('Order sent to Steadfast! Tracking: ' . $sfResult['tracking_code'], 'Success');
                } else {
                    Toastr::warning('Order status updated, but Steadfast failed: ' . $sfResult['message'], 'Warning');
                }
                return redirect('admin/order/' . $link);
            }
        }

        Toastr::success('Order status changed successfully', 'Success');
        return redirect('admin/order/' . $link);
    }

    public function destroy(Request $request)
    {
        $id = (int) $request->id;
        Order::where('id', $id)->delete();
        OrderDetails::where('order_id', $id)->delete();
        Shipping::where('order_id', $id)->delete();
        Payment::where('order_id', $id)->delete();
        if (Schema::hasTable('admin_notifications')) {
            AdminNotification::where('reference_type', 'order')->where('reference_id', $id)->delete();
        }
        Toastr::success('Order deleted successfully', 'Success');
        return redirect()->back();
    }

    public function order_assign(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array|min:1',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        Order::whereIn('id', $request->input('order_ids'))->update(['user_id' => $request->user_id]);
        return response()->json(['status' => 'success', 'message' => 'Order user assigned']);
    }

    public function order_status(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array|min:1',
            'order_status' => 'required|integer|exists:order_statuses,id',
        ]);

        Order::whereIn('id', $request->input('order_ids'))->update(['order_status' => $request->order_status]);

        if ((int) $request->order_status === 5) {
            $orders = Order::whereIn('id', $request->input('order_ids'))->get();
            foreach ($orders as $order) {
                $orders_details = OrderDetails::select('id', 'order_id', 'product_id', 'qty')->where('order_id', $order->id)->get();
                foreach ($orders_details as $order_details) {
                    $product = Product::select('id', 'stock')->find($order_details->product_id);
                    if ($product) {
                        $product->stock = max(0, (int) $product->stock - max(1, (int) $order_details->qty));
                        $product->save();
                    }
                }
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Order status changed successfully']);
    }

    public function bulk_destroy(Request $request)
    {
        $orders_id = (array) $request->order_ids;
        foreach ($orders_id as $order_id) {
            $oid = (int) $order_id;
            Order::where('id', $oid)->delete();
            OrderDetails::where('order_id', $oid)->delete();
            Shipping::where('order_id', $oid)->delete();
            Payment::where('order_id', $oid)->delete();
            if (Schema::hasTable('admin_notifications')) {
                AdminNotification::where('reference_type', 'order')->where('reference_id', $oid)->delete();
            }
        }
        return response()->json(['status' => 'success', 'message' => 'Order deleted successfully']);
    }

    public function order_print(Request $request)
    {
        $orders = Order::whereIn('id', (array) $request->input('order_ids'))
            ->with('orderdetails', 'payment', 'shipping', 'customer')
            ->get();
        $view = view('backEnd.order.print', ['orders' => $orders])->render();
        return response()->json(['status' => 'success', 'view' => $view]);
    }

    public function bulk_courier($slug, Request $request)
    {
        $orders_id = (array) $request->order_ids;
        if (empty($orders_id)) {
            return response()->json(['status' => 'failed', 'message' => 'Please select at least one order first!'], 422);
        }

        $courier_info = Courierapi::where(['status' => 1, 'type' => $slug])->first();
        if (!$courier_info) {
            return response()->json(['status' => 'failed', 'message' => ucfirst($slug) . ' Courier API is disabled or not configured.'], 422);
        }

        $successes = [];
        $failures = [];

        foreach ($orders_id as $order_id) {
            $order = Order::with(['shipping', 'customer'])->find($order_id);
            if (!$order) {
                $failures[] = "Order #{$order_id} not found.";
                continue;
            }

            $res = $this->sendOrderToSteadfast($order, $courier_info);
            if ($res['ok']) {
                $order->order_status = 5; // In Courier
                if (Schema::hasColumn('orders', 'is_seen')) {
                    $order->is_seen = true;
                    $order->seen_at = $order->seen_at ?? now();
                }
                $order->save();
                $successes[] = "#{$order->invoice_id} ({$res['tracking_code']})";
            } else {
                $failures[] = $res['message'];
            }
        }

        if (!empty($successes) && empty($failures)) {
            return response()->json([
                'status' => 'success',
                'message' => 'Placed to Steadfast: ' . implode(', ', $successes),
            ]);
        }

        if (!empty($successes)) {
            return response()->json([
                'status' => 'success',
                'message' => 'Sent: ' . implode(', ', $successes) . ' | Failed: ' . implode('; ', $failures),
            ]);
        }

        return response()->json([
            'status' => 'failed',
            'message' => implode(' | ', $failures) ?: 'Your order placement to courier failed.',
        ], 422);
    }

    public function stock_report(Request $request)
    {
        $products = Product::select('id', 'name', 'new_price', 'stock')->where('status', 1);
        if ($request->keyword) {
            $products = $products->where('name', 'LIKE', '%' . $request->keyword . '%');
        }
        if ($request->category_id) {
            $products = $products->where('category_id', $request->category_id);
        }
        if ($request->start_date && $request->end_date) {
            $products = $products->whereBetween('updated_at', [$request->start_date, $request->end_date]);
        }
        $total_purchase = $products->sum(DB::raw('purchase_price * stock'));
        $total_stock = $products->sum('stock');
        $total_price = $products->sum(DB::raw('new_price * stock'));
        $products = $products->paginate(10);
        $categories = Category::where('status', 1)->get();
        return view('backEnd.reports.stock', compact('products', 'categories', 'total_purchase', 'total_stock', 'total_price'));
    }

    public function order_report(Request $request)
    {
        $users = User::where('status', 1)->get();
        $orders = OrderDetails::with('shipping', 'order')->whereHas('order', function ($query) {
            $query->where('order_status', 6);
        });
        if ($request->keyword) {
            $orders = $orders->where('name', 'LIKE', '%' . $request->keyword . '%');
        }
        if ($request->user_id) {
            $orders = $orders->whereHas('order', function ($query) use ($request) {
                $query->where('user_id', $request->user_id);
            });
        }
        if ($request->start_date && $request->end_date) {
            $orders = $orders->whereBetween('updated_at', [$request->start_date, $request->end_date]);
        }
        $total_purchase = $orders->sum(DB::raw('purchase_price * qty'));
        $total_item = $orders->sum('qty');
        $total_sales = $orders->sum(DB::raw('sale_price * qty'));
        $orders = $orders->paginate(10);
        return view('backEnd.reports.order', compact('orders', 'users', 'total_purchase', 'total_item', 'total_sales'));
    }

    public function order_create()
    {
        $products = Product::select('id', 'name', 'new_price', 'product_code')->where(['status' => 1])->get();
        $cartinfo = Cart::instance('pos_shopping')->content();
        $shippingcharge = ShippingCharge::where('status', 1)->get();
        return view('backEnd.order.create', compact('products', 'cartinfo', 'shippingcharge'));
    }

    public function order_store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'area' => 'required|integer|exists:shipping_charges,id',
        ]);

        if (Cart::instance('pos_shopping')->count() <= 0) {
            Toastr::error('Your shopping cart is empty', 'Failed!');
            return redirect()->back();
        }

        $subtotal = Cart::instance('pos_shopping')->subtotal();
        $subtotal = (float) str_replace([',', '.00'], '', (string) $subtotal);
        $discount = (float) Session::get('pos_discount', 0) + (float) Session::get('product_discount', 0);
        $shippingfee = ShippingCharge::findOrFail($request->area);

        $exits_customer = Customer::where('phone', $request->phone)->select('phone', 'id')->first();
        if ($exits_customer) {
            $customer_id = $exits_customer->id;
        } else {
            $password = rand(111111, 999999);
            $slugBase = Str::slug((string) $request->name) ?: 'customer';
            $store = new Customer();
            $store->name = $request->name;
            $store->slug = $slugBase . '-' . random_int(100, 999);
            $store->phone = $request->phone;
            $store->password = bcrypt($password);
            $store->verify = 1;
            $store->status = 'active';
            $store->save();
            $customer_id = $store->id;
        }

        do {
            $invoiceId = (string) random_int(100000, 999999);
        } while (Order::where('invoice_id', $invoiceId)->exists());

        $order = new Order();
        $order->invoice_id = $invoiceId;
        $order->amount = max(0, (int) round(($subtotal + $shippingfee->amount) - $discount));
        $order->discount = (int) round($discount);
        $order->shipping_charge = (int) round($shippingfee->amount);
        $order->customer_id = $customer_id;
        $order->order_status = 1;
        if (Schema::hasColumn('orders', 'is_seen')) {
            $order->is_seen = true;
            $order->seen_at = now();
        }
        $order->note = $request->note;
        $order->save();

        $shipping = new Shipping();
        $shipping->order_id = $order->id;
        $shipping->customer_id = $customer_id;
        $shipping->name = $request->name;
        $shipping->phone = $request->phone;
        $shipping->address = $request->address;
        $shipping->area = $shippingfee->name;
        $shipping->save();

        $payment = new Payment();
        $payment->order_id = $order->id;
        $payment->customer_id = $customer_id;
        $payment->payment_method = 'Cash On Delivery';
        $payment->amount = $order->amount;
        $payment->payment_status = 'pending';
        $payment->save();

        foreach (Cart::instance('pos_shopping')->content() as $cart) {
            $order_details = new OrderDetails();
            $order_details->order_id = $order->id;
            $order_details->product_id = $cart->id;
            $order_details->product_name = $cart->name;
            $order_details->purchase_price = $cart->options->purchase_price ?? 0;
            $order_details->product_discount = $cart->options->product_discount ?? 0;
            $order_details->sale_price = $cart->price;
            $order_details->qty = $cart->qty;
            $order_details->save();
        }

        Cart::instance('pos_shopping')->destroy();
        Session::forget(['pos_shipping', 'pos_discount', 'product_discount']);
        Toastr::success('Thanks, Your order placed successfully', 'Success!');
        return redirect('admin/order/pending');
    }

    public function cart_add(Request $request)
    {
        $product = Product::select('id', 'name', 'stock', 'new_price', 'old_price', 'purchase_price', 'slug')
            ->with('image')
            ->where(['id' => $request->id])
            ->firstOrFail();

        $qty = 1;
        $cartinfo = Cart::instance('pos_shopping')->add([
            'id' => $product->id,
            'name' => $product->name,
            'qty' => $qty,
            'price' => $product->new_price,
            'options' => [
                'slug' => $product->slug,
                'image' => $product->image ? $product->image->image : 'public/frontEnd/images/no-image.png',
                'old_price' => $product->old_price,
                'purchase_price' => $product->purchase_price,
                'product_discount' => 0,
            ],
        ]);
        return response()->json(compact('cartinfo'));
    }

    public function cart_content()
    {
        $cartinfo = Cart::instance('pos_shopping')->content();
        return view('backEnd.order.cart_content', compact('cartinfo'));
    }

    public function cart_details()
    {
        $cartinfo = Cart::instance('pos_shopping')->content();
        $discount = 0;
        foreach ($cartinfo as $cart) {
            $discount += ($cart->options->product_discount ?? 0) * $cart->qty;
        }
        Session::put('product_discount', $discount);
        return view('backEnd.order.cart_details', compact('cartinfo'));
    }

    public function cart_increment(Request $request)
    {
        $qty = max(1, (int) $request->qty + 1);
        $cartinfo = Cart::instance('pos_shopping')->update($request->id, $qty);
        return response()->json($cartinfo);
    }

    public function cart_decrement(Request $request)
    {
        $qty = max(1, (int) $request->qty - 1);
        $cartinfo = Cart::instance('pos_shopping')->update($request->id, $qty);
        return response()->json($cartinfo);
    }

    public function cart_remove(Request $request)
    {
        Cart::instance('pos_shopping')->remove($request->id);
        $cartinfo = Cart::instance('pos_shopping')->content();
        return response()->json($cartinfo);
    }

    public function product_discount(Request $request)
    {
        $cart = Cart::instance('pos_shopping')->content()->where('rowId', $request->id)->firstOrFail();
        $cartinfo = Cart::instance('pos_shopping')->update($request->id, [
            'options' => [
                'slug' => $cart->options->slug,
                'image' => $cart->options->image,
                'old_price' => $cart->options->old_price,
                'purchase_price' => $cart->options->purchase_price,
                'product_discount' => (float) $request->discount,
            ],
        ]);
        return response()->json($cartinfo);
    }

    public function cart_shipping(Request $request)
    {
        $charge = ShippingCharge::where(['status' => 1, 'id' => $request->id])->first();
        $shipping = $charge ? $charge->amount : 0;
        Session::put('pos_shipping', $shipping);
        return response()->json($shipping);
    }

    public function cart_clear(Request $request)
    {
        Cart::instance('pos_shopping')->destroy();
        Session::forget(['pos_shipping', 'pos_discount', 'product_discount']);
        return redirect()->back();
    }

    public function order_edit($invoice_id)
    {
        $products = Product::select('id', 'name', 'new_price', 'product_code')->where(['status' => 1])->get();
        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $order = Order::where('invoice_id', $invoice_id)->firstOrFail();

        $this->markOrdersAsSeen([$order->id]);

        Cart::instance('pos_shopping')->destroy();
        $shippinginfo = Shipping::where('order_id', $order->id)->first();
        Session::put('product_discount', $order->discount);
        Session::put('pos_shipping', $order->shipping_charge);

        $orderdetails = OrderDetails::where('order_id', $order->id)->with('image')->get();
        foreach ($orderdetails as $ordetails) {
            Cart::instance('pos_shopping')->add([
                'id' => $ordetails->product_id,
                'name' => $ordetails->product_name,
                'qty' => $ordetails->qty,
                'price' => $ordetails->sale_price,
                'options' => [
                    'image' => $ordetails->image ? $ordetails->image->image : 'public/frontEnd/images/no-image.png',
                    'purchase_price' => $ordetails->purchase_price,
                    'product_discount' => $ordetails->product_discount ?? 0,
                    'details_id' => $ordetails->id,
                ],
            ]);
        }
        $cartinfo = Cart::instance('pos_shopping')->content();
        return view('backEnd.order.edit', compact('products', 'cartinfo', 'shippingcharge', 'shippinginfo', 'order'));
    }

    public function order_update(Request $request)
    {
        $this->validate($request, [
            'order_id' => 'required|integer|exists:orders,id',
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'area' => 'required|integer|exists:shipping_charges,id',
        ]);

        if (Cart::instance('pos_shopping')->count() <= 0) {
            Toastr::error('Your shopping cart is empty', 'Failed!');
            return redirect()->back();
        }

        $subtotal = Cart::instance('pos_shopping')->subtotal();
        $subtotal = (float) str_replace([',', '.00'], '', (string) $subtotal);
        $discount = (float) Session::get('pos_discount', 0) + (float) Session::get('product_discount', 0);
        $shippingfee = ShippingCharge::findOrFail($request->area);

        $exits_customer = Customer::where('phone', $request->phone)->select('phone', 'id')->first();
        if ($exits_customer) {
            $customer_id = $exits_customer->id;
        } else {
            $password = rand(111111, 999999);
            $slugBase = Str::slug((string) $request->name) ?: 'customer';
            $store = new Customer();
            $store->name = $request->name;
            $store->slug = $slugBase . '-' . random_int(100, 999);
            $store->phone = $request->phone;
            $store->password = bcrypt($password);
            $store->verify = 1;
            $store->status = 'active';
            $store->save();
            $customer_id = $store->id;
        }

        $order = Order::findOrFail($request->order_id);
        $order->amount = max(0, (int) round(($subtotal + $shippingfee->amount) - $discount));
        $order->discount = (int) round($discount);
        $order->shipping_charge = (int) round($shippingfee->amount);
        $order->customer_id = $customer_id;
        if ($request->filled('note')) {
            $order->note = $request->note;
        }
        $order->save();

        $shipping = Shipping::where('order_id', $order->id)->first() ?? new Shipping();
        $shipping->order_id = $order->id;
        $shipping->customer_id = $customer_id;
        $shipping->name = $request->name;
        $shipping->phone = $request->phone;
        $shipping->address = $request->address;
        $shipping->area = $shippingfee->name;
        $shipping->save();

        $payment = Payment::where('order_id', $order->id)->first() ?? new Payment();
        $payment->order_id = $order->id;
        $payment->customer_id = $customer_id;
        $payment->payment_method = $payment->payment_method ?: 'Cash On Delivery';
        $payment->amount = $order->amount;
        $payment->payment_status = $payment->payment_status ?: 'pending';
        $payment->save();

        foreach (Cart::instance('pos_shopping')->content() as $cart) {
            $exits = !empty($cart->options->details_id) ? OrderDetails::find($cart->options->details_id) : null;
            if ($exits) {
                $exits->product_discount = $cart->options->product_discount ?? 0;
                $exits->sale_price = $cart->price;
                $exits->qty = $cart->qty;
                $exits->save();
            } else {
                $order_details = new OrderDetails();
                $order_details->order_id = $order->id;
                $order_details->product_id = $cart->id;
                $order_details->product_name = $cart->name;
                $order_details->purchase_price = $cart->options->purchase_price ?? 0;
                $order_details->product_discount = $cart->options->product_discount ?? 0;
                $order_details->sale_price = $cart->price;
                $order_details->qty = $cart->qty;
                $order_details->save();
            }
        }

        Cart::instance('pos_shopping')->destroy();
        Session::forget(['pos_shipping', 'pos_discount', 'product_discount']);
        Toastr::success('Order updated successfully', 'Success!');
        return redirect('admin/order/all');
    }
}
