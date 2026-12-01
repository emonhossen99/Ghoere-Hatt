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
    <link href="{{asset('public/backEnd/')}}/assets/css/modern-admin.css" rel="stylesheet" type="text/css" />
    <!-- Head js -->
    @yield('css')
    <script src="{{asset('public/backEnd/')}}/assets/js/head.js"></script>
  </head>

  <!-- body start -->
  <body data-layout-mode="default" data-theme="light" data-layout-width="fluid" data-topbar-color="dark" data-menu-position="fixed" data-leftbar-color="light" data-leftbar-size="default" data-sidebar-user="false">
    <div id="admin-top-progress" aria-hidden="true"></div>
    <div id="admin-loader" role="status" aria-label="Loading">
      <div class="admin-loader-box">
        <div class="admin-spinner"></div>
        <div style="display:flex;flex-direction:column;line-height:1.25;">
          <span id="adminLoaderLabel" style="font-size:13.5px;font-weight:700;color:#0f172a;">Loading panel...</span>
          <span style="font-size:11px;font-weight:500;color:#64748b;">{{ $generalsetting->name ?? 'Admin' }}</span>
        </div>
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
                    <span class="sc-empty-emoji" style="font-size:28px;" aria-hidden="true">😔</span>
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
                <a href="{{route('dashboard')}}" class="dropdown-item notify-item">
                  <i class="fe-user"></i>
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
                <img src="{{asset($generalsetting->white_logo)}}" alt="" height="50" />
                
              </span>
              <span class="logo-lg">
                <img src="{{asset($generalsetting->dark_logo)}}" alt="" height="50" />
                <!-- <span class="logo-lg-text-light">U</span> -->
              </span>
            </a>

            <a href="{{url('admin/dashboard')}}" class="logo logo-light text-center">
              <span class="logo-sm">
                <img src="{{asset($generalsetting->white_logo)}}" alt="" height="50" />
              </span>
              <span class="logo-lg">
                <img src="{{asset($generalsetting->white_logo)}}" alt="" height="50" />
              </span>
            </a>
          </div>

          <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
            <li>
              <button class="button-menu-mobile waves-effect waves-light">
                <i class="fe-menu"></i>
              </button>
            </li>

            <li>
              <!-- Mobile menu toggle (Horizontal Layout)-->
              <a class="navbar-toggle nav-link" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <div class="lines">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
              </a>
              <!-- End mobile menu toggle-->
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
            <img src="{{asset('public/backEnd/')}}/assets/images/users/user-1.jpg" alt="user-img" title="Mat Helme" class="rounded-circle avatar-md" />
            <div class="dropdown">
              <a href="javascript: void(0);" class="text-dark dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown">{{Auth::user()->name}}</a>
              <div class="dropdown-menu user-pro-dropdown">
                <!-- item-->
                <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="fe-user me-1"></i>
                  <span>My Account</span>
                </a>

                <!-- item-->
                <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="fe-settings me-1"></i>
                  <span>Settings</span>
                </a>

                <!-- item-->
                <a href="javascript:void(0);" class="dropdown-item notify-item">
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
            <ul id="side-menu">
              <li>
                <a href="{{route('dashboard')}}">
                  <i data-feather="airplay"></i>
                  <span> Dashboard </span>
                </a>
              </li>

              <li>
                <a href="{{route('admin.notifications.index')}}">
                  <i data-feather="bell"></i>
                  <span> Notifications </span>
                  @if(($unreadNotificationCount ?? 0) > 0)
                  <span class="badge bg-danger float-end">{{ $unreadNotificationCount }}</span>
                  @endif
                </a>
              </li>

              <li>
                <a href="#sidebar-orders" data-bs-toggle="collapse">
                  <i data-feather="shopping-cart"></i>
                  <span> Orders </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-orders">
                  <ul class="nav-second-level">
                    <li>
                      <a href="{{route('admin.orders',['slug'=>'all'])}}"><i data-feather="file-plus"></i> All Order</a>
                    </li>
                    @foreach($orderstatus as $value)
                    <li>
                      <a href="{{route('admin.orders',['slug'=>$value->slug])}}"><i data-feather="file-plus"></i>{{$value->name}}</a>
                    </li>
                    @endforeach
                  </ul>
                </div>
              </li>
              <!-- nav items -->
              <li>
                <a href="#siebar-product" data-bs-toggle="collapse">
                  <i data-feather="database"></i>
                  <span> Products </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="siebar-product">
                  <ul class="nav-second-level">
                    <li>
                      <a href="{{route('products.index')}}"><i data-feather="file-plus"></i> Product Manage</a>
                    </li>
                    <li>
                      <a href="{{route('categories.index')}}"><i data-feather="file-plus"></i> Categories</a>
                    </li>
                    <li>
                      <a href="{{route('subcategories.index')}}"><i data-feather="file-plus"></i> Subcategories</a>
                    </li>
                    <li>
                      <a href="{{route('childcategories.index')}}"><i data-feather="file-plus"></i> Childcategories</a>
                    </li>
                    <li>
                      <a href="{{route('brands.index')}}"><i data-feather="file-plus"></i> Brands</a>
                    </li>
                    <li>
                      <a href="{{route('colors.index')}}"><i data-feather="file-plus"></i> Colors</a>
                    </li>
                    <li>
                      <a href="{{route('sizes.index')}}"><i data-feather="file-plus"></i> Sizes</a>
                    </li>
                    
                    <li>
                      <a href="{{route('products.price_edit')}}"><i data-feather="file-plus"></i> Price Edit</a>
                    </li>
                    
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              @php
                $pending_reviews = \App\Models\Review::where('status', 'pending')->count();
              @endphp
              <li>
                <a href="#sidebar-product-review" data-bs-toggle="collapse">
                  <i data-feather="star"></i>
                  <span> Reviews </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-product-review">
                  <ul class="nav-second-level">                   
                    <li>
                      <a href="{{route('reviews.pending')}}"><i data-feather="file-plus"></i> Pending Reviews ({{ $pending_reviews }})</a>
                    </li>
                    <li>
                      <a href="{{route('reviews.pending')}}"><i data-feather="file-plus"></i> Create</a>
                    </li>
                    <li>
                      <a href="{{route('reviews.index')}}"><i data-feather="file-plus"></i> All Reviews</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sidebar-landing-page" data-bs-toggle="collapse">
                  <i data-feather="airplay"></i>
                  <span> Landing Page </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-landing-page">
                  <ul class="nav-second-level">                   
                    
                    <li>
                      <a href="{{route('campaign.create')}}"><i data-feather="file-plus"></i> Create</a>
                    </li>
                    <li>
                      <a href="{{route('campaign.index')}}"><i data-feather="file-plus"></i> Campaign</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              
              <li>
                <a href="#sidebar-users" data-bs-toggle="collapse">
                  <i data-feather="user"></i>
                  <span> Users </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-users">
                  <ul class="nav-second-level">
                    <li>
                      <a href="{{route('users.index')}}"><i data-feather="file-plus"></i> User</a>
                    </li>
                    <li>
                      <a href="{{route('roles.index')}}"><i data-feather="file-plus"></i> Roles</a>
                    </li>
                    <li>
                      <a href="{{route('permissions.index')}}"><i data-feather="file-plus"></i> Permissions</a>
                    </li>
                    <li>
                      <a href="{{route('customers.index')}}"><i data-feather="file-plus"></i> Customers</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items -->
              <li>
                <a href="#siebar-sitesetting" data-bs-toggle="collapse">
                  <i data-feather="settings"></i>
                  <span> Site Setting </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="siebar-sitesetting">
                  <ul class="nav-second-level">
                    <li>
                      <a href="{{route('settings.index')}}"><i data-feather="file-plus"></i> General Setting</a>
                    </li>
                    <li>
                      <a href="{{route('languages.index')}}"><i data-feather="globe"></i> Languages</a>
                    </li>
                    <li>
                      <a href="{{route('currencies.index')}}"><i data-feather="dollar-sign"></i> Currencies</a>
                    </li>
                    <li>
                      <a href="{{route('pixels.index')}}"><i data-feather="file-plus"></i> Pixels Setting</a>
                    </li>
                    <li>
                      <a href="{{route('socialmedias.index')}}"><i data-feather="file-plus"></i> Social Media</a>
                    </li>
                    <li>
                      <a href="{{route('contact.index')}}"><i data-feather="file-plus"></i> Contact</a>
                    </li>
                    <li>
                      <a href="{{route('pages.index')}}"><i data-feather="file-plus"></i> Create Page</a>
                    </li>
                    <li>
                      <a href="{{route('shippingcharges.index')}}"><i data-feather="file-plus"></i> Shipping Charge</a>
                    </li>
                    <li>
                      <a href="{{route('orderstatus.index')}}"><i data-feather="file-plus"></i> Order Status</a>
                    </li>
                    <li>
                      <a href="{{route('announcement.index')}}"><i data-feather="file-plus"></i> Announcement</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sidebar-api-integration" data-bs-toggle="collapse">
                  <i data-feather="save"></i>
                  <span> API Integration </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-api-integration">
                  <ul class="nav-second-level">                   
                    <li>
                      <a href="{{route('paymentgeteway.manage')}}"><i data-feather="file-plus"></i> Payment Gateway</a>
                    </li>
                    <li>
                      <a href="{{route('smsgeteway.manage')}}"><i data-feather="file-plus"></i> SMS Gateway</a>
                    </li>
                    <li>
                      <a href="{{route('courierapi.manage')}}"><i data-feather="file-plus"></i> Courier API</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sidebar-pixel-gtm" data-bs-toggle="collapse">
                  <i data-feather="save"></i>
                  <span> G. Pixel and GTM </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-pixel-gtm">
                  <ul class="nav-second-level">                   
                    <li>
                      <a href="{{route('tagmanagers.index')}}"><i data-feather="file-plus"></i> Tag Manager</a>
                    </li>
                    <li>
                      <a href="{{route('pixels.index')}}"><i data-feather="file-plus"></i> Pixel Manage</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#siebar-banner" data-bs-toggle="collapse">
                  <i data-feather="image"></i>
                  <span> Banner & Ads </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="siebar-banner">
                  <ul class="nav-second-level">
                    <li>
                      <a href="{{route('banner_category.index')}}"><i data-feather="file-plus"></i> Banner Category</a>
                    </li>
                    <li>
                      <a href="{{route('banners.index')}}"><i data-feather="file-plus"></i> Banner & Ads</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sitebar-report" data-bs-toggle="collapse">
                  <i data-feather="pie-chart"></i>
                  <span> Reports </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sitebar-report">
                  <ul class="nav-second-level">
                    <li>
                      <a href="{{route('admin.stock_report')}}"><i data-feather="file-plus"></i> Stock Report</a>
                    </li>
                    <li>
                      <a href="{{route('customers.ip_block')}}"><i data-feather="file-plus"></i> IP Block</a>
                    </li>
                    <li>
                      <a href="{{route('admin.order_report')}}"><i data-feather="file-plus"></i> Order Reports</a>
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
              <div class="col-md-12 text-end">&copy; {{$generalsetting->name}} <a href="https://wa.me/8801742982002" target="_blank">Z5Tech</a></div>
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
      function showAdminLoader(labelText) {
        $('#adminLoaderLabel').text(labelText || 'Processing...');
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
                if (id) {
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/pathao-city') }}?city_id=" + id,
                        success: function(res) {
                            if (res && res.data && res.data.data) {
                                $(".pathaozone").empty();
                                $(".pathaozone").append('<option value="">Select..</option>');
                                $.each(res.data.data, function(index, zone) {
                                    $(".pathaozone").append('<option value="' + zone.zone_id + '">' + zone.zone_name + '</option>');
                                    $('.pathaozone').trigger("chosen:updated");
                                });
                            } else {
                                 $(".pathaoarea").empty();
                                $(".pathaozone").empty();
                            }
                        }
                    });
                } else {
                     $(".pathaoarea").empty();
                    $(".pathaozone").empty();
                }
            });
        });
    </script>
    <script type="text/javascript"> 
        $(document).ready(function() {
            $('.pathaozone').change(function() {
                var id = $(this).val();
                if (id) {
                    $.ajax({
                        type: "GET",
                        url: "{{ url('admin/pathao-zone') }}?zone_id=" + id,
                        success: function(res) {
                            if (res && res.data && res.data.data) {
                                $(".pathaoarea").empty();
                                $(".pathaoarea").append('<option value="">Select..</option>');
                                $.each(res.data.data, function(index, area) {
                                    $(".pathaoarea").append('<option value="' + area.area_id + '">' + area.area_name + '</option>');
                                    $('.pathaoarea').trigger("chosen:updated");
                                });
                            } else {
                                $(".pathaoarea").empty();
                            }
                        }
                    });
                } else {
                    $(".pathaoarea").empty();
                }
            });
        });
    </script>
    @yield('script')
    <script>
      (function () {
        var EMPTY_HTML = '<div class="sc-empty-state"><span class="sc-empty-emoji" aria-hidden="true">😔</span><h5 class="sc-empty-title">Data Not Found</h5><p class="sc-empty-desc">No records found right now.</p></div>';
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
        });
      })();
    </script>
  </body>
</html>
