@extends('frontEnd.layouts.master')
@section('title', gh_t('Dashboard'))
@section('content')
<section class="customer-section py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-4">
                @include('frontEnd.layouts.customer.sidebar')
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="sc-dash-hero">
                    <div>
                        <h2>{{ gh_t('Welcome') }}, {{ $customer->name }}!</h2>
                        <p>{{ gh_t('Manage your orders, invoices, and account details from here.') }}</p>
                    </div>
                    <div class="sc-dash-hero-actions">
                        <a href="{{ route('home') }}" class="sc-dash-hero-btn is-ghost">
                            <i class="fa-solid fa-store"></i> {{ gh_t('Continue Shopping') }}
                        </a>
                        <a href="{{ route('customer.profile_edit') }}" class="sc-dash-hero-btn">
                            <i class="fa-regular fa-pen-to-square"></i> {{ gh_t('Edit Profile') }}
                        </a>
                    </div>
                </div>

                <div class="sc-kpi-grid">
                    <div class="sc-kpi-card">
                        <span class="sc-kpi-icon"><i class="fa-solid fa-bag-shopping"></i></span>
                        <div>
                            <span class="sc-kpi-label">{{ gh_t('Total Orders') }}</span>
                            <span class="sc-kpi-value">{{ $totalOrders }}</span>
                        </div>
                    </div>
                    <div class="sc-kpi-card">
                        <span class="sc-kpi-icon is-amber"><i class="fa-solid fa-clock-rotate-left"></i></span>
                        <div>
                            <span class="sc-kpi-label">{{ gh_t('Processing Orders') }}</span>
                            <span class="sc-kpi-value">{{ $pendingOrders }}</span>
                        </div>
                    </div>
                    <div class="sc-kpi-card">
                        <span class="sc-kpi-icon is-green"><i class="fa-solid fa-circle-check"></i></span>
                        <div>
                            <span class="sc-kpi-label">{{ gh_t('Completed Orders') }}</span>
                            <span class="sc-kpi-value">{{ $completedOrders }}</span>
                        </div>
                    </div>
                    <div class="sc-kpi-card">
                        <span class="sc-kpi-icon is-blue"><i class="fa-solid fa-wallet"></i></span>
                        <div>
                            <span class="sc-kpi-label">{{ gh_t('Total Spent') }}</span>
                            <span class="sc-kpi-value">{{ gh_price($totalSpent) }}</span>
                        </div>
                    </div>
                </div>

                <div class="sc-panel-card">
                    <div class="sc-panel-card-head">
                        <h5><i class="fa-solid fa-receipt text-primary"></i> {{ gh_t('Recent Orders') }}</h5>
                        <a href="{{ route('customer.orders') }}" class="sc-auth-link">{{ gh_t('View All Orders') }} <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="sc-panel-card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ gh_t('Invoice') }}</th>
                                        <th>{{ gh_t('Order Date') }}</th>
                                        <th>{{ gh_t('Total') }}</th>
                                        <th>{{ gh_t('Order Status') }}</th>
                                        <th class="text-end">{{ gh_t('Invoice') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $orderItem)
                                    <tr>
                                        <td><strong>#{{ $orderItem->invoice_id }}</strong></td>
                                        <td>{{ $orderItem->created_at->format('d M Y') }}</td>
                                        <td><strong>{{ gh_price($orderItem->amount) }}</strong></td>
                                        <td><span class="sc-order-badge">{{ $orderItem->status?->name ?? 'Pending' }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('customer.invoice', ['id' => $orderItem->id]) }}" class="sc-action-icon-btn">
                                                <i class="fa-solid fa-eye"></i> {{ gh_t('Invoice') }}
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="fa-solid fa-box-open d-block mb-2" style="font-size: 24px; opacity: 0.45;"></i>
                                            No orders placed yet.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="sc-panel-card mb-0">
                    <div class="sc-panel-card-head">
                        <h5><i class="fa-regular fa-id-card text-primary"></i> {{ gh_t('My Profile Information') }}</h5>
                        <a href="{{ route('customer.profile_edit') }}" class="sc-auth-link"><i class="fa-regular fa-pen-to-square"></i> {{ gh_t('Edit Profile') }}</a>
                    </div>
                    <div class="sc-panel-card-body">
                        <div class="sc-info-grid">
                            <div class="sc-info-item">
                                <span>{{ gh_t('Full Name') }}</span>
                                <strong>{{ $customer->name }}</strong>
                            </div>
                            <div class="sc-info-item">
                                <span>{{ gh_t('Phone Number') }}</span>
                                <strong>{{ $customer->phone }}</strong>
                            </div>
                            <div class="sc-info-item">
                                <span>{{ gh_t('Email (Optional)') }}</span>
                                <strong>{{ $customer->email ?: 'Not provided' }}</strong>
                            </div>
                            <div class="sc-info-item">
                                <span>{{ gh_t('District / Area') }}</span>
                                <strong>{{ $customer->district ?: '—' }} {{ $customer->cust_area ? '• ' . $customer->cust_area->area_name : '' }}</strong>
                            </div>
                            <div class="sc-info-item" style="grid-column: 1 / -1;">
                                <span>{{ gh_t('Delivery Address') }}</span>
                                <strong>{{ $customer->address ?: 'Not provided yet' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
