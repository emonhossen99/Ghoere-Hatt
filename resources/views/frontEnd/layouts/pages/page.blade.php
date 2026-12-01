@extends('frontEnd.layouts.master')
@section('title', $page->meta_title ?: $page->title)
@push('seo')
@include('frontEnd.layouts.partials.seo_meta', [
    'seoTitle' => $page->meta_title ?: $page->title,
    'seoDescription' => $page->meta_description ?: Str::limit(strip_tags((string) $page->description), 160),
    'seoKeywords' => $page->meta_keywords ?: $page->name,
    'seoImage' => !empty($page->meta_image) ? asset($page->meta_image) : null,
])
@endpush
@section('content')

<section class="sc-info-nav-sec">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sc-info-nav">
                    <ul>
                        @foreach($cmnmenu as $key=>$value)
                        <li>
                            <a href="{{route('page',$value->slug)}}">{{$value->name}}</a>
                        </li>
                        @endforeach
                        <li>
                            <a href="{{route('contact')}}">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="createpage-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="page-content">
                    <div class="page-title mb-2">
                        <h5>{{$page->title}}</h5>
                    </div>
                    <div class="page-description">
                        {!! \App\Helpers\HtmlSanitizer::clean($page->description) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
