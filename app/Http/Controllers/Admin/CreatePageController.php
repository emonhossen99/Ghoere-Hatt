<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreatePage;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Str;
use Toastr;

class CreatePageController extends Controller
{
    use ImageUploadTrait;

    function __construct()
    {
         $this->middleware('permission:page-list|page-create|page-edit|page-delete', ['only' => ['index','store']]);
         $this->middleware('permission:page-create', ['only' => ['create','store']]);
         $this->middleware('permission:page-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:page-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $show_data = CreatePage::orderBy('id','DESC')->get();
        return view('backEnd.createpage.index',compact('show_data'));
    }
    public function create()
    {
        return view('backEnd.createpage.create');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:150',
            'title' => 'required|string|max:255',
            'description' => 'required',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:1000',
            'meta_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $input = $request->except(['meta_image']);
        $input['slug'] = strtolower(preg_replace('/\s+/', '-', $request->name));
        $input['status'] = $request->status ? 1 : 0;
        if ($request->hasFile('meta_image')) {
            $input['meta_image'] = $this->imageUpload($request->file('meta_image'), 'page', null, null);
        }
        CreatePage::create($input);
        Toastr::success('Success','Data insert successfully');
        return redirect()->route('pages.index');
    }
    
    public function edit($id)
    {
        $edit_data = CreatePage::find($id);
        return view('backEnd.createpage.edit',compact('edit_data'));
    }
    
    public function update(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:150',
            'title' => 'required|string|max:255',
            'description' => 'required',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:1000',
            'meta_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        $update_data = CreatePage::findOrFail($request->hidden_id);
        $input = $request->except(['hidden_id', 'meta_image']);
        $input['slug'] = strtolower(preg_replace('/\s+/', '-', $request->name));
        $input['status'] = $request->status ? 1 : 0;
        if ($request->hasFile('meta_image')) {
            $this->imageDelete($update_data->meta_image);
            $input['meta_image'] = $this->imageUpload($request->file('meta_image'), 'page', null, null);
        }
        $update_data->update($input);

        Toastr::success('Success','Data update successfully');
        return redirect()->route('pages.index');
    }
 
    public function inactive(Request $request)
    {
        $inactive = CreatePage::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = CreatePage::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = CreatePage::find($request->hidden_id);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    }
}
