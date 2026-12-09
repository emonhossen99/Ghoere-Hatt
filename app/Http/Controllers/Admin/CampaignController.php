<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignReview;
use App\Models\Product;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Toastr;

class CampaignController extends Controller
{
    use ImageUploadTrait;

    private const SINGLE_IMAGE_FIELDS = [
        'banner',
        'image_one',
        'image_two',
        'image_three',
        'why_choose_image',
    ];

    public function __construct()
    {
        $this->middleware('permission:product-list|product-create|product-edit|product-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:product-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product-edit', ['only' => ['edit', 'update', 'active', 'inactive']]);
        $this->middleware('permission:product-delete', ['only' => ['destroy', 'imgdestroy']]);
    }

    public function index(Request $request)
    {
        $show_data = Campaign::with('product')->orderBy('id', 'DESC')->get();
        return view('backEnd.campaign.index', compact('show_data'));
    }

    public function create()
    {
        $products = Product::where('status', 1)
            ->with('image')
            ->select('id', 'name', 'new_price', 'old_price', 'status')
            ->orderBy('id', 'DESC')
            ->get();

        return view('backEnd.campaign.create', compact('products'));
    }

    private function validateCampaign(Request $request): void
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'product_id' => 'required|integer|exists:products,id',
            'banner_title' => 'nullable|string|max:255',
            'video' => 'nullable|string|max:255',
            'short_description_title' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'description_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'why_choose_title' => 'nullable|string|max:255',
            'why_choose_points' => 'nullable|string',
            'review' => 'nullable|string|max:1000',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'image_one' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'image_two' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'image_three' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'why_choose_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);
    }

    private function sanitizeRichText(?string $html): ?string
    {
        return Campaign::hasRichContent($html) ? trim((string) $html) : null;
    }

    private function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = strtolower(Str::slug($name));
        if ($base === '') {
            $base = 'campaign-' . time();
        }

        $slug = $base;
        $i = 1;
        while (
            Campaign::where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private function buildCampaignAttributes(Request $request, ?Campaign $existing = null): array
    {
        $data = [
            'name' => trim((string) $request->name),
            'slug' => $this->makeUniqueSlug((string) $request->name, $existing?->id),
            'product_id' => (int) $request->product_id,
            'banner_title' => filled($request->banner_title) ? trim((string) $request->banner_title) : null,
            'video' => filled($request->video) ? trim((string) $request->video) : null,
            'short_description_title' => filled($request->short_description_title) ? trim((string) $request->short_description_title) : null,
            'short_description' => $this->sanitizeRichText($request->short_description),
            'description_title' => filled($request->description_title) ? trim((string) $request->description_title) : null,
            'description' => $this->sanitizeRichText($request->description),
            'why_choose_title' => filled($request->why_choose_title) ? trim((string) $request->why_choose_title) : null,
            'why_choose_points' => filled($request->why_choose_points) ? trim((string) $request->why_choose_points) : null,
            'review' => filled($request->review) ? trim((string) $request->review) : null,
            'status' => $request->boolean('status') ? 1 : 0,
        ];

        foreach (self::SINGLE_IMAGE_FIELDS as $field) {
            $removeRequested = $request->boolean('remove_' . $field);
            if ($request->hasFile($field)) {
                if ($existing && $existing->$field) {
                    $this->imageDelete($existing->$field);
                }
                $data[$field] = $this->imageUpload($request->file($field), 'campaign', null, null);
            } elseif ($removeRequested && $existing) {
                if ($existing->$field) {
                    $this->imageDelete($existing->$field);
                }
                $data[$field] = null;
            } elseif ($existing) {
                $data[$field] = $existing->$field;
            }
        }

        return $data;
    }

    public function store(Request $request)
    {
        $this->validateCampaign($request);

        $input = $this->buildCampaignAttributes($request);
        $campaign = Campaign::create($input);

        $this->saveCampaignReviewImages($request->file('image'), $campaign->id);

        Toastr::success('Success', 'Landing page created successfully');
        return redirect()->route('campaign.index');
    }

    public function edit($id)
    {
        $edit_data = Campaign::with('images')->findOrFail($id);
        $products = Product::where(function ($q) use ($edit_data) {
                $q->where('status', 1)->orWhere('id', $edit_data->product_id);
            })
            ->with('image')
            ->select('id', 'name', 'new_price', 'old_price', 'status')
            ->orderBy('id', 'DESC')
            ->get();

        return view('backEnd.campaign.edit', compact('edit_data', 'products'));
    }

    public function update(Request $request)
    {
        $this->validateCampaign($request);

        $update_data = Campaign::findOrFail($request->hidden_id);
        $input = $this->buildCampaignAttributes($request, $update_data);
        $update_data->update($input);

        $this->saveCampaignReviewImages($request->file('image'), $update_data->id);

        Toastr::success('Success', 'Landing page updated successfully');
        return redirect()->route('campaign.index');
    }

    /**
     * Store campaign review images using ImageUploadTrait.
     */
    private function saveCampaignReviewImages($images, $campaignId)
    {
        if (!$images) {
            return;
        }

        foreach ($images as $image) {
            if (!$image) {
                continue;
            }
            $imageUrl = $this->imageUpload($image, 'campaign', null, null);
            if ($imageUrl) {
                $pimage = new CampaignReview();
                $pimage->campaign_id = $campaignId;
                $pimage->image = $imageUrl;
                $pimage->save();
            }
        }
    }

    public function inactive(Request $request)
    {
        $inactive = Campaign::findOrFail($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success', 'Data inactive successfully');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = Campaign::findOrFail($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success', 'Data active successfully');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $delete_data = Campaign::with('images')->findOrFail($request->hidden_id);
        foreach (self::SINGLE_IMAGE_FIELDS as $field) {
            $this->imageDelete($delete_data->$field);
        }
        foreach ($delete_data->images as $reviewImage) {
            $this->imageDelete($reviewImage->image);
            $reviewImage->delete();
        }
        $delete_data->delete();

        Product::where('campaign_id', $request->hidden_id)->update(['campaign_id' => null]);

        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }

    public function imgdestroy(Request $request)
    {
        $delete_data = CampaignReview::findOrFail($request->id);
        $this->imageDelete($delete_data->image);
        $delete_data->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => 'Review image removed']);
        }

        Toastr::success('Success', 'Data delete successfully');
        return redirect()->back();
    }
}
