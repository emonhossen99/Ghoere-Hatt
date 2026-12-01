@extends('frontEnd.layouts.master')
@section('title', gh_t('Order Success'))
@section('content')
<section class="customer-section py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="sc-auth-card mb-4">
                    <div class="sc-auth-header" style="background: linear-gradient(135deg, #059669, #10b981);">
                        <div class="sc-auth-icon" style="background:#fff; color:#059669;"><i class="fa-solid fa-check"></i></div>
                        <h1>{{ gh_t('Thank you! Your order has been placed successfully.') }}</h1>
                        <p>{{ gh_t('Our team will contact you shortly to confirm your delivery.') }}</p>
                    </div>
                    <div class="sc-auth-body">
                        <h5 class="mb-3 fw-bold">{{ gh_t('Order Details') }}</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <td>
                                            <small class="text-muted d-block">{{ gh_t('Invoice ID') }}</small>
                                            <strong>#{{ $order->invoice_id }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted d-block">{{ gh_t('Order Date') }}</small>
                                            <strong>{{ $order->created_at->format('d M Y') }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted d-block">{{ gh_t('Phone Number') }}</small>
                                            <strong>{{ $order->shipping ? $order->shipping->phone : '' }}</strong>
                                        </td>
                                        <td>
                                            <small class="text-muted d-block">{{ gh_t('Total') }}</small>
                                            <strong class="text-primary">{{ gh_price($order->amount) }}</strong>
                                        </td>
                                    </tr>
                                    @php
                                        $payments = App\Models\Payment::where('order_id', $order->id)->first();
                                    @endphp
                                    <tr>
                                        <td colspan="4">
                                            <small class="text-muted d-block">{{ gh_t('Payment Method') }}</small>
                                            <strong>{{ $payments?->payment_method ?? 'Cash On Delivery' }}</strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h5 class="mb-3 fw-bold">{{ gh_t('Order Summary') }}</h5>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ gh_t('Product') }}</th>
                                        <th class="text-end">{{ gh_t('Total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderdetails as $key => $value)
                                    <tr>
                                        <td>{{ $value->product_name }} x {{ $value->qty }}</td>
                                        <td class="text-end"><strong>{{ gh_price($value->sale_price * $value->qty) }}</strong></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-end">{{ gh_t('Subtotal') }}</th>
                                        <td class="text-end"><strong id="net_total">{{ gh_price(max(0, $order->amount - $order->shipping_charge)) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th class="text-end">{{ gh_t('Delivery Charge') }}</th>
                                        <td class="text-end"><strong id="cart_shipping_cost">{{ gh_price($order->shipping_charge) }}</strong></td>
                                    </tr>
                                    <tr class="table-light">
                                        <th class="text-end">{{ gh_t('Grand Total') }}</th>
                                        <td class="text-end"><strong id="grand_total" class="text-primary">{{ gh_price($order->amount) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="p-3 bg-light rounded border mb-3">
                            <h6 class="fw-bold mb-2">{{ gh_t('Billing Information') }}</h6>
                            <p class="mb-1"><strong>{{ $order->shipping ? $order->shipping->name : '' }}</strong></p>
                            <p class="mb-1 text-muted">{{ $order->shipping ? $order->shipping->phone : '' }}</p>
                            <p class="mb-1 text-muted">{{ $order->shipping ? $order->shipping->address : '' }}</p>
                            <p class="mb-0 text-muted">{{ $order->shipping ? $order->shipping->area : '' }}</p>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <a href="{{ route('customer.order_track', ['invoice_id' => $order->invoice_id, 'phone' => $order->shipping?->phone]) }}" class="sc-auth-alt-btn" style="width:auto;">
                                <i class="fa-solid fa-truck-fast"></i> {{ gh_t('Track Order') }}
                            </a>
                            <a href="{{ route('home') }}" class="view_more_btn m-0">
                                <i class="fa-solid fa-store"></i> {{ gh_t('Continue Shopping') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@push('script')
<script src="{{ asset('public/frontEnd/js/parsley.min.js') }}"></script>
<script src="{{ asset('public/frontEnd/js/form-validation.init.js') }}"></script>
@php
    $currCode = gh_currency_code();
    $invId = (string) ($order->invoice_id ?: $order->id);
    $payMethod = $payments->payment_method ?? 'Cash On Delivery';
    $purchaseItems = $order->orderdetails->map(function($item) use ($currCode) {
        return [
            'item_id' => (string) $item->product_id,
            'item_name' => (string) $item->product_name,
            'price' => gh_convert($item->sale_price),
            'item_variant' => trim(implode(' / ', array_filter([$item->product_size ?? null, $item->product_color ?? null]))),
            'currency' => $currCode,
            'quantity' => max(1, (int) $item->qty),
        ];
    })->values();
@endphp
<script>
document.addEventListener("DOMContentLoaded", function() {
    var dedupKey = "gh_purchased_{{ $order->id }}";
    try {
        if (sessionStorage.getItem(dedupKey)) return;
        sessionStorage.setItem(dedupKey, "1");
    } catch (e) {}

    if (typeof window.scTrack === "function") {
        window.scTrack("purchase", {
            transaction_id: @json($invId),
            currency: @json($currCode),
            value: {{ gh_convert($order->amount) }},
            shipping: {{ gh_convert($order->shipping_charge ?? 0) }},
            payment_type: @json($payMethod),
            items: @json($purchaseItems)
        });
    }
});
</script>
@endpush