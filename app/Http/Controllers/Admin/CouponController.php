<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Toastr;

class CouponController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Admin|Editor');
    }

    public function index()
    {
        $data = Coupon::orderByDesc('id')->get();
        return view('backEnd.coupon.index', compact('data'));
    }

    public function create()
    {
        return view('backEnd.coupon.create');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $codeRule = 'required|string|max:50|alpha_dash|unique:coupons,code' . ($ignoreId ? ',' . $ignoreId : '');
        $request->validate([
            'code' => $codeRule,
            'type' => 'required|in:fixed,percent',
            'amount' => 'required|numeric|min:0.01',
            'min_order' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        return [
            'code' => strtoupper(trim((string) $request->code)),
            'type' => $request->type,
            'amount' => (float) $request->amount,
            'min_order' => (float) ($request->min_order ?? 0),
            'max_discount' => $request->filled('max_discount') ? (float) $request->max_discount : null,
            'usage_limit' => $request->filled('usage_limit') ? (int) $request->usage_limit : null,
            'expires_at' => $request->filled('expires_at') ? $request->expires_at : null,
            'status' => $request->boolean('status') ? 1 : 0,
        ];
    }

    public function store(Request $request)
    {
        Coupon::create($this->validatedData($request));
        Toastr::success('Coupon created successfully', 'Success');
        return redirect()->route('coupons.index');
    }

    public function edit($id)
    {
        $edit_data = Coupon::findOrFail($id);
        return view('backEnd.coupon.edit', compact('edit_data'));
    }

    public function update(Request $request)
    {
        $coupon = Coupon::findOrFail($request->id);
        $coupon->update($this->validatedData($request, $coupon->id));
        Toastr::success('Coupon updated successfully', 'Success');
        return redirect()->route('coupons.index');
    }

    public function inactive(Request $request)
    {
        $coupon = Coupon::findOrFail($request->hidden_id);
        $coupon->status = 0;
        $coupon->save();
        Toastr::success('Coupon deactivated successfully', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $coupon = Coupon::findOrFail($request->hidden_id);
        $coupon->status = 1;
        $coupon->save();
        Toastr::success('Coupon activated successfully', 'Success');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        Coupon::findOrFail($request->hidden_id)->delete();
        Toastr::success('Coupon deleted successfully', 'Success');
        return redirect()->back();
    }
}
