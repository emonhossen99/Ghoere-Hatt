<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />

    <title>@yield('title') - {{$generalsetting->name}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset($generalsetting->favicon ?? '')}}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Bootstrap css -->
    <link href="{{asset('public/backEnd/')}}/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- App css -->
    <link href="{{asset('public/backEnd/')}}/assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- icons -->
    <link href="{{asset('public/backEnd/')}}/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- toastr css -->
    <link rel="stylesheet" href="{{asset('public/backEnd/')}}/assets/css/toastr.min.css" />
    <!-- custom css -->
    <link href="{{asset('public/backEnd/')}}/assets/css/custom.css" rel="stylesheet" type="text/css" />
    <link href="{{asset('public/backEnd/')}}/assets/css/modern-admin.css?v={{ filemtime(public_path('backEnd/assets/css/modern-admin.css')) }}" rel="stylesheet" type="text/css" />
    <!-- Head js -->
    @yield('css')
    <script src="{{asset('public/backEnd/')}}/assets/js/head.js"></script>
  </head>

  <!-- body start -->
  <body data-layout-mode="default" data-theme="light" data-layout-width="fluid" data-topbar-color="dark" data-menu-position="fixed" data-leftbar-color="light" data-leftbar-size="default" data-sidebar-user="false">
    <div id="admin-top-progress" aria-hidden="true"></div>
    <div id="admin-loader" role="status" aria-label="Loading">
      <div class="admin-loader-box">
        @include('partials.dual_loader_svg', ['size' => 56, 'outerColor' => '#4f46e5', 'innerColor' => '#fe5200'])
      </div>
    </div>
    <!-- Begin page -->
    <div id="wrapper">
      <!-- Topbar Start -->
      <div class="navbar-custom">
        <div class="container-fluid">
          <ul class="list-unstyled topnav-menu float-end mb-0">
            <li class="dropdown d-inline-block d-lg-none">
              <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <i class="fe-search noti-icon"></i>
              </a>
              <div class="dropdown-menu dropdown-lg dropdown-menu-end p-0">
                <form class="p-3">
                  <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username" />
                </form>
              </div>
            </li>

            <li class="d-none d-xl-flex align-items-center me-2">
              <a href="{{ route('languages.index') }}" class="sc-topbar-pill" title="Manage Languages">
                <i class="fe-globe"></i>
                <span>{{ strtoupper($activeLanguage->code ?? 'EN') }}</span>
              </a>
            </li>
            <li class="d-none d-xl-flex align-items-center me-2">
              <a href="{{ route('currencies.index') }}" class="sc-topbar-pill" title="Manage Currencies">
                <span>{{ ($defaultCurrency->symbol ?? '') }} {{ $defaultCurrency->code ?? 'BDT' }}</span>
              </a>
            </li>
            <li class="d-none d-md-flex align-items-center me-2">
              <a href="{{ route('home') }}" target="_blank" class="sc-topbar-pill" title="Visit Storefront">
                <i class="fe-external-link"></i>
                <span>Store</span>
              </a>
            </li>

            <li class="dropdown d-none d-lg-inline-block">
              <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-toggle="fullscreen" href="#">
                <i class="fe-maximize noti-icon"></i>
              </a>
            </li>

            <li class="dropdown notification-list topbar-dropdown">
              <a class="nav-link dropdown-toggle waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <i class="fe-bell noti-icon"></i>
                <span class="badge bg-danger rounded-circle noti-icon-badge">{{ $unreadNotificationCount ?? 0 }}</span>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-lg" style="min-width: 310px;">
                <div class="dropdown-item noti-title d-flex justify-content-between align-items-center">
                  <h5 class="m-0">Notifications ({{ $unreadNotificationCount ?? 0 }})</h5>
                  @if(($unreadNotificationCount ?? 0) > 0)
                  <form action="{{ route('admin.notifications.mark_all_read') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-primary" style="font-size:12px;font-weight:600;"><i class="fe-list me-1"></i> Mark all read</button>
                  </form>
                  @endif
                </div>

                <div class="noti-scroll" data-simplebar style="max-height: 290px;">
                  @forelse($headerNotifications ?? [] as $notif)
                  <a href="{{ route('admin.notifications.show', $notif->id) }}" class="dropdown-item notify-item {{ !$notif->is_read ? 'active' : '' }}">
                    <div class="notify-icon {{ !$notif->is_read ? 'bg-primary' : 'bg-secondary bg-opacity-25 text-dark' }}">
                      <i class="fe-shopping-bag"></i>
                    </div>
                    <p class="notify-details d-flex justify-content-between align-items-center mb-0">
                      <span class="text-truncate" style="max-width: 175px;">{{ $notif->title }}</span>
                      @if(!$notif->is_read)<span class="badge bg-primary rounded-pill" style="font-size:9px;">New</span>@endif
                    </p>
                    <p class="text-muted mb-0 user-msg">
                      <small class="d-block text-truncate">{{ $notif->message }}</small>
                      <small class="text-muted" style="font-size:10px;">{{ $notif->created_at?->diffForHumans() }}</small>
                    </p>
                  </a>
                  @empty
                  <div class="text-center py-4 text-muted">
                    <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="40" height="40" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                    <p class="mb-0 small">No notifications yet</p>
                  </div>
                  @endforelse
                </div>

                <a href="{{ route('admin.notifications.index') }}" class="dropdown-item text-center text-primary notify-item notify-all fw-semibold">
                  View all notifications
                  <i class="fe-arrow-right ms-1"></i>
                </a>
              </div>
            </li>

            <li class="dropdown notification-list topbar-dropdown">
              <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <img src="{{ \App\Helpers\MediaHelper::url(Auth::user()?->image, 'avatar') }}" alt="user-image" class="rounded-circle" />
                <span class="pro-user-name ms-1"> {{Auth::user()->name}} <i class="mdi mdi-chevron-down"></i> </span>
              </a>
              <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                <!-- item-->
                <div class="dropdown-header noti-title">
                  <h6 class="text-overflow m-0">Welcome !</h6>
                </div>

                <!-- item-->
                <a href="{{ route('admin.profile') }}" class="dropdown-item notify-item">
                  <i class="fe-user"></i>
                  <span>My Profile</span>
                </a>

                <!-- item-->
                <a href="{{route('dashboard')}}" class="dropdown-item notify-item">
                  <i class="fe-airplay"></i>
                  <span>Dashboard</span>
                </a>

                <!-- item-->
                <a href="{{route('change_password')}}" class="dropdown-item notify-item">
                  <i class="fe-settings"></i>
                  <span>Change Password</span>
                </a>

                <!-- item-->
                <a href="{{route('locked')}}" class="dropdown-item notify-item">
                  <i class="fe-lock"></i>
                  <span>Lock Screen</span>
                </a>

                <div class="dropdown-divider"></div>

                <!-- item-->
                <a
                  href="{{ route('logout') }}"
                  onclick="event.preventDefault();
                  document.getElementById('logout-form').submit();"
                  class="dropdown-item notify-item"
                >
                  <i class="fe-log-out me-1"></i>
                  <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                  @csrf
                </form>
              </div>
            </li>

            <!--<li class="dropdown notification-list">-->
            <!--    <a href="javascript:void(0);" class="nav-link right-bar-toggle waves-effect waves-light">-->
            <!--        <i class="fe-settings noti-icon"></i>-->
            <!--    </a>-->
            <!--</li>-->
          </ul>

          <!-- LOGO -->
          <div class="logo-box">
            <a href="{{url('admin/dashboard')}}" class="logo logo-dark text-center">
              <span class="logo-sm">
                <img src="{{asset($generalsetting->favicon ?? $generalsetting->white_logo)}}" alt="{{$generalsetting->name}}" height="34" />
              </span>
              <span class="logo-lg">
                <img src="{{asset($generalsetting->white_logo)}}" alt="{{$generalsetting->name}}" height="40" />
              </span>
            </a>

            <a href="{{url('admin/dashboard')}}" class="logo logo-light text-center">
              <span class="logo-sm">
                <img src="{{asset($generalsetting->favicon ?? $generalsetting->dark_logo)}}" alt="{{$generalsetting->name}}" height="34" />
              </span>
              <span class="logo-lg">
                <img src="{{asset($generalsetting->dark_logo ?? $generalsetting->white_logo)}}" alt="{{$generalsetting->name}}" height="40" />
              </span>
            </a>
          </div>

          <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
            <li>
              <button class="button-menu-mobile waves-effect waves-light" aria-label="Toggle Menu">
                <i class="fe-menu"></i>
              </button>
            </li>

            <li class="dropdown d-none d-xl-block">
              <a class="nav-link dropdown-toggle waves-effect waves-light" href="{{route('home')}}" target="_blank"> <i data-feather="globe"></i> Visit Site </a>
            </li>
          </ul>
          <div class="clearfix"></div>
        </div>
      </div>
      <!-- end Topbar -->

      <!-- ========== Left Sidebar Start ========== -->
      <div class="left-side-menu">
        <div class="h-100" data-simplebar>
          <!-- User box -->
          <div class="user-box text-center">
            <img src="{{ \App\Helpers\MediaHelper::url(Auth::user()?->image, 'avatar') }}" alt="user-img" title="{{ Auth::user()?->name }}" class="rounded-circle avatar-md" />
            <div class="dropdown">
              <a href="javascript: void(0);" class="text-dark dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown">{{Auth::user()->name}}</a>
              <div class="dropdown-menu user-pro-dropdown">
                <!-- item-->
                <a href="{{ route('admin.profile') }}" class="dropdown-item notify-item">
                  <i class="fe-user me-1"></i>
                  <span>My Profile</span>
                </a>

                <!-- item-->
                <a href="{{ route('settings.index') }}" class="dropdown-item notify-item">
                  <i class="fe-settings me-1"></i>
                  <span>Settings</span>
                </a>

                <!-- item-->
                <a href="{{ route('locked') }}" class="dropdown-item notify-item">
                  <i class="fe-lock me-1"></i>
                  <span>Lock Screen</span>
                </a>

                <!-- item-->
                <a
                  href="{{ route('logout') }}"
                  onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"
                  class="dropdown-item notify-item"
                >
                  <i class="fe-log-out me-1"></i>
                  <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                  @csrf
                </form>
              </div>
            </div>
            <p class="text-muted">Admin Head</p>
          </div>

          <!--- Sidemenu -->
          <div id="sidebar-menu">
            @php
              $navOrdersOpen = request()->routeIs('admin.orders', 'admin.order.*');
              $navProductsOpen = request()->routeIs('products.*', 'categories.*', 'subcategories.*', 'childcategories.*', 'brands.*', 'colors.*', 'sizes.*', 'coupons.*');
              $navReviewsOpen = request()->routeIs('reviews.*');
              $navLandingOpen = request()->routeIs('campaign.*');
              $navUsersOpen = request()->routeIs('users.*', 'roles.*', 'permissions.*', 'customers.*') && !request()->routeIs('customers.ip_block');
              $navSettingsOpen = request()->routeIs('settings.*', 'languages.*', 'currencies.*', 'socialmedias.*', 'contact.*', 'pages.*', 'shippingcharges.*', 'orderstatus.*', 'announcement.*');
              $navApiOpen = request()->routeIs('paymentgeteway.*', 'smsgeteway.*', 'courierapi.*');
              $navPixelGtmOpen = request()->routeIs('tagmanagers.*', 'pixels.*');
              $navBannerOpen = request()->routeIs('banner_category.*', 'banners.*');
              $navReportsOpen = request()->routeIs('admin.stock_report', 'customers.ip_block', 'admin.order_report');
            @endphp
            <ul id="side-menu">
              <li class="{{ request()->routeIs('dashboard', 'change_password') ? 'menuitem-active' : '' }}">
                <a href="{{route('dashboard')}}" class="{{ request()->routeIs('dashboard', 'change_password') ? 'active' : '' }}">
                  <i data-feather="airplay"></i>
                  <span> Dashboard </span>
                </a>
              </li>

              <li class="{{ $navOrdersOpen ? 'menuitem-active' : '' }}">
                <a href="#sidebar-orders" data-bs-toggle="collapse" aria-expanded="{{ $navOrdersOpen ? 'true' : 'false' }}" class="{{ $navOrdersOpen ? '' : 'collapsed' }}">
                  <i data-feather="shopping-cart"></i>
                  <span> Orders </span>
                  <span id="sidebarOrderBadge" class="sc-order-blink-badge {{ ($unseenOrderCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $unseenOrderCount ?? 0 }}</span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navOrdersOpen ? 'show' : '' }}" id="sidebar-orders">
                  <ul class="nav-second-level">
                    @php
                      $isAllOrdersActive = (request()->routeIs('admin.orders') && request()->route('slug') === 'all') || request()->routeIs('admin.order.*');
                    @endphp
                    <li class="{{ $isAllOrdersActive ? 'menuitem-active' : '' }}">
                      <a href="{{route('admin.orders',['slug'=>'all'])}}" class="{{ $isAllOrdersActive ? 'active' : '' }} justify-content-between">
                        <span><i data-feather="file-plus"></i> All Order</span>
                        <span id="sidebarSubOrderBadge" class="sc-order-blink-badge sc-order-blink-sm {{ ($unseenOrderCount ?? 0) > 0 ? '' : 'd-none' }}">{{ $unseenOrderCount ?? 0 }}</span>
                      </a>
                    </li>
                    @foreach($orderstatus as $value)
                    @php $isOrderStatusActive = request()->routeIs('admin.orders') && request()->route('slug') === $value->slug; @endphp
                    <li class="{{ $isOrderStatusActive ? 'menuitem-active' : '' }}">
                      <a href="{{route('admin.orders',['slug'=>$value->slug])}}" class="{{ $isOrderStatusActive ? 'active' : '' }}"><i data-feather="file-plus"></i>{{$value->name}}</a>
                    </li>
                    @endforeach
                  </ul>
                </div>
              </li>
              <!-- nav items -->
              <li class="{{ $navProductsOpen ? 'menuitem-active' : '' }}">
                <a href="#siebar-product" data-bs-toggle="collapse" aria-expanded="{{ $navProductsOpen ? 'true' : 'false' }}" class="{{ $navProductsOpen ? '' : 'collapsed' }}">
                  <i data-feather="database"></i>
                  <span> Products </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navProductsOpen ? 'show' : '' }}" id="siebar-product">
                  <ul class="nav-second-level">
                    @php
                      $isProdManageActive = request()->routeIs('products.*') && !request()->routeIs('products.price_edit');
                    @endphp
                    <li class="{{ $isProdManageActive ? 'menuitem-active' : '' }}">
                      <a href="{{route('products.index')}}" class="{{ $isProdManageActive ? 'active' : '' }}"><i data-feather="file-plus"></i> Product Manage</a>
                    </li>
                    <li class="{{ request()->routeIs('categories.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('categories.index')}}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Categories</a>
                    </li>
                    <li class="{{ request()->routeIs('subcategories.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('subcategories.index')}}" class="{{ request()->routeIs('subcategories.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Subcategories</a>
                    </li>
                    <li class="{{ request()->routeIs('childcategories.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('childcategories.index')}}" class="{{ request()->routeIs('childcategories.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Childcategories</a>
                    </li>
                    <li class="{{ request()->routeIs('brands.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('brands.index')}}" class="{{ request()->routeIs('brands.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Brands</a>
                    </li>
                    <li class="{{ request()->routeIs('colors.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('colors.index')}}" class="{{ request()->routeIs('colors.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Colors</a>
                    </li>
                    <li class="{{ request()->routeIs('sizes.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('sizes.index')}}" class="{{ request()->routeIs('sizes.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Sizes</a>
                    </li>
                    
                    <li class="{{ request()->routeIs('products.price_edit') ? 'menuitem-active' : '' }}">
                      <a href="{{route('products.price_edit')}}" class="{{ request()->routeIs('products.price_edit') ? 'active' : '' }}"><i data-feather="file-plus"></i> Price Edit</a>
                    </li>

                    <li class="{{ request()->routeIs('coupons.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('coupons.index')}}" class="{{ request()->routeIs('coupons.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Coupons</a>
                    </li>
                    
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              @php
                $pending_reviews = \App\Models\Review::where('status', 'pending')->count();
              @endphp
              <li class="{{ $navReviewsOpen ? 'menuitem-active' : '' }}">
                <a href="#sidebar-product-review" data-bs-toggle="collapse" aria-expanded="{{ $navReviewsOpen ? 'true' : 'false' }}" class="{{ $navReviewsOpen ? '' : 'collapsed' }}">
                  <i data-feather="star"></i>
                  <span> Reviews </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navReviewsOpen ? 'show' : '' }}" id="sidebar-product-review">
                  <ul class="nav-second-level">                   
                    <li class="{{ request()->routeIs('reviews.pending') ? 'menuitem-active' : '' }}">
                      <a href="{{route('reviews.pending')}}" class="{{ request()->routeIs('reviews.pending') ? 'active' : '' }}"><i data-feather="file-plus"></i> Pending Reviews ({{ $pending_reviews }})</a>
                    </li>
                    <li class="{{ request()->routeIs('reviews.create') ? 'menuitem-active' : '' }}">
                      <a href="{{route('reviews.create')}}" class="{{ request()->routeIs('reviews.create') ? 'active' : '' }}"><i data-feather="file-plus"></i> Create</a>
                    </li>
                    <li class="{{ request()->routeIs('reviews.index', 'reviews.edit') ? 'menuitem-active' : '' }}">
                      <a href="{{route('reviews.index')}}" class="{{ request()->routeIs('reviews.index', 'reviews.edit') ? 'active' : '' }}"><i data-feather="file-plus"></i> All Reviews</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li class="{{ $navLandingOpen ? 'menuitem-active' : '' }}">
                <a href="#sidebar-landing-page" data-bs-toggle="collapse" aria-expanded="{{ $navLandingOpen ? 'true' : 'false' }}" class="{{ $navLandingOpen ? '' : 'collapsed' }}">
                  <i data-feather="airplay"></i>
                  <span> Landing Page </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navLandingOpen ? 'show' : '' }}" id="sidebar-landing-page">
                  <ul class="nav-second-level">                   
                    
                    <li class="{{ request()->routeIs('campaign.create') ? 'menuitem-active' : '' }}">
                      <a href="{{route('campaign.create')}}" class="{{ request()->routeIs('campaign.create') ? 'active' : '' }}"><i data-feather="file-plus"></i> Create</a>
                    </li>
                    <li class="{{ request()->routeIs('campaign.index', 'campaign.edit', 'campaign.show') ? 'menuitem-active' : '' }}">
                      <a href="{{route('campaign.index')}}" class="{{ request()->routeIs('campaign.index', 'campaign.edit', 'campaign.show') ? 'active' : '' }}"><i data-feather="file-plus"></i> Campaign</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              
              <li class="{{ $navUsersOpen ? 'menuitem-active' : '' }}">
                <a href="#sidebar-users" data-bs-toggle="collapse" aria-expanded="{{ $navUsersOpen ? 'true' : 'false' }}" class="{{ $navUsersOpen ? '' : 'collapsed' }}">
                  <i data-feather="user"></i>
                  <span> Users </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navUsersOpen ? 'show' : '' }}" id="sidebar-users">
                  <ul class="nav-second-level">
                    <li class="{{ request()->routeIs('users.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('users.index')}}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> User</a>
                    </li>
                    <li class="{{ request()->routeIs('roles.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('roles.index')}}" class="{{ request()->routeIs('roles.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Roles</a>
                    </li>
                    <li class="{{ request()->routeIs('permissions.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('permissions.index')}}" class="{{ request()->routeIs('permissions.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Permissions</a>
                    </li>
                    <li class="{{ (request()->routeIs('customers.*') && !request()->routeIs('customers.ip_block')) ? 'menuitem-active' : '' }}">
                      <a href="{{route('customers.index')}}" class="{{ (request()->routeIs('customers.*') && !request()->routeIs('customers.ip_block')) ? 'active' : '' }}"><i data-feather="file-plus"></i> Customers</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items -->
              <li class="{{ $navSettingsOpen ? 'menuitem-active' : '' }}">
                <a href="#siebar-sitesetting" data-bs-toggle="collapse" aria-expanded="{{ $navSettingsOpen ? 'true' : 'false' }}" class="{{ $navSettingsOpen ? '' : 'collapsed' }}">
                  <i data-feather="settings"></i>
                  <span> Site Setting </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navSettingsOpen ? 'show' : '' }}" id="siebar-sitesetting">
                  <ul class="nav-second-level">
                    <li class="{{ request()->routeIs('settings.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('settings.index')}}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> General Setting</a>
                    </li>
                    <li class="{{ request()->routeIs('languages.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('languages.index')}}" class="{{ request()->routeIs('languages.*') ? 'active' : '' }}"><i data-feather="globe"></i> Languages</a>
                    </li>
                    <li class="{{ request()->routeIs('currencies.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('currencies.index')}}" class="{{ request()->routeIs('currencies.*') ? 'active' : '' }}"><i data-feather="dollar-sign"></i> Currencies</a>
                    </li>
                    <li>
                      <a href="{{route('pixels.index')}}"><i data-feather="file-plus"></i> Pixels Setting</a>
                    </li>
                    <li class="{{ request()->routeIs('socialmedias.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('socialmedias.index')}}" class="{{ request()->routeIs('socialmedias.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Social Media</a>
                    </li>
                    <li class="{{ request()->routeIs('contact.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('contact.index')}}" class="{{ request()->routeIs('contact.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Contact</a>
                    </li>
                    <li class="{{ request()->routeIs('pages.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('pages.index')}}" class="{{ request()->routeIs('pages.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Create Page</a>
                    </li>
                    <li class="{{ request()->routeIs('shippingcharges.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('shippingcharges.index')}}" class="{{ request()->routeIs('shippingcharges.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Shipping Charge</a>
                    </li>
                    <li class="{{ request()->routeIs('orderstatus.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('orderstatus.index')}}" class="{{ request()->routeIs('orderstatus.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Order Status</a>
                    </li>
                    <li class="{{ request()->routeIs('announcement.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('announcement.index')}}" class="{{ request()->routeIs('announcement.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Announcement</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li class="{{ $navApiOpen ? 'menuitem-active' : '' }}">
                <a href="#sidebar-api-integration" data-bs-toggle="collapse" aria-expanded="{{ $navApiOpen ? 'true' : 'false' }}" class="{{ $navApiOpen ? '' : 'collapsed' }}">
                  <i data-feather="save"></i>
                  <span> API Integration </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navApiOpen ? 'show' : '' }}" id="sidebar-api-integration">
                  <ul class="nav-second-level">                   
                    <li class="{{ request()->routeIs('paymentgeteway.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('paymentgeteway.manage')}}" class="{{ request()->routeIs('paymentgeteway.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Payment Gateway</a>
                    </li>
                    <li class="{{ request()->routeIs('smsgeteway.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('smsgeteway.manage')}}" class="{{ request()->routeIs('smsgeteway.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> SMS Gateway</a>
                    </li>
                    <li class="{{ request()->routeIs('courierapi.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('courierapi.manage')}}" class="{{ request()->routeIs('courierapi.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Courier API</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li class="{{ $navPixelGtmOpen ? 'menuitem-active' : '' }}">
                <a href="#sidebar-pixel-gtm" data-bs-toggle="collapse" aria-expanded="{{ $navPixelGtmOpen ? 'true' : 'false' }}" class="{{ $navPixelGtmOpen ? '' : 'collapsed' }}">
                  <i data-feather="save"></i>
                  <span> G. Pixel and GTM </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navPixelGtmOpen ? 'show' : '' }}" id="sidebar-pixel-gtm">
                  <ul class="nav-second-level">                   
                    <li class="{{ request()->routeIs('tagmanagers.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('tagmanagers.index')}}" class="{{ request()->routeIs('tagmanagers.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Tag Manager</a>
                    </li>
                    <li class="{{ request()->routeIs('pixels.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('pixels.index')}}" class="{{ request()->routeIs('pixels.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Pixel Manage</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li class="{{ $navBannerOpen ? 'menuitem-active' : '' }}">
                <a href="#siebar-banner" data-bs-toggle="collapse" aria-expanded="{{ $navBannerOpen ? 'true' : 'false' }}" class="{{ $navBannerOpen ? '' : 'collapsed' }}">
                  <i data-feather="image"></i>
                  <span> Banner & Ads </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navBannerOpen ? 'show' : '' }}" id="siebar-banner">
                  <ul class="nav-second-level">
                    <li class="{{ request()->routeIs('banner_category.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('banner_category.index')}}" class="{{ request()->routeIs('banner_category.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Banner Category</a>
                    </li>
                    <li class="{{ request()->routeIs('banners.*') ? 'menuitem-active' : '' }}">
                      <a href="{{route('banners.index')}}" class="{{ request()->routeIs('banners.*') ? 'active' : '' }}"><i data-feather="file-plus"></i> Banner & Ads</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li class="{{ $navReportsOpen ? 'menuitem-active' : '' }}">
                <a href="#sitebar-report" data-bs-toggle="collapse" aria-expanded="{{ $navReportsOpen ? 'true' : 'false' }}" class="{{ $navReportsOpen ? '' : 'collapsed' }}">
                  <i data-feather="pie-chart"></i>
                  <span> Reports </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse {{ $navReportsOpen ? 'show' : '' }}" id="sitebar-report">
                  <ul class="nav-second-level">
                    <li class="{{ request()->routeIs('admin.stock_report') ? 'menuitem-active' : '' }}">
                      <a href="{{route('admin.stock_report')}}" class="{{ request()->routeIs('admin.stock_report') ? 'active' : '' }}"><i data-feather="file-plus"></i> Stock Report</a>
                    </li>
                    <li class="{{ request()->routeIs('customers.ip_block') ? 'menuitem-active' : '' }}">
                      <a href="{{route('customers.ip_block')}}" class="{{ request()->routeIs('customers.ip_block') ? 'active' : '' }}"><i data-feather="file-plus"></i> IP Block</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.order_report') ? 'menuitem-active' : '' }}">
                      <a href="{{route('admin.order_report')}}" class="{{ request()->routeIs('admin.order_report') ? 'active' : '' }}"><i data-feather="file-plus"></i> Order Reports</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
            </ul>
          </div>
          <!-- End Sidebar -->

          <div class="clearfix"></div>
        </div>
        <!-- Sidebar -left -->
      </div>
      <!-- Left Sidebar End -->

      <div class="content-page">
        <div class="content">
          @yield('content')
        </div>
        <!-- content -->

        <!-- Footer Start -->
        <footer class="footer">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 text-end">&copy; {{ date('Y') }} {{ $generalsetting->name }}</div>
            </div>
          </div>
        </footer>
        <!-- end Footer -->
      </div>
    </div>
    <!-- END wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
      <div data-simplebar class="h-100">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs nav-bordered nav-justified" role="tablist">
          <li class="nav-item">
            <a class="nav-link py-2" data-bs-toggle="tab" href="#chat-tab" role="tab">
              <i class="mdi mdi-message-text d-block font-22 my-1"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link py-2" data-bs-toggle="tab" href="#tasks-tab" role="tab">
              <i class="mdi mdi-format-list-checkbox d-block font-22 my-1"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link py-2 active" data-bs-toggle="tab" href="#settings-tab" role="tab">
              <i class="mdi mdi-cog-outline d-block font-22 my-1"></i>
            </a>
          </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content pt-0">
          <div class="tab-pane" id="chat-tab" role="tabpanel">
            <form class="search-bar p-3">
              <div class="position-relative">
                <input type="text" class="form-control" placeholder="Search..." />
                <span class="mdi mdi-magnify"></span>
              </div>
            </form>
          </div>

          <div class="tab-pane" id="tasks-tab" role="tabpanel">
            <h6 class="fw-medium p-3 m-0 text-uppercase">Working Tasks</h6>
          </div>
          <div class="tab-pane active" id="settings-tab" role="tabpanel">
            <h6 class="fw-medium px-3 m-0 py-2 font-13 text-uppercase bg-light">
              <span class="d-block py-1">Theme Settings</span>
            </h6>

            <div class="p-3">
              <div class="alert alert-warning" role="alert"><strong>Customize </strong> the overall color scheme, sidebar menu, etc.</div>

              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Color Scheme</h6>
              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-color" value="light" id="light-mode-check" checked />
                <label class="form-check-label" for="light-mode-check">Light Mode</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-color" value="dark" id="dark-mode-check" />
                <label class="form-check-label" for="dark-mode-check">Dark Mode</label>
              </div>

              <!-- Width -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Width</h6>
              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-width" value="fluid" id="fluid-check" checked />
                <label class="form-check-label" for="fluid-check">Fluid</label>
              </div>
              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-width" value="boxed" id="boxed-check" />
                <label class="form-check-label" for="boxed-check">Boxed</label>
              </div>

              <!-- Menu positions -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Menus (Leftsidebar and Topbar) Positon</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="menu-position" value="fixed" id="fixed-check" checked />
                <label class="form-check-label" for="fixed-check">Fixed</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="menu-position" value="scrollable" id="scrollable-check" />
                <label class="form-check-label" for="scrollable-check">Scrollable</label>
              </div>

              <!-- Left Sidebar-->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Left Sidebar Color</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="light" id="light-check" />
                <label class="form-check-label" for="light-check">Light</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="dark" id="dark-check" checked />
                <label class="form-check-label" for="dark-check">Dark</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="brand" id="brand-check" />
                <label class="form-check-label" for="brand-check">Brand</label>
              </div>

              <div class="form-check form-switch mb-3">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="gradient" id="gradient-check" />
                <label class="form-check-label" for="gradient-check">Gradient</label>
              </div>

              <!-- size -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Left Sidebar Size</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-size" value="default" id="default-size-check" checked />
                <label class="form-check-label" for="default-size-check">Default</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-size" value="condensed" id="condensed-check" />
                <label class="form-check-label" for="condensed-check">Condensed <small>(Extra Small size)</small></label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-size" value="compact" id="compact-check" />
                <label class="form-check-label" for="compact-check">Compact <small>(Small size)</small></label>
              </div>

              <!-- User info -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Sidebar User Info</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="sidebar-user" value="fixed" id="sidebaruser-check" />
                <label class="form-check-label" for="sidebaruser-check">Enable</label>
              </div>

              <!-- Topbar -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Topbar</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="topbar-color" value="dark" id="darktopbar-check" checked />
                <label class="form-check-label" for="darktopbar-check">Dark</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="topbar-color" value="light" id="lighttopbar-check" />
                <label class="form-check-label" for="lighttopbar-check">Light</label>
              </div>

              <div class="d-grid mt-4">
                <button class="btn btn-primary" id="resetBtn"><i class="fe-rotate-ccw me-1"></i> Reset to Default</button>
                </div>
            </div>
          </div>
        </div>
      </div>
      <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- Vendor js -->
    <script src="{{asset('public/backEnd/')}}/assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="{{asset('public/backEnd/')}}/assets/js/app.min.js"></script>
    <script src="{{asset('public/backEnd/')}}/assets/js/toastr.min.js"></script>
    {!! Toastr::message() !!}
    <script>
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
      });

      var adminLoaderTimer = null;
      function showAdminLoader() {
        $('#admin-loader').addClass('is-visible');
        $('#admin-top-progress').addClass('active').css('width', '78%');
        clearTimeout(adminLoaderTimer);
        adminLoaderTimer = setTimeout(hideAdminLoader, 9000);
      }
      function hideAdminLoader() {
        clearTimeout(adminLoaderTimer);
        $('#admin-loader').removeClass('is-visible');
        $('#admin-top-progress').css('width', '100%');
        setTimeout(function() {
          $('#admin-top-progress').removeClass('active').css('width', '0%');
        }, 220);
      }

      window.addEventListener('pageshow', hideAdminLoader);
      $(document).ajaxStart(function() { showAdminLoader('Updating...'); }).ajaxStop(hideAdminLoader);
      $(document).on('submit', 'form', function() {
        if (!$(this).hasClass('no-loader')) showAdminLoader('Saving...');
      });
      $(document).on('click', 'a[href]', function(e) {
        var $el = $(this);
        var href = $el.attr('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('javascript:') || $el.attr('target') === '_blank' || $el.is('[download], [data-bs-toggle], [data-toggle]') || $el.hasClass('no-loader') || e.ctrlKey || e.metaKey || e.shiftKey || e.which === 2) {
          return;
        }
        try {
          var targetUrl = new URL(this.href, window.location.origin);
          if (targetUrl.origin !== window.location.origin) return;
        } catch (err) { return; }
        showAdminLoader('Loading page...');
      });
      // Global placeholder fallback for missing or broken admin images
      (function () {
        var DEFAULT_IMG = "{{ asset('public/uploads/default/no-image.png') }}";
        var DEFAULT_AVATAR = "{{ asset('public/uploads/default/avatar.png') }}";
        function fallbackFor(img) {
          var cls = (img.className || '') + ' ' + ((img.parentElement && img.parentElement.className) || '');
          return /(rounded-circle|avatar|notify-icon|user)/i.test(cls) ? DEFAULT_AVATAR : DEFAULT_IMG;
        }
        window.addEventListener("error", function (e) {
          var el = e.target;
          if (el && el.tagName === "IMG" && !el.dataset.fbApplied) {
            el.dataset.fbApplied = "1";
            el.src = fallbackFor(el);
          }
        }, true);
      })();
    </script>
    <script src="{{asset('public/backEnd/')}}/assets/js/sweetalert.min.js"></script>
    <script type="text/javascript">
      $(".delete-confirm").click(function (event) {
        var form = $(this).closest("form");
        event.preventDefault();
        swal({
          title: `Are you sure you want to delete this record?`,
          text: "If you delete this, it will be gone forever.",
          icon: "warning",
          buttons: true,
          dangerMode: true,
        }).then((willDelete) => {
          if (willDelete) {
            form.submit();
          }
        });
      });
      $(".change-confirm").click(function (event) {
        var form = $(this).closest("form");
        event.preventDefault();
        swal({
          title: `Are you sure you want to change this record?`,
          icon: "warning",
          buttons: true,
          dangerMode: true,
        }).then((willDelete) => {
          if (willDelete) {
            form.submit();
          }
        });
      });
    </script>
    <!--patho courier-->
    <script type="text/javascript">
        $(document).ready(function() {
            $('.pathaocity').change(function() {
                var id = $(this).val();
                $(".pathaoarea").empty().append('<option value="">Select Area...</option>');
                $(".pathaozone").empty().append('<option value="">Select Zone...</option>');
                if (id) {
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/pathao-city') }}?city_id=" + encodeURIComponent(id),
                        success: function(res) {
                            if (res && res.data && Array.isArray(res.data.data)) {
                                $.each(res.data.data, function(index, zone) {
                                    $(".pathaozone").append('<option value="' + zone.zone_id + '">' + zone.zone_name + '</option>');
                                });
                                $('.pathaozone').trigger("chosen:updated");
                            }
                        },
                        error: function(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Unable to load Pathao zones.';
                            if (typeof toastr !== 'undefined') toastr.error(msg);
                        }
                    });
                }
            });

            $('.pathaozone').change(function() {
                var id = $(this).val();
                $(".pathaoarea").empty().append('<option value="">Select Area...</option>');
                if (id) {
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/pathao-zone') }}?zone_id=" + encodeURIComponent(id),
                        success: function(res) {
                            if (res && res.data && Array.isArray(res.data.data)) {
                                $.each(res.data.data, function(index, area) {
                                    $(".pathaoarea").append('<option value="' + area.area_id + '">' + area.area_name + '</option>');
                                });
                                $('.pathaoarea').trigger("chosen:updated");
                            }
                        },
                        error: function(xhr) {
                            var msg = (xhr.responseJSON && xhr.responseJSON.error) ? xhr.responseJSON.error : 'Unable to load Pathao areas.';
                            if (typeof toastr !== 'undefined') toastr.error(msg);
                        }
                    });
                }
            });
        });
    </script>
    @yield('script')
    <script>
      (function () {
        var EMPTY_HTML = '<div class="sc-empty-state"><span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span><h5 class="sc-empty-title">Data Not Found</h5><p class="sc-empty-desc">No records found right now.</p></div>';
        $(function () {
          if ($.fn && $.fn.dataTable) {
            $.extend(true, $.fn.dataTable.defaults, {
              language: {
                emptyTable: EMPTY_HTML,
                zeroRecords: EMPTY_HTML
              }
            });
          }
          $('table').each(function () {
            var $tbl = $(this);
            if ($tbl.hasClass('dataTable') || ($.fn.DataTable && $.fn.DataTable.isDataTable(this))) {
              $tbl.find('td.dataTables_empty').html(EMPTY_HTML);
              return;
            }
            var $tbody = $tbl.find('tbody').first();
            if ($tbody.length && $tbody.children('tr').length === 0) {
              var cols = Math.max(1, $tbl.find('thead th, thead td').length || 1);
              $tbody.html('<tr class="sc-empty-row"><td colspan="' + cols + '">' + EMPTY_HTML + '</td></tr>');
            }
          });

          function decorateButtons() {
            $('.btn, button[type="submit"]').not('.btn-close').each(function () {
              var $btn = $(this);
              if ($btn.find('i, svg, .fe, .mdi, .fa, .fas, .far, .fa-solid').length) return;
              var txt = $.trim($btn.text() || '').toLowerCase();
              if (!txt) return;
              var ic = 'fe-check-circle';
              if (txt.indexOf('create') !== -1 || txt.indexOf('add') !== -1 || txt.indexOf('new') !== -1) ic = 'fe-plus-circle';
              else if (txt.indexOf('manage') !== -1 || txt.indexOf('list') !== -1 || txt.indexOf('all') !== -1) ic = 'fe-list';
              else if (txt.indexOf('search') !== -1) ic = 'fe-search';
              else if (txt.indexOf('edit') !== -1) ic = 'fe-edit-2';
              else if (txt.indexOf('update') !== -1 || txt.indexOf('save') !== -1 || txt.indexOf('password') !== -1) ic = 'fe-save';
              else if (txt.indexOf('delete') !== -1 || txt.indexOf('remove') !== -1) ic = 'fe-trash-2';
              else if (txt.indexOf('reset') !== -1) ic = 'fe-rotate-ccw';
              else if (txt.indexOf('print') !== -1) ic = 'fe-printer';
              else if (txt.indexOf('export') !== -1 || txt.indexOf('pdf') !== -1) ic = 'fe-download';
              else if (txt.indexOf('copy') !== -1) ic = 'fe-copy';
              else if (txt.indexOf('close') !== -1 || txt.indexOf('cancel') !== -1) ic = 'fe-x';
              $btn.prepend('<i class="' + ic + ' me-1"></i>');
            });
          }
          decorateButtons();
          $(document).on('draw.dt', decorateButtons);

          function decorateSearchInputs() {
            var rawTitle = $.trim($('.page-title').first().text() || '');
            var cleanEntity = rawTitle
              .replace(/\(\d+\)/g, '')
              .replace(/\b(manage|list|all|report|reports|setting|settings)\b/gi, '')
              .replace(/\s+/g, ' ')
              .trim()
              .toLowerCase();
            var fallbackPlaceholder = cleanEntity ? ('Search ' + cleanEntity + '...') : 'Search records...';

            $('.dataTables_filter input, .adm-search-form input, input[type="search"]').each(function () {
              var $inp = $(this);
              if (!$.trim($inp.attr('placeholder') || '')) {
                $inp.attr('placeholder', fallbackPlaceholder);
              }
            });
          }
          decorateSearchInputs();
          $(document).on('init.dt draw.dt', decorateSearchInputs);

          // Ensure server-matched active submenu remains expanded if app.min.js toggles only exact URLs
          var $activeChild = $('#side-menu .nav-second-level li.menuitem-active').first();
          if ($activeChild.length) {
            var $collapse = $activeChild.closest('.collapse');
            $collapse.addClass('show');
            $collapse.prev('a').removeClass('collapsed').attr('aria-expanded', 'true');
            $collapse.closest('li').addClass('menuitem-active');
          }

          // Close mobile sidebar drawer cleanly when tapping main content area
          $(document).on('click', '.content-page', function () {
            if (window.innerWidth < 992 && $('body').hasClass('sidebar-enable')) {
              $('body').removeClass('sidebar-enable');
            }
          });

          // Live poll unseen order count without triggering admin loader
          (function pollUnseenOrders() {
            var badgeMain = document.getElementById('sidebarOrderBadge');
            var badgeSub = document.getElementById('sidebarSubOrderBadge');
            if (!badgeMain) return;
            setInterval(function () {
              if (document.hidden) return;
              fetch("{{ route('admin.orders.unseen_count') }}", {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
              })
              .then(function (r) { return r.ok ? r.json() : null; })
              .then(function (data) {
                if (!data || typeof data.count === 'undefined') return;
                var cnt = parseInt(data.count, 10) || 0;
                [badgeMain, badgeSub].forEach(function (el) {
                  if (!el) return;
                  el.textContent = cnt;
                  el.classList.toggle('d-none', cnt <= 0);
                });
              })
              .catch(function () {});
            }, 12000);
          })();
        });
      })();
    </script>
  </body>
</html>
