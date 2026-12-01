@extends('frontEnd.layouts.master')
@section('title', gh_t('Order Tracking Result'))
@section('content')
<section class="auth-section py-4">
    <div class="container">
        <div class="sc-track-container">
            @foreach($order as $key => $value)
                @php
                    $statusObj = App\Models\OrderStatus::where('id', $value->order_status)->first();
                    $statusName = $statusObj ? $statusObj->name : 'Processing';
                    $orderdetails = App\Models\OrderDetails::where(['order_id' => $value->id])->get();
                    $subtotalAmt = max(0, (float) $value->amount - (float) $value->shipping_charge);
                @endphp
                <div class="sc-track-result-card">
                    <div class="sc-track-result-head">
                        <div>
                            <h2><i class="fa-solid fa-truck-fast me-2"></i>{{ gh_t('Order Tracking Result') }}</h2>
                            <small style="color: rgba(255,255,255,0.75);">{{ gh_t('Invoice') }} #{{ $value->invoice_id }}</small>
                        </div>
                        <span class="sc-track-status-pill">
                            <i class="fa-solid fa-circle-dot"></i> {{ $statusName }}
                        </span>
                    </div>

                    <div class="sc-track-meta-grid">
                        <div class="sc-track-meta-box">
                            <span>{{ gh_t('Invoice ID') }}</span>
                            <strong>#{{ $value->invoice_id }}</strong>
                        </div>
                        <div class="sc-track-meta-box">
                            <span>{{ gh_t('Order Date') }}</span>
                            <strong>{{ \Carbon\Carbon::parse($value->created_at)->format('d M Y, h:i A') }}</strong>
                        </div>
                        <div class="sc-track-meta-box">
                            <span>{{ gh_t('Order Status') }}</span>
                            <strong style="color: var(--brand-primary);">{{ $statusName }}</strong>
                        </div>
                    </div>

                    <div class="sc-track-table-wrap">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle sc-track-table mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ gh_t('Product') }}</th>
                                        <th class="text-center" style="width: 110px;">{{ gh_t('Quantity') }}</th>
                                        <th class="text-end" style="width: 150px;">{{ gh_t('Price') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderdetails as $product)
                                    <tr>
                                        <td>
                                            <strong>{{ $product->product_name }}</strong>
                                            @if(!empty($product->product_size) || !empty($product->product_color))
                                                <div class="text-muted small">
                                                    @if(!empty($product->product_size)) {{ gh_t('Size') }}: {{ $product->product_size }} @endif
                                                    @if(!empty($product->product_color)) {{ gh_t('Color') }}: {{ $product->product_color }} @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ $product->qty }}</td>
                                        <td class="text-end fw-semibold">{{ gh_price($product->sale_price * $product->qty) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end">{{ gh_t('Subtotal') }}</th>
                                        <td class="text-end fw-semibold">{{ gh_price($subtotalAmt) }}</td>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="text-end">{{ gh_t('Delivery Charge') }}</th>
                                        <td class="text-end fw-semibold">{{ gh_price($value->shipping_charge) }}</td>
                                    </tr>
                                    <tr class="table-light">
                                        <th colspan="2" class="text-end">{{ gh_t('Grand Total') }}</th>
                                        <td class="text-end fw-bold" style="color: var(--brand-primary); font-size: 15px;">{{ gh_price($value->amount) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                            <a href="{{ route('customer.order_track') }}" class="sc-auth-alt-btn" style="width: auto;">
                                <i class="fa-solid fa-magnifying-glass"></i> {{ gh_t('Track Another Order') }}
                            </a>
                            <a href="{{ route('home') }}" class="view_more_btn m-0">
                                <i class="fa-solid fa-house"></i> {{ gh_t('Back to Home') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
