<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\Product;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Session;
use Toastr;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $today = Carbon::today();

        $total_order = Order::count();
        $today_order = Order::where('created_at', '>=', $today)->count();
        $pending_orders = Order::where('order_status', 1)->count();
        $total_revenue = (int) Order::where('order_status', '!=', 6)->sum('amount');
        $today_revenue = (int) Order::where('created_at', '>=', $today)->where('order_status', '!=', 6)->sum('amount');

        $total_product = Product::count();
        $low_stock_count = Product::where('status', 1)->where('stock', '<=', 5)->count();
        $total_customer = Customer::count();

        $latest_order = Order::latest()
            ->limit(6)
            ->with(['customer:id,name,phone', 'status:id,name', 'product.image'])
            ->get(['id', 'invoice_id', 'amount', 'customer_id', 'order_status', 'created_at']);

        $latest_customer = Customer::latest()
            ->limit(6)
            ->get(['id', 'name', 'phone', 'status', 'created_at']);

        $today_delivery = Order::where(['order_status' => '5'])->where('created_at', '>=', $today)->count();
        $total_delivery = Order::where(['order_status' => '5'])->count();
        $delivery_rate = $total_order > 0 ? round(($total_delivery / $total_order) * 100, 1) : 0;

        $last_week = Order::where(['order_status' => '5'])
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->count();
        $last_month = Order::where(['order_status' => '5'])
            ->whereMonth('created_at', '=', Carbon::now()->subMonth()->month)
            ->count();

        $monthly_sale = Order::select(DB::raw('DATE(created_at) as date'))
            ->selectRaw('SUM(amount) as amount, COUNT(id) as orders_count')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        $chartPeriodLabel = 'Last 30 Days';
        if ($monthly_sale->count() < 2) {
            $monthly_sale = Order::select(DB::raw("DATE_FORMAT(created_at, '%Y-%m-01') as date"))
                ->selectRaw('SUM(amount) as amount, COUNT(id) as orders_count')
                ->groupBy('date')
                ->orderBy('date', 'ASC')
                ->get();
            $chartPeriodLabel = 'Monthly Overview';
        }

        $status_breakdown = OrderStatus::withCount('orders')
            ->orderBy('id', 'ASC')
            ->get(['id', 'name', 'slug']);

        $top_categories = Category::where('status', 1)
            ->select('id', 'name', 'slug', 'image')
            ->withCount(['products' => fn ($q) => $q->where('status', 1)])
            ->orderByDesc('products_count')
            ->limit(6)
            ->get();

        return view('backEnd.admin.dashboard', compact(
            'total_order',
            'today_order',
            'pending_orders',
            'total_revenue',
            'today_revenue',
            'total_product',
            'low_stock_count',
            'total_customer',
            'latest_order',
            'latest_customer',
            'today_delivery',
            'total_delivery',
            'delivery_rate',
            'last_week',
            'last_month',
            'monthly_sale',
            'chartPeriodLabel',
            'status_breakdown',
            'top_categories'
        ));
    }

    public function changepassword()
    {
        return view('backEnd.admin.changepassword');
    }

    public function newpassword(Request $request)
    {
        $this->validate($request, [
            'old_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required_with:new_password|same:new_password',
        ]);

        $user = User::findOrFail(Auth::id());
        if (Hash::check($request->old_password, $user->password)) {
            $user->fill([
                'password' => Hash::make($request->new_password),
            ])->save();

            Toastr::success('Password changed successfully!', 'Success');
            return redirect()->route('dashboard');
        }

        Toastr::error('Old password not match!', 'Failed');
        return back();
    }

    public function locked()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        Session::put('locked', true);
        return view('backEnd.auth.locked');
    }

    public function unlocked(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $password = (string) $request->password;
        if (Hash::check($password, Auth::user()->password)) {
            Session::forget('locked');
            Toastr::success('You are logged in successfully!', 'Success');
            return redirect()->route('dashboard');
        }

        Toastr::error('Your password not match!', 'Failed');
        return back();
    }
}
