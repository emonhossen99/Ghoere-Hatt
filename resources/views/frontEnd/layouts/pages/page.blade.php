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

@include('frontEnd.layouts.partials.info_nav')

<section class="createpage-section sc-policy-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="sc-policy-card">
                    <div class="sc-policy-hero">
                        <div class="sc-policy-hero-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <h1>{{ $page->title }}</h1>
                            <p>{{ $generalsetting->name ?? config('app.name') }} — Store Policy &amp; Customer Guide</p>
                        </div>
                    </div>

                    <div class="sc-policy-body">
                        <div class="page-description sc-policy-prose">
                            {!! \App\Helpers\HtmlSanitizer::clean($page->description) !!}
                        </div>

                        <div class="sc-policy-footer">
                            <div>
                                <strong>Need further assistance?</strong>
                                <span>Our support team is available to clarify any policy or order details.</span>
                            </div>
                            <a href="{{ route('contact') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">
                                <i class="fa-solid fa-headset me-1"></i> {{ gh_t('Contact Us') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
