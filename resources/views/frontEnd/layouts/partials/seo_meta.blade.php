@php
    $gs = $generalsetting ?? null;
    $staticAll = is_array($gs?->static_pages_meta) ? $gs->static_pages_meta : [];
    $pageKey = $pageKey ?? null;
    $pageMeta = ($pageKey && isset($staticAll[$pageKey]) && is_array($staticAll[$pageKey])) ? $staticAll[$pageKey] : [];

    $resolvedTitle = ($seoTitle ?? null)
        ?: ($pageMeta['meta_title'] ?? null)
        ?: ($gs?->meta_title ?? null)
        ?: (($gs?->name ?? config('app.name')));

    $resolvedDescription = ($seoDescription ?? null)
        ?: ($pageMeta['meta_description'] ?? null)
        ?: ($gs?->meta_description ?? null)
        ?: strip_tags($gs?->description ?? $gs?->name ?? config('app.name'));

    $resolvedKeywords = ($seoKeywords ?? null)
        ?: ($pageMeta['meta_keywords'] ?? null)
        ?: ($gs?->meta_keywords ?? null)
        ?: ($gs?->name ?? config('app.name'));

    $resolvedRobots = ($seoRobots ?? null)
        ?: ($pageMeta['robots'] ?? null)
        ?: 'index, follow';

    $fallbackOg = !empty($gs?->og_image) ? asset($gs->og_image) : asset($gs?->white_logo ?? '');
    $resolvedImage = ($seoImage ?? null) ?: $fallbackOg;
    $resolvedType = ($seoType ?? null) ?: 'website';
    $resolvedUrl = ($seoUrl ?? null) ?: url()->current();
@endphp
<meta name="app-url" content="{{ $resolvedUrl }}" />
<meta name="robots" content="{{ $resolvedRobots }}" />
<meta name="description" content="{{ Str::limit(strip_tags((string) $resolvedDescription), 300) }}" />
<meta name="keywords" content="{{ $resolvedKeywords }}" />
<meta property="og:title" content="{{ $resolvedTitle }}" />
<meta property="og:type" content="{{ $resolvedType }}" />
<meta property="og:url" content="{{ $resolvedUrl }}" />
<meta property="og:image" content="{{ $resolvedImage }}" />
<meta property="og:description" content="{{ Str::limit(strip_tags((string) $resolvedDescription), 300) }}" />
<meta property="og:site_name" content="{{ $gs?->name ?? config('app.name') }}" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $resolvedTitle }}" />
<meta name="twitter:description" content="{{ Str::limit(strip_tags((string) $resolvedDescription), 300) }}" />
<meta name="twitter:image" content="{{ $resolvedImage }}" />
