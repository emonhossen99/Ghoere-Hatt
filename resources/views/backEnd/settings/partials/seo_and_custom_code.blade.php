@php
    $staticMeta = old('static_pages_meta', $model->static_pages_meta ?? []);
    if (!is_array($staticMeta)) {
        $staticMeta = [];
    }
    $staticPagesList = [
        'home' => 'Home Page',
        'hotdeals' => 'Hot Deals Page',
        'offers' => 'Special Offers Page',
        'contact' => 'Contact Us Page',
        'order_track' => 'Order Track Page',
        'search' => 'Search Page',
        'cart' => 'Shopping Cart Page',
        'checkout' => 'Checkout Page',
        'auth' => 'Login / Register / Account Pages',
    ];
@endphp

<div class="col-12 mt-3 mb-2">
    <h5 class="border-bottom pb-2">Default SEO, Verification &amp; OpenGraph Settings</h5>
</div>
<div class="col-sm-6 mb-3">
    <label for="meta_title" class="form-label">Default Site Meta Title</label>
    <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $model->meta_title ?? '') }}" placeholder="Default store title for search engines">
</div>
<div class="col-sm-6 mb-3">
    <label for="og_image" class="form-label">Default OG Share Image (Optional)</label>
    <input type="file" name="og_image" id="og_image" class="form-control" accept="image/*">
    @if(!empty($model?->og_image))
    <img src="{{ asset($model->og_image) }}" class="edit-image mt-2" alt="Default OG Image">
    @endif
</div>
<div class="col-sm-6 mb-3">
    <label for="meta_description" class="form-label">Default Meta Description</label>
    <textarea name="meta_description" id="meta_description" rows="2" class="form-control" placeholder="Enter default SEO meta description">{{ old('meta_description', $model->meta_description ?? '') }}</textarea>
</div>
<div class="col-sm-6 mb-3">
    <label for="meta_keywords" class="form-label">Default Meta Keywords</label>
    <textarea name="meta_keywords" id="meta_keywords" rows="2" class="form-control" placeholder="keyword1, keyword2, keyword3">{{ old('meta_keywords', $model->meta_keywords ?? '') }}</textarea>
</div>
<div class="col-sm-6 mb-3">
    <label for="facebook_domain_verification" class="form-label">Facebook Domain Verification Code</label>
    <input type="text" name="facebook_domain_verification" id="facebook_domain_verification" class="form-control" value="{{ old('facebook_domain_verification', $model->facebook_domain_verification ?? '') }}" placeholder="e.g. 38f1w8335btoklo88dyfl63ba3st2e">
</div>
<div class="col-sm-6 mb-3">
    <label for="google_site_verification" class="form-label">Google Site Verification Code</label>
    <input type="text" name="google_site_verification" id="google_site_verification" class="form-control" value="{{ old('google_site_verification', $model->google_site_verification ?? '') }}" placeholder="Google Search Console verification token">
</div>

