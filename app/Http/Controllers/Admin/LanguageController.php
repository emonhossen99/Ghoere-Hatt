<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Toastr;

class LanguageController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Admin');
    }

    public function index()
    {
        $data = Language::orderByDesc('is_default')->orderBy('id')->get();
        return view('backEnd.languages.index', compact('data'));
    }

    public function create()
    {
        return view('backEnd.languages.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:80',
            'code' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z_-]+$/', 'unique:languages,code'],
            'flag' => 'nullable|string|max:20',
            'direction' => 'required|in:ltr,rtl',
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Language::query()->update(['is_default' => false]);
        }

        Language::create([
            'name' => trim($request->name),
            'code' => strtolower(trim($request->code)),
            'flag' => trim((string) $request->flag),
            'direction' => $request->direction,
            'is_default' => $isDefault,
            'status' => $isDefault ? true : $request->boolean('status', true),
        ]);

        AppServiceProvider::clearSiteCache();
        Toastr::success('Language created successfully', 'Success');
        return redirect()->route('languages.index');
    }

    public function edit($id)
    {
        $edit_data = Language::findOrFail($id);
        return view('backEnd.languages.edit', compact('edit_data'));
    }

    public function update(Request $request)
    {
        $lang = Language::findOrFail($request->id);
        $this->validate($request, [
            'name' => 'required|string|max:80',
            'code' => ['required', 'string', 'max:15', 'regex:/^[a-zA-Z_-]+$/', 'unique:languages,code,' . $lang->id],
            'flag' => 'nullable|string|max:20',
            'direction' => 'required|in:ltr,rtl',
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Language::where('id', '!=', $lang->id)->update(['is_default' => false]);
        }

        $lang->update([
            'name' => trim($request->name),
            'code' => strtolower(trim($request->code)),
            'flag' => trim((string) $request->flag),
            'direction' => $request->direction,
            'is_default' => $isDefault ?: $lang->is_default,
            'status' => ($isDefault || $lang->is_default) ? true : $request->boolean('status'),
        ]);

        AppServiceProvider::clearSiteCache();
        Toastr::success('Language updated successfully', 'Success');
        return redirect()->route('languages.index');
    }

    public function translations($id)
    {
        $language = Language::findOrFail($id);
        $enPath = lang_path('en.json');
        $langPath = lang_path($language->code . '.json');

        $baseKeys = File::exists($enPath) ? (json_decode(File::get($enPath), true) ?: []) : [];
        $fileStrings = File::exists($langPath) ? (json_decode(File::get($langPath), true) ?: []) : [];
        $dbStrings = is_array($language->translations) ? $language->translations : [];

        $merged = [];
        foreach (array_unique(array_merge(array_keys($baseKeys), array_keys($fileStrings), array_keys($dbStrings))) as $key) {
            $merged[$key] = $dbStrings[$key] ?? $fileStrings[$key] ?? $baseKeys[$key] ?? $key;
        }

        return view('backEnd.languages.translations', compact('language', 'merged', 'baseKeys'));
    }

    public function translationsUpdate(Request $request, $id)
    {
        $language = Language::findOrFail($id);
        $items = (array) $request->input('translations', []);
        $clean = [];
        foreach ($items as $key => $val) {
            $k = trim((string) $key);
            if ($k !== '' && $val !== null && trim((string) $val) !== '') {
                $clean[$k] = trim((string) $val);
            }
        }

        $newKey = trim((string) $request->input('new_key', ''));
        $newVal = trim((string) $request->input('new_value', ''));
        if ($newKey !== '' && $newVal !== '') {
            $clean[$newKey] = $newVal;
        }

        $language->translations = $clean;
        $language->save();

        AppServiceProvider::clearSiteCache();
        Toastr::success('Translations saved successfully', 'Success');
        return redirect()->route('languages.translations', $language->id);
    }

    public function setDefault($id)
    {
        $language = Language::findOrFail($id);
        Language::query()->update(['is_default' => false]);
        $language->is_default = true;
        $language->status = true;
        $language->save();

        Session::forget('locale');
        AppServiceProvider::clearSiteCache();
        Toastr::success($language->name . ' set as default language', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $lang = Language::findOrFail($request->hidden_id);
        $lang->status = true;
        $lang->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Language activated', 'Success');
        return redirect()->back();
    }

    public function inactive(Request $request)
    {
        $lang = Language::findOrFail($request->hidden_id);
        if ($lang->is_default) {
            Toastr::error('Cannot deactivate default language', 'Warning');
            return redirect()->back();
        }
        $lang->status = false;
        $lang->save();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Language deactivated', 'Success');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $lang = Language::findOrFail($request->hidden_id);
        if ($lang->is_default) {
            Toastr::error('Cannot delete default language', 'Warning');
            return redirect()->back();
        }
        $lang->delete();
        AppServiceProvider::clearSiteCache();
        Toastr::success('Language deleted successfully', 'Success');
        return redirect()->back();
    }
}
