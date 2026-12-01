@php
    $navCustomer = Auth::guard('customer')->user();
@endphp
<div class="sc-cust-sidebar-card">
    <div class="sc-cust-profile-head">
        <img src="{{ \App\Helpers\MediaHelper::url($navCustomer?->image, 'avatar') }}" alt="{{ $navCustomer?->name ?? 'Customer' }}" class="sc-cust-avatar">
        <span class="sc-cust-greeting">{{ gh_t('Customer Panel') }}</span>
        <h2 class="sc-cust-name">{{ $navCustomer?->name }}</h2>
        @if(!empty($navCustomer?->phone))
        <span class="sc-cust-phone"><i class="fa-solid fa-phone"></i> {{ $navCustomer->phone }}</span>
        @endif
    </div>
    <ul class="sc-cust-nav">
        <li>
            <a href="{{ route('customer.account') }}" class="{{ request()->routeIs('customer.account') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> {{ gh_t('Dashboard') }}
            </a>
        </li>
        <li>
            <a href="{{ route('customer.orders') }}" class="{{ request()->routeIs('customer.orders', 'customer.invoice', 'customer.order_note') ? 'active' : '' }}">
                <i class="fa-solid fa-bag-shopping"></i> {{ gh_t('My Orders') }}
            </a>
        </li>
        <li>
            <a href="{{ route('customer.profile_edit') }}" class="{{ request()->routeIs('customer.profile_edit') ? 'active' : '' }}">
                <i class="fa-regular fa-pen-to-square"></i> {{ gh_t('Edit Profile') }}
            </a>
        </li>
        <li>
            <a href="{{ route('customer.change_pass') }}" class="{{ request()->routeIs('customer.change_pass') ? 'active' : '' }}">
                <i class="fa-solid fa-key"></i> {{ gh_t('Change Password') }}
            </a>
        </li>
        <li>
            <a href="{{ route('customer.order_track') }}" class="{{ request()->routeIs('customer.order_track', 'customer.order_track_result') ? 'active' : '' }}">
                <i class="fa-solid fa-truck-fast"></i> {{ gh_t('Track Order') }}
            </a>
        </li>
        <li class="sc-nav-logout">
            <a href="{{ route('customer.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa-solid fa-right-from-bracket"></i> {{ gh_t('Logout') }}
            </a>
            <form id="logout-form" action="{{ route('customer.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
</div>
