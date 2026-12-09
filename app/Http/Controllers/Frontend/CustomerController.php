<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\District;
use App\Models\GeneralSetting;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Product;
use App\Models\Review;
use App\Models\Shipping;
use App\Models\ShippingCharge;
use App\Models\SmsGateway;
use App\Models\User;
use App\Traits\ImageUploadTrait;
use Auth;
use Brian2694\Toastr\Facades\Toastr;
use Cart;
use DB;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Session;
use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;
use Str;

class CustomerController extends Controller
{
    use ImageUploadTrait;

    public function __construct()
    {
        $this->middleware('customer', ['except' => [
            'register', 'store', 'verify', 'resendotp', 'account_verify',
            'login', 'signin', 'logout', 'checkout', 'forgot_password',
            'forgot_verify', 'forgot_reset', 'forgot_store', 'forgot_resend',
            'order_save', 'order_success', 'order_track', 'order_track_result',
        ]]);
    }

    private function sendSms(string $phone, string $message, bool $forgetPass = false, bool $isOrder = false): void
    {
        $query = SmsGateway::where('status', 1);
        if ($forgetPass) {
            $query->where('forget_pass', 1);
        }
        if ($isOrder) {
            $query->where('order', '1');
        }
        $sms_gateway = $query->first();

        if (!$sms_gateway || empty($sms_gateway->url)) {
            return;
        }

        $data = [
            'api_key' => $sms_gateway->api_key,
            'contacts' => $phone,
            'type' => 'text',
            'senderid' => $sms_gateway->serderid,
            'msg' => $message,
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $sms_gateway->url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
        curl_setopt($ch, CURLOPT_TIMEOUT, 4);
        @curl_exec($ch);
        curl_close($ch);
    }

    public function review(Request $request)
    {
        $this->validate($request, [
            'product_id' => 'required|integer|exists:products,id',
            'ratting' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        $customer = Auth::guard('customer')->user();
        $review = new Review();
        $review->name = $customer->name ?: 'Customer';
        $review->email = $customer->email ?: 'N/A';
        $review->product_id = (int) $request->product_id;
        $review->review = strip_tags($request->review);
        $review->ratting = (int) $request->ratting;
        $review->customer_id = $customer->id;
        $review->status = 'pending';
        $review->save();

        Toastr::success('Thanks, Your review send successfully', 'Success!');
        return redirect()->back();
    }

    public function login()
    {
        return view('frontEnd.layouts.customer.login');
    }

    public function signin(Request $request)
    {
        $loginInput = trim((string) ($request->input('phone') ?: $request->input('email')));
        $request->merge(['login_id' => $loginInput]);

        $this->validate($request, [
            'login_id' => 'required|string|max:150',
            'password' => 'required|string',
        ]);

        // 1. Check Admin / Staff user (email login) -> Admin Dashboard
        $adminUser = User::where('email', $loginInput)->first();
        if ($adminUser && Hash::check($request->password, $adminUser->password)) {
            if ((int) $adminUser->status !== 1) {
                Toastr::error('Your admin account is currently inactive.', 'Failed!');
                return redirect()->back()->withInput($request->only('phone'));
            }

            Auth::guard('web')->login($adminUser, $request->boolean('remember'));
            $request->session()->regenerate();
            Toastr::success('Welcome back! Logged in to Admin Dashboard.', 'Success!');

            $intended = (string) Session::pull('url.intended', '');
            if ($intended !== '' && !str_contains($intended, '/customer/')) {
                return redirect()->to($intended);
            }
            return redirect()->route('dashboard');
        }

        // 2. Check Customer account (phone or email) -> Customer Dashboard
        $customer = Customer::where('phone', $loginInput)
            ->orWhere(function ($q) use ($loginInput) {
                if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
                    $q->where('email', $loginInput);
                }
            })
            ->first();

        if ($customer) {
            if (Auth::guard('customer')->attempt(['phone' => $customer->phone, 'password' => $request->password], $request->boolean('remember'))) {
                $request->session()->regenerate();
                Toastr::success('You are login successfully', 'Success!');
                if (Cart::instance('shopping')->count() > 0) {
                    return redirect()->route('customer.checkout');
                }
                $intended = (string) Session::pull('url.intended', '');
                if ($intended !== '' && !str_contains($intended, '/admin')) {
                    return redirect()->to($intended);
                }
                return redirect()->route('customer.account');
            }
            Toastr::error('Opps! your login ID or password wrong', 'Failed!');
            return redirect()->back()->withInput($request->only('phone'));
        }

        if ($adminUser) {
            Toastr::error('Opps! your login ID or password wrong', 'Failed!');
            return redirect()->back()->withInput($request->only('phone'));
        }

        Toastr::error('Sorry! No matching account found', 'Failed!');
        return redirect()->back()->withInput($request->only('phone'));
    }

    public function register()
    {
        return view('frontEnd.layouts.customer.register');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:20|unique:customers',
            'email' => 'nullable|email|max:100',
            'password' => 'required|string|min:6',
        ]);

        $last_id = Customer::orderBy('id', 'desc')->first();
        $last_id = $last_id ? $last_id->id + 1 : 1;

        $store = new Customer();
        $store->name = $request->name;
        $store->slug = strtolower(Str::slug($request->name . '-' . $last_id));
        $store->phone = $request->phone;
        $store->email = $request->email;
        $store->password = bcrypt($request->password);
        $store->verify = 1;
        $store->status = 'active';
        $store->save();

        Session::flash('track_events', [['event' => 'complete_registration', 'data' => ['method' => 'phone']]]);
        Toastr::success('Account Create Successfully', 'Success!');
        return redirect()->route('customer.login');
    }

