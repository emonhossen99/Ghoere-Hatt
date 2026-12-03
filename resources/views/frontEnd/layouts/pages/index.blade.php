@extends('frontEnd.layouts.master')
@section('title', gh_t('Home'))
@push('seo')
@include('frontEnd.layouts.partials.seo_meta', ['pageKey' => 'home'])
@if($sliders->isNotEmpty())
<link rel="preload" as="image" href="{{ asset($sliders->first()->image) }}" fetchpriority="high" />
@endif
@endpush

@section('content')
@if($sliders->isNotEmpty())
<section class="slider-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="home-slider-container">
                    <div class="main_slider owl-carousel">
                        @foreach ($sliders as $key => $value)
                            <div class="slider-item">
                                @if(!empty($value->link))
                                <a href="{{ $value->link }}">
                                @endif
                                    <img src="{{ asset($value->image) }}"
                                         alt="{{ $generalsetting->name ?? 'Featured Banner' }}"
                                         width="1360"
                                         height="510"
                                         @if($loop->first)
                                         fetchpriority="high"
                                         loading="eager"
                                         decoding="sync"
                                         @else
                                         loading="lazy"
                                         decoding="async"
                                         @endif />
                                @if(!empty($value->link))
                                </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@if(isset($topcategories) && $topcategories->isNotEmpty())
<section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h2 class="section-title-header">
                        <span class="section-title-name">{{ gh_t('Top Categories') }}</span>
                    </h2>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="topcategory">
                    @foreach ($topcategories as $key => $value)
                        <div class="cat_item">
                            <div class="cat_img">
                                <a href="{{ route('category', $value->slug) }}">
                                    <img src="{{ asset($value->image) }}"
                                         alt="{{ $value->name }}"
                                         width="72"
                                         height="72"
                                         loading="lazy"
                                         decoding="async" />
                                </a>
                            </div>
                            <div class="cat_name">
                                <a href="{{ route('category', $value->slug) }}">
                                    {{ $value->name }}
                                </a>
                                @if(isset($value->products_count))
                                <span class="cat_count_badge">{{ $value->products_count }} {{ gh_t('Items') }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@if($hotdeal_top->isNotEmpty())
<section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h2 class="section-title-header">
                        <div class="timer_inner d-flex align-items-center justify-content-between w-100 flex-wrap gap-2">
                            <span class="section-title-name">{{ gh_t('Hot Deal') }}</span>
                            <div class="offer_timer" id="simple_timer"></div>
                        </div>
                    </h2>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="product_sliders">
                    @foreach ($hotdeal_top as $key => $value)
                        @include('frontEnd.layouts.partials.product_card', ['value' => $value, 'eager' => $loop->index < 4])
                    @endforeach
                </div>
            </div>
            <div class="col-sm-12 d-flex justify-content-center mt-2">
                <a href="{{ route('hotdeals') }}" class="view_more_btn">{{ gh_t('View All Hot Deals') }} <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>
@endif

@foreach ($homeproducts as $homecat)
    @if($homecat->products->isNotEmpty())
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h2 class="section-title-header">
                            <span class="section-title-name">{{ $homecat->name }}</span>
                            <a href="{{ route('category', $homecat->slug) }}" class="text-decoration-none fw-semibold" style="font-size: 13.5px; color: var(--brand-primary);">
                                {{ gh_t('View All') }} <i class="fa-solid fa-chevron-right ms-1" style="font-size: 11px;"></i>
                            </a>
                        </h2>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="product_sliders">
                        @foreach ($homecat->products as $key => $value)
                            @include('frontEnd.layouts.partials.product_card', ['value' => $value, 'eager' => false])
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
@endforeach

@if(isset($explore_products) && $explore_products->isNotEmpty())
<section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h2 class="section-title-header">
                        <span class="section-title-name">{{ gh_t('Explore More Products') }}</span>
                    </h2>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="product_sliders sc-infinite-grid">
                    @foreach ($explore_products as $key => $value)
                        @include('frontEnd.layouts.partials.product_card', ['value' => $value, 'eager' => false])
                    @endforeach
                </div>
                @include('frontEnd.layouts.partials.infinite_scroll', ['products' => $explore_products])
            </div>
        </div>
    </div>
</section>
@endif

@endsection
@push('script')
<script src="{{ asset('public/frontEnd/js/jquery.syotimer.min.js') }}"></script>
<script>
    $(document).ready(function() {
        var $mainSlider = $(".main_slider");
        if ($mainSlider.length && $mainSlider.find(".slider-item").length > 1) {
            $mainSlider.owlCarousel({
                items: 1,
                loop: true,
                dots: true,
                autoplay: true,
                nav: true,
                autoplayHoverPause: true,
                margin: 0,
                mouseDrag: true,
                smartSpeed: 650,
                autoplayTimeout: 4500,
                navText: ["<i class='fa-solid fa-angle-left'></i>", "<i class='fa-solid fa-angle-right'></i>"],
            });
        } else if ($mainSlider.length) {
            $mainSlider.removeClass("owl-carousel");
        }

        if ($("#simple_timer").length && typeof $.fn.syotimer === "function") {
            $("#simple_timer").syotimer({
                date: new Date(2015, 0, 1),
                layout: "hms",
                doubleNumbers: true,
                effectType: "opacity",
                periodUnit: "d",
                periodic: true,
                periodInterval: 1,
            });
        }
    });
</script>
@endpush
