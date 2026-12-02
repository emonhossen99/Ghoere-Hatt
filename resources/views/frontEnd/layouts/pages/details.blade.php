@extends('frontEnd.layouts.master')
@php
    $pTitle = $details->meta_title ?: $details->name;
    $pDesc = $details->meta_description ?: Str::limit(strip_tags((string) $details->description), 160);
    $pKeywords = $details->meta_keywords ?: $details->slug;
    $pImagePath = $details->meta_image ?: ($details->image ? $details->image->image : ($generalsetting->white_logo ?? ''));
    $pImage = asset($pImagePath);
@endphp
@section('title', $pTitle)
@push('seo')
<meta name="app-url" content="{{ route('product', $details->slug) }}" />
<meta name="robots" content="index, follow" />
<meta name="description" content="{{ $pDesc }}" />
<meta name="keywords" content="{{ $pKeywords }}" />

<!-- Twitter Card data -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="{{ $generalsetting->name ?? config('app.name') }}" />
<meta name="twitter:title" content="{{ $pTitle }}" />
<meta name="twitter:description" content="{{ $pDesc }}" />
<meta name="twitter:creator" content="{{ $generalsetting->name ?? 'Online Store' }}" />
<meta name="twitter:image" content="{{ $pImage }}" />

<!-- Open Graph data -->
<meta property="og:title" content="{{ $pTitle }}" />
<meta property="og:type" content="product" />
<meta property="og:url" content="{{ route('product', $details->slug) }}" />
<meta property="og:image" content="{{ $pImage }}" />
<meta property="og:description" content="{{ $pDesc }}" />
<meta property="og:site_name" content="{{ $generalsetting->name ?? config('app.name') }}" />
<meta property="product:price:amount" content="{{ (int) $details->new_price }}" />
<meta property="product:price:currency" content="BDT" />
<script type="application/ld+json">
{
    "@@context": "https://schema.org/",
    "@@type": "Product",
    "name": {!! json_encode($details->name) !!},
    "image": [{!! json_encode($pImage) !!}],
    "description": {!! json_encode(Str::limit(strip_tags($pDesc), 250)) !!},
    "sku": {!! json_encode($details->product_code ?? (string) $details->id) !!},
    "offers": {
        "@@type": "Offer",
        "url": {!! json_encode(route('product', $details->slug)) !!},
        "priceCurrency": "BDT",
        "price": {{ (int) $details->new_price }},
        "availability": "{{ ($details->stock ?? 0) > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}"
    }
}
</script>
@endpush

@push('css')
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/zoomsl.css') }}">
@endpush