    public function verify()
    {
        return view('frontEnd.layouts.customer.verify');
    }

    public function resendotp(Request $request)
    {
        $phone = Session::get('verify_phone');
        $customer_info = $phone ? Customer::where('phone', $phone)->first() : null;
        if (!$customer_info) {
            Toastr::error('Session expired. Please try again.', 'Error!');
            return redirect()->route('customer.login');
        }

        $otp = (string) random_int(100000, 999999);
        $customer_info->verify = $otp;
        $customer_info->save();

        Session::put('verify_otp_expires_at', now()->addMinutes(10)->timestamp);
        Session::put('verify_otp_attempts', 0);

        $site_setting = GeneralSetting::where('status', 1)->first();
        $siteName = $site_setting ? $site_setting->name : config('app.name');
        $this->sendSms($customer_info->phone, "Dear {$customer_info->name}!\r\nYour account verify OTP is {$otp} (valid 10 mins).\r\nThank you for using {$siteName}");

        Toastr::success('Resend code send successfully', 'Success!');
        return redirect()->back();
    }

    public function account_verify(Request $request)
    {
        $this->validate($request, [
            'otp' => 'required|digits_between:4,8',
        ]);

        $phone = Session::get('verify_phone');
        $customer_info = $phone ? Customer::where('phone', $phone)->first() : null;
        $expiresAt = (int) Session::get('verify_otp_expires_at', 0);
        $attempts = (int) Session::get('verify_otp_attempts', 0);

        if (!$customer_info || !$customer_info->verify || strlen((string) $customer_info->verify) < 4 || time() > $expiresAt || $attempts >= 5) {
            Toastr::error('OTP expired or invalid. Please request a new code.', 'Error!');
            return redirect()->back();
        }

        if (!hash_equals((string) $customer_info->verify, (string) $request->otp)) {
            Session::put('verify_otp_attempts', $attempts + 1);
            Toastr::error('Your OTP does not match', 'Error!');
            return redirect()->back();
        }

        $customer_info->verify = 1;
        $customer_info->status = 'active';
        $customer_info->save();

        Session::forget(['verify_phone', 'verify_otp_expires_at', 'verify_otp_attempts']);
        Auth::guard('customer')->loginUsingId($customer_info->id);
        $request->session()->regenerate();

        return redirect()->route('customer.account');
    }

    public function forgot_password()
    {
        return view('frontEnd.layouts.customer.forgot_password');
    }