<div class="col-12 mt-3 mb-2">
    <h5 class="border-bottom pb-2">Static Pages Meta Settings</h5>
    <p class="text-muted small mb-2">Configure individual SEO titles, descriptions, keywords, and robots directives for every built-in storefront page.</p>
    <div class="accordion mb-3" id="staticPagesMetaAccordion">
        @foreach($staticPagesList as $pKey => $pLabel)
        @php $row = $staticMeta[$pKey] ?? []; @endphp
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading_{{ $pKey }}">
                <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }} py-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{ $pKey }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                    <strong>{{ $pLabel }}</strong>
                    @if(!empty($row['meta_title']))
                        <span class="badge bg-soft-success text-success ms-2">Configured</span>
                    @endif
                </button>
            </h2>
            <div id="collapse_{{ $pKey }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#staticPagesMetaAccordion">
                <div class="accordion-body">
                    <div class="row">
                        <div class="col-sm-6 mb-2">
                            <label class="form-label">Meta Title</label>
                            <input type="text" class="form-control" name="static_pages_meta[{{ $pKey }}][meta_title]" value="{{ $row['meta_title'] ?? '' }}" placeholder="{{ $pLabel }} SEO Title">
                        </div>
                        <div class="col-sm-6 mb-2">
                            <label class="form-label">Robots Directive</label>
                            <select class="form-control form-select" name="static_pages_meta[{{ $pKey }}][robots]">
                                @php $rVal = $row['robots'] ?? 'index, follow'; @endphp
                                <option value="index, follow" @selected($rVal === 'index, follow')>index, follow</option>
                                <option value="noindex, follow" @selected($rVal === 'noindex, follow')>noindex, follow</option>
                                <option value="noindex, nofollow" @selected($rVal === 'noindex, nofollow')>noindex, nofollow</option>
                            </select>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <label class="form-label">Meta Description</label>
                            <textarea rows="2" class="form-control" name="static_pages_meta[{{ $pKey }}][meta_description]" placeholder="Meta description for {{ $pLabel }}">{{ $row['meta_description'] ?? '' }}</textarea>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <label class="form-label">Meta Keywords</label>
                            <textarea rows="2" class="form-control" name="static_pages_meta[{{ $pKey }}][meta_keywords]" placeholder="keyword1, keyword2, keyword3">{{ $row['meta_keywords'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="col-12 mt-3 mb-2">
    <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-2 gap-2">
        <h5 class="mb-0">Custom CSS, HTML &amp; Tracking Scripts</h5>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('pixels.index') }}" target="_blank" class="btn btn-sm btn-outline-primary">Manage Social Pixels (FB, TikTok, GA4...)</a>
            <a href="{{ route('tagmanagers.index') }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fe-list me-1"></i> Manage GTM Containers</a>
            <a href="{{ route('contact.index') }}" target="_blank" class="btn btn-sm btn-outline-success">Floating Chat &amp; Contact Buttons</a>
            <a href="{{ route('languages.index') }}" target="_blank" class="btn btn-sm btn-outline-info">Languages &amp; Translations</a>
            <a href="{{ route('currencies.index') }}" target="_blank" class="btn btn-sm btn-outline-warning">Currencies &amp; Rates</a>
        </div>
    </div>
</div>
<div class="col-sm-6 mb-3">
    <div class="p-3 border rounded bg-light d-flex align-items-center justify-content-between">
        <div>
            <strong>Show Top Announcement Bar</strong>
            <div class="text-muted small">Display the top promotional announcement bar above the header</div>
        </div>
        <label class="switch mb-0">
            <input type="checkbox" value="1" name="show_announcement_bar" @if(old('show_announcement_bar', $model->show_announcement_bar ?? 1)) checked @endif>
            <span class="slider round"></span>
        </label>
    </div>
</div>
<div class="col-sm-6 mb-3">
    <div class="p-3 border rounded bg-light d-flex align-items-center justify-content-between">
        <div>
            <strong>Show Top Utility Bar</strong>
            <div class="text-muted small">Display contact phone/email and switcher bar above the header</div>
        </div>
        <label class="switch mb-0">
            <input type="checkbox" value="1" name="show_top_utility_bar" @if(old('show_top_utility_bar', $model->show_top_utility_bar ?? 1)) checked @endif>
            <span class="slider round"></span>
        </label>
    </div>
</div>
<div class="col-sm-6 mb-3">
    <div class="p-3 border rounded bg-light d-flex align-items-center justify-content-between">
        <div>
            <strong>Show Storefront Language Switcher</strong>
            <div class="text-muted small">Allow visitors to switch between active languages in the header</div>
        </div>
        <label class="switch mb-0">
            <input type="checkbox" value="1" name="show_language_switcher" @if(old('show_language_switcher', $model->show_language_switcher ?? 1)) checked @endif>
            <span class="slider round"></span>
        </label>
    </div>
</div>
<div class="col-sm-6 mb-3">
    <div class="p-3 border rounded bg-light d-flex align-items-center justify-content-between">
        <div>
            <strong>Show Storefront Currency Switcher</strong>
            <div class="text-muted small">Allow visitors to switch between active currencies in the header</div>
        </div>
        <label class="switch mb-0">
            <input type="checkbox" value="1" name="show_currency_switcher" @if(old('show_currency_switcher', $model->show_currency_switcher ?? 1)) checked @endif>
            <span class="slider round"></span>
        </label>
    </div>
</div>
<div class="col-12 mb-3">
    <label for="custom_css" class="form-label">Custom CSS (injected in &lt;head&gt; &lt;style&gt;)</label>
    <textarea name="custom_css" id="custom_css" rows="4" class="form-control font-monospace" placeholder="/* Custom CSS overrides */">{{ old('custom_css', $model->custom_css ?? '') }}</textarea>
</div>
<div class="col-sm-6 mb-3">
    <label for="custom_head_html" class="form-label">Custom Head HTML / Scripts (before &lt;/head&gt;)</label>
    <textarea name="custom_head_html" id="custom_head_html" rows="5" class="form-control font-monospace" placeholder="<!-- Custom meta tags, fonts, or verification/pixel scripts -->">{{ old('custom_head_html', $model->custom_head_html ?? '') }}</textarea>
</div>
<div class="col-sm-6 mb-3">
    <label for="custom_body_html" class="form-label">Custom Body HTML / Scripts (before &lt;/body&gt;)</label>
    <textarea name="custom_body_html" id="custom_body_html" rows="5" class="form-control font-monospace" placeholder="<!-- Custom widgets, chat scripts, or footer HTML -->">{{ old('custom_body_html', $model->custom_body_html ?? '') }}</textarea>
</div>