@section('content')
<div class="homeproduct main-details-page py-3">
    <div class="container">
        <div class="sc-detail-main-card">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5 col-md-6">
                    <div class="sc-gallery-wrap">
                        @if($details->old_price && $details->old_price > $details->new_price)
                        @php $discount = round((($details->old_price - $details->new_price) * 100) / $details->old_price); @endphp
                        <span class="sc-detail-discount-pill">-{{ $discount }}% {{ gh_t('OFF') }}</span>
                        @endif

                        <div class="sc-gallery-stage">
                            <div class="details_slider owl-carousel">
                                @foreach ($details->images as $value)
                                    <div class="dimage_item">
                                        <img src="{{ \App\Helpers\MediaHelper::url($value->image) }}" alt="{{ $details->name }}" class="block__pic" />
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        @if($details->images->count() > 1)
                        <div class="sc-thumb-strip indicator_thumb">
                            @foreach ($details->images as $key => $image)
                                <button type="button" class="indicator-item {{ $key === 0 ? 'is-active' : '' }}" data-id="{{ $key }}" aria-label="View image {{ $key + 1 }}">
                                    <img src="{{ \App\Helpers\MediaHelper::url($image->image) }}" alt="{{ $details->name }} thumbnail {{ $key + 1 }}" />
                                </button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-7 col-md-6">
                    <div class="details_right sc-detail-info">
                        <div class="breadcrumb mb-2">
                            <ul>
                                <li><a href="{{ url('/') }}">{{ gh_t('Home') }}</a></li>
                                <li><span>/</span></li>
                                <li><a href="{{ url('/category/' . $details->category->slug) }}">{{ $details->category->name }}</a></li>
                                @if ($details->subcategory)
                                    <li><span>/</span></li>
                                    <li><a href="{{ url('/subcategory/' . $details->subcategory->slug) }}">{{ $details->subcategory->subcategoryName }}</a></li>
                                @endif
                                @if ($details->childcategory)
                                    <li><span>/</span></li>
                                    <li><a href="{{ url('/products/' . $details->childcategory->slug) }}">{{ $details->childcategory->childcategoryName }}</a></li>
                                @endif
                            </ul>
                        </div>

                        @php
                            $cleanProductTitle = trim((string) preg_replace('/\s*[-–|]?\s*\bCode\s*:\s*[A-Za-z0-9\-_]+\s*$/i', '', $details->name));
                        @endphp
                        <div class="product">
                            <div class="product-cart">
                                <h1 class="name sc-detail-title">{{ $cleanProductTitle !== '' ? $cleanProductTitle : $details->name }}</h1>

                                <div class="sc-detail-price-row">
                                    <span class="sc-price-now">{{ gh_price($details->new_price) }}</span>
                                    @if ($details->old_price && $details->old_price > $details->new_price)
                                        <del class="sc-price-old">{{ gh_price($details->old_price) }}</del>
                                        <span class="sc-price-save-tag">-{{ round((($details->old_price - $details->new_price) * 100) / $details->old_price) }}% {{ gh_t('OFF') }}</span>
                                    @endif
                                </div>

                                <div class="details-ratting-wrapper sc-detail-rating-row {{ $details->product_code ? 'has-sku' : '' }}">
                                    @php
                                        $averageRating = $reviews->avg('ratting') ?? 0;
                                        $filledStars = floor($averageRating);
                                        $hasHalf = ($averageRating - $filledStars) >= 0.5;
                                        $emptyStars = 5 - $filledStars - ($hasHalf ? 1 : 0);
                                    @endphp
                                    <div class="sc-stars-group">
                                        @for ($i = 1; $i <= $filledStars; $i++)
                                            <i class="fas fa-star"></i>
                                        @endfor
                                        @if ($hasHalf)
                                            <i class="far fa-star-half-alt"></i>
                                        @endif
                                        @for ($i = 1; $i <= $emptyStars; $i++)
                                            <i class="far fa-star"></i>
                                        @endfor
                                        <span>{{ number_format((float) $averageRating, 1) }}/5</span>
                                    </div>
                                    <a class="all-reviews-button js-open-reviews-tab" href="#scDetailTabs">{{ gh_t('See Reviews') }} ({{ $reviews->count() }})</a>
                                </div>
                                @if($details->product_code)
                                <div class="sc-detail-sku-row">
                                    <span class="sc-sku-chip">{{ gh_t('Product Code') }}: <strong>{{ $details->product_code }}</strong></span>
                                </div>
                                @endif

                                <form action="{{ route('cart.store') }}" method="POST" name="formName">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $details->id }}" />
                                    @if ($productcolors->count() > 0)
                                    <div class="pro-color w-100">
                                        <div class="color_inner">
                                            <p>{{ gh_t('Color') }}:</p>
                                            <div class="size-container">
                                                <div class="selector">
                                                    @foreach ($productcolors as $procolor)
                                                        <div class="selector-item">
                                                            <input type="radio"
                                                                id="fc-option{{ $procolor->id }}"
                                                                value="{{ $procolor->color ? $procolor->color->colorName : '' }}"
                                                                name="product_color"
                                                                class="selector-item_radio emptyalert"
                                                                required />
                                                            <label for="fc-option{{ $procolor->id }}"
                                                                style="background-color: {{ $procolor->color ? $procolor->color->color : '' }}"
                                                                class="selector-item_label">
                                                                <span>
                                                                    <img src="{{ asset('public/frontEnd/images') }}/check-icon.svg" alt="Checked Icon" />
                                                                </span>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if ($productsizes->count() > 0)
                                    <div class="pro-size w-100">
                                        <div class="size_inner">
                                            <p>{{ gh_t('Size') }}: <span class="attibute-name"></span></p>
                                            <div class="size-container">
                                                <div class="selector">
                                                    @foreach ($productsizes as $prosize)
                                                        <div class="selector-item">
                                                            <input type="radio"
                                                                id="f-option{{ $prosize->id }}"
                                                                value="{{ $prosize->size ? $prosize->size->sizeName : '' }}"
                                                                name="product_size"
                                                                class="selector-item_radio emptyalert"
                                                                required />
                                                            <label for="f-option{{ $prosize->id }}"
                                                                class="selector-item_label">{{ $prosize->size ? $prosize->size->sizeName : '' }}</label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="sc-detail-meta-strip">
                                        @if ($details->pro_unit)
                                            <span><strong>{{ gh_t('Unit') }}:</strong> {{ $details->pro_unit }}</span>
                                            <input type="hidden" name="pro_unit" value="{{ $details->pro_unit }}" />
                                        @endif
                                        <span><strong>{{ gh_t('Brand') }}:</strong> {{ $details->brand ? $details->brand->name : 'N/A' }}</span>
                                        <span><strong>Stock:</strong> {{ (int) ($details->stock ?? 0) > 0 ? $details->stock . ' Available' : 'Out of Stock' }}</span>
                                    </div>

                                    <div class="sc-detail-actions">
                                        <div class="qty-cart">
                                            <div class="quantity">
                                                <span class="minus">-</span>
                                                <input type="text" name="qty" value="1" placeholder="{{ gh_t('Qty') }}" />
                                                <span class="plus">+</span>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn add_cart_btn sc-btn-cart" onclick="return sendSuccess();" name="add_cart" value="1">
                                            <i class="fa-solid fa-cart-plus me-1"></i> {{ gh_t('Add to Cart') }}
                                        </button>
                                        <button type="submit" class="btn order_now_btn sc-btn-order" onclick="return sendSuccess();" name="order_now" value="1">
                                            <i class="fa-solid fa-bag-shopping me-1"></i> {{ gh_t('Order Now') }}
                                        </button>
                                    </div>

                                    @if(!empty($contact->hotline) || !empty($contact->phone))
                                    <div class="mt-3">
                                        <a class="btn btn-success w-100 call_now_btn" href="tel:{{ $contact->hotline ?: $contact->phone }}">
                                            <i class="fa fa-phone-square me-1"></i>
                                            {{ gh_t('Contact Us') }}: {{ $contact->hotline ?: $contact->phone }}
                                        </a>
                                    </div>
                                    @endif

                                    @if($shippingcharge->isNotEmpty())
                                    <div class="mt-3 sc-shipping-notice">
                                        <div class="sc-shipping-info-box">
                                            <i class="fa-solid fa-truck-fast"></i>
                                            <div>
                                                @foreach ($shippingcharge as $value)
                                                    <span>{{ $value->name }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="pro_details_area pb-4" id="scDetailTabs">
    <div class="container">
        <div class="sc-detail-tabs-card">
            <ul class="nav sc-detail-nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-desc-btn" data-bs-toggle="tab" data-bs-target="#tab-desc-pane" type="button" role="tab" aria-controls="tab-desc-pane" aria-selected="true">
                        <i class="fa-regular fa-file-lines"></i> {{ gh_t('Description') }}
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-reviews-btn" data-bs-toggle="tab" data-bs-target="#tab-reviews-pane" type="button" role="tab" aria-controls="tab-reviews-pane" aria-selected="false">
                        <i class="fa-regular fa-star"></i> {{ gh_t('Reviews') }} <span class="sc-tab-count">{{ $reviews->count() }}</span>
                    </button>
                </li>
                @if(!empty($details->pro_video))
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-video-btn" data-bs-toggle="tab" data-bs-target="#tab-video-pane" type="button" role="tab" aria-controls="tab-video-pane" aria-selected="false">
                        <i class="fa-brands fa-youtube"></i> {{ gh_t('Product Video') }}
                    </button>
                </li>
                @endif
            </ul>

            <div class="tab-content sc-detail-tab-body">
                <div class="tab-pane fade show active" id="tab-desc-pane" role="tabpanel" aria-labelledby="tab-desc-btn" tabindex="0">
                    <div class="sc-desc-prose">
                        {!! \App\Helpers\HtmlSanitizer::clean($details->description) !!}
                    </div>
                </div>

                <div class="tab-pane fade" id="tab-reviews-pane" role="tabpanel" aria-labelledby="tab-reviews-btn" tabindex="0">
                    <div id="writeReview">
                        <div class="sc-reviews-head">
                            <div>
                                <h2 class="mb-1">{{ gh_t('Reviews') }} ({{ $reviews->count() }})</h2>
                                <p class="text-muted mb-0">Verified feedback and ratings from customers.</p>
                            </div>
                            <button type="button" class="details-action-btn question-btn btn-overlay" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                <i class="fa-regular fa-pen-to-square me-1"></i> {{ gh_t('Write a review') }}
                            </button>
                        </div>

                        @if ($reviews->count() > 0)
                            <div class="row g-3 mt-1">
                                @foreach ($reviews as $review)
                                    <div class="col-md-6">
                                        <div class="review-card h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <p class="reviewer_name mb-0"><i data-feather="message-square"></i> {{ $review->name }}</p>
                                                <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                                            </div>
                                            <p class="review_star mb-2">{!! str_repeat('<i class="fa-solid fa-star"></i>', (int) $review->ratting) !!}</p>
                                            <p class="review_content mb-0">{{ $review->review }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-content py-4">
                                <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                                <p class="empty-text mb-0">This product has no reviews yet. Be the first one to write a review.</p>
                            </div>
                        @endif
                    </div>

                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">{{ gh_t('Write a review') }}</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="insert-review">
                                        @if (Auth::guard('customer')->user())
                                            <form action="{{ route('customer.review') }}" id="review-form" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $details->id }}">
                                                <div class="fz-12 mb-2">
                                                    <div class="rating">
                                                        <label title="Excellent">☆<input required type="radio" name="ratting" value="5" /></label>
                                                        <label title="Best">☆<input required type="radio" name="ratting" value="4" /></label>
                                                        <label title="Better">☆<input required type="radio" name="ratting" value="3" /></label>
                                                        <label title="Very Good">☆<input required type="radio" name="ratting" value="2" /></label>
                                                        <label title="Good">☆<input required type="radio" name="ratting" value="1" /></label>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="message-text" class="col-form-label">{{ gh_t('Message') }}:</label>
                                                    <textarea required class="form-control radius-lg" name="review" id="message-text" placeholder="Write customer review here..."></textarea>
                                                </div>
                                                <button class="details-review-button" type="submit"><i class="fa-solid fa-check-circle me-1"></i> Submit Review</button>
                                            </form>
                                        @else
                                            <a class="customer-login-redirect" href="{{ route('customer.login') }}">{{ gh_t('Login') }}</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if(!empty($details->pro_video))
                <div class="tab-pane fade" id="tab-video-pane" role="tabpanel" aria-labelledby="tab-video-btn" tabindex="0">
                    <div class="sc-video-frame-wrap">
                        <div class="ratio ratio-16x9">
                            <iframe src="https://www.youtube.com/embed/{{ $details->pro_video }}"
                                    title="{{ $details->name }}"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@if($products->isNotEmpty())
