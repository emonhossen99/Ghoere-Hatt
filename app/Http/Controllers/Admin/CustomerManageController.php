<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\IpBlock;
use App\Traits\ImageUploadTrait;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Toastr;

class CustomerManageController extends Controller
{
    use ImageUploadTrait;

    public function __construct()
    {
        $this->middleware('role:Admin|Editor|Salesman')->except(['adminlog', 'ip_block', 'ipblock_store', 'ipblock_update', 'ipblock_destroy']);
        $this->middleware('role:Admin')->only(['adminlog', 'ip_block', 'ipblock_store', 'ipblock_update', 'ipblock_destroy']);
    }

    public function index(Request $request)
    {
        if ($request->keyword) {
            $show_data = Customer::where('phone', $request->keyword)->orWhere('name', 'LIKE', '%' . $request->keyword . '%')->paginate(20);
        } else {
            $show_data = Customer::latest()->paginate(20);
        }

        return view('backEnd.customer.index', compact('show_data'));
    }

    public function edit($id)
    {
        $edit_data = Customer::findOrFail($id);
        return view('backEnd.customer.edit', compact('edit_data'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'hidden_id' => 'required|integer|exists:customers,id',
            'name' => 'required|string|max:150',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $update_data = Customer::findOrFail($request->hidden_id);
        $data = $request->only(['name', 'phone', 'email', 'address', 'district', 'area']);

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            $this->imageDelete($update_data->image);
            $data['image'] = $this->imageUpload($request->file('image'), 'customer', 100, 100);
        }
        $data['status'] = $request->status ? 'active' : 'inactive';
        $update_data->update($data);

        Toastr::success('Data update successfully', 'Success');
        return redirect()->route('customers.index');
    }

    public function inactive(Request $request)
    {
        $inactive = Customer::findOrFail($request->hidden_id);
        $inactive->status = 'inactive';
        $inactive->save();
        Toastr::success('Data inactive successfully', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = Customer::findOrFail($request->hidden_id);
        $active->status = 'active';
        $active->save();
        Toastr::success('Data active successfully', 'Success');
        return redirect()->back();
    }

    public function profile(Request $request)
    {
        $profile = Customer::with('orders')->findOrFail($request->id);
        return view('backEnd.customer.profile', compact('profile'));
    }

    public function adminlog(Request $request)
    {
        $customer = Customer::findOrFail($request->hidden_id);
        Auth::guard('customer')->loginUsingId($customer->id);
        return redirect()->route('customer.account');
    }

    public function ip_block(Request $request)
    {
        $data = IpBlock::get();
        return view('backEnd.reports.ipblock', compact('data'));
    }

    public function ipblock_store(Request $request)
    {
        $this->validate($request, [
            'ip_no' => 'required|ip',
            'reason' => 'nullable|string|max:255',
        ]);

        $store_data = new IpBlock();
        $store_data->ip_no = $request->ip_no;
        $store_data->reason = $request->reason;
        $store_data->save();
        Toastr::success('IP address add successfully', 'Success');
        return redirect()->back();
    }

    public function ipblock_update(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|integer|exists:ip_blocks,id',
            'ip_no' => 'required|ip',
            'reason' => 'nullable|string|max:255',
        ]);

        $update_data = IpBlock::findOrFail($request->id);
        $update_data->ip_no = $request->ip_no;
        $update_data->reason = $request->reason;
        $update_data->save();
        Toastr::success('IP address update successfully', 'Success');
        return redirect()->back();
    }

    public function ipblock_destroy(Request $request)
    {
        IpBlock::findOrFail($request->id)->delete();
        Toastr::success('IP address delete successfully', 'Success');
        return redirect()->back();
    }
}
