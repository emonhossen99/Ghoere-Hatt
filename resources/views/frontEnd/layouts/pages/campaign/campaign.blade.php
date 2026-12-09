<!DOCTYPE html>
<html lang="{{ $activeLanguage->code ?? 'en' }}" dir="{{ gh_is_rtl() ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>{{ $campaign_data->name }} - {{ $generalsetting->name ?? config('app.name') }}</title>
        <link rel="shortcut icon" href="{{ asset($generalsetting->favicon ?? 'public/uploads/settings/emon-favicon.png') }}" type="image/x-icon" />
        <!-- Font Awesome -->
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/all.css" />
        <!-- Core CSS -->
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/bootstrap.min.css" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/animate.css" />
        <!-- Owl Carousel -->
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/owl.theme.default.css" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/owl.carousel.min.css" />
        <!-- Select2 & Toastr -->
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/select2.min.css" />
        <link rel="stylesheet" href="{{ asset('public/backEnd/assets/css/toastr.min.css') }}" />
        <!-- Campaign CSS -->
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/style.css?v={{ filemtime(public_path('frontEnd/campaign/css/style.css')) }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/campaign/css') }}/responsive.css?v={{ filemtime(public_path('frontEnd/campaign/css/responsive.css')) }}" />

        <style>
            :root {
                --brand-primary: {{ $generalsetting->primary_color ?? '#fe5200' }};
                --brand-secondary: {{ $generalsetting->secondary_color ?? '#0f172a' }};
                --btn-bg: {{ $generalsetting->button_color ?? '#fe5200' }};
                --btn-text: {{ $generalsetting->button_text_color ?? '#ffffff' }};
            }
        </style>

        @include('frontEnd.layouts.partials.tracking_head')

        @php
            $seoDesc = \App\Models\Campaign::hasRichContent($campaign_data->short_description)
                ? Str::limit(trim(strip_tags((string) $campaign_data->short_description)), 160)
                : (\App\Models\Campaign::hasRichContent($campaign_data->description)
                    ? Str::limit(trim(strip_tags((string) $campaign_data->description)), 160)
                    : $campaign_data->name);
            $seoImg = $campaign_data->banner ?: ($campaign_data->image_one ?: ($product->image?->image ?? $generalsetting->white_logo ?? ''));
        @endphp

        <meta name="app-url" content="{{ route('campaign', $campaign_data->slug) }}" />
        <meta name="robots" content="index, follow" />
        <meta name="description" content="{{ $seoDesc }}" />
        <meta name="keywords" content="{{ $campaign_data->slug }}" />

        <!-- Twitter Card data -->
        <meta name="twitter:card" content="product" />
        <meta name="twitter:site" content="{{ $generalsetting->name ?? config('app.name') }}" />
        <meta name="twitter:title" content="{{ $campaign_data->name }}" />
        <meta name="twitter:description" content="{{ $seoDesc }}" />
        <meta name="twitter:creator" content="{{ $generalsetting->name ?? config('app.name') }}" />
        <meta property="og:url" content="{{ route('campaign', $campaign_data->slug) }}" />
        <meta name="twitter:image" content="{{ asset($seoImg) }}" />

        <!-- Open Graph data -->
        <meta property="og:title" content="{{ $campaign_data->name }}" />
        <meta property="og:type" content="product" />
        <meta property="og:url" content="{{ route('campaign', $campaign_data->slug) }}" />
        <meta property="og:image" content="{{ asset($seoImg) }}" />
        <meta property="og:description" content="{{ $seoDesc }}" />
        <meta property="og:site_name" content="{{ $generalsetting->name ?? config('app.name') }}" />
    </head>

    <body>
        @php
            $hasHeroBanner = filled($campaign_data->banner) || filled($campaign_data->banner_title);
            $embedVideoUrl = $campaign_data->youtubeEmbedUrl();
            $galleryImages = $campaign_data->galleryImages();
            $hasShortDesc = \App\Models\Campaign::hasRichContent($campaign_data->short_description);
            $hasDesc = \App\Models\Campaign::hasRichContent($campaign_data->description);
            $whyPoints = $campaign_data->whyChooseList();
            $hasWhySection = count($whyPoints) > 0 || filled($campaign_data->why_choose_image) || filled($campaign_data->why_choose_title);
            $hasReviewText = filled($campaign_data->review);
            $hasReviewImages = $campaign_data->images && $campaign_data->images->count() > 0;
            $hasReviewsSection = $hasReviewText || $hasReviewImages;
            $hasContactPhone = $contact && ($contact->hotline || $contact->phone);
        @endphp

        {{-- Section 1: Hero Banner (Only shown if banner image or banner title exists) --}}
        @if($hasHeroBanner)
        <section
            class="campaign_hero_section {{ filled($campaign_data->banner) ? 'has-bg-image' : '' }}"
            style="{{ filled($campaign_data->banner) ? "background-image: url('" . asset($campaign_data->banner) . "');" : 'background: linear-gradient(135deg, #1b4332 0%, #2c6036 100%);' }}">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="campaign_image">
                            <div class="campaign_item">
                                <div class="banner_t">
                                    @if(filled($campaign_data->banner_title))
                                        <h2>{{ $campaign_data->banner_title }}</h2>
                                    @endif
                                    <div class="campaign_hero_cta">
                                        <a href="#order_form" class="cam_order_now" id="cam_order_now">
                                            <i class="fa-solid fa-cart-shopping"></i> {{ gh_t('Order Now') }}
                                        </a>
                                        <p class="megaoffer_btn">{{ gh_t('Special Offers') }} — {{ gh_price($product->new_price) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Section 2: Product Video (Only shown if video URL/ID is set) --}}
        @if($embedVideoUrl)
        <section class="camp_video_sec">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="camp_vid">
                            <iframe width="853" height="480" src="{{ $embedVideoUrl }}" title="{{ $campaign_data->name }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen=""></iframe>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="ord_btn">
                            <a href="#order_form" class="cam_order_now" id="cam_order_now">{{ gh_t('Order Now') }} <i class="fa-solid fa-hand-point-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Section 3: Product Offer & Contact Info --}}
        <section class="py-3">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="cont_inner">
                            @if($hasContactPhone)
                            <div class="cont_num">
                                <h2>{{ gh_t('Contact Us') }}</h2>
                                <a href="tel:{{ $contact->hotline ?: $contact->phone }}">{{ $contact->hotline ?: $contact->phone }}</a>
                            </div>
                            @endif

                            <div class="discount_inn {{ $hasContactPhone ? '' : 'my-0' }}">
                                <div class="discount_inn_product">
                                    <img src="{{ \App\Helpers\MediaHelper::url($product->image?->image) }}"
                                         alt="{{ $product->name }}"
                                         class="discount_prod_thumb" />
                                    <div class="discount_prod_meta">
                                        <div class="discount_prod_title">{{ $product->name }}</div>
                                        @if($campaign_data->name && $campaign_data->name !== $product->name)
                                            <div class="text-muted small mb-1">{{ $campaign_data->name }}</div>
                                        @endif
                                        <div class="discount_prod_prices">
                                            @if($product->old_price)
                                                <del>{{ gh_price($product->old_price) }}</del>
                                            @endif
                                            <span class="offer_now_price">{{ gh_price($product->new_price) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 4: Highlights & Full Description (Only shown if filled) --}}
        @if($hasShortDesc || $hasDesc)
        <section class="rules_sec">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="rules_inner {{ ($hasShortDesc && $hasDesc) ? '' : 'is-single' }}">
                            @if($hasShortDesc)
                            <div class="rules_item">
                                <div class="rules_head">
                                    <h2>{{ $campaign_data->short_description_title ?: gh_t('Key Highlights') }}</h2>
                                    <div class="rules_des rich-content">
                                        {!! $campaign_data->short_description !!}
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($hasDesc)
                            <div class="rules_item">
                                <div class="rules_head">
                                    <h2>{{ $campaign_data->description_title ?: gh_t('Product Details') }}</h2>
                                    <div class="rules_des rich-content">
                                        {!! $campaign_data->description !!}
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Section 5: Product Showcase Gallery (Only uploaded images) --}}
        @if(count($galleryImages) > 0)
        <section class="py-3">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="campro_inn">
                            <div class="campro_head">
                                <h2>{{ $campaign_data->name }}</h2>
                            </div>

                            <div class="campro_img_slider owl-carousel">
                                @foreach($galleryImages as $gImg)
                                <div class="campro_img_item">
                                    <img src="{{ asset($gImg) }}" alt="{{ $campaign_data->name }}">
                                </div>
                                @endforeach
                            </div>
                            <div class="col-sm-12">
                                <div class="ord_btn">
                                    <a href="#order_form" class="cam_order_now" id="cam_order_now">{{ gh_t('Order Now') }} <i class="fa-solid fa-hand-point-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Section 6: Why Choose Us (Only shown if filled) --}}
        @if($hasWhySection)
        <section class="why_choose_sec">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="why_choose_inn">
                            <div class="why_choose">
                                @if(filled($campaign_data->why_choose_title))
                                <div class="why_choose_head">
                                    <h2>{{ $campaign_data->why_choose_title }}</h2>
                                </div>
                                @endif
                                <div class="why_choose_midd {{ (count($whyPoints) > 0 && filled($campaign_data->why_choose_image)) ? '' : 'is-single' }}">
                                    @if(count($whyPoints) > 0)
                                    <div class="why_choose_widget">
                                        <ul>
                                            @foreach($whyPoints as $point)
                                            <li>{{ $point }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif

                                    @if(filled($campaign_data->why_choose_image))
                                    <div class="why_choose_widget">
                                        <div class="why_img">
                                            <img src="{{ asset($campaign_data->why_choose_image) }}" alt="{{ $campaign_data->why_choose_title ?: $campaign_data->name }}">
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Section 7: Customer Reviews (Only shown if review text or images exist) --}}
        @if($hasReviewsSection)
        <section class="py-3">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="rev_inn">
                            <div class="border_line"></div>
                            @if($hasReviewText)
                            <div class="review_heading_box">
                                <h3>{{ $campaign_data->review }}</h3>
                            </div>
                            @endif

                            @if($hasReviewImages)
                            <div class="review_slider owl-carousel">
                                @foreach($campaign_data->images as $value)
                                <div class="review_item">
                                    <img src="{{ asset($value->image) }}" alt="Customer Review">
                                </div>
                                @endforeach
                            </div>
                            @endif

                            <div class="col-sm-12">
                                <div class="ord_btn">
                                    <a href="#order_form" class="cam_order_now" id="cam_order_now">{{ gh_t('Order Now') }} <i class="fa-solid fa-hand-point-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Section 8: Order Form & Summary (AJAX Enabled) --}}
        <section class="form_sec">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form_inn">
                            <div class="row">
                                <div class="col-sm-12">
                                    <h2 class="campaign_offer">{{ gh_t('Special Offers') }} — {{ gh_t('Order Now') }}</h2>
                                </div>
                            </div>
                            <div class="row order_by g-3">
                                <div class="col-lg-5 cus-order-2">
                                    <div class="checkout-shipping" id="order_form">
                                        <form action="{{ route('customer.ordersave') }}" method="POST" id="campaignOrderForm" novalidate>
                                            @csrf
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5 class="sc-clean-font mb-0">{{ gh_t('Billing & Shipping Details') }}</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="name">{{ gh_t('Full Name') }} <span class="text-danger">*</span></label>
                                                                <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', Auth::guard('customer')->user()->name ?? '') }}" placeholder="{{ gh_t('Enter your full name') }}" required>
                                                                <span class="invalid-feedback js-field-error" data-field="name"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="phone">{{ gh_t('Phone Number') }} <span class="text-danger">*</span></label>
                                                                <input type="tel" minlength="8" maxlength="18" id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', Auth::guard('customer')->user()->phone ?? '') }}" placeholder="{{ gh_t('Enter your mobile number') }}" required>
                                                                <span class="invalid-feedback js-field-error" data-field="phone"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="address">{{ gh_t('Delivery Address') }} <span class="text-danger">*</span></label>
                                                                <input type="text" id="address" class="form-control @error('address') is-invalid @enderror" placeholder="{{ gh_t('House, road, area, city & postal code') }}" name="address" value="{{ old('address', Auth::guard('customer')->user()->address ?? '') }}" required>
                                                                <span class="invalid-feedback js-field-error" data-field="address"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label for="area">{{ gh_t('Select Delivery Area') }} <span class="text-danger">*</span></label>
                                                                <select id="area" class="form-control @error('area') is-invalid @enderror" name="area" required>
                                                                    @foreach($shippingcharge as $value)
                                                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <span class="invalid-feedback js-field-error" data-field="area"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12">
                                                            <div class="form-group mb-3">
                                                                <label class="d-block">{{ gh_t('Payment Method') }}</label>
                                                                <div class="campaign-payment-methods">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="payment_method" id="campPayCod" value="Cash On Delivery" checked required>
                                                                        <label class="form-check-label mb-0 fw-normal" for="campPayCod">{{ gh_t('Cash On Delivery') }}</label>
                                                                    </div>
                                                                    @if(!empty($bkash_gateway))
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="payment_method" id="campPayBkash" value="bkash" required>
                                                                        <label class="form-check-label mb-0 fw-normal" for="campPayBkash">bKash</label>
                                                                    </div>
                                                                    @endif
                                                                    @if(!empty($shurjopay_gateway))
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="payment_method" id="campPayShurjo" value="shurjopay" required>
                                                                        <label class="form-check-label mb-0 fw-normal" for="campPayShurjo">Shurjopay</label>
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                                <span class="invalid-feedback js-field-error" data-field="payment_method"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12">
                                                            <div class="form-group">
                                                                <button class="order_place" id="campaignOrderBtn" type="submit">
                                                                    <i class="fa-solid fa-bag-shopping"></i>
                                                                    <span>{{ gh_t('Place Order') }}</span>
                                                                </button>
                                                            </div>

                                                            {{-- Immediate AJAX Error & Success Feedback --}}
                                                            <div id="campaignOrderErrors" class="alert alert-danger d-none mt-3 mb-0" role="alert"></div>
                                                            <div id="campaignOrderSuccess" class="alert alert-success d-none mt-3 mb-0" role="alert"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="col-lg-7 cust-order-1">
                                    <div class="cart_details">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="sc-clean-font mb-0">{{ gh_t('Order Summary') }}</h5>
                                            </div>
                                            <div class="card-body cartlist">
                                                @include('frontEnd.layouts.ajax.cart')
                                            </div>
                                            <div id="campaignCouponFeedback" class="px-3 pb-3 d-none"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script src="{{ asset('public/frontEnd/campaign/js') }}/jquery-2.1.4.min.js"></script>
        <script src="{{ asset('public/frontEnd/campaign/js') }}/all.js"></script>
        <script src="{{ asset('public/frontEnd/campaign/js') }}/bootstrap.min.js"></script>
        <script src="{{ asset('public/frontEnd/campaign/js') }}/owl.carousel.min.js"></script>
        <script src="{{ asset('public/frontEnd/campaign/js') }}/select2.min.js"></script>
        <script src="{{ asset('public/backEnd/assets/js/toastr.min.js') }}"></script>
        <script src="{{ asset('public/frontEnd/campaign/js') }}/script.js"></script>

        <script>
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            $(document).ready(function () {
                $('.select2').select2();

                @if(count($galleryImages) > 0)
                var galleryCount = {{ count($galleryImages) }};
                $('.campro_img_slider').owlCarousel({
                    dots: galleryCount > 1,
                    nav: false,
                    autoplay: galleryCount > 1,
                    loop: galleryCount > 1,
                    margin: 12,
                    smartSpeed: 800,
                    items: Math.min(3, galleryCount),
                    responsive: {
                        0: { items: 1 },
                        576: { items: Math.min(2, galleryCount) },
                        992: { items: Math.min(3, galleryCount) }
                    }
                });
                @endif

                @if($hasReviewImages)
                var reviewCount = {{ $campaign_data->images->count() }};
                $('.review_slider').owlCarousel({
                    dots: false,
                    nav: false,
                    autoplay: reviewCount > 1,
                    loop: reviewCount > 1,
                    margin: 12,
                    smartSpeed: 800,
                    items: Math.min(5, reviewCount),
                    responsive: {
                        0: { items: 1 },
                        480: { items: Math.min(2, reviewCount) },
                        768: { items: Math.min(4, reviewCount) },
                        1170: { items: Math.min(5, reviewCount) }
                    }
                });
                @endif
            });

            $(document).ajaxSuccess(function (e, xhr) {
                var raw = xhr && xhr.getResponseHeader ? xhr.getResponseHeader('X-GH-Track') : null;
                if (!raw || typeof window.scTrack !== 'function') return;
                try {
                    var parsed = JSON.parse(atob(raw));
                    if (parsed && parsed.event) window.scTrack(parsed.event, parsed.data || {});
                } catch (err) {}
            });

            $("#area").on("change", function () {
                var id = $(this).val();
                $.ajax({
                    type: "GET",
                    data: { id: id },
                    url: "{{ route('shipping.charge') }}",
                    dataType: "html",
                    success: function (response) {
                        $('.cartlist').html(response);
                    }
                });
            });

            $(document).on("click", ".cart_remove", function () {
                var id = $(this).data("id");
                if (!id) return;
                $.ajax({
                    type: "POST",
                    data: { id: id },
                    url: "{{ route('cart.remove') }}",
                    success: function (data) {
                        if (data) $(".cartlist").html(data);
                    }
                });
            });

            $(document).on("click", ".cart_increment", function () {
                var id = $(this).data("id");
                if (!id) return;
                $.ajax({
                    type: "POST",
                    data: { id: id },
                    url: "{{ route('cart.increment') }}",
                    success: function (data) {
                        if (data) $(".cartlist").html(data);
                    }
                });
            });

            $(document).on("click", ".cart_decrement", function () {
                var id = $(this).data("id");
                if (!id) return;
                $.ajax({
                    type: "POST",
                    data: { id: id },
                    url: "{{ route('cart.decrement') }}",
                    success: function (data) {
                        if (data) $(".cartlist").html(data);
                    }
                });
            });

            // Coupon Apply & Remove via AJAX
            $(document).on("submit", ".js-coupon-apply-form, .js-coupon-remove-form", function (e) {
                e.preventDefault();
                var $form = $(this);
                var $fb = $("#campaignCouponFeedback");
                $fb.addClass("d-none").empty();

                $.ajax({
                    type: "POST",
                    url: $form.attr("action"),
                    data: $form.serialize(),
                    dataType: "json",
                    headers: { "Accept": "application/json" },
                    success: function (res) {
                        if (res && res.cart_html) {
                            $(".cartlist").html(res.cart_html);
                        }
                        if (res && res.message) {
                            if (typeof toastr !== "undefined") toastr.success(res.message);
                            $fb.html('<div class="alert alert-success py-2 px-3 mb-0 small">' + $('<div>').text(res.message).html() + '</div>').removeClass("d-none");
                        }
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : "Unable to update coupon.";
                        if (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.code) {
                            msg = xhr.responseJSON.errors.code[0];
                        }
                        if (typeof toastr !== "undefined") toastr.error(msg);
                        $fb.html('<div class="alert alert-danger py-2 px-3 mb-0 small">' + $('<div>').text(msg).html() + '</div>').removeClass("d-none");
                    }
                });
            });

            // Landing Page Order Submission via AJAX with Immediate Inline Errors
            $("#campaignOrderForm").on("submit", function (e) {
                e.preventDefault();
                var $form = $(this);
                var $btn = $("#campaignOrderBtn");
                var $errBox = $("#campaignOrderErrors");
                var $okBox = $("#campaignOrderSuccess");

                $errBox.addClass("d-none").empty();
                $okBox.addClass("d-none").empty();
                $form.find(".is-invalid").removeClass("is-invalid");
                $form.find(".js-field-error").text("").hide();

                var origHtml = $btn.html();
                $btn.prop("disabled", true).html('<i class="fa-solid fa-spinner fa-spin"></i> <span>Processing Order...</span>');

                $.ajax({
                    type: "POST",
                    url: $form.attr("action"),
                    data: $form.serialize(),
                    dataType: "json",
                    headers: { "Accept": "application/json" },
                    success: function (res) {
                        var msg = (res && res.message) ? res.message : "Order placed successfully!";
                        $okBox.html('<i class="fa-solid fa-circle-check me-1"></i> ' + $('<div>').text(msg).html()).removeClass("d-none");
                        if (typeof toastr !== "undefined") toastr.success(msg);
                        if (res && res.redirect_url) {
                            window.location.href = res.redirect_url;
                        } else {
                            $btn.prop("disabled", false).html(origHtml);
                        }
                    },
                    error: function (xhr) {
                        $btn.prop("disabled", false).html(origHtml);
                        var json = xhr.responseJSON || {};
                        var messages = [];

                        if (json.errors && typeof json.errors === "object") {
                            $.each(json.errors, function (field, errs) {
                                if (Array.isArray(errs) && errs.length > 0) {
                                    messages.push(errs[0]);
                                    var $input = $form.find('[name="' + field + '"]');
                                    if ($input.length) {
                                        $input.addClass("is-invalid");
                                    }
                                    $form.find('.js-field-error[data-field="' + field + '"]').text(errs[0]).show();
                                }
                            });
                        }

                        if (messages.length === 0) {
                            messages.push(json.message || "Could not submit order. Please check your details and try again.");
                        }

                        var listHtml = '<div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Please fix the following:</div><ul class="mb-0 ps-3">';
                        $.each(messages, function (_, m) {
                            listHtml += '<li style="display:list-item;list-style:disc;">' + $('<div>').text(m).html() + '</li>';
                        });
                        listHtml += '</ul>';
                        $errBox.html(listHtml).removeClass("d-none");

                        if (typeof toastr !== "undefined") toastr.error(messages[0]);
                    }
                });
            });
        </script>

        @include('frontEnd.layouts.partials.tracking_body')
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                if (typeof window.scTrack === "function") {
                    @php $campCurr = gh_currency_code(); @endphp
                    var campCurr = @json($campCurr);
                    var campItem = {
                        item_id: @json((string) $product->id),
                        item_name: @json($product->name),
                        price: {{ gh_convert($product->new_price) }},
                        currency: campCurr,
                        quantity: 1
                    };
                    window.scTrack("view_item", { currency: campCurr, value: campItem.price, items: [campItem] });
                    window.scTrack("begin_checkout", { currency: campCurr, value: campItem.price, items: [campItem] });
                }
            });
        </script>
    </body>
</html>
