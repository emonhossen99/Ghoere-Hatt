<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ImageUploadTrait;
use DB;
use Hash;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Toastr;

class UserController extends Controller
{
    use ImageUploadTrait;

    public function __construct()
    {
        $this->middleware('role:Admin');
    }

    public function index(Request $request)
    {
        $data = User::orderBy('id', 'DESC')->get();
        return view('backEnd.users.index', compact('data'));
    }

    public function create()
    {
        $roles = Role::select('name')->get();
        return view('backEnd.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|same:confirm-password',
            'roles' => 'required|array',
            'roles.*' => 'string|exists:roles,name',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imageUrl = $this->imageUpload($request->file('image'), 'users', 100, 100) ?? '';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imageUrl,
            'status' => $request->status ? 1 : 0,
        ]);
        $user->assignRole($request->input('roles'));

        Toastr::success('Data insert successfully', 'Success');
        return redirect()->route('users.index');
    }

    public function edit($id)
    {
        $edit_data = User::findOrFail($id);
        $roles = Role::get();
        return view('backEnd.users.edit', compact('edit_data', 'roles'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'hidden_id' => 'required|integer|exists:users,id',
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . (int) $request->hidden_id,
            'password' => 'nullable|min:6|same:confirm-password',
            'roles' => 'required|array',
            'roles.*' => 'string|exists:roles,name',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $update_data = User::findOrFail($request->hidden_id);
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status ? 1 : 0,
        ];

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            $this->imageDelete($update_data->image);
            $data['image'] = $this->imageUpload($request->file('image'), 'users', 100, 100);
        }

        $update_data->update($data);

        DB::table('model_has_roles')->where('model_id', $update_data->id)->delete();
        $update_data->assignRole($request->input('roles'));

        Toastr::success('Data update successfully', 'Success');
        return redirect()->route('users.index');
    }

    public function inactive(Request $request)
    {
        $inactive = User::findOrFail($request->hidden_id);
        if ((int) $inactive->id === (int) auth()->id()) {
            Toastr::error('You cannot deactivate your own account', 'Failed');
            return redirect()->back();
        }
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Data inactive successfully', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = User::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Data active successfully', 'Success');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $delete_data = User::findOrFail($request->hidden_id);
        $this->imageDelete($delete_data->image);
        $delete_data->delete();
        Toastr::success('Data delete successfully', 'Success');
        return redirect()->back();
    }
}
