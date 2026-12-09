@php
    $campaign = $edit_data ?? null;
    $selectedProductId = old('product_id', $campaign->product_id ?? '');
@endphp

<style>
    .lp-section-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        margin-bottom: 18px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .lp-section-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 12px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .lp-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }
    .lp-step-num {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .lp-section-body {
        padding: 18px;
    }
    .lp-hint {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
        display: block;
    }
    .lp-prod-preview {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f8fafc;
        margin-top: 10px;
    }
    .lp-prod-preview img {
        width: 52px;
        height: 52px;
        border-radius: 6px;
        object-fit: cover;
        border: 1px solid #cbd5e1;
        flex-shrink: 0;
        background: #fff;
    }
    .lp-img-preview-box {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .lp-img-preview-box img {
        max-height: 82px;
        max-width: 140px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        object-fit: cover;
        background: #f8fafc;
        padding: 2px;
    }
    .lp-review-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
    }
    .lp-review-thumb {
        position: relative;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 4px;
        background: #f8fafc;
    }
    .lp-review-thumb img {
        width: 74px;
        height: 74px;
        object-fit: cover;
        border-radius: 4px;
        display: block;
    }
    .lp-review-thumb .lp-del-review {
        position: absolute;
        top: -7px;
        right: -7px;
        width: 22px;
        height: 22px;
        padding: 0;
        border-radius: 50% !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .select2-container--default .select2-results__option .lp-s2-item,
    .select2-container--default .select2-selection__rendered .lp-s2-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .lp-s2-item img {
        width: 26px;
        height: 26px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
</style>

<div class="alert alert-info border-0 d-flex align-items-center gap-2 mb-3" style="background:#eef2ff;color:#312e81;">
    <i class="fe-info fs-5 flex-shrink-0"></i>
    <div class="small">
        <strong>Landing Page Section Guide:</strong> Only <strong>Landing Page Title</strong> and <strong>Select Product</strong> are required. All other sections below are optional &mdash; each card shows exactly where its text or image appears on the landing page, and empty sections stay hidden.
    </div>
</div>

<!-- Section 1: Basic Info & Linked Product -->
<div class="lp-section-card">
    <div class="lp-section-head">
        <h5 class="lp-section-title">
            <span class="lp-step-num">1</span>
            <span>Core Info &amp; Product Selection</span>
        </h5>
        <span class="badge bg-soft-danger text-danger">Required &bull; Offer Header &amp; Checkout</span>
    </div>
    <div class="lp-section-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label fw-semibold">Landing Page Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name"
                       value="{{ old('name', $campaign->name ?? '') }}" required
                       placeholder="e.g., Pure Sundarban Honey Special Offer">
                <small class="lp-hint">Used for the page title, URL slug, and product offer bar.</small>
                @error('name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="product_id" class="form-label fw-semibold">Select Product <span class="text-danger">*</span></label>
                <select id="product_id" class="form-control lp-product-select @error('product_id') is-invalid @enderror" name="product_id" required>
                    <option value="">Choose a product...</option>
                    @foreach($products as $value)
                        @php
                            $pImg = \App\Helpers\MediaHelper::url($value->image?->image);
                            $pPrice = gh_price($value->new_price, false);
                            $pOld = $value->old_price ? gh_price($value->old_price, false) : '';
                        @endphp
                        <option value="{{ $value->id }}"
                                data-image="{{ $pImg }}"
                                data-price="{{ $pPrice }}"
                                data-oldprice="{{ $pOld }}"
                                {{ (string) $selectedProductId === (string) $value->id ? 'selected' : '' }}>
                            {{ $value->name }} ({{ $pPrice }})
                        </option>
                    @endforeach
                </select>
                <small class="lp-hint">This product (with its photo &amp; price) is automatically loaded into the landing page checkout.</small>
                @error('product_id')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror

                <div id="lpSelectedProductPreview" class="lp-prod-preview d-none">
                    <img id="lpPreviewImg" src="" alt="Product">
                    <div class="overflow-hidden">
                        <div id="lpPreviewName" class="fw-bold text-dark text-truncate" style="font-size:13.5px;"></div>
                        <div class="small">
                            <span id="lpPreviewPrice" class="text-success fw-bold"></span>
                            <del id="lpPreviewOldPrice" class="text-muted ms-2"></del>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label for="status" class="form-label fw-semibold d-block mb-1">Visibility Status</label>
                <div class="d-flex align-items-center gap-2">
                    <label class="switch mb-0">
                        <input type="checkbox" id="status" value="1" name="status" {{ old('status', $campaign ? $campaign->status : 1) ? 'checked' : '' }}>
                        <span class="slider round"></span>
                    </label>
                    <span class="small text-muted">Active landing pages can be visited publicly.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 2: Top Hero Banner -->
<div class="lp-section-card">
    <div class="lp-section-head">
        <h5 class="lp-section-title">
            <span class="lp-step-num">2</span>
            <span>Top Hero Banner Section</span>
        </h5>
        <span class="badge bg-soft-primary text-primary">Optional &bull; Top of Landing Page</span>
    </div>
    <div class="lp-section-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="banner_title" class="form-label fw-semibold">Hero Banner Headline</label>
                <input type="text" class="form-control @error('banner_title') is-invalid @enderror" name="banner_title" id="banner_title"
                       value="{{ old('banner_title', $campaign->banner_title ?? '') }}"
                       placeholder="e.g., 100% Organic & Authentic Quality">
                <small class="lp-hint">Large headline shown inside the top hero section.</small>
                @error('banner_title')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="banner" class="form-label fw-semibold">Hero Banner Background Image</label>
                <input type="file" class="form-control js-img-preview @error('banner') is-invalid @enderror"
                       name="banner" id="banner" accept="image/*" data-preview="#prev_banner">
                <small class="lp-hint">Recommended wide banner image (e.g. 1400&times;530). Leave empty if you don't want a hero banner.</small>
                @error('banner')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
                <div class="lp-img-preview-box">
                    <img id="prev_banner"
                         src="{{ !empty($campaign?->banner) ? asset($campaign->banner) : '' }}"
                         class="{{ !empty($campaign?->banner) ? '' : 'd-none' }}"
                         alt="Banner Preview">
                    @if(!empty($campaign?->banner))
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_banner" value="1" id="remove_banner">
                        <label class="form-check-label text-danger small" for="remove_banner">Remove current banner</label>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 3: YouTube Video -->
<div class="lp-section-card">
    <div class="lp-section-head">
        <h5 class="lp-section-title">
            <span class="lp-step-num">3</span>
            <span>Product Video Section</span>
        </h5>
        <span class="badge bg-soft-primary text-primary">Optional &bull; Video Player Block</span>
    </div>
    <div class="lp-section-body">
        <label for="video" class="form-label fw-semibold">YouTube Video Link or Video ID</label>
        <input type="text" class="form-control @error('video') is-invalid @enderror" name="video" id="video"
               value="{{ old('video', $campaign->video ?? '') }}"
               placeholder="e.g., https://www.youtube.com/watch?v=dQw4w9WgXcQ or dQw4w9WgXcQ">
        <small class="lp-hint">If left empty, no video section will be displayed on the landing page.</small>
        @error('video')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
    </div>
</div>

<!-- Section 4: Product Showcase Gallery -->
<div class="lp-section-card">
    <div class="lp-section-head">
        <h5 class="lp-section-title">
            <span class="lp-step-num">4</span>
            <span>Product Showcase Gallery Slider</span>
        </h5>
        <span class="badge bg-soft-primary text-primary">Optional &bull; Image Carousel Section</span>
    </div>
    <div class="lp-section-body">
        <div class="row g-3">
            @foreach([
                'image_one' => 'Gallery Image 1',
                'image_two' => 'Gallery Image 2',
                'image_three' => 'Gallery Image 3',
            ] as $imgField => $imgLabel)
            <div class="col-md-4">
                <label for="{{ $imgField }}" class="form-label fw-semibold">{{ $imgLabel }}</label>
                <input type="file" class="form-control js-img-preview @error($imgField) is-invalid @enderror"
                       name="{{ $imgField }}" id="{{ $imgField }}" accept="image/*" data-preview="#prev_{{ $imgField }}">
                @error($imgField)
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
                <div class="lp-img-preview-box">
                    <img id="prev_{{ $imgField }}"
                         src="{{ !empty($campaign?->$imgField) ? asset($campaign->$imgField) : '' }}"
                         class="{{ !empty($campaign?->$imgField) ? '' : 'd-none' }}"
                         alt="{{ $imgLabel }}">
                    @if(!empty($campaign?->$imgField))
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_{{ $imgField }}" value="1" id="remove_{{ $imgField }}">
                        <label class="form-check-label text-danger small" for="remove_{{ $imgField }}">Remove</label>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <small class="lp-hint mt-2">Only the images you upload here will appear in the gallery slider. Leave all three empty to hide the gallery slider.</small>
    </div>
</div>

<!-- Section 5: Highlights & Full Description -->
<div class="lp-section-card">
    <div class="lp-section-head">
        <h5 class="lp-section-title">
            <span class="lp-step-num">5</span>
            <span>Highlights &amp; Product Details Boxes</span>
        </h5>
        <span class="badge bg-soft-primary text-primary">Optional &bull; Two-Column Info Cards</span>
    </div>
    <div class="lp-section-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="mb-2">
                    <label for="short_description_title" class="form-label fw-semibold">Left Box Heading (Highlights)</label>
                    <input type="text" class="form-control @error('short_description_title') is-invalid @enderror"
                           name="short_description_title" id="short_description_title"
                           value="{{ old('short_description_title', $campaign->short_description_title ?? '') }}"
                           placeholder="Default: Key Highlights">
                </div>
                <label for="short_description" class="form-label fw-semibold">Highlights / Short Description</label>
                <textarea name="short_description" id="short_description" rows="5"
                          class="summernote form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $campaign->short_description ?? '') }}</textarea>
                <small class="lp-hint">Shown in the left green-bordered card. Leave blank to hide.</small>
                @error('short_description')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="col-md-6">
                <div class="mb-2">
                    <label for="description_title" class="form-label fw-semibold">Right Box Heading (Details)</label>
                    <input type="text" class="form-control @error('description_title') is-invalid @enderror"
                           name="description_title" id="description_title"
                           value="{{ old('description_title', $campaign->description_title ?? '') }}"
                           placeholder="Default: Product Details">
                </div>
                <label for="description" class="form-label fw-semibold">Full Description / How to Order</label>
                <textarea name="description" id="description" rows="5"
                          class="summernote form-control @error('description') is-invalid @enderror">{{ old('description', $campaign->description ?? '') }}</textarea>
                <small class="lp-hint">Shown in the right green-bordered card. Leave blank to hide.</small>
                @error('description')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
        </div>
    </div>
</div>

<!-- Section 6: Why Choose Us -->
<div class="lp-section-card">
    <div class="lp-section-head">
        <h5 class="lp-section-title">
            <span class="lp-step-num">6</span>
            <span>Why Choose Us Section</span>
        </h5>
        <span class="badge bg-soft-primary text-primary">Optional &bull; Feature List + Side Photo</span>
    </div>
    <div class="lp-section-body">
        <div class="row g-3">
            <div class="col-md-7">
                <div class="mb-3">
                    <label for="why_choose_title" class="form-label fw-semibold">Section Heading</label>
                    <input type="text" class="form-control @error('why_choose_title') is-invalid @enderror"
                           name="why_choose_title" id="why_choose_title"
                           value="{{ old('why_choose_title', $campaign->why_choose_title ?? '') }}"
                           placeholder="e.g., Why Choose Our Product?">
                </div>
                <div>
                    <label for="why_choose_points" class="form-label fw-semibold">Bullet Points (One per line)</label>
                    <textarea name="why_choose_points" id="why_choose_points" rows="5"
                              class="form-control @error('why_choose_points') is-invalid @enderror"
                              placeholder="100% Authentic & Quality Checked&#10;Cash on Delivery Across Bangladesh&#10;Fast Home Delivery in 24-72 Hours">{{ old('why_choose_points', $campaign->why_choose_points ?? '') }}</textarea>
                    <small class="lp-hint">Write each feature point on a new line. Leave empty to hide this section.</small>
                </div>
            </div>
            <div class="col-md-5">
                <label for="why_choose_image" class="form-label fw-semibold">Side Feature Image</label>
                <input type="file" class="form-control js-img-preview @error('why_choose_image') is-invalid @enderror"
                       name="why_choose_image" id="why_choose_image" accept="image/*" data-preview="#prev_why_choose_image">
                <small class="lp-hint">Displayed beside the bullet points.</small>
                @error('why_choose_image')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
                <div class="lp-img-preview-box">
                    <img id="prev_why_choose_image"
                         src="{{ !empty($campaign?->why_choose_image) ? asset($campaign->why_choose_image) : '' }}"
                         class="{{ !empty($campaign?->why_choose_image) ? '' : 'd-none' }}"
                         alt="Why Choose Preview">
                    @if(!empty($campaign?->why_choose_image))
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remove_why_choose_image" value="1" id="remove_why_choose_image">
                        <label class="form-check-label text-danger small" for="remove_why_choose_image">Remove image</label>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section 7: Customer Reviews -->
<div class="lp-section-card">
    <div class="lp-section-head">
        <h5 class="lp-section-title">
            <span class="lp-step-num">7</span>
            <span>Customer Reviews &amp; Screenshots</span>
        </h5>
        <span class="badge bg-soft-primary text-primary">Optional &bull; Review Slider Section</span>
    </div>
    <div class="lp-section-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="review" class="form-label fw-semibold">Review Section Heading / Customer Feedback</label>
                <input type="text" class="form-control @error('review') is-invalid @enderror" name="review" id="review"
                       value="{{ old('review', $campaign->review ?? '') }}"
                       placeholder="e.g., What Our Happy Customers Say">
                <small class="lp-hint">Shown above the customer review slider. Leave empty if not needed.</small>
                @error('review')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Review Images / Screenshots (Multiple)</label>
                <div class="clone hide" style="display: none;">
                    <div class="control-group input-group mt-2">
                        <input type="file" name="image[]" class="form-control" accept="image/*" />
                        <button class="btn btn-danger js-remove-review-row" type="button"><i class="fa fa-trash"></i></button>
                    </div>
                </div>
                <div class="input-group control-group increment">
                    <input type="file" name="image[]" class="form-control @error('image') is-invalid @enderror" accept="image/*" />
                    <button class="btn btn-success btn-increment" type="button" title="Add another review image"><i class="fa fa-plus"></i></button>
                </div>
                @error('image')
                    <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                @enderror

                @if($campaign && $campaign->images && $campaign->images->count() > 0)
                <div class="lp-review-grid">
                    @foreach($campaign->images as $rImage)
                    <div class="lp-review-thumb" id="review_thumb_{{ $rImage->id }}">
                        <img src="{{ asset($rImage->image) }}" alt="Review">
                        <button type="button" class="btn btn-xs btn-danger lp-del-review js-delete-review-img"
                                data-id="{{ $rImage->id }}" title="Delete image">
                            <i class="mdi mdi-close"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
    <a href="{{ route('campaign.index') }}" class="btn btn-light border"><i class="fe-arrow-left me-1"></i> Back to List</a>
    <button type="submit" class="btn btn-success px-4 fw-semibold">
        <i class="fe-check-circle me-1"></i> {{ $campaign ? 'Update Landing Page' : 'Create Landing Page' }}
    </button>
</div>
