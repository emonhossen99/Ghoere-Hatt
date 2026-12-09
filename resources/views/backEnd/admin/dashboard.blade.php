@extends('backEnd.layouts.master')
@section('title','Dashboard')
@section('css')
<link href="{{asset('public/backEnd/')}}/assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('public/backEnd/')}}/assets/libs/selectize/css/selectize.bootstrap3.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="container-fluid pt-2">
    <!-- Hero Welcome Banner -->
    <div class="dashboard-hero-banner anim-enter mt-2" style="--anim-delay: 0ms;">
        <div class="row align-items-center">
            <div class="col-md-7">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="live-pulse-dot"></span>
                    <span style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#94a3b8;">Live Store Overview</span>
                </div>
                <h3>Welcome back, {{ Auth::user()->name }}</h3>
                <p>Here is what is happening across your orders, revenue, and catalog today ({{ now()->format('d M, Y') }}).</p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="{{ route('products.create') }}" class="btn btn-light btn-sm fw-semibold rounded-pill px-3">
                    <i class="fe-plus me-1"></i> Add Product
                </a>
                <a href="{{ route('admin.orders', ['slug' => 'pending']) }}" class="btn btn-warning btn-sm fw-semibold rounded-pill px-3 text-dark">
                    <i class="fe-clock me-1"></i> Pending ({{ $pending_orders }})
                </a>
                <a href="{{ route('settings.index') }}" class="btn btn-outline-light btn-sm fw-semibold rounded-pill px-3">
                    <i class="fe-sliders me-1"></i> Theme
                </a>
            </div>
        </div>
    </div>

    <!-- Primary KPI Cards -->
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-3 anim-enter" style="--anim-delay: 60ms;">
            <div class="card kpi-card kpi-card-indigo mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="kpi-label mb-1">Total Orders</p>
                            <h3 class="kpi-value mb-1"><span class="count-up" data-target="{{ $total_order }}">{{ $total_order }}</span></h3>
                            <span class="kpi-subtext"><i class="fe-zap"></i> Today: <strong>{{ $today_order }}</strong> new</span>
                        </div>
                        <div class="kpi-icon-badge">
                            <i class="fe-shopping-bag"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php
            $baseCurrSym = $defaultCurrency->symbol ?? ($activeCurrency->symbol ?? '$');
        @endphp
        <div class="col-md-6 col-xl-3 anim-enter" style="--anim-delay: 120ms;">
            <div class="card kpi-card kpi-card-emerald mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="kpi-label mb-1">Total Revenue</p>
                            <h3 class="kpi-value mb-1">{{ $baseCurrSym }}<span class="count-up" data-target="{{ $total_revenue }}">{{ number_format($total_revenue) }}</span></h3>
                            <span class="kpi-subtext"><i class="fe-arrow-up-right"></i> Today: <strong>{{ $baseCurrSym }}{{ number_format($today_revenue) }}</strong></span>
                        </div>
                        <div class="kpi-icon-badge">
                            <i class="fe-trending-up"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3 anim-enter" style="--anim-delay: 180ms;">
            <div class="card kpi-card kpi-card-orange mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="kpi-label mb-1">Active Products</p>
                            <h3 class="kpi-value mb-1"><span class="count-up" data-target="{{ $total_product }}">{{ $total_product }}</span></h3>
                            <span class="kpi-subtext"><i class="fe-alert-circle"></i> Low stock: <strong>{{ $low_stock_count }}</strong></span>
                        </div>
                        <div class="kpi-icon-badge">
                            <i class="fe-package"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3 anim-enter" style="--anim-delay: 240ms;">
            <div class="card kpi-card kpi-card-sky mb-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="kpi-label mb-1">Total Customers</p>
                            <h3 class="kpi-value mb-1"><span class="count-up" data-target="{{ $total_customer }}">{{ $total_customer }}</span></h3>
                            <span class="kpi-subtext"><i class="fe-check-circle"></i> Delivered: <strong>{{ $total_delivery }}</strong></span>
                        </div>
                        <div class="kpi-icon-badge">
                            <i class="fe-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Quick Metrics -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3 anim-enter" style="--anim-delay: 280ms;">
            <div class="mini-stat-pill mini-grad-emerald">
                <div class="d-flex align-items-center gap-2">
                    <span class="mini-stat-icon kpi-bg-emerald"><i class="fe-truck"></i></span>
                    <div>
                        <span class="text-muted d-block" style="font-size:12px;font-weight:600;">Today's Deliveries</span>
                        <strong style="font-size:18px;">{{ $today_delivery }}</strong>
                    </div>
                </div>
                <span class="status-pill status-pill-success">Today</span>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 anim-enter" style="--anim-delay: 320ms;">
            <div class="mini-stat-pill mini-grad-sky">
                <div class="d-flex align-items-center gap-2">
                    <span class="mini-stat-icon kpi-bg-sky"><i class="fe-calendar"></i></span>
                    <div>
                        <span class="text-muted d-block" style="font-size:12px;font-weight:600;">This Week Delivered</span>
                        <strong style="font-size:18px;">{{ $last_week }}</strong>
                    </div>
                </div>
                <span class="status-pill status-pill-info">7 Days</span>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 anim-enter" style="--anim-delay: 360ms;">
            <div class="mini-stat-pill mini-grad-indigo">
                <div class="d-flex align-items-center gap-2">
                    <span class="mini-stat-icon kpi-bg-indigo"><i class="fe-bar-chart-2"></i></span>
                    <div>
                        <span class="text-muted d-block" style="font-size:12px;font-weight:600;">Last Month Delivered</span>
                        <strong style="font-size:18px;">{{ $last_month }}</strong>
                    </div>
                </div>
                <span class="status-pill status-pill-info">30 Days</span>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 anim-enter" style="--anim-delay: 400ms;">
            <div class="mini-stat-pill mini-grad-amber">
                <div class="d-flex align-items-center gap-2">
                    <span class="mini-stat-icon kpi-bg-orange"><i class="fe-clock"></i></span>
                    <div>
                        <span class="text-muted d-block" style="font-size:12px;font-weight:600;">Pending Queue</span>
                        <strong style="font-size:18px;">{{ $pending_orders }}</strong>
                    </div>
                </div>
                <span class="status-pill status-pill-pending">Action</span>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Row -->
    <div class="row g-3 mb-4">
        <div class="col-xl-8 anim-enter" style="--anim-delay: 440ms;">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="header-title mb-0">Sales & Order Analytics</h4>
                            <small class="text-muted">Revenue & order volume ({{ $chartPeriodLabel }})</small>
                        </div>
                        <span class="badge bg-soft-primary text-primary px-3 py-2">{{ $chartPeriodLabel }}</span>
                    </div>
                    <div id="sales-analytics" data-colors="#4f46e5,#10b981" style="min-height: 320px;"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 anim-enter" style="--anim-delay: 480ms;">
            <div class="card h-100 mb-0">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="header-title mb-1">Delivery Fulfillment</h4>
                        <small class="text-muted">Completed deliveries vs total orders</small>
                    </div>
                    <div id="total-revenue" data-colors="#10b981" class="my-2"></div>
                    <div class="row text-center border-top pt-3">
                        <div class="col-6 border-end">
                            <p class="text-muted mb-1" style="font-size:12px;">Delivered</p>
                            <h5 class="mb-0 fw-bold">{{ $total_delivery }}</h5>
                        </div>
                        <div class="col-6">
                            <p class="text-muted mb-1" style="font-size:12px;">Total Orders</p>
                            <h5 class="mb-0 fw-bold">{{ $total_order }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Pipeline & Quick Controls + Top Categories -->
    <div class="row g-3 mb-4">
        <div class="col-xl-7 anim-enter" style="--anim-delay: 500ms;">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="header-title mb-0">Order Pipeline Overview</h4>
                            <small class="text-muted">Click any stage to manage those orders directly</small>
                        </div>
                        <a href="{{ route('admin.orders', ['slug' => 'all']) }}" class="btn btn-sm btn-soft-primary px-3">All Orders</a>
                    </div>
                    <div class="row g-2">
                        @foreach($status_breakdown as $st)
                        @php
                            $pct = $total_order > 0 ? round(($st->orders_count / $total_order) * 100, 1) : 0;
                        @endphp
                        <div class="col-sm-6 col-md-4">
                            <a href="{{ route('admin.orders', ['slug' => $st->slug]) }}" class="pipeline-item">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold" style="font-size:13px;">{{ $st->name }}</span>
                                    <span class="badge bg-soft-primary text-primary">{{ $st->orders_count }}</span>
                                </div>
                                <div class="progress" style="height:5px;border-radius:4px;background:#e2e8f0;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ max(3, $pct) }}%; background: var(--admin-indigo);"></div>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size:11px;">{{ $pct }}% of total orders</small>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5 anim-enter" style="--anim-delay: 520ms;">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 class="header-title mb-0">Top Categories & Quick Access</h4>
                            <small class="text-muted">Active catalog distribution & shortcuts</small>
                        </div>
                        <a href="{{ route('categories.index') }}" class="btn btn-sm btn-soft-primary px-3"><i class="fe-list me-1"></i> Manage</a>
                    </div>
                    <div class="row g-2 mb-3">
                        @foreach($top_categories as $cat)
                        <div class="col-sm-6">
                            <a href="{{ route('categories.edit', $cat->id) }}" class="quick-shortcut-tile py-2">
                                <img src="{{ \App\Helpers\MediaHelper::url($cat->image) }}" alt="{{ $cat->name }}" width="32" height="32" style="object-fit:cover;border-radius:4px;" />
                                <div class="overflow-hidden">
                                    <div class="text-truncate" style="font-size:12.5px;">{{ $cat->name }}</div>
                                    <small class="text-muted" style="font-size:11px;">{{ $cat->products_count }} Products</small>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                    <div class="row g-2">
                        <div class="col-6 col-sm-4">
                            <a href="{{ route('admin.order.create') }}" class="quick-shortcut-tile justify-content-center py-2">
                                <i class="fe-shopping-cart text-primary"></i> <span>New Order</span>
                            </a>
                        </div>
                        <div class="col-6 col-sm-4">
                            <a href="{{ route('admin.stock_report') }}" class="quick-shortcut-tile justify-content-center py-2">
                                <i class="fe-bar-chart-2 text-success"></i> <span>Stock Report</span>
                            </a>
                        </div>
                        <div class="col-12 col-sm-4">
                            <a href="{{ route('settings.index') }}" class="quick-shortcut-tile justify-content-center py-2">
                                <i class="fe-settings text-warning"></i> <span>Site Config</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user() && (Auth::user()->can('setting-edit') || Auth::user()->hasRole('Admin')) && isset($headerSetting))
    @php
        $headerBarToggles = [
            [
                'key' => 'show_announcement_bar',
                'title' => 'Top Announcement Bar',
                'desc' => 'Promo ticker strip at very top of header',
                'checked' => (bool) ($headerSetting->show_announcement_bar ?? 1),
                'icon' => 'fe-volume-2',
            ],
            [
                'key' => 'show_top_utility_bar',
                'title' => 'Top Utility Bar',
                'desc' => 'Contact number, email & switchers bar',
                'checked' => (bool) ($headerSetting->show_top_utility_bar ?? 1),
                'icon' => 'fe-layout',
            ],
            [
                'key' => 'show_language_switcher',
                'title' => 'Language Switcher',
                'desc' => 'Allow customers to switch store language',
                'checked' => (bool) ($headerSetting->show_language_switcher ?? 1),
                'icon' => 'fe-globe',
            ],
            [
                'key' => 'show_currency_switcher',
                'title' => 'Currency Switcher',
                'desc' => 'Allow customers to switch store currency',
                'checked' => (bool) ($headerSetting->show_currency_switcher ?? 1),
                'icon' => 'fe-dollar-sign',
            ],
        ];
    @endphp
    <div class="row g-3 mb-3">
        <div class="col-12 anim-enter" style="--anim-delay: 520ms;">
            <div class="card mb-0">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h4 class="header-title mb-0"><i class="fe-sliders text-primary me-1"></i> Storefront Header Bars Visibility</h4>
                            <small class="text-muted">Show or hide top header bars dynamically without editing code</small>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('announcement.index') }}" class="btn btn-xs btn-soft-primary px-2 py-1"><i class="fe-edit-3 me-1"></i> Announcement Text</a>
                            <a href="{{ route('settings.index') }}" class="btn btn-xs btn-soft-secondary px-2 py-1"><i class="fe-settings me-1"></i> General Settings</a>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach($headerBarToggles as $hb)
                        <div class="col-md-6 col-xl-3">
                            <div class="p-2 px-3 border rounded bg-light d-flex align-items-center justify-content-between gap-2 h-100">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold text-dark d-flex align-items-center gap-1" style="font-size:13px;">
                                        <i class="{{ $hb['icon'] }} text-primary"></i>
                                        <span class="text-truncate">{{ $hb['title'] }}</span>
                                    </div>
                                    <small class="text-muted d-block text-truncate" style="font-size:11px;">{{ $hb['desc'] }}</small>
                                    <span class="badge mt-1 js-hb-badge {{ $hb['checked'] ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}" data-hb-badge="{{ $hb['key'] }}">
                                        {{ $hb['checked'] ? 'Visible' : 'Hidden' }}
                                    </span>
                                </div>
                                <label class="switch mb-0 flex-shrink-0">
                                    <input type="checkbox" class="js-header-bar-toggle" data-key="{{ $hb['key'] }}" {{ $hb['checked'] ? 'checked' : '' }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Tables Row -->
    <div class="row g-3">
        <div class="col-xl-7 anim-enter" style="--anim-delay: 520ms;">
            <div class="card mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="header-title mb-0">Latest Orders</h4>
                        <a href="{{ route('admin.orders', ['slug' => 'all']) }}" class="btn btn-sm btn-soft-primary rounded-pill px-3">View All</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-borderless table-hover table-nowrap table-centered m-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latest_order as $order)
                                <tr>
                                    <td>
                                        <img src="{{ \App\Helpers\MediaHelper::url($order->product?->image?->image) }}" alt="product" class="rounded-circle avatar-sm object-fit-cover" />
                                    </td>
                                    <td class="fw-semibold">#{{ $order->invoice_id }}</td>
                                    <td>{{ $order->customer?->name ?? 'Guest' }}</td>
                                    <td class="fw-bold">{{ $baseCurrSym }}{{ number_format($order->amount) }}</td>
                                    <td>
                                        @php
                                            $stName = $order->status?->name ?? 'Status #' . $order->order_status;
                                            $pillClass = match((int) $order->order_status) {
                                                5 => 'status-pill-success',
                                                6 => 'status-pill-danger',
                                                1 => 'status-pill-pending',
                                                default => 'status-pill-info',
                                            };
                                        @endphp
                                        <span class="status-pill {{ $pillClass }}">{{ $stName }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.order.invoice', ['invoice_id' => $order->invoice_id]) }}" class="btn btn-xs btn-light rounded-pill" title="Invoice">
                                            <i class="fe-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">No orders yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5 anim-enter" style="--anim-delay: 560ms;">
            <div class="card mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="header-title mb-0">Latest Customers</h4>
                        <a href="{{ route('customers.index') }}" class="btn btn-sm btn-soft-primary rounded-pill px-3"><i class="fe-list me-1"></i> View All</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-borderless table-nowrap table-hover table-centered m-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Joined</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latest_customer as $customer)
                                <tr>
                                    <td class="fw-semibold">{{ $customer->name }}</td>
                                    <td>{{ $customer->phone }}</td>
                                    <td class="text-muted">{{ $customer->created_at ? $customer->created_at->format('d M Y') : '' }}</td>
                                    <td>
                                        <span class="status-pill {{ $customer->status === 'active' ? 'status-pill-success' : 'status-pill-danger' }}">
                                            {{ ucfirst($customer->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No customers yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{asset('public/backEnd/')}}/assets/libs/apexcharts/apexcharts.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Smooth KPI Number Counter Animation
    document.querySelectorAll('.count-up').forEach(function (el) {
        var target = parseInt(el.dataset.target || '0', 10);
        if (!target || target <= 0) return;
        var duration = 650;
        var startTime = performance.now();
        function tick(now) {
            var progress = Math.min((now - startTime) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = Math.floor(eased * target);
            el.textContent = current.toLocaleString();
            if (progress < 1) requestAnimationFrame(tick);
            else el.textContent = target.toLocaleString();
        }
        requestAnimationFrame(tick);
    });

    // Delivery Radial Chart
    var radialEl = document.querySelector('#total-revenue');
    if (radialEl && typeof ApexCharts !== 'undefined') {
        new ApexCharts(radialEl, {
            series: [{{ $delivery_rate }}],
            chart: {
                height: 245,
                type: 'radialBar',
                animations: { enabled: true, easing: 'easeinout', speed: 850 }
            },
            plotOptions: {
                radialBar: {
                    hollow: { size: '68%' },
                    dataLabels: {
                        name: { fontSize: '13px', color: '#64748b' },
                        value: {
                            fontSize: '26px',
                            fontWeight: 700,
                            formatter: function (val) { return val + '%'; }
                        }
                    }
                }
            },
            colors: ['#10b981'],
            labels: ['Delivered']
        }).render();
    }

    // Sales & Orders Chart
    var salesEl = document.querySelector('#sales-analytics');
    if (salesEl && typeof ApexCharts !== 'undefined') {
        var labels = [@foreach($monthly_sale as $sale) '{{ $chartPeriodLabel === "Monthly Overview" ? date("M Y", strtotime($sale->date)) : date("d M", strtotime($sale->date)) }}', @endforeach];
        var revenues = [@foreach($monthly_sale as $sale) {{ (int) $sale->amount }}, @endforeach];
        var orderCounts = [@foreach($monthly_sale as $sale) {{ (int) $sale->orders_count }}, @endforeach];

        if (labels.length === 0) {
            labels = ['Today'];
            revenues = [0];
            orderCounts = [0];
        }

        @php
            $revLabel = 'Revenue (' . ($baseCurrSym ?? '$') . ')';
        @endphp
        var revLabel = @json($revLabel);
        new ApexCharts(salesEl, {
            series: [
                { name: revLabel, type: 'column', data: revenues },
                { name: 'Orders', type: 'area', data: orderCounts }
            ],
            chart: {
                height: 325,
                type: 'line',
                toolbar: { show: false },
                animations: { enabled: true, easing: 'easeinout', speed: 750 }
            },
            stroke: { width: [0, 3], curve: 'smooth' },
            plotOptions: { bar: { columnWidth: '45%', borderRadius: 4 } },
            colors: ['#4f46e5', '#10b981'],
            fill: {
                opacity: [0.9, 0.18]
            },
            labels: labels,
            yaxis: [
                { title: { text: revLabel } },
                { opposite: true, title: { text: 'Orders' } }
            ],
            grid: { borderColor: '#f1f5f9' }
        }).render();
    }

    document.querySelectorAll('.js-header-bar-toggle').forEach(function (input) {
        input.addEventListener('change', function () {
            var key = this.dataset.key;
            var checked = this.checked ? 1 : 0;
            var el = this;
            var badge = document.querySelector('[data-hb-badge="' + key + '"]');
            el.disabled = true;

            fetch('{{ route('admin.header_bars.toggle') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ key: key, value: checked })
            })
            .then(function (res) {
                if (!res.ok) throw new Error('Request failed');
                return res.json();
            })
            .then(function (data) {
                if (badge) {
                    badge.textContent = checked ? 'Visible' : 'Hidden';
                    badge.classList.toggle('bg-soft-success', !!checked);
                    badge.classList.toggle('text-success', !!checked);
                    badge.classList.toggle('bg-soft-danger', !checked);
                    badge.classList.toggle('text-danger', !checked);
                }
                if (typeof toastr !== 'undefined') {
                    toastr.success(data.message || 'Updated successfully');
                }
            })
            .catch(function () {
                el.checked = !checked;
                if (typeof toastr !== 'undefined') {
                    toastr.error('Failed to update header visibility');
                }
            })
            .finally(function () {
                el.disabled = false;
            });
        });
    });
});
</script>
@endsection
