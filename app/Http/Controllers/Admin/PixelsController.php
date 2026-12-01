<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EcomPixel;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Toastr;

class PixelsController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Admin');
    }

    public function index(Request $request)
    {
        $data = EcomPixel::orderBy('id', 'DESC')->get();
        return view('backEnd.pixels.index', compact('data'));
    }

    public function create()
    {
        return view('backEnd.pixels.create');
    }

    public function store(Request $request)
    {
        $platforms = implode(',', array_keys(EcomPixel::PLATFORMS));
        $this->validate($request, [
            'platform' => 'required|in:' . $platforms,
            'name' => 'nullable|string|max:120',
            'code' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9_.-]+$/'],
        ]);

        EcomPixel::create([
            'platform' => $request->platform,
            'name' => $request->name,
            'code' => trim($request->code),
            'status' => $request->status ? 1 : 0,
        ]);
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data insert successfully', 'Success');
        return redirect()->route('pixels.index');
    }

    public function edit($id)
    {
        $edit_data = EcomPixel::findOrFail($id);
        return view('backEnd.pixels.edit', compact('edit_data'));
    }

    public function update(Request $request)
    {
        $platforms = implode(',', array_keys(EcomPixel::PLATFORMS));
        $this->validate($request, [
            'platform' => 'required|in:' . $platforms,
            'name' => 'nullable|string|max:120',
            'code' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9_.-]+$/'],
        ]);

        $update_data = EcomPixel::findOrFail($request->id);
        $update_data->update([
            'platform' => $request->platform,
            'name' => $request->name,
            'code' => trim($request->code),
            'status' => $request->status ? 1 : 0,
        ]);
        AppServiceProvider::clearSiteCache();

        Toastr::success('Data update successfully', 'Success');
        return redirect()->route('pixels.index');
    }

    public function inactive(Request $request)
    {
        $inactive = EcomPixel::findOrFail($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data inactive successfully', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = EcomPixel::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data active successfully', 'Success');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        EcomPixel::findOrFail($request->hidden_id)->delete();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data delete successfully', 'Success');
        return redirect()->back();
    }
}
