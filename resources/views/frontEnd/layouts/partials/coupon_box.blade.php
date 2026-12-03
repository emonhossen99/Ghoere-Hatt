@php
    $appliedCoupon = Session::get('coupon');
    $appliedDiscount = (float) Session::get('discount', 0);
@endphp
<div class="sc-summary-coupon">
    @if($appliedCoupon && $appliedDiscount > 0)
        <div class="sc-coupon-applied">
            <div class="sc-coupon-applied-info">
                <span class="sc-coupon-tag"><i class="fa-solid fa-tag"></i> {{ $appliedCoupon }}</span>
                <small>-{{ gh_price($appliedDiscount) }}</small>
            </div>
            <form action="{{ route('cart.coupon.remove') }}" method="POST" class="m-0 js-coupon-remove-form">
                @csrf
                <button type="submit" class="sc-coupon-remove-btn" title="Remove coupon">
                    <i class="fa-solid fa-xmark"></i> Remove
                </button>
            </form>
        </div>
    @else
        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="sc-coupon-input-group js-coupon-apply-form">
            @csrf
            <input type="text" name="code" class="form-control" placeholder="{{ gh_t('Apply Coupon') }}" required autocomplete="off" />
            <button type="submit" class="btn btn-primary">{{ gh_t('Apply') }}</button>
        </form>
    @endif
</div>
