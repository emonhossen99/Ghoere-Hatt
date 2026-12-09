@extends('frontEnd.layouts.master')
@section('title', gh_t('Special Offers'))
@push('css')
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/jquery-ui.css') }}" />
@endpush
@section('content')
<section class="product-section">
    <div class="container">
        <div class="sorting-section">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <div class="category-breadcrumb d-flex align-items-center">
                        <a href="{{ route('home') }}">{{ gh_t('Home') }}</a>
                        <span>/</span>
                        <strong>{{ gh_t('Special Offers') }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <div class="showing-data">
                                <span>{{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} / {{ $products->total() }}</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="page-sort">
                                <form action="" class="sort-form">
                                    <select name="sort" class="form-control form-select sort">
                                        <option value="1" @if(request()->get('sort')==1) selected @endif>Product: Latest</option>
                                        <option value="2" @if(request()->get('sort')==2) selected @endif>Product: Oldest</option>
                                        <option value="3" @if(request()->get('sort')==3) selected @endif>Price: High To Low</option>
                                        <option value="4" @if(request()->get('sort')==4) selected @endif>Price: Low To High</option>
                                        <option value="5" @if(request()->get('sort')==5) selected @endif>Name: A-Z</option>
                                        <option value="6" @if(request()->get('sort')==6) selected @endif>Name: Z-A</option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                @include('frontEnd.layouts.partials.deals_header', [
                    'title' => gh_t('Special Offers'),
                    'subtitle' => 'Save more with exclusive discounted prices on our handpicked items.',
                    'badgeIcon' => 'fa-solid fa-tag',
                    'badgeText' => gh_t('Special Offers'),
                ])
            </div>
            <div class="col-sm-12">
                @if($products->isNotEmpty())
                <div class="category-product main_product_inner grid-6-cols">
                    @foreach($products as $key => $value)
                        @include('frontEnd.layouts.partials.product_card', ['value' => $value, 'eager' => $loop->index < 6])
                    @endforeach
                </div>
                @if($products->hasPages())
                <div class="custom_paginate">
                    {{ $products->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>
                @endif
                @else
                <div class="text-center py-5 bg-white rounded-3 border">
                    <i class="fa-solid fa-tag fa-2x mb-3 text-muted"></i>
                    <h5 class="fw-bold">No active offers available right now</h5>
                    <p class="text-muted mb-3">Check back soon for new discounts.</p>
                    <a href="{{ route('home') }}" class="view_more_btn">Back to Home</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')
<script src="{{ asset('public/frontEnd/js/jquery.syotimer.min.js') }}"></script>
<script>
    $(".sort").change(function(){
        showLoader();
        $(".sort-form").submit();
    });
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
</script>
@include('frontEnd.layouts.partials.track_list_event', ['listName' => 'Special Offers', 'products' => $products])
@endpush
