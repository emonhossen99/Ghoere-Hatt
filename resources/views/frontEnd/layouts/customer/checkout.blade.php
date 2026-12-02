@extends('frontEnd.layouts.master')
@section('title', gh_t('Customer Checkout'))
@push('css')
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/select2.min.css') }}" />
@endpush
@section('content')
<section class="sc-checkout-section py-4">
    @php
        $subtotal = Cart::instance('shopping')->subtotal();
        $subtotal = str_replace(',', '', $subtotal);
        $subtotal = str_replace('.00', '', $subtotal);
        $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
        $checkoutPhone = $contact->hotline ?? $contact->phone ?? '';
        $currCode = gh_currency_code();
    @endphp
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5 cus-order-2">
                <div class="checkout-shipping">
                    <form action="{{ route('customer.ordersave') }}" method="POST" data-parsley-validate="">
                        @csrf
                        <div class="card sc-checkout-card">
                            <div class="card-header sc-checkout-card-header">
                                <h5 class="mb-2 d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-truck-fast text-primary"></i>
                                    <span>{{ gh_t('Billing & Shipping Details') }}</span>
                                </h5>
                                <p class="mb-0 small text-muted">
                                    {{ gh_t('Checkout Notice Prefix') }}
                                    <strong style="color:var(--brand-primary);">"{{ gh_t('Place Order') }}"</strong>
                                    {{ gh_t('Checkout Notice Middle') }}
                                    @if($checkoutPhone)
                                        <a href="tel:{{ $checkoutPhone }}" class="fw-bold text-decoration-none" style="color:var(--brand-primary);">{{ $checkoutPhone }}</a>
                                    @endif
                                    {{ gh_t('Checkout Notice Suffix') }}
                                </p>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label for="name" class="form-label fw-semibold">{{ gh_t('Full Name') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="name"
                                                class="form-control @error('name') is-invalid @enderror" name="name"
                                                value="{{ old('name', Auth::guard('customer')->user()->name ?? '') }}"
                                                required placeholder="{{ gh_t('Enter your full name') }}" />
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label for="phone" class="form-label fw-semibold">{{ gh_t('Phone Number') }} <span class="text-danger">*</span></label>
                                            <input type="tel" minlength="8" maxlength="18" id="phone"
                                                class="form-control @error('phone') is-invalid @enderror" name="phone"
                                                value="{{ old('phone', Auth::guard('customer')->user()->phone ?? '') }}"
                                                required placeholder="{{ gh_t('Enter your mobile number') }}" />
                                            @error('phone')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label for="address" class="form-label fw-semibold">{{ gh_t('Delivery Address') }} <span class="text-danger">*</span></label>
                                            <input type="text" id="address"
                                                class="form-control @error('address') is-invalid @enderror"
                                                name="address"
                                                value="{{ old('address', Auth::guard('customer')->user()->address ?? '') }}"
                                                required placeholder="{{ gh_t('House, road, area, city & postal code') }}" />
                                            @error('address')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group mb-3">
                                            <label for="area" class="form-label fw-semibold">{{ gh_t('Select Delivery Area') }} <span class="text-danger">*</span></label>
                                            <select id="area"
                                                class="form-select @error('area') is-invalid @enderror" name="area"
                                                required>
                                                @foreach ($shippingcharge as $key => $value)
                                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('area')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="radio_payment mb-3">
                                            <label id="payment_method" class="form-label fw-semibold d-block mb-2">{{ gh_t('Payment Method') }}</label>
                                            <div class="payment-methods">
                                                <div class="form-check p_cash">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio1" value="Cash On Delivery" checked required />
                                                    <label class="form-check-label" for="inlineRadio1">
                                                        {{ gh_t('Cash On Delivery') }}
                                                    </label>
                                                </div>
                                                @if($bkash_gateway)
                                                <div class="form-check p_bkash">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio2" value="bkash" required />
                                                    <label class="form-check-label" for="inlineRadio2">
                                                        bKash
                                                    </label>
                                                </div>
                                                @endif
                                                @if($shurjopay_gateway)
                                                <div class="form-check p_shurjo">
                                                    <input class="form-check-input" type="radio" name="payment_method"
                                                        id="inlineRadio3" value="shurjopay" required />
                                                    <label class="form-check-label" for="inlineRadio3">
                                                        Shurjopay
                                                    </label>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button class="order_place" type="submit">
                                            <i class="fa-solid fa-lock me-2"></i> {{ gh_t('Place Order') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-7 cust-order-1">
                <div class="cart_details table-responsive-sm">
                    <div class="card sc-checkout-card">
                        <div class="card-header sc-checkout-card-header">
                            <h5 class="mb-0 d-flex align-items-center gap-2">
                                <i class="fa-solid fa-receipt text-primary"></i>
                                <span>{{ gh_t('Order Summary') }}</span>
                            </h5>
                        </div>
                        <div class="card-body cartlist">
                            @include('frontEnd.layouts.ajax.cart')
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
<script src="{{ asset('public/frontEnd/js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $(".select2").select2();
    });
</script>
<script>
    $("#area").on("change", function() {
        var id = $(this).val();
        if (typeof showLoader === "function") showLoader();
        $.ajax({
            type: "GET",
            data: { id: id },
            url: "{{ route('shipping.charge') }}",
            dataType: "html",
            success: function(response) {
                $(".cartlist").html(response);
            },
            complete: function() {
                if (typeof hideLoader === "function") hideLoader();
            }
        });
    });
</script>
@php
    $checkoutItems = Cart::instance('shopping')->content()->map(function($cartInfo) use ($currCode) {
        return [
            'item_id' => (string) $cartInfo->id,
            'item_name' => (string) $cartInfo->name,
            'price' => gh_convert($cartInfo->price),
            'item_brand' => (string) ($cartInfo->options->brand ?? ''),
            'item_category' => (string) ($cartInfo->options->category ?? ''),
            'item_variant' => trim(implode(' / ', array_filter([$cartInfo->options->product_size ?? null, $cartInfo->options->product_color ?? null]))),
            'currency' => $currCode,
            'quantity' => max(1, (int) ($cartInfo->qty ?? 1)),
        ];
    })->values();
@endphp
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        var checkoutPayload = {
            currency: @json($currCode),
            value: {{ gh_convert($subtotal) }},
            shipping: {{ gh_convert($shipping) }},
            items: @json($checkoutItems)
        };
        if (typeof window.scTrack === "function") {
            window.scTrack("view_cart", checkoutPayload);
            window.scTrack("begin_checkout", checkoutPayload);
        }
        $('input[name="payment_method"]').on("change", function() {
            if (typeof window.scTrack === "function") {
                window.scTrack("add_payment_info", Object.assign({}, checkoutPayload, {
                    payment_type: $(this).val()
                }));
            }
        });
        $('form[action*="order-save"]').on("submit", function() {
            if (typeof window.scTrack === "function") {
                var selectedMethod = $('input[name="payment_method"]:checked').val() || "Cash On Delivery";
                window.scTrack("add_payment_info", Object.assign({}, checkoutPayload, {
                    payment_type: selectedMethod
                }));
            }
        });
    });
</script>
@endpush