<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Providers\AppServiceProvider;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Toastr;

class GeneralSettingController extends Controller
{
    use ImageUploadTrait;

    public function __construct()
    {
        $this->middleware('permission:setting-list|setting-create|setting-edit|setting-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:setting-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:setting-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:setting-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $show_data = GeneralSetting::orderBy('id', 'DESC')->get();
        return view('backEnd.settings.index', compact('show_data'));
    }

    public function create()
    {
        return view('backEnd.settings.create');
    }

    private function validatedThemeData(Request $request): array
    {
        $hexRule = ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        $request->validate([
            'name' => 'required|string|max:100',
            'copyright' => 'nullable|string|max:155',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string|max:500',
            'facebook_domain_verification' => 'nullable|string|max:255',
            'google_site_verification' => 'nullable|string|max:255',
            'custom_css' => 'nullable|string',
            'custom_head_html' => 'nullable|string',
            'custom_body_html' => 'nullable|string',
            'static_pages_meta' => 'nullable|array',
            'primary_color' => $hexRule,
            'secondary_color' => $hexRule,
            'header_color' => $hexRule,
            'header_text_color' => $hexRule,
            'button_color' => $hexRule,
            'button_text_color' => $hexRule,
            'footer_color' => $hexRule,
        ]);

        $staticMetaInput = [];
        foreach ((array) $request->input('static_pages_meta', []) as $pageKey => $metaFields) {
            if (!is_array($metaFields)) {
                continue;
            }
            $cleanKey = preg_replace('/[^a-z0-9_]/', '', strtolower((string) $pageKey));
            if ($cleanKey === '') {
                continue;
            }
            $staticMetaInput[$cleanKey] = [
                'meta_title' => trim((string) ($metaFields['meta_title'] ?? '')),
                'meta_description' => trim((string) ($metaFields['meta_description'] ?? '')),
                'meta_keywords' => trim((string) ($metaFields['meta_keywords'] ?? '')),
                'robots' => in_array(($metaFields['robots'] ?? ''), ['index, follow', 'noindex, follow', 'noindex, nofollow'], true)
                    ? $metaFields['robots']
                    : 'index, follow',
            ];
        }

        return [
            'name' => $request->name,
            'copyright' => $request->copyright,
            'description' => $request->description,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'static_pages_meta' => $staticMetaInput,
            'facebook_domain_verification' => $request->facebook_domain_verification,
            'google_site_verification' => $request->google_site_verification,
            'custom_css' => $request->custom_css,
            'custom_head_html' => $request->custom_head_html,
            'custom_body_html' => $request->custom_body_html,
            'show_language_switcher' => $request->boolean('show_language_switcher') ? 1 : 0,
            'show_currency_switcher' => $request->boolean('show_currency_switcher') ? 1 : 0,
            'show_announcement_bar' => $request->boolean('show_announcement_bar') ? 1 : 0,
            'show_top_utility_bar' => $request->boolean('show_top_utility_bar') ? 1 : 0,
            'primary_color' => $request->primary_color ?: '#fe5200',
            'secondary_color' => $request->secondary_color ?: '#0f172a',
            'header_color' => $request->header_color ?: '#ffffff',
            'header_text_color' => $request->header_text_color ?: '#0f172a',
            'button_color' => $request->button_color ?: '#fe5200',
            'button_text_color' => $request->button_text_color ?: '#ffffff',
            'footer_color' => $request->footer_color ?: '#0f172a',
            'status' => $request->status ? 1 : 0,
        ];
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'white_logo' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'dark_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'favicon' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:1024',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $input = $this->validatedThemeData($request);
        $input['white_logo'] = $this->imageUpload($request->file('white_logo'), 'settings', null, null);
        $input['dark_logo'] = $this->imageUpload($request->file('dark_logo'), 'settings', null, null) ?? $input['white_logo'];
        $input['favicon'] = $this->imageUpload($request->file('favicon'), 'settings', null, null);
        if ($request->hasFile('og_image')) {
            $input['og_image'] = $this->imageUpload($request->file('og_image'), 'settings', null, null);
        }

        GeneralSetting::create($input);
        GeneralSetting::syncAnnouncementVisibility((bool) $input['show_announcement_bar']);
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data insert successfully', 'Success');

        return redirect()->route('settings.index');
    }

    public function edit($id)
    {
        $edit_data = GeneralSetting::findOrFail($id);
        return view('backEnd.settings.edit', compact('edit_data'));
    }

    public function update(Request $request)
    {
        $this->validate($request, [
            'white_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'dark_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:1024',
            'og_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $update_data = GeneralSetting::findOrFail($request->id);
        $input = $this->validatedThemeData($request);

        if ($request->hasFile('white_logo')) {
            $this->imageDelete($update_data->white_logo);
            $input['white_logo'] = $this->imageUpload($request->file('white_logo'), 'settings', null, null);
        }

        if ($request->hasFile('dark_logo')) {
            $this->imageDelete($update_data->dark_logo);
            $input['dark_logo'] = $this->imageUpload($request->file('dark_logo'), 'settings', null, null);
        }

        if ($request->hasFile('favicon')) {
            $this->imageDelete($update_data->favicon);
            $input['favicon'] = $this->imageUpload($request->file('favicon'), 'settings', null, null);
        }

        if ($request->hasFile('og_image')) {
            $this->imageDelete($update_data->og_image);
            $input['og_image'] = $this->imageUpload($request->file('og_image'), 'settings', null, null);
        }

        $update_data->update($input);
        GeneralSetting::syncAnnouncementVisibility((bool) $input['show_announcement_bar']);
        AppServiceProvider::clearSiteCache();
        Toastr::success('Data update successfully', 'Success');

        return redirect()->route('settings.index');
    }

    public function inactive(Request $request)
    {
        $inactive = GeneralSetting::findOrFail($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        AppServiceProvider::clearSiteCache();

        Toastr::success('Data inactive successfully', 'Success');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = GeneralSetting::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();
        AppServiceProvider::clearSiteCache();

        Toastr::success('Data active successfully', 'Success');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $delete_data = GeneralSetting::findOrFail($request->hidden_id);
        $this->imageDelete($delete_data->white_logo);
        $this->imageDelete($delete_data->dark_logo);
        $this->imageDelete($delete_data->favicon);
        $delete_data->delete();
        AppServiceProvider::clearSiteCache();

        Toastr::success('Data delete successfully', 'Success');
        return redirect()->back();
    }
}
