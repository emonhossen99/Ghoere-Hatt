@extends('frontEnd.layouts.master')
@section('title', gh_t('My Orders'))
@section('content')
<section class="customer-section py-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-4">
                @include('frontEnd.layouts.customer.sidebar')
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="sc-panel-card mb-0">
                    <div class="sc-panel-card-head">
                        <h5><i class="fa-solid fa-bag-shopping text-primary"></i> {{ gh_t('My Orders') }} ({{ $orders->count() }})</h5>
                        <a href="{{ route('customer.order_track') }}" class="sc-auth-link"><i class="fa-solid fa-truck-fast"></i> {{ gh_t('Track Order') }}</a>
                    </div>
                    <div class="sc-panel-card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>{{ gh_t('Invoice ID') }}</th>
                                        <th>{{ gh_t('Order Date') }}</th>
                                        <th>{{ gh_t('Total') }}</th>
                                        <th>{{ gh_t('Discount') }}</th>
                                        <th>{{ gh_t('Order Status') }}</th>
                                        <th class="text-end">{{ gh_t('Invoice') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $key => $value)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>#{{ $value->invoice_id }}</strong></td>
                                        <td>{{ $value->created_at->format('d M Y') }}</td>
                                        <td><strong>{{ gh_price($value->amount) }}</strong></td>
                                        <td>{{ gh_price($value->discount) }}</td>
                                        <td><span class="sc-order-badge">{{ $value->status ? $value->status->name : 'Pending' }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('customer.invoice', ['id' => $value->id]) }}" class="sc-action-icon-btn">
                                                <i class="fa-solid fa-eye"></i> {{ gh_t('Invoice') }}
                                            </a>
                                            @if($value->admin_note)
                                            <a href="{{ route('customer.order_note', ['id' => $value->id]) }}" class="sc-action-icon-btn" style="background: var(--brand-primary);">
                                                <i class="fa-solid fa-note-sticky"></i> Note
                                            </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr class="sc-empty-row">
                                        <td colspan="7">
                                            <div class="sc-empty-state">
                                                <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="52" height="52" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                                                <h5 class="sc-empty-title">Data Not Found</h5>
                                                <p class="sc-empty-desc">You haven't placed any orders yet.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