    public function forgot_verify(Request $request)
    {
        $this->validate($request, [
            'phone' => 'required|string|max:20',
        ]);

        $customer_info = Customer::where('phone', $request->phone)->first();
        if (!$customer_info) {
            Toastr::error('Your phone number not found', 'Error!');
            return back();
        }

        $otp = (string) random_int(100000, 999999);
        $customer_info->forgot = $otp;
        $customer_info->save();

        Session::put('verify_phone', $request->phone);
        Session::put('forgot_otp_expires_at', now()->addMinutes(10)->timestamp);
        Session::put('forgot_otp_attempts', 0);

        $site_setting = GeneralSetting::where('status', 1)->first();
        $siteName = $site_setting ? $site_setting->name : config('app.name');
        $this->sendSms($customer_info->phone, "Dear {$customer_info->name}!\r\nYour forgot password verify OTP is {$otp} (valid 10 mins).\r\nThank you for using {$siteName}", true);

        Toastr::success('Verification OTP sent to your phone', 'Success!');
        return redirect()->route('customer.forgot.reset');
    }

    public function forgot_resend(Request $request)
    {
        $phone = Session::get('verify_phone');
        $customer_info = $phone ? Customer::where('phone', $phone)->first() : null;
        if (!$customer_info) {
            Toastr::error('Session expired. Please start again.', 'Error!');
            return redirect()->route('customer.forgot.password');
        }

        $otp = (string) random_int(100000, 999999);
        $customer_info->forgot = $otp;
        $customer_info->save();

        Session::put('forgot_otp_expires_at', now()->addMinutes(10)->timestamp);
        Session::put('forgot_otp_attempts', 0);

        $site_setting = GeneralSetting::where('status', 1)->first();
        $siteName = $site_setting ? $site_setting->name : config('app.name');
        $this->sendSms($customer_info->phone, "Dear {$customer_info->name}!\r\nYour forgot password verify OTP is {$otp} (valid 10 mins).\r\nThank you for using {$siteName}");

        Toastr::success('Resend code send successfully', 'Success!');
        return redirect()->back();
    }

    public function forgot_reset()
    {
        if (!Session::get('verify_phone')) {
            Toastr::error('Something wrong please try again', 'Error!');
            return redirect()->route('customer.forgot.password');
        }
        return view('frontEnd.layouts.customer.forgot_reset');
    }

    public function forgot_store(Request $request)
    {
        $this->validate($request, [
            'otp' => 'required|digits_between:4,8',
            'password' => 'required|string|min:6',
        ]);

        $phone = Session::get('verify_phone');
        $customer_info = $phone ? Customer::where('phone', $phone)->first() : null;
        $expiresAt = (int) Session::get('forgot_otp_expires_at', 0);
        $attempts = (int) Session::get('forgot_otp_attempts', 0);

        if (!$customer_info || empty($customer_info->forgot) || strlen((string) $customer_info->forgot) < 4 || time() > $expiresAt || $attempts >= 5) {
            Toastr::error('OTP expired or invalid. Please request a new code.', 'Error!');
            return redirect()->back();
        }

        if (!hash_equals((string) $customer_info->forgot, (string) $request->otp)) {
            Session::put('forgot_otp_attempts', $attempts + 1);
            Toastr::error('Your OTP does not match', 'Error!');
            return redirect()->back();
        }

        $customer_info->forgot = null;
        $customer_info->password = bcrypt($request->password);
        $customer_info->save();

        if (Auth::guard('customer')->attempt(['phone' => $customer_info->phone, 'password' => $request->password])) {
            Session::forget(['verify_phone', 'forgot_otp_expires_at', 'forgot_otp_attempts']);
            $request->session()->regenerate();
            Toastr::success('You are login successfully', 'Success!');
            return redirect()->intended('customer/account');
        }

        return redirect()->route('customer.login');
    }