<section class="related-product-section">
    <div class="container">
        <div class="row">
            <div class="related-title">
                <h5>{{ gh_t('Related Product') }}</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="product_sliders">
                    @foreach ($products as $key => $value)
                        @include('frontEnd.layouts.partials.product_card', ['value' => $value, 'eager' => false])
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@endsection @push('script')
<script src="{{ asset('public/frontEnd/js/owl.carousel.min.js') }}"></script>

<script src="{{ asset('public/frontEnd/js/zoomsl.min.js') }}"></script>

<script>
    $(document).ready(function() {
        var $detailSlider = $(".details_slider");
        if ($detailSlider.find(".dimage_item").length > 1) {
            $detailSlider.owlCarousel({
                margin: 0,
                items: 1,
                loop: true,
                dots: true,
                nav: true,
                autoplay: false,
                navText: ["<i class='fa-solid fa-angle-left'></i>", "<i class='fa-solid fa-angle-right'></i>"],
            });
            $detailSlider.on("changed.owl.carousel", function(e) {
                var idx = e.relatedTarget.relative(e.item.index);
                $(".indicator-item").removeClass("is-active").filter('[data-id="' + idx + '"]').addClass("is-active");
            });
        } else {
            $detailSlider.removeClass("owl-carousel");
        }

        $(".indicator-item").on("click", function() {
            var slideIndex = parseInt($(this).data("id"), 10) || 0;
            $(".indicator-item").removeClass("is-active");
            $(this).addClass("is-active");
            $detailSlider.trigger("to.owl.carousel", [slideIndex, 250, true]);
        });

        $(".js-open-reviews-tab").on("click", function(e) {
            e.preventDefault();
            var tabTrigger = document.getElementById("tab-reviews-btn");
            if (tabTrigger && typeof bootstrap !== "undefined") {
                bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
            } else if (tabTrigger) {
                tabTrigger.click();
            }
            var target = document.getElementById("scDetailTabs");
            if (target) {
                target.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    });
</script>
<!--Data Layer Start-->
@php
    $detailCurr = gh_currency_code();
    $detailId = (string) $details->id;
    $detailName = $details->name;
    $detailBrand = $details->brand ? $details->brand->name : '';
    $detailCategory = $details->category ? $details->category->name : '';
    $detailVariant = $details->pro_unit ?? '';
@endphp
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        var detailCurr = @json($detailCurr);
        var detailItem = {
            item_id: @json($detailId),
            item_name: @json($detailName),
            price: {{ gh_convert($details->new_price) }},
            item_brand: @json($detailBrand),
            item_category: @json($detailCategory),
            item_variant: @json($detailVariant),
            currency: detailCurr,
            quantity: 1
        };

        if (typeof window.scTrack === "function") {
            window.scTrack("view_item", {
                currency: detailCurr,
                value: detailItem.price,
                items: [detailItem]
            });
        }

        $('input[name="add_cart"], input[name="order_now"]').on("click", function() {
            var qty = Math.max(1, parseInt($('form[name="formName"] input[name="qty"]').val() || "1", 10) || 1);
            var sizeVal = $('form[name="formName"] input[name="product_size"]:checked').val() || '';
            var colorVal = $('form[name="formName"] input[name="product_color"]:checked').val() || '';
            if (typeof window.scTrack === "function") {
                window.scTrack("add_to_cart", {
                    currency: detailCurr,
                    value: detailItem.price * qty,
                    items: [Object.assign({}, detailItem, {
                        quantity: qty,
                        item_variant: [sizeVal, colorVal, detailItem.item_variant].filter(Boolean).join(" / ")
                    })]
                });
            }
        });
    });
</script>
<!-- Data Layer End-->
<script>
    $(document).ready(function() {
        $(".related_slider").owlCarousel({
            margin: 10,
            items: 6,
            loop: true,
            dots: true,
            nav: true,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 2,
                    nav: true,
                },
                600: {
                    items: 3,
                    nav: false,
                },
                1000: {
                    items: 6,
                    nav: true,
                    loop: true,
                },
            },
        });
        // $('.owl-nav').remove();
    });
