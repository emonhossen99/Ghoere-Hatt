@extends('frontEnd.layouts.master')
@section('title', $keyword ?: 'Search')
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
                        <strong>{{ $keyword ?: gh_t('Search Product...') }}</strong>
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
                                    <input type="hidden" name="keyword" value="{{ $keyword }}" />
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
                    <i class="fa-solid fa-magnifying-glass fa-2x mb-3 text-muted"></i>
                    <h5 class="fw-bold">No products matched "{{ $keyword }}"</h5>
                    <p class="text-muted mb-3 text-center">Try searching with a different keyword or browse our categories.</p>
                    <a href="{{ route('home') }}" class="view_more_btn">Back to Home</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')
<script>
    $(".sort").change(function(){
        showLoader();
        $(".sort-form").submit();
    });
    document.addEventListener("DOMContentLoaded", function() {
        var kw = @json($keyword);
        if (kw && typeof window.scTrack === "function") {
            window.scTrack("search", { search_term: kw });
        }
    });
</script>
@endpush