    public function account()
    {
        $customerId = Auth::guard('customer')->id();
        $customer = Customer::with('cust_area')->findOrFail($customerId);
        $ordersQuery = Order::where('customer_id', $customerId);
        $totalOrders = (clone $ordersQuery)->count();
        $pendingOrders = (clone $ordersQuery)->whereIn('order_status', [1, 2, 3])->count();
        $completedOrders = (clone $ordersQuery)->whereHas('status', fn ($q) => $q->where('slug', 'completed')->orWhere('name', 'LIKE', '%Deliver%')->orWhere('name', 'LIKE', '%Complet%'))->count();
        $totalSpent = (clone $ordersQuery)->sum('amount');
        $recentOrders = Order::where('customer_id', $customerId)
            ->with('status:id,name')
            ->latest()
            ->limit(5)
            ->get();

        return view('frontEnd.layouts.customer.account', compact(
            'customer',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalSpent',
            'recentOrders'
        ));
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Toastr::success('You are logout successfully', 'Success!');
        return redirect()->route('customer.login');
    }

    public function checkout()
    {
        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $select_charge = $shippingcharge->first();
        $bkash_gateway = PaymentGateway::where(['status' => 1, 'type' => 'bkash'])->first();
        $shurjopay_gateway = PaymentGateway::where(['status' => 1, 'type' => 'shurjopay'])->first();
        Session::put('shipping', $select_charge ? $select_charge->amount : 0);

        return view('frontEnd.layouts.customer.checkout', compact('shippingcharge', 'bkash_gateway', 'shurjopay_gateway'));
    }