</script>
<script>
    $(document).ready(function() {
        $(".minus").click(function() {
            var $input = $(this).parent().find("input");
            var count = parseInt($input.val()) - 1;
            count = count < 1 ? 1 : count;
            $input.val(count);
            $input.change();
            return false;
        });
        $(".plus").click(function() {
            var $input = $(this).parent().find("input");
            $input.val(parseInt($input.val()) + 1);
            $input.change();
            return false;
        });
    });
</script>

<script>
    function sendSuccess() {
        var form = document.forms["formName"];
        if (!form) return true;
        var sizeInputs = form.elements["product_size"];
        if (sizeInputs && !form.querySelector('input[name="product_size"]:checked')) {
            toastr.warning("Please select any size");
            return false;
        }
        var colorInputs = form.elements["product_color"];
        if (colorInputs && !form.querySelector('input[name="product_color"]:checked')) {
            toastr.error("Please select any color");
            return false;
        }
        return true;
    }
</script>
<script>
    $(document).ready(function() {
        $(".rating label").click(function() {
            $(".rating label").removeClass("active");
            $(this).addClass("active");
        });
    });
</script>
<script>
    $(document).ready(function() {
        $(".thumb_slider").owlCarousel({
            margin: 15,
            items: 4,
            loop: true,
            dots: false,
            nav: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
        });
    });
</script>

<script type="text/javascript">
    $(".block__pic").imagezoomsl({
        zoomrange: [3, 3]
    });
</script>
@endpush
