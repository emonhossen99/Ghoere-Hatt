<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GoogleTagManager;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Toastr;

class TagManagerController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Admin');
    }

    public function index(Request $request)
    {
        $data = GoogleTagManager::orderBy('id', 'DESC')->get();
        return view('backEnd.tagmanager.index', compact('data'));
    }

    public function create()
    {
        return view('backEnd.tagmanager.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'code' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        $normalizedCode = preg_replace('/^GTM-/i', '', trim((string) $request->code));

        GoogleTagManager::create([
            'code' => $normalizedCode,
            'status' => $request->status ? 1 : 0,
        ]);
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data insert successfully', 'Success');
        return redirect()->route('tagmanagers.index');
    }

    public function edit($id)
    {
        $edit_data = GoogleTagManager::findOrFail($id);
        return view('backEnd.tagmanager.edit', compact('edit_data'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'code' => ['required', 'string', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        $normalizedCode = preg_replace('/^GTM-/i', '', trim((string) $request->code));

        $update_data = GoogleTagManager::findOrFail($request->id);
        $update_data->update([
            'code' => $normalizedCode,
            'status' => $request->status ? 1 : 0,
        ]);
        AppServiceProvider::clearSiteCache();

        Toastr::success('Data update successfully', 'Success');
        return redirect()->route('tagmanagers.index');
    }

    public function inactive(Request $request)
    {
        $inactive = GoogleTagManager::findOrFail($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data inactive successfully', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = GoogleTagManager::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data active successfully', 'Success');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        GoogleTagManager::findOrFail($request->hidden_id)->delete();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data delete successfully', 'Success');
        return redirect()->back();
    }
}