    public function order_save(Request $request)
    {
        $isAjax = $request->ajax() || $request->wantsJson();

        $this->validate($request, [
            'name' => 'required|string|max:150',
            'phone' => 'required|string|min:8|max:20',
            'address' => 'required|string|max:255',
            'area' => 'required|integer|exists:shipping_charges,id',
            'payment_method' => 'required|in:Cash On Delivery,bkash,shurjopay',
            'note' => 'nullable|string|max:255',
        ]);

        $cartContent = Cart::instance('shopping')->content();
        if ($cartContent->count() <= 0) {
            if ($isAjax) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Your shopping cart is empty. Please refresh the page and try again.',
                ], 422);
            }
            Toastr::error('Your shopping cart is empty', 'Failed!');
            return redirect()->back();
        }

        // Recalculate prices and shipping server-side from database records
        $shipping_area = ShippingCharge::where('status', 1)->find($request->area);
        if (!$shipping_area) {
            if ($isAjax) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Selected delivery area is unavailable.',
                    'errors' => ['area' => ['Selected delivery area is unavailable.']],
                ], 422);
            }
            Toastr::error('Selected delivery area is unavailable.', 'Failed!');
            return redirect()->back();
        }
        $shippingfee = (float) $shipping_area->amount;

        $productIds = $cartContent->pluck('id')->unique()->all();
        $dbProducts = Product::whereIn('id', $productIds)->where('status', 1)->get()->keyBy('id');

        $subtotal = 0;
        foreach ($cartContent as $cart) {
            $dbProduct = $dbProducts->get($cart->id);
            $qty = max(1, (int) $cart->qty);
            if (!$dbProduct) {
                if ($isAjax) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'One or more products in your cart are currently unavailable.',
                    ], 422);
                }
                Toastr::error('One or more products in your cart are unavailable.', 'Failed!');
                return redirect()->route('cart.show');
            }
            $subtotal += ((float) $dbProduct->new_price) * $qty;
        }

        $discount = max(0, Coupon::recalculateSessionDiscount((float) $subtotal));
        $grandTotal = max(0, ($subtotal + $shippingfee) - $discount);

        $order = DB::transaction(function () use ($request, $cartContent, $dbProducts, $shipping_area, $shippingfee, $discount, $grandTotal) {
            if (Auth::guard('customer')->user()) {
                $customer_id = Auth::guard('customer')->user()->id;
            } else {
                $exits_customer = Customer::where('phone', $request->phone)->select('phone', 'id')->first();
                if ($exits_customer) {
                    $customer_id = $exits_customer->id;
                } else {
                    $password = bin2hex(random_bytes(8));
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
            }

            do {
                $invoiceId = (string) random_int(100000, 999999);
            } while (Order::where('invoice_id', $invoiceId)->exists());

            $order = new Order();
            $order->invoice_id = $invoiceId;
            $order->amount = (int) round($grandTotal);
            $order->discount = (int) round($discount);
            $order->shipping_charge = (int) round($shippingfee);
            $order->customer_id = $customer_id;
            $order->order_status = 1;
            $order->is_seen = false;
            $order->note = $request->note;
            $order->save();

            $shipping = new Shipping();
            $shipping->order_id = $order->id;
            $shipping->customer_id = $customer_id;
            $shipping->name = $request->name;
            $shipping->phone = $request->phone;
            $shipping->address = $request->address;
            $shipping->area = $shipping_area->name;
            $shipping->save();

            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->customer_id = $customer_id;
            $payment->payment_method = $request->payment_method;
            $payment->amount = $order->amount;
            $payment->payment_status = 'pending';
            $payment->save();

            foreach ($cartContent as $cart) {
                $dbProduct = $dbProducts->get($cart->id);
                $qty = max(1, (int) $cart->qty);

                $order_details = new OrderDetails();
                $order_details->order_id = $order->id;
                $order_details->product_id = $dbProduct->id;
                $order_details->product_name = $dbProduct->name;
                $order_details->purchase_price = $dbProduct->purchase_price;
                $order_details->product_color = $cart->options->product_color ?? null;
                $order_details->product_size = $cart->options->product_size ?? null;
                $order_details->sale_price = $dbProduct->new_price;
                $order_details->qty = $qty;
                $order_details->save();

                if ($dbProduct->stock >= $qty) {
                    $dbProduct->decrement('stock', $qty);
                }
            }

            return $order;
        });

        // Authorize current session to view this order's confirmation page
        $allowed = (array) Session::get('allowed_order_ids', []);
        $allowed[] = $order->id;
        Session::put('allowed_order_ids', array_unique($allowed));

        Cart::instance('shopping')->destroy();
        Coupon::consumeSessionCoupon();
        if (!$isAjax) {
            Toastr::success('Thanks, Your order place successfully', 'Success!');
        }

        $site_setting = GeneralSetting::where('status', 1)->first();
        $siteName = $site_setting ? $site_setting->name : config('app.name');
        $this->sendSms($request->phone, "Dear {$request->name}!\r\nYour order #{$order->invoice_id} has been placed. Thank you for using {$siteName}", false, true);

        if ($request->payment_method === 'bkash') {
            $redirectUrl = route('url-create', ['order_id' => $order->id]);
            if ($isAjax) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Order placed! Redirecting to bKash...',
                    'order_id' => $order->id,
                    'invoice_id' => $order->invoice_id,
                    'redirect_url' => $redirectUrl,
                ]);
            }
            return redirect()->to($redirectUrl);
        }

        if ($request->payment_method === 'shurjopay') {
            $info = [
                'currency' => 'BDT',
                'amount' => $order->amount,
                'order_id' => uniqid('ord_', true),
                'discsount_amount' => 0,
                'disc_percent' => 0,
                'client_ip' => $request->ip(),
                'customer_name' => $request->name,
                'customer_phone' => $request->phone,
                'email' => Auth::guard('customer')->user()?->email ?? 'support@example.com',
                'customer_address' => $request->address,
                'customer_city' => $shipping_area->name,
                'customer_state' => $shipping_area->name,
                'customer_postcode' => '1212',
                'customer_country' => 'BD',
                'value1' => $order->id,
            ];
            $shurjopay_service = new ShurjopayController();
            $spResponse = $shurjopay_service->checkout($info);
            if ($isAjax) {
                $targetUrl = $spResponse instanceof \Illuminate\Http\RedirectResponse
                    ? $spResponse->getTargetUrl()
                    : URL::signedRoute('customer.order_success', ['id' => $order->id]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Order placed! Redirecting to payment gateway...',
                    'order_id' => $order->id,
                    'invoice_id' => $order->invoice_id,
                    'redirect_url' => $targetUrl,
                ]);
            }
            return $spResponse;
        }

        $successUrl = URL::signedRoute('customer.order_success', ['id' => $order->id]);
        if ($isAjax) {
            return response()->json([
                'status' => 'success',
                'message' => 'Thanks! Your order has been placed successfully.',
                'order_id' => $order->id,
                'invoice_id' => $order->invoice_id,
                'redirect_url' => $successUrl,
            ]);
        }

        return redirect()->to($successUrl);
    }

    public function orders()
    {
        $orders = Order::where('customer_id', Auth::guard('customer')->user()->id)
            ->with('status:id,name')
            ->latest()
            ->get();
        return view('frontEnd.layouts.customer.orders', compact('orders'));
    }

    public function order_success(Request $request, $id)
    {
        $order = Order::with(['orderdetails', 'shipping', 'payment'])->where('id', $id)->firstOrFail();

        $allowedIds = (array) Session::get('allowed_order_ids', []);
        $loggedInCustomerId = Auth::guard('customer')->id();

        $isAuthorized = $request->hasValidSignature()
            || in_array((int) $order->id, array_map('intval', $allowedIds), true)
            || ($loggedInCustomerId && (int) $order->customer_id === (int) $loggedInCustomerId);

        if (!$isAuthorized) {
            abort(403, 'Unauthorized access to order details.');
        }

        return view('frontEnd.layouts.customer.order_success', compact('order'));
    }

    public function invoice(Request $request)
    {
        $order = Order::where(['id' => $request->id, 'customer_id' => Auth::guard('customer')->user()->id])
            ->with('orderdetails', 'payment', 'shipping', 'customer')
            ->firstOrFail();
        return view('frontEnd.layouts.customer.invoice', compact('order'));
    }

    public function order_note(Request $request)
    {
        $order = Order::where(['id' => $request->id, 'customer_id' => Auth::guard('customer')->user()->id])
            ->firstOrFail();
        return view('frontEnd.layouts.customer.order_note', compact('order'));
    }

    public function profile_edit(Request $request)
    {
        $profile_edit = Customer::where(['id' => Auth::guard('customer')->user()->id])->firstOrFail();
        $districts = District::distinct()->select('district')->get();
        $areas = District::where(['district' => $profile_edit->district])->select('area_name', 'id')->get();
        return view('frontEnd.layouts.customer.profile_edit', compact('profile_edit', 'districts', 'areas'));
    }

    public function profile_update(Request $request)
    {
        $update_data = Customer::where(['id' => Auth::guard('customer')->user()->id])->firstOrFail();

        $this->validate($request, [
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:20|unique:customers,phone,' . $update_data->id,
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:120',
            'area' => 'nullable|string|max:120',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $image = $request->file('image');
        if ($image) {
            $this->imageDelete($update_data->image);
            $imageUrl = $this->imageUpload($image, 'customer', 120, 120);
        } else {
            $imageUrl = $update_data->image;
        }

        $update_data->name = $request->name;
        $update_data->phone = $request->phone;
        $update_data->email = $request->email;
        $update_data->address = $request->address;
        $update_data->district = $request->district;
        $update_data->area = $request->area;
        $update_data->image = $imageUrl;
        $update_data->save();

        Toastr::success('Your profile update successfully', 'Success!');
        return redirect()->route('customer.account');
    }

    public function order_track()
    {
        return view('frontEnd.layouts.customer.order_track');
    }

    public function order_track_result(Request $request)
    {
        $this->validate($request, [
            'phone' => 'required|string|max:20',
            'invoice_id' => 'required|string|max:55',
        ]);

        $order = DB::table('orders')
            ->join('shippings', 'orders.id', '=', 'shippings.order_id')
            ->where([
                'orders.invoice_id' => $request->invoice_id,
                'shippings.phone' => $request->phone,
            ])
            ->select('orders.*')
            ->get();

        if ($order->count() === 0) {
            Toastr::error('No matching order found for that phone & invoice ID.', 'Not Found!');
            return redirect()->back();
        }

        return view('frontEnd.layouts.customer.tracking_result', compact('order'));
    }

    public function change_pass()
    {
        return view('frontEnd.layouts.customer.change_password');
    }

    public function password_update(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required_with:new_password|same:new_password',
        ]);

        $customer = Customer::findOrFail(Auth::guard('customer')->user()->id);
        if (Hash::check($request->old_password, $customer->password)) {
            $customer->fill([
                'password' => Hash::make($request->new_password),
            ])->save();

            Toastr::success('Password changed successfully!', 'Success!');
            return redirect()->route('customer.account');
        }

        Toastr::error('Old password not match!', 'Failed!');
        return redirect()->back();
    }
}
