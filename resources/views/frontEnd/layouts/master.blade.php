<!DOCTYPE html>
<html lang="{{ $activeLanguage->code ?? 'en' }}" dir="{{ gh_is_rtl() ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        @php
            $routeToPageKey = [
                'home' => 'home',
                'hotdeals' => 'hotdeals',
                'offers' => 'offers',
                'contact' => 'contact',
                'customer.order_track' => 'order_track',
                'customer.order_track_result' => 'order_track',
                'search' => 'search',
                'cart.show' => 'cart',
                'customer.checkout' => 'checkout',
                'customer.login' => 'auth',
                'customer.register' => 'auth',
                'customer.forgot.password' => 'auth',
                'customer.forgot.reset' => 'auth',
                'customer.verify' => 'auth',
                'customer.account' => 'auth',
            ];
            $autoPageKey = $routeToPageKey[request()->route()?->getName() ?? ''] ?? null;
            $staticMetaAll = is_array($generalsetting?->static_pages_meta) ? $generalsetting->static_pages_meta : [];
            $autoMetaRow = ($autoPageKey && isset($staticMetaAll[$autoPageKey]) && is_array($staticMetaAll[$autoPageKey])) ? $staticMetaAll[$autoPageKey] : [];
            $pageTitleOverride = trim((string) ($autoMetaRow['meta_title'] ?? ''));
            $siteBrandName = $generalsetting->name ?? config('app.name');
        @endphp
        <title>@if($pageTitleOverride !== ''){{ $pageTitleOverride }}@else @yield('title', 'Home') - {{ $siteBrandName }}@endif</title>
        <link rel="canonical" href="{{ url()->current() }}" />
        <link rel="shortcut icon" href="{{ asset($generalsetting->favicon ?? '') }}" alt="{{ $generalsetting->name ?? '' }} Favicon" />
        <meta name="author" content="{{ $generalsetting->name ?? config('app.name') }}" />
        @hasSection('seo_override')
            @yield('seo_override')
        @else
            @stack('seo')
        @endif
        @if(!trim($__env->yieldPushContent('seo')) && !View::hasSection('seo_override'))
            @include('frontEnd.layouts.partials.seo_meta', ['pageKey' => $autoPageKey])
        @endif

        <!-- Preconnect & Google Font: Public Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

        @stack('css')
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/all.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.carousel.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/mobile-menu.css') }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/nav-drawer.css') }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/responsive.css') }}" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/modern-theme.css') }}?v={{ filemtime(public_path('frontEnd/css/modern-theme.css')) }}" />

        <!-- Non-critical CSS loaded asynchronously for faster First Contentful Paint -->
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/animate.css') }}" media="print" onload="this.media='all'" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.theme.default.min.css') }}" media="print" onload="this.media='all'" />
        <link rel="stylesheet" href="{{ asset('public/frontEnd/css/select2.min.css') }}" media="print" onload="this.media='all'" />
        <link rel="stylesheet" href="{{ asset('public/backEnd/assets/css/toastr.min.css') }}" media="print" onload="this.media='all'" />
        <noscript>
            <link rel="stylesheet" href="{{ asset('public/frontEnd/css/animate.css') }}" />
            <link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.theme.default.min.css') }}" />
            <link rel="stylesheet" href="{{ asset('public/frontEnd/css/select2.min.css') }}" />
            <link rel="stylesheet" href="{{ asset('public/backEnd/assets/css/toastr.min.css') }}" />
        </noscript>

        <!-- Dynamic Brand Theme Variables -->
        <style>
            :root {
                --brand-primary: {{ $generalsetting->primary_color ?? '#fe5200' }};
                --brand-secondary: {{ $generalsetting->secondary_color ?? '#0f172a' }};
                --header-bg: {{ $generalsetting->header_color ?? '#ffffff' }};
                --header-text: {{ $generalsetting->header_text_color ?? '#0f172a' }};
                --btn-bg: {{ $generalsetting->button_color ?? '#fe5200' }};
                --btn-text: {{ $generalsetting->button_text_color ?? '#ffffff' }};
                --footer-bg: {{ $generalsetting->footer_color ?? '#0f172a' }};
            }
        </style>

        <!-- Structured Data (Organization & WebSite SearchAction) -->
        <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@type": "WebSite",
            "name": {!! json_encode($generalsetting->name ?? config('app.name')) !!},
            "url": {!! json_encode(url('/')) !!},
            "potentialAction": {
                "@@type": "SearchAction",
                "target": {!! json_encode(route('search') . '?keyword={search_term_string}') !!},
                "query-input": "required name=search_term_string"
            }
        }
        </script>

        @include('frontEnd.layouts.partials.tracking_head')
    </head>
    <body class="sc-page-shell">
        <div id="top-nav-progress" aria-hidden="true"></div>
        @php $subtotal = Cart::instance('shopping')->subtotal(); @endphp

        <div class="mobile-menu">
            <div class="mobile-menu-logo">
                <div class="logo-image">
                    <img src="{{ asset($generalsetting->white_logo ?? '') }}" alt="{{ $generalsetting->name ?? 'Logo' }}" width="140" height="40" />
                </div>
                <div class="mobile-menu-close" role="button" aria-label="Close Menu">
                    <i class="fa fa-times"></i>
                </div>
            </div>
            @php
                $showLangSwitch = ($generalsetting->show_language_switcher ?? 1) && isset($activeLanguages) && $activeLanguages->count() > 1;
                $showCurrSwitch = ($generalsetting->show_currency_switcher ?? 1) && isset($activeCurrencies) && $activeCurrencies->count() > 1;
            @endphp
            @if($showLangSwitch || $showCurrSwitch)
            <div class="sc-mobile-switchers">
                @if($showLangSwitch)
                <div class="sc-mobile-sw-group">
                    @foreach($activeLanguages as $lang)
                    <a href="{{ route('locale.switch', $lang->code) }}" class="sc-mobile-sw-pill {{ ($activeLanguage->code ?? '') === $lang->code ? 'is-active' : '' }}">
                        @if($lang->flag)<span>{{ $lang->flag }}</span>@endif {{ strtoupper($lang->code) }}
                    </a>
                    @endforeach
                </div>
                @endif
                @if($showCurrSwitch)
                <div class="sc-mobile-sw-group">
                    @foreach($activeCurrencies as $curr)
                    <a href="{{ route('currency.switch', $curr->code) }}" class="sc-mobile-sw-pill {{ ($activeCurrency->code ?? '') === $curr->code ? 'is-active' : '' }}">
                        {{ $curr->symbol }} {{ $curr->code }}
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
            @endif
            <ul class="first-nav">
                @foreach($menucategories as $scategory)
                <li class="parent-category">
                    <a href="{{ url('category/' . $scategory->slug) }}" class="menu-category-name">
                        <img src="{{ \App\Helpers\MediaHelper::url($scategory->image) }}" alt="{{ $scategory->name }}" class="side_cat_img" width="36" height="36" loading="lazy" />
                        <span>{{ $scategory->name }}</span>
                    </a>
                    @if($scategory->subcategories->count() > 0)
                    <span class="menu-category-toggle">
                        <i class="fa fa-chevron-down"></i>
                    </span>
                    @endif
                    <ul class="second-nav" style="display: none;">
                        @foreach($scategory->subcategories as $subcategory)
                        <li class="parent-subcategory">
                            <a href="{{ url('subcategory/' . $subcategory->slug) }}" class="menu-subcategory-name">{{ $subcategory->subcategoryName }}</a>
                            @if($subcategory->childcategories->count() > 0)
                            <span class="menu-subcategory-toggle"><i class="fa fa-chevron-down"></i></span>
                            @endif
                            <ul class="third-nav" style="display: none;">
                                @foreach($subcategory->childcategories as $childcat)
                                <li class="childcategory"><a href="{{ url('products/' . $childcat->slug) }}" class="menu-childcategory-name">{{ $childcat->childcategoryName }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                        @endforeach
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>

        <header id="navbar_top">
            @if(($generalsetting->show_announcement_bar ?? 1) && isset($announcement) && $announcement->status == 1 && !empty($announcement->text))
            <div class="header-announcement-bar" style="background-color: {{ $announcement->bg_color ?? '#fe5200' }}; color: {{ $announcement->text_color ?? '#ffffff' }};">
                <div class="header-announcement-track">
                    <span class="header-announcement-text">{{ $announcement->text }}</span>
                </div>
            </div>
            @endif
            @if(($generalsetting->show_top_utility_bar ?? 1) && (($contact && ($contact->hotline || $contact->phone || $contact->email)) || $showLangSwitch || $showCurrSwitch))
            <div class="sc-top-utility-bar d-none d-lg-block">
                <div class="container">
                    <div class="sc-utility-inner">
                        <div class="sc-utility-left">
                            @if($contact && ($contact->hotline || $contact->phone))
                            <a href="tel:{{ $contact->hotline ?: $contact->phone }}" class="sc-utility-contact">
                                <i class="fa-solid fa-phone-volume"></i> {{ $contact->hotline ?: $contact->phone }}
                            </a>
                            @endif
                            @if($contact && ($contact->hotline || $contact->phone) && $contact->email)
                            <span class="sc-utility-sep">|</span>
                            @endif
                            @if($contact && $contact->email)
                            <a href="mailto:{{ $contact->email }}" class="sc-utility-contact">
                                <i class="fa-regular fa-envelope"></i> {{ $contact->email }}
                            </a>
                            @endif
                        </div>
                        <div class="sc-utility-right">
                            @if($showLangSwitch)
                            <div class="sc-switcher-dropdown">
                                <button type="button" class="sc-switcher-btn js-switcher-toggle" aria-expanded="false">
                                    @if(!empty($activeLanguage->flag))<span>{{ $activeLanguage->flag }}</span>@else<i class="fa-solid fa-globe"></i>@endif
                                    <span>{{ $activeLanguage->native_name ?? $activeLanguage->name ?? 'English' }}</span>
                                    <i class="fa-solid fa-chevron-down sc-sw-caret"></i>
                                </button>
                                <div class="sc-switcher-menu">
                                    @foreach($activeLanguages as $lang)
                                    <a href="{{ route('locale.switch', $lang->code) }}" class="sc-switcher-item {{ ($activeLanguage->code ?? '') === $lang->code ? 'is-active' : '' }}">
                                        <span>@if($lang->flag){{ $lang->flag }} @endif{{ $lang->native_name ?: $lang->name }}</span>
                                        <small>{{ strtoupper($lang->code) }}</small>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            @if($showCurrSwitch)
                            <div class="sc-switcher-dropdown">
                                <button type="button" class="sc-switcher-btn js-switcher-toggle" aria-expanded="false">
                                    <span class="sc-curr-sym">{{ $activeCurrency->symbol ?? '$' }}</span>
                                    <span>{{ $activeCurrency->code ?? 'BDT' }}</span>
                                    <i class="fa-solid fa-chevron-down sc-sw-caret"></i>
                                </button>
                                <div class="sc-switcher-menu">
                                    @foreach($activeCurrencies as $curr)
                                    <a href="{{ route('currency.switch', $curr->code) }}" class="sc-switcher-item {{ ($activeCurrency->code ?? '') === $curr->code ? 'is-active' : '' }}">
                                        <span><strong>{{ $curr->symbol }}</strong> {{ $curr->name }}</span>
                                        <small>{{ $curr->code }}</small>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <div class="mobile-header sticky">
                <div class="mobile-logo">
                    <div class="menu-bar">
                        <a class="toggle" aria-label="Open menu">
                            <i class="fa-solid fa-bars"></i>
                        </a>
                    </div>
                    <div class="menu-logo">
                        <a href="{{ route('home') }}"><img src="{{ asset($generalsetting->white_logo ?? '') }}" alt="{{ $generalsetting->name ?? 'Store Logo' }}" width="130" height="38" /></a>
                    </div>
                    <div class="menu-bag">
                        <a href="{{ route('customer.checkout') }}" aria-label="{{ gh_t('Shopping Cart') }}">
                            <p class="margin-shopping">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span class="mobilecart-qty">{{ Cart::instance('shopping')->count() }}</span>
                            </p>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mobile-search">
                <form action="{{ route('search') }}" method="GET" class="site-search-form">
                    <input type="text" placeholder="{{ gh_t('Search Product...') }}" value="{{ request('keyword') }}" class="msearch_keyword msearch_click" name="keyword" autocomplete="off" aria-label="{{ gh_t('Search Product...') }}" />
                    <button type="submit" aria-label="Search"><i data-feather="search"></i></button>
                </form>
                <div class="search_result"></div>
            </div>

            <div class="main-header">
                <div class="logo-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="logo-header">
                                    <div class="main-logo">
                                        <a href="{{ route('home') }}"><img src="{{ asset($generalsetting->white_logo ?? '') }}" alt="{{ $generalsetting->name ?? 'Store Logo' }}" width="160" height="48" /></a>
                                    </div>
                                    <div class="main-search">
                                        <form action="{{ route('search') }}" method="GET" class="site-search-form">
                                            <input type="text" placeholder="{{ gh_t('Search Product...') }}" value="{{ request('keyword') }}" class="search_keyword search_click" name="keyword" autocomplete="off" aria-label="{{ gh_t('Search Product...') }}" />
                                            <button type="submit" aria-label="Search">
                                                <i data-feather="search"></i>
                                            </button>
                                        </form>
                                        <div class="search_result"></div>
                                    </div>
                                    <div class="header-list-items">
                                        <ul>
                                            <li class="track_btn">
                                                <a href="{{ route('customer.order_track') }}"> <i class="fa fa-truck"></i><span>{{ gh_t('Track Order') }}</span></a>
                                            </li>
                                            @if(Auth::guard('customer')->check())
                                            <li class="for_order sc-header-account-li">
                                                <a href="{{ route('customer.account') }}" class="sc-account-pill" title="{{ gh_t('Customer Panel') }}">
                                                    <span class="sc-account-avatar">{{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}</span>
                                                    <span>{{ gh_t('Dashboard') }}</span>
                                                    <i class="fa-solid fa-chevron-down sc-acct-caret"></i>
                                                </a>
                                                <div class="sc-header-account-menu">
                                                    <div class="sc-acct-head">
                                                        <div class="sc-acct-head-avatar">{{ strtoupper(substr(Auth::guard('customer')->user()->name, 0, 1)) }}</div>
                                                        <div class="sc-acct-head-meta">
                                                            <strong>{{ Auth::guard('customer')->user()->name }}</strong>
                                                            <small>{{ Auth::guard('customer')->user()->phone }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="sc-acct-links">
                                                        <a href="{{ route('customer.account') }}"><i class="fa-solid fa-gauge-high"></i><span>{{ gh_t('Dashboard') }}</span></a>
                                                        <a href="{{ route('customer.orders') }}"><i class="fa-solid fa-bag-shopping"></i><span>{{ gh_t('My Orders') }}</span></a>
                                                        <a href="{{ route('customer.profile_edit') }}"><i class="fa-regular fa-pen-to-square"></i><span>{{ gh_t('Edit Profile') }}</span></a>
                                                        <a href="{{ route('customer.logout') }}" class="text-danger sc-acct-logout" onclick="event.preventDefault(); document.getElementById('hdr-cust-logout').submit();"><i class="fa-solid fa-right-from-bracket"></i><span>{{ gh_t('Logout') }}</span></a>
                                                    </div>
                                                    <form id="hdr-cust-logout" action="{{ route('customer.logout') }}" method="POST" class="d-none">@csrf</form>
                                                </div>
                                            </li>
                                            @elseif(Auth::guard('web')->check())
                                            <li class="for_order sc-header-account-li">
                                                <a href="{{ route('dashboard') }}" class="sc-account-pill" title="{{ gh_t('Dashboard') }}">
                                                    <span class="sc-account-avatar">{{ strtoupper(substr(Auth::guard('web')->user()->name, 0, 1)) }}</span>
                                                    <span>Admin Panel</span>
                                                    <i class="fa-solid fa-chevron-down sc-acct-caret"></i>
                                                </a>
                                                <div class="sc-header-account-menu">
                                                    <div class="sc-acct-head">
                                                        <div class="sc-acct-head-avatar">{{ strtoupper(substr(Auth::guard('web')->user()->name, 0, 1)) }}</div>
                                                        <div class="sc-acct-head-meta">
                                                            <strong>{{ Auth::guard('web')->user()->name }}</strong>
                                                            <small>Administrator</small>
                                                        </div>
                                                    </div>
                                                    <div class="sc-acct-links">
                                                        <a href="{{ route('dashboard') }}"><i class="fa-solid fa-gauge-high"></i><span>{{ gh_t('Dashboard') }}</span></a>
                                                        <a href="{{ route('admin.orders', ['slug' => 'all']) }}"><i class="fa-solid fa-bag-shopping"></i><span>Orders</span></a>
                                                        <a href="{{ route('products.index') }}"><i class="fa-solid fa-box"></i><span>Products</span></a>
                                                        <a href="{{ route('settings.index') }}"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
                                                    </div>
                                                </div>
                                            </li>
                                            @else
                                            <li class="for_order">
                                                <a href="{{ route('customer.login') }}">
                                                    <i class="fa-regular fa-user"></i>
                                                    <span>{{ gh_t('Login / Sign Up') }}</span>
                                                </a>
                                            </li>
                                            @endif

                                            <li class="cart-dialog" id="cart-qty">
                                                @include('frontEnd.layouts.partials.cart_dropdown')
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="menu-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="sc-category-bar">
                                    <ul>
                                        @foreach ($menucategories as $scategory)
                                        <li class="sc-nav-item">
                                            <a href="{{ url('category/' . $scategory->slug) }}">
                                                <span class="cat_head">{{ $scategory->name }}</span>
                                                @if ($scategory->subcategories->count() > 0)
                                                <i class="fa-solid fa-angle-down cat_down"></i>
                                                @endif
                                            </a>
                                            @if($scategory->subcategories->count() > 0)
                                            <ul class="sc-sub-dropdown">
                                                @foreach ($scategory->subcategories as $subcat)
                                                <li class="sc-sub-item cat_list_hover">
                                                    <a href="{{ url('subcategory/' . $subcat->slug) }}">
                                                        <span>{{ Str::limit($subcat->subcategoryName, 25) }}</span>
                                                        @if($subcat->childcategories->count() > 0)<i class="fa-solid fa-chevron-right cat_down"></i>@endif
                                                    </a>
                                                    @if($subcat->childcategories->count() > 0)
                                                    <ul class="sc-child-dropdown">
                                                        @foreach($subcat->childcategories as $childcat)
                                                        <li class="sc-child-item">
                                                            <a href="{{ url('products/' . $childcat->slug) }}">{{ $childcat->childcategoryName }}</a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                    @endif
                                                </li>
                                                @endforeach
                                            </ul>
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                    <div class="nav-quick-badges d-none d-xl-flex">
                                        <a href="{{ route('hotdeals') }}" class="nav-quick-pill"><i class="fa-solid fa-fire"></i> {{ gh_t('Hot Deals') }}</a>
                                        <a href="{{ route('offers') }}" class="nav-quick-pill"><i class="fa-solid fa-tag"></i> {{ gh_t('Offers') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main id="content">
            @yield('content')
        </main>

        <footer>
            <div class="footer-top">
                <div class="container">
                    <div class="row gy-4">
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="footer-about">
                                <a href="{{ route('home') }}" class="footer-brand-link">
                                    <img src="{{ asset($generalsetting->white_logo ?? '') }}" alt="{{ $generalsetting->name ?? 'Logo' }}" width="150" height="45" loading="lazy" />
                                </a>
                                @if($contact)
                                <p class="footer-address">{{ $contact->address }}</p>
                                <a href="tel:{{ $contact->hotline ?: $contact->phone }}" class="footer-hotlint">
                                    <i class="fa-solid fa-phone-volume"></i> {{ $contact->hotline ?: $contact->phone }}
                                </a>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-6">
                            <div class="footer-menu">
                                <ul>
                                    <li class="title"><a>{{ gh_t('Useful Link') }}</a></li>
                                    <li><a href="{{ route('contact') }}">{{ gh_t('Contact Us') }}</a></li>
                                    @foreach($pages as $page)
                                    <li><a href="{{ route('page', ['slug' => $page->slug]) }}">{{ $page->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 col-6">
                            <div class="footer-menu">
                                <ul>
                                    <li class="title"><a>{{ gh_t('Link') }}</a></li>
                                    @foreach($pagesright as $key => $value)
                                    <li><a href="{{ route('page', ['slug' => $value->slug]) }}">{{ $value->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <div class="footer-menu">
                                <ul>
                                    <li class="title stay_conn"><a>{{ gh_t('Stay Connected') }}</a></li>
                                </ul>
                                <ul class="social_link">
                                    @foreach($socialicons as $value)
                                    <li class="social_list">
                                        <a class="mobile-social-link" href="{{ $value->link }}" target="_blank" rel="noopener noreferrer" aria-label="Social link"><i class="{{ $value->icon }}"></i></a>
                                    </li>
                                    @endforeach
                                </ul>
                                <div class="d_app">
                                    <h2>{{ gh_t('Download App') }}</h2>
                                    <a href="{{ route('home') }}">
                                        <img src="{{ asset('public/frontEnd/images/app-download.png') }}" alt="{{ gh_t('Download App') }}" width="150" height="44" loading="lazy" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="copyright">
                                <p>Copyright © {{ date('Y') }} {{ $generalsetting->name ?? config('app.name') }}. {{ gh_t('All rights reserved.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        @php
            $showSupportWidget = $contact ? (bool) ($contact->show_support_widget ?? true) : true;
            $showWhatsapp = $contact ? (bool) ($contact->show_whatsapp ?? true) : true;
            $showMessenger = $contact ? (bool) ($contact->show_messenger ?? true) : true;
            $showCall = $contact ? (bool) ($contact->show_call ?? true) : true;

            $fallbackPhone = trim((string) ($contact?->hotline ?: ($contact?->phone ?? '')));
            $rawWhatsapp = trim((string) ($contact?->whatsapp_number ?: $fallbackPhone));
            $waNumber = preg_replace('/[^0-9]/', '', $rawWhatsapp);
            if (strlen($waNumber) === 11 && str_starts_with($waNumber, '0')) {
                $waNumber = '88' . $waNumber;
            }
            $whatsappLabel = trim((string) ($contact?->whatsapp_label ?: 'WhatsApp'));

            $rawMessenger = trim((string) ($contact?->messenger_link ?? ''));
            if ($rawMessenger !== '') {
                if (str_starts_with(strtolower($rawMessenger), 'http')) {
                    $messengerLink = $rawMessenger;
                } else {
                    $messengerLink = 'https://m.me/' . ltrim($rawMessenger, '@/');
                }
            } else {
                $fbLink = collect($socialicons ?? [])->first(fn($s) => str_contains(strtolower($s->link ?? ''), 'facebook.com'))?->link ?? '';
                if ($fbLink !== '' && str_contains(strtolower($fbLink), 'facebook.com/')) {
                    $slug = trim(parse_url($fbLink, PHP_URL_PATH) ?? '', '/');
                    $messengerLink = $slug ? 'https://m.me/' . $slug : $fbLink;
                } else {
                    $messengerLink = $fbLink;
                }
            }
            $messengerLabel = trim((string) ($contact?->messenger_label ?: 'Messenger'));

            $callNumber = trim((string) ($contact?->call_number ?: $fallbackPhone));
            $callLabel = trim((string) ($contact?->call_label ?: $callNumber));

            $hasWhatsappBtn = $showWhatsapp && $waNumber !== '';
            $hasMessengerBtn = $showMessenger && $messengerLink !== '';
            $hasCallBtn = $showCall && $callNumber !== '';
            $hasAnySupportChannel = $hasWhatsappBtn || $hasMessengerBtn || $hasCallBtn;
        @endphp

        <nav class="footer_nav" aria-label="Mobile Bottom Navigation">
            <ul>
                <li>
                    <a class="toggle" href="javascript:void(0);">
                        <span class="nav-icon-wrap"><i class="fa-solid fa-layer-group"></i></span>
                        <span>{{ gh_t('Category') }}</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('hotdeals', 'offers') ? 'is-active' : '' }}">
                    <a href="{{ route('hotdeals') }}">
                        <span class="nav-icon-wrap"><i class="fa-solid fa-fire"></i></span>
                        <span>{{ gh_t('Hot Deals') }}</span>
                    </a>
                </li>
                <li class="mobile_home {{ request()->routeIs('home') ? 'is-active' : '' }}">
                    <a href="{{ route('home') }}">
                        <span class="nav-icon-wrap"><i class="fa-solid fa-house"></i></span>
                        <span>{{ gh_t('Home') }}</span>
                    </a>
                </li>
                <li class="{{ request()->routeIs('customer.checkout', 'cart.show') ? 'is-active' : '' }}">
                    <a href="{{ route('customer.checkout') }}">
                        <span class="nav-icon-wrap">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <b class="mobilecart-qty mobile-tab-badge">{{ Cart::instance('shopping')->count() }}</b>
                        </span>
                        <span>{{ gh_t('Cart') }}</span>
                    </a>
                </li>
                @if(Auth::guard('customer')->check())
                <li class="{{ request()->routeIs('customer.account', 'customer.orders') ? 'is-active' : '' }}">
                    <a href="{{ route('customer.account') }}">
                        <span class="nav-icon-wrap"><i class="fa-solid fa-gauge-high"></i></span>
                        <span>{{ gh_t('Dashboard') }}</span>
                    </a>
                </li>
                @elseif(Auth::guard('web')->check())
                <li>
                    <a href="{{ route('dashboard') }}">
                        <span class="nav-icon-wrap"><i class="fa-solid fa-gauge-high"></i></span>
                        <span>Admin</span>
                    </a>
                </li>
                @else
                <li class="{{ request()->routeIs('customer.login', 'customer.register') ? 'is-active' : '' }}">
                    <a href="{{ route('customer.login') }}">
                        <span class="nav-icon-wrap"><i class="fa-regular fa-user"></i></span>
                        <span>{{ gh_t('Login') }}</span>
                    </a>
                </li>
                @endif
            </ul>
        </nav>

        @if($showSupportWidget && $hasAnySupportChannel)
        <div class="sc-support-widget" id="scSupportWidget">
            <div class="sc-support-actions" id="scSupportActions" aria-hidden="true">
                @if($hasWhatsappBtn)
                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="sc-support-item" aria-label="Chat on {{ $whatsappLabel }}">
                    <span class="sc-support-label">{{ $whatsappLabel }}</span>
                    <span class="sc-support-btn sc-btn-whatsapp"><i class="fa-brands fa-whatsapp"></i></span>
                </a>
                @endif
                @if($hasMessengerBtn)
                <a href="{{ $messengerLink }}" target="_blank" rel="noopener noreferrer" class="sc-support-item" aria-label="Chat on {{ $messengerLabel }}">
                    <span class="sc-support-label">{{ $messengerLabel }}</span>
                    <span class="sc-support-btn sc-btn-messenger"><i class="fa-brands fa-facebook-messenger"></i></span>
                </a>
                @endif
                @if($hasCallBtn)
                <a href="tel:{{ $callNumber }}" class="sc-support-item" aria-label="Call {{ $callLabel }}">
                    <span class="sc-support-label">{{ $callLabel }}</span>
                    <span class="sc-support-btn sc-btn-phone"><i class="fa-solid fa-phone"></i></span>
                </a>
                @endif
            </div>
            <button type="button" class="sc-support-toggle" id="scSupportToggle" aria-expanded="false" aria-label="Toggle support channels">
                <i class="fa-solid fa-headset icon-open"></i>
                <i class="fa-solid fa-xmark icon-close"></i>
            </button>
        </div>
        @endif

        <div class="scrolltop">
            <div class="scroll"><i class="fa fa-angle-up"></i></div>
        </div>

        <div id="custom-modal"></div>
        <div id="page-overlay"></div>
        <div id="loading" role="status" aria-live="polite" aria-label="Loading">
            <div class="loader-card">
                @include('partials.dual_loader_svg', ['size' => 56, 'outerColor' => 'var(--brand-primary, #fe5200)', 'innerColor' => '#0f172a'])
            </div>
        </div>

        <script src="{{ asset('public/frontEnd/js/jquery-3.6.3.min.js') }}"></script>
        <script src="{{ asset('public/frontEnd/js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('public/frontEnd/js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('public/frontEnd/js/mobile-menu.js') }}"></script>
        <script src="{{ asset('public/frontEnd/js/nav-drawer.js') }}"></script>
        <script src="{{ asset('public/frontEnd/js/mobile-menu-init.js') }}"></script>
        <script src="{{ asset('public/frontEnd/js/wow.min.js') }}" defer></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js" defer></script>
        <script src="{{ asset('public/backEnd/assets/js/toastr.min.js') }}"></script>
        {!! Toastr::message() !!} @stack('script')

        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var ghLoaderTimer = null;
            function showLoader() {
                $("#loading").addClass("is-visible");
                $("#content").addClass("ui-transitioning");
                clearTimeout(ghLoaderTimer);
                ghLoaderTimer = setTimeout(hideLoader, 9000);
            }

            function hideLoader() {
                clearTimeout(ghLoaderTimer);
                $("#loading").removeClass("is-visible");
                $("#content").removeClass("ui-transitioning");
            }

            $(document).ready(function () {
                if (typeof feather !== "undefined") { feather.replace(); }
                if (typeof WOW === "function") { new WOW().init(); }
            });

            window.addEventListener("pageshow", function () {
                hideLoader();
            });

            $(document).on("submit", "form", function () {
                if (!$(this).hasClass("no-loader")) {
                    showLoader("Updating...");
                }
            });

            $(document).on("click", "a[href]", function (e) {
                var $el = $(this);
                var href = $el.attr("href") || "";
                if (
                    !href ||
                    href.startsWith("#") ||
                    href.startsWith("javascript:") ||
                    href.startsWith("tel:") ||
                    href.startsWith("mailto:") ||
                    $el.attr("target") === "_blank" ||
                    $el.is("[download], [data-bs-toggle], [data-toggle]") ||
                    $el.hasClass("no-loader") ||
                    e.ctrlKey || e.metaKey || e.shiftKey || e.which === 2
                ) {
                    return;
                }
                try {
                    var targetUrl = new URL(this.href, window.location.origin);
                    if (targetUrl.origin !== window.location.origin) return;
                } catch (err) {
                    return;
                }
                showLoader("Loading page...");
            });

            // Global placeholder fallback for missing or broken images
            (function () {
                var DEFAULT_IMG = "{{ asset('public/uploads/default/no-image.png') }}";
                var DEFAULT_AVATAR = "{{ asset('public/uploads/default/avatar.png') }}";
                function fallbackFor(img) {
                    var cls = (img.className || '') + ' ' + ((img.parentElement && img.parentElement.className) || '');
                    return /(rounded-circle|avatar|customer-img|user|notify-icon)/i.test(cls) ? DEFAULT_AVATAR : DEFAULT_IMG;
                }
                window.addEventListener("error", function (e) {
                    var el = e.target;
                    if (el && el.tagName === "IMG" && !el.dataset.fbApplied) {
                        el.dataset.fbApplied = "1";
                        el.src = fallbackFor(el);
                    }
                }, true);
            })();

            // Global Empty State ("Data Not Found" + emoji) for empty frontend tables
            $(function () {
                var EMPTY_HTML = '<div class="sc-empty-state"><span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span><h5 class="sc-empty-title">Data Not Found</h5><p class="sc-empty-desc">No records found right now.</p></div>';
                $('table').not('.cart_table').each(function () {
                    var $tbl = $(this);
                    var $tbody = $tbl.find('tbody').first();
                    if ($tbody.length && !$tbody.is('[data-no-auto-empty]') && $tbody.children('tr').length === 0) {
                        var cols = Math.max(1, $tbl.find('thead th, thead td').length || 1);
                        $tbody.html('<tr class="sc-empty-row"><td colspan="' + cols + '">' + EMPTY_HTML + '</td></tr>');
                    }
                });
            });

            // Hover & touchstart prefetch for instant perceived navigation
            (function () {
                var prefetched = {};
                function prefetchUrl(el) {
                    if (!el || !el.href) return;
                    var href = el.getAttribute("href") || "";
                    if (!href || href.startsWith("#") || href.startsWith("javascript:") || href.startsWith("tel:") || href.startsWith("mailto:") || el.target === "_blank") return;
                    try {
                        var url = new URL(el.href, window.location.origin);
                        if (url.origin !== window.location.origin || url.href === window.location.href || prefetched[url.href]) return;
                        if (/\/(logout|add-to-cart|cart\/)/i.test(url.pathname)) return;
                        prefetched[url.href] = true;
                        var link = document.createElement("link");
                        link.rel = "prefetch";
                        link.as = "document";
                        link.href = url.href;
                        document.head.appendChild(link);
                    } catch (err) {}
                }
                document.addEventListener("mouseenter", function (e) {
                    var a = e.target && e.target.closest ? e.target.closest("a[href]") : null;
                    if (a) prefetchUrl(a);
                }, true);
                document.addEventListener("touchstart", function (e) {
                    var a = e.target && e.target.closest ? e.target.closest("a[href]") : null;
                    if (a) prefetchUrl(a);
                }, { passive: true, capture: true });
            })();

            $(document).on("click", ".quick_view", function () {
                var id = $(this).data("id");
                if (!id) return;
                showLoader();
                $.ajax({
                    type: "GET",
                    data: { id: id },
                    url: "{{ route('quickview') }}",
                    success: function (data) {
                        if (data) {
                            $("#custom-modal").html(data).show();
                            $("#page-overlay").show();
                        }
                    },
                    complete: function () {
                        hideLoader();
                    }
                });
            });

            @php
                $ghCurrCode = gh_currency_code();
                $ghCurrSym = gh_currency_symbol();
                $ghCurrRate = (float) ($activeCurrency->exchange_rate ?? 1);
                $ghI18nData = [
                    'popularRightNow' => gh_t('Popular Right Now'),
                    'refresh' => gh_t('Refresh'),
                    'searchHistory' => gh_t('Search history'),
                    'clearHistory' => gh_t('Clear History'),
                    'loadingPopular' => gh_t('Loading popular searches...'),
                    'selectOption' => gh_t('Select..'),
                    'cartAddedTitle' => gh_t('Success'),
                    'cartAddedMsg' => gh_t('Product added to cart successfully'),
                    'mobileMenuTitle' => gh_t('Categories'),
                    'removeLabel' => gh_t('Remove'),
                ];
            @endphp
            window.scCurrencyCode = @json($ghCurrCode);
            window.scCurrencySymbol = @json($ghCurrSym);
            window.scCurrencyRate = {{ $ghCurrRate > 0 ? $ghCurrRate : 1 }};
            window.scI18n = @json($ghI18nData);

            $(document).on("click", ".js-switcher-toggle", function (e) {
                e.stopPropagation();
                var $dd = $(this).closest(".sc-switcher-dropdown");
                $(".sc-switcher-dropdown").not($dd).removeClass("is-open").find(".js-switcher-toggle").attr("aria-expanded", "false");
                var open = $dd.toggleClass("is-open").hasClass("is-open");
                $(this).attr("aria-expanded", open ? "true" : "false");
            });

            $(document).on("click", ".addcartbutton[data-id]", function () {
                var id = $(this).data("id");
                var qty = 1;
                if (!id) return;
                showLoader();
                $.ajax({
                    type: "POST",
                    url: "{{ url('add-to-cart') }}/" + id + "/" + qty,
                    dataType: "json",
                    success: function (data) {
                        if (data) {
                            toastr.success(window.scI18n.cartAddedMsg, window.scI18n.cartAddedTitle);
                            cart_count();
                            mobile_cart();
                        }
                    },
                    complete: function () { hideLoader(); }
                });
            });

            $(document).on("click", ".cart_store", function (e) {
                if ($(this).closest("form").length && $(this).attr("type") === "submit") {
                    return;
                }
                e.preventDefault();
                var $btn = $(this);
                var $scope = $btn.closest("form").length ? $btn.closest("form") : $btn.parent();
                var id = $btn.data("id");
                var qty = Math.max(1, parseInt($scope.find('input[name="qty"], input').first().val(), 10) || 1);
                if (!id) return;
                showLoader();
                $.ajax({
                    type: "POST",
                    data: { id: id, qty: qty },
                    url: "{{ route('cart.store') }}",
                    success: function () {
                        toastr.success(window.scI18n.cartAddedMsg, window.scI18n.cartAddedTitle);
                        cart_count();
                        mobile_cart();
                        if ($btn.closest("#custom-modal").length) {
                            $("#custom-modal").hide();
                            $("#page-overlay").hide();
                        }
                    },
                    complete: function () { hideLoader(); }
                });
            });

            $(document).on("click", ".cart_remove", function () {
                var id = $(this).data("id");
                if (!id) return;
                showLoader();
                $.ajax({
                    type: "POST",
                    data: { id: id },
                    url: "{{ route('cart.remove') }}",
                    success: function (data) {
                        if (data) {
                            if ($(".cartlist").length) {
                                $(".cartlist").html(data);
                            } else if ($("#cartlist").length) {
                                window.location.reload();
                                return;
                            }
                            cart_count();
                            mobile_cart();
                            cart_summary();
                        }
                    },
                    complete: function () { hideLoader(); }
                });
            });

            $(document).on("click", ".cart_increment", function () {
                var id = $(this).data("id");
                if (!id) return;
                showLoader();
                $.ajax({
                    type: "POST",
                    data: { id: id },
                    url: "{{ route('cart.increment') }}",
                    success: function (data) {
                        if (data) {
                            if ($(".cartlist").length) {
                                $(".cartlist").html(data);
                            } else if ($("#cartlist").length) {
                                window.location.reload();
                                return;
                            }
                            cart_count();
                            mobile_cart();
                        }
                    },
                    complete: function () { hideLoader(); }
                });
            });

            $(document).on("click", ".cart_decrement", function () {
                var id = $(this).data("id");
                if (!id) return;
                showLoader();
                $.ajax({
                    type: "POST",
                    data: { id: id },
                    url: "{{ route('cart.decrement') }}",
                    success: function (data) {
                        if (data) {
                            if ($(".cartlist").length) {
                                $(".cartlist").html(data);
                            } else if ($("#cartlist").length) {
                                window.location.reload();
                                return;
                            }
                            cart_count();
                            mobile_cart();
                        }
                    },
                    complete: function () { hideLoader(); }
                });
            });

            function cart_count() {
                $.ajax({
                    type: "GET",
                    url: "{{ route('cart.count') }}",
                    success: function (data) {
                        if (data) { $("#cart-qty").html(data); } else { $("#cart-qty").empty(); }
                        if (typeof feather !== "undefined") { feather.replace(); }
                    }
                });
            }

            function mobile_cart() {
                $.ajax({
                    type: "GET",
                    url: "{{ route('mobile.cart.count') }}",
                    success: function (data) {
                        if (data) { $(".mobilecart-qty").html(data); } else { $(".mobilecart-qty").empty(); }
                    }
                });
            }

            $(document).on("submit", ".js-coupon-apply-form, .js-coupon-remove-form", function (e) {
                if (!$(".cartlist").length) {
                    return;
                }
                e.preventDefault();
                var $form = $(this);
                showLoader();
                $.ajax({
                    type: "POST",
                    url: $form.attr("action"),
                    data: $form.serialize(),
                    dataType: "json",
                    success: function (res) {
                        if (res && res.cart_html) {
                            $(".cartlist").html(res.cart_html);
                        }
                        if (res && res.message) {
                            toastr.success(res.message);
                        }
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : "Unable to update coupon.";
                        toastr.error(msg);
                    },
                    complete: function () { hideLoader(); }
                });
            });

            function cart_summary() {
                $.ajax({
                    type: "GET",
                    url: "{{ route('shipping.charge') }}",
                    dataType: "html",
                    success: function (response) {
                        $(".cart-summary").html(response);
                    }
                });
            }

            var searchTimer = null;
            var cachedPopularTerms = null;
            var SEARCH_HISTORY_KEY = "sc_search_history_v1";
            var SEARCH_URL = "{{ route('search') }}";
            var SUGGESTIONS_URL = "{{ route('search.suggestions') }}";

            function escapeHtml(str) {
                return String(str).replace(/[&<>"']/g, function (m) {
                    return { "&": "&amp;", "<": "&lt;", ">": "&gt;", "\"": "&quot;", "'": "&#39;" }[m];
                });
            }

            function getSearchHistory() {
                try {
                    var items = JSON.parse(localStorage.getItem(SEARCH_HISTORY_KEY) || "[]");
                    return Array.isArray(items) ? items : [];
                } catch (e) {
                    return [];
                }
            }

            function saveSearchHistory(term) {
                term = $.trim(term || "");
                if (!term) return;
                var list = getSearchHistory().filter(function (item) {
                    return item.toLowerCase() !== term.toLowerCase();
                });
                list.unshift(term);
                localStorage.setItem(SEARCH_HISTORY_KEY, JSON.stringify(list.slice(0, 8)));
            }

            function removeSearchHistoryItem(term) {
                var list = getSearchHistory().filter(function (item) {
                    return item.toLowerCase() !== term.toLowerCase();
                });
                localStorage.setItem(SEARCH_HISTORY_KEY, JSON.stringify(list));
            }

            function renderSuggestionsDropdown($container, popularTerms) {
                var history = getSearchHistory();
                var html = '<div class="search-dropdown-card">';

                // Popular Right Now Section
                html += '<div class="search-panel-section">';
                html += '<div class="search-panel-header">';
                html += '<span class="search-section-label">' + escapeHtml(window.scI18n.popularRightNow) + '</span>';
                html += '<button type="button" class="search-panel-action js-refresh-popular"><i class="fa-solid fa-arrows-rotate"></i> ' + escapeHtml(window.scI18n.refresh) + '</button>';
                html += '</div>';
                html += '<div class="popular-tags-wrap">';
                if (popularTerms && popularTerms.length) {
                    popularTerms.forEach(function (term, idx) {
                        var isHot = idx < 2;
                        html += '<a href="' + SEARCH_URL + '?keyword=' + encodeURIComponent(term) + '" class="popular-tag-pill ' + (isHot ? 'is-hot' : '') + ' js-suggestion-link" data-term="' + escapeHtml(term) + '">';
                        if (isHot) html += '<span aria-hidden="true">🔥</span>';
                        html += escapeHtml(term) + '</a>';
                    });
                } else {
                    html += '<span class="text-muted" style="font-size:12.5px;">' + escapeHtml(window.scI18n.loadingPopular) + '</span>';
                }
                html += '</div></div>';

                // Search History Section
                if (history.length > 0) {
                    html += '<div class="search-panel-section">';
                    html += '<div class="search-panel-header">';
                    html += '<span class="search-section-label">' + escapeHtml(window.scI18n.searchHistory) + '</span>';
                    html += '<button type="button" class="search-panel-action js-clear-history">' + escapeHtml(window.scI18n.clearHistory) + '</button>';
                    html += '</div>';
                    html += '<ul class="search-history-list">';
                    history.forEach(function (term) {
                        html += '<li class="search-history-item js-history-pick" data-term="' + escapeHtml(term) + '">';
                        html += '<span class="search-history-left"><i class="fa-solid fa-clock-rotate-left"></i><span>' + escapeHtml(term) + '</span></span>';
                        html += '<button type="button" class="search-history-remove js-remove-history" data-term="' + escapeHtml(term) + '" aria-label="' + escapeHtml(window.scI18n.removeLabel) + '"><i class="fa-solid fa-xmark"></i></button>';
                        html += '</li>';
                    });
                    html += '</ul></div>';
                }

                html += '</div>';
                $container.html(html).addClass("is-open");
            }

            function openPopularPanel($container, forceRefresh) {
                var alreadyShowingPopular = $container.hasClass("is-open") && $container.data("mode") === "popular";
                if (cachedPopularTerms && !forceRefresh) {
                    if (!alreadyShowingPopular) {
                        renderSuggestionsDropdown($container, cachedPopularTerms);
                        $container.data("mode", "popular");
                    }
                    return;
                }
                if (!alreadyShowingPopular) {
                    renderSuggestionsDropdown($container, cachedPopularTerms || []);
                    $container.data("mode", "popular");
                }
                if ($container.data("loadingPopular")) return;
                $container.data("loadingPopular", true);
                $.ajax({
                    type: "GET",
                    url: SUGGESTIONS_URL,
                    data: forceRefresh ? { refresh: 1 } : {},
                    success: function (res) {
                        if (res && Array.isArray(res.popular)) {
                            cachedPopularTerms = res.popular;
                            if ($container.data("mode") === "popular") {
                                renderSuggestionsDropdown($container, cachedPopularTerms);
                            }
                        }
                    },
                    complete: function () {
                        $container.data("loadingPopular", false);
                    }
                });
            }

            $(".search_click, .msearch_click").on("focus", function () {
                var $input = $(this);
                var $box = $input.closest(".main-search, .mobile-search").find(".search_result");
                var val = $.trim($input.val());
                if (val === "") {
                    openPopularPanel($box, false);
                } else if ($box.children().length) {
                    $box.addClass("is-open");
                }
            });

            $(".search_click, .msearch_click").on("click", function () {
                var $input = $(this);
                var $box = $input.closest(".main-search, .mobile-search").find(".search_result");
                if (!$box.hasClass("is-open")) {
                    var val = $.trim($input.val());
                    if (val === "") {
                        openPopularPanel($box, false);
                    } else if ($box.children().length) {
                        $box.addClass("is-open");
                    }
                }
            });

            $(".search_click, .msearch_click").on("input", function () {
                var $input = $(this);
                var $box = $input.closest(".main-search, .mobile-search").find(".search_result");
                var keyword = $.trim($input.val());
                clearTimeout(searchTimer);

                if (keyword === "") {
                    $box.data("mode", "popular");
                    openPopularPanel($box, false);
                    return;
                }

                $box.data("mode", "results");
                searchTimer = setTimeout(function () {
                    $.ajax({
                        type: "GET",
                        data: { keyword: keyword },
                        url: "{{ route('livesearch') }}",
                        success: function (products) {
                            if ($.trim($input.val()) !== keyword) return;
                            if (products) {
                                var $existing = $box.find(".search-dropdown-card");
                                if ($box.hasClass("is-open") && $existing.length) {
                                    $existing.html(products);
                                } else {
                                    $box.html('<div class="search-dropdown-card">' + products + '</div>').addClass("is-open");
                                }
                            } else {
                                $box.empty().removeClass("is-open");
                            }
                        }
                    });
                }, 220);
            });

            $(document).on("submit", ".site-search-form", function () {
                var term = $(this).find("input[name='keyword']").val();
                saveSearchHistory(term);
            });

            $(document).on("click", ".js-suggestion-link", function () {
                saveSearchHistory($(this).data("term"));
            });

            $(document).on("click", ".js-history-pick", function (e) {
                if ($(e.target).closest(".js-remove-history").length) return;
                var term = $(this).data("term");
                saveSearchHistory(term);
                window.location.href = SEARCH_URL + "?keyword=" + encodeURIComponent(term);
            });

            $(document).on("click", ".js-remove-history", function (e) {
                e.stopPropagation();
                var $box = $(this).closest(".search_result");
                removeSearchHistoryItem($(this).data("term"));
                renderSuggestionsDropdown($box, cachedPopularTerms || []);
            });

            $(document).on("click", ".js-clear-history", function () {
                var $box = $(this).closest(".search_result");
                localStorage.removeItem(SEARCH_HISTORY_KEY);
                renderSuggestionsDropdown($box, cachedPopularTerms || []);
            });

            $(document).on("click", ".js-refresh-popular", function () {
                var $btn = $(this);
                var $box = $btn.closest(".search_result");
                $btn.addClass("is-spinning");
                $.ajax({
                    type: "GET",
                    url: SUGGESTIONS_URL,
                    data: { refresh: 1 },
                    success: function (res) {
                        if (res && Array.isArray(res.popular)) {
                            cachedPopularTerms = res.popular;
                            renderSuggestionsDropdown($box, cachedPopularTerms);
                        }
                    },
                    complete: function () {
                        $btn.removeClass("is-spinning");
                    }
                });
            });

            $(document).on("click", function (e) {
                if (!$(e.target).closest(".main-search, .mobile-search").length) {
                    $(".search_result").removeClass("is-open");
                }
                if (!$(e.target).closest(".sc-switcher-dropdown").length) {
                    $(".sc-switcher-dropdown").removeClass("is-open").find(".js-switcher-toggle").attr("aria-expanded", "false");
                }
                if (!$(e.target).closest("#scSupportWidget").length) {
                    $("#scSupportWidget").removeClass("is-open");
                    $("#scSupportToggle").attr("aria-expanded", "false");
                    $("#scSupportActions").attr("aria-hidden", "true");
                }
            });

            $("#scSupportToggle").on("click", function (e) {
                e.stopPropagation();
                var $widget = $("#scSupportWidget");
                var isOpen = $widget.toggleClass("is-open").hasClass("is-open");
                $(this).attr("aria-expanded", isOpen ? "true" : "false");
                $("#scSupportActions").attr("aria-hidden", isOpen ? "false" : "true");
            });

            $(".district").on("change", function () {
                var id = $(this).val();
                $.ajax({
                    type: "GET",
                    data: { id: id },
                    url: "{{ route('districts') }}",
                    success: function (res) {
                        if (res) {
                            $(".area").empty().append('<option value="">' + escapeHtml(window.scI18n.selectOption) + '</option>');
                            $.each(res, function (key, value) {
                                $(".area").append('<option value="' + key + '">' + value + "</option>");
                            });
                        } else {
                            $(".area").empty();
                        }
                    }
                });
            });

            $(".toggle").on("click", function () {
                $("#page-overlay").show();
                $(".mobile-menu").addClass("active");
            });

            $("#page-overlay").on("click", function () {
                $("#page-overlay").hide();
                $("#custom-modal").hide();
                $(".mobile-menu").removeClass("active");
                $(".feature-products").removeClass("active");
            });

            $(".mobile-menu-close").on("click", function () {
                $("#page-overlay").hide();
                $(".mobile-menu").removeClass("active");
            });

            $(".mobile-filter-toggle").on("click", function () {
                $("#page-overlay").show();
                $(".feature-products").addClass("active");
            });

            $(document).ready(function () {
                $(".parent-category").each(function () {
                    const menuCatToggle = $(this).find(".menu-category-toggle");
                    const secondNav = $(this).find(".second-nav");
                    menuCatToggle.on("click", function () {
                        menuCatToggle.toggleClass("active");
                        secondNav.slideToggle("fast");
                        $(this).closest(".parent-category").toggleClass("active");
                    });
                });
                $(".parent-subcategory").each(function () {
                    const menuSubcatToggle = $(this).find(".menu-subcategory-toggle");
                    const thirdNav = $(this).find(".third-nav");
                    menuSubcatToggle.on("click", function () {
                        menuSubcatToggle.toggleClass("active");
                        thirdNav.slideToggle("fast");
                        $(this).closest(".parent-subcategory").toggleClass("active");
                    });
                });

                var menuEl = document.querySelector("#menu");
                if (menuEl && typeof MmenuLight === "function") {
                    var menu = new MmenuLight(menuEl, "all");
                    menu.navigation({ selectedClass: "Selected", slidingSubmenus: true, title: window.scI18n.mobileMenuTitle });
                    var drawer = menu.offcanvas({});
                    var menuTrigger = document.querySelector('a[href="#menu"]');
                    if (menuTrigger) {
                        menuTrigger.addEventListener("click", function (evnt) {
                            evnt.preventDefault();
                            drawer.open();
                        });
                    }
                }
            });

            $(window).scroll(function () {
                if ($(this).scrollTop() > 50) {
                    $(".scrolltop:hidden").stop(true, true).fadeIn();
                } else {
                    $(".scrolltop").stop(true, true).fadeOut();
                }
            });

            $(function () {
                $(".scroll").click(function () {
                    $("html,body").animate({ scrollTop: $(".sc-page-shell").offset().top }, "600");
                    return false;
                });
            });

            $(".filter_btn").click(function () {
                $(".filter_sidebar").addClass('active');
                $("body").css("overflow-y", "hidden");
            });
            $(".filter_close").click(function () {
                $(".filter_sidebar").removeClass('active');
                $("body").css("overflow-y", "auto");
            });

            // Unified AJAX tracking dispatcher (reads X-GH-Track header from cart endpoints)
            $(document).ajaxSuccess(function (event, xhr) {
                var raw = xhr && xhr.getResponseHeader ? xhr.getResponseHeader("X-GH-Track") : null;
                if (!raw || typeof window.scTrack !== "function") return;
                try {
                    var parsed = JSON.parse(atob(raw));
                    if (parsed && parsed.event) {
                        window.scTrack(parsed.event, parsed.data || {});
                    }
                } catch (err) {}
            });

            // Track contact channel clicks (WhatsApp, Messenger, Phone)
            $(document).on("click", 'a[href^="tel:"], a[href*="wa.me"], a[href*="m.me"]', function () {
                if (typeof window.scTrack !== "function") return;
                var href = this.getAttribute("href") || "";
                var channel = href.indexOf("wa.me") !== -1 ? "whatsapp" : (href.indexOf("m.me") !== -1 ? "messenger" : "phone");
                window.scTrack("contact", { channel: channel });
            });
        </script>
        @include('frontEnd.layouts.partials.tracking_body')
    </body>
</html>
