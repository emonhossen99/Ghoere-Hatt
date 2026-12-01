<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Toastr;

class CurrencyController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Admin');
    }

    public function index()
    {
        $data = Currency::orderByDesc('is_default')->orderBy('id')->get();
        return view('backEnd.currencies.index', compact('data'));
    }

    public function create()
    {
        return view('backEnd.currencies.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:80',
            'code' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z]+$/', 'unique:currencies,code'],
            'symbol' => 'required|string|max:15',
            'exchange_rate' => 'required|numeric|gt:0',
            'position' => 'required|in:left,right',
            'decimals' => 'required|integer|min:0|max:4',
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Currency::query()->update(['is_default' => false]);
        }

        Currency::create([
            'name' => trim($request->name),
            'code' => strtoupper(trim($request->code)),
            'symbol' => $request->symbol,
            'exchange_rate' => (float) $request->exchange_rate,
            'position' => $request->position,
            'decimals' => (int) $request->decimals,
            'is_default' => $isDefault,
            'status' => $isDefault ? true : $request->boolean('status', true),
        ]);

        AppServiceProvider::clearSiteCache();
        Toastr::success('Currency created successfully', 'Success');
        return redirect()->route('currencies.index');
    }

    public function edit($id)
    {
        $edit_data = Currency::findOrFail($id);
        return view('backEnd.currencies.edit', compact('edit_data'));
    }

    public function update(Request $request)
    {
        $currency = Currency::findOrFail($request->id);
        $this->validate($request, [
            'name' => 'required|string|max:80',
            'code' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z]+$/', 'unique:currencies,code,' . $currency->id],
            'symbol' => 'required|string|max:15',
            'exchange_rate' => 'required|numeric|gt:0',
            'position' => 'required|in:left,right',
            'decimals' => 'required|integer|min:0|max:4',
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Currency::where('id', '!=', $currency->id)->update(['is_default' => false]);
        }

        $currency->update([
            'name' => trim($request->name),
            'code' => strtoupper(trim($request->code)),
            'symbol' => $request->symbol,
            'exchange_rate' => (float) $request->exchange_rate,
            'position' => $request->position,
            'decimals' => (int) $request->decimals,
            'is_default' => $isDefault ?: $currency->is_default,
            'status' => ($isDefault || $currency->is_default) ? true : $request->boolean('status'),
        ]);

        AppServiceProvider::clearSiteCache();
        Toastr::success('Currency updated successfully', 'Success');
        return redirect()->route('currencies.index');
    }

    public function setDefault($id)
    {
        $currency = Currency::findOrFail($id);
        Currency::query()->update(['is_default' => false]);
        $currency->is_default = true;
        $currency->status = true;
        $currency->save();

        Session::forget('currency');
        AppServiceProvider::clearSiteCache();
        Toastr::success($currency->code . ' set as default currency', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $currency = Currency::findOrFail($request->hidden_id);
        $currency->status = true;
        $currency->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Currency activated', 'Success');
        return redirect()->back();
    }

    public function inactive(Request $request)
    {
        $currency = Currency::findOrFail($request->hidden_id);
        if ($currency->is_default) {
            Toastr::error('Cannot deactivate default currency', 'Warning');
            return redirect()->back();
        }
        $currency->status = false;
        $currency->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Currency deactivated', 'Success');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $currency = Currency::findOrFail($request->hidden_id);
        if ($currency->is_default) {
            Toastr::error('Cannot delete default currency', 'Warning');
            return redirect()->back();
        }
        $currency->delete();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Currency deleted successfully', 'Success');
        return redirect()->back();
    }
}
