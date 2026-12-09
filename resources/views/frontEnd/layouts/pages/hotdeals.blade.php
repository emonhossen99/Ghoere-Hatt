@extends('frontEnd.layouts.master')
@section('title', gh_t('Hot Deals'))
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
                        <strong>{{ gh_t('Hot Deals') }}</strong>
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
                                    <input type="hidden" name="min_price" value="{{ request()->get('min_price') }}" />
                                    <input type="hidden" name="max_price" value="{{ request()->get('max_price') }}" />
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
                    'title' => gh_t('Hot Deals'),
                    'subtitle' => 'Grab top trending products at special flash prices before the timer runs out.',
                    'badgeIcon' => 'fa-solid fa-fire',
                    'badgeText' => gh_t('Flash Sale'),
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
                    <h5 class="fw-bold">No hot deals found</h5>
                    <a href="{{ route('home') }}" class="view_more_btn">Browse Store</a>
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
@include('frontEnd.layouts.partials.track_list_event', ['listName' => 'Hot Deals', 'products' => $products])
@endpush
