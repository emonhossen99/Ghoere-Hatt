@php
    $subtotal = Cart::instance('shopping')->subtotal();
    $subtotal = (float) str_replace([',', '.00'], '', (string) $subtotal);
    $shipping = (float) (Session::get('shipping') ? Session::get('shipping') : 0);
    $discount = (float) \App\Models\Coupon::recalculateSessionDiscount($subtotal);
@endphp
<div class="table-responsive">
<table class="cart_table table table-bordered table-striped text-center mb-0">
    <thead>
        <tr>
            <th style="width: 10%;">{{ gh_t('Delete') }}</th>
            <th style="width: 48%;">{{ gh_t('Product') }}</th>
            <th style="width: 22%;">{{ gh_t('Quantity') }}</th>
            <th style="width: 20%;">{{ gh_t('Price') }}</th>
        </tr>
    </thead>
    <tbody data-no-auto-empty="1">
        @forelse(Cart::instance('shopping')->content() as $value)
        <tr>
            <td>
                <a href="javascript:void(0);" class="cart_remove" data-id="{{ $value->rowId }}" title="{{ gh_t('Remove') }}"><i class="fas fa-trash text-danger"></i></a>
            </td>
            <td class="text-start sc-cart-prod-cell">
                <a href="{{ route('product', $value->options->slug) }}" class="sc-cart-prod-link text-dark fw-semibold text-decoration-none">
                    <img src="{{ \App\Helpers\MediaHelper::url($value->options->image ?? '') }}" alt="{{ $value->name }}" />
                    <span class="sc-cart-prod-name">{{ Str::limit($value->name, 42) }}</span>
                </a>
                @if($value->options->product_size || $value->options->product_color)
                <div class="sc-cart-prod-meta">
                    @if($value->options->product_size)<small>{{ gh_t('Size') }}: {{ $value->options->product_size }}</small>@endif
                    @if($value->options->product_color)<small>{{ gh_t('Color') }}: {{ $value->options->product_color }}</small>@endif
                </div>
                @endif
            </td>
            <td class="cart_qty">
                <div class="qty-cart sc-cart-qty">
                    <div class="quantity">
                        <button type="button" class="minus cart_decrement" data-id="{{ $value->rowId }}">-</button>
                        <input type="text" value="{{ $value->qty }}" readonly placeholder="{{ gh_t('Qty') }}" />
                        <button type="button" class="plus cart_increment" data-id="{{ $value->rowId }}">+</button>
                    </div>
                </div>
            </td>
            <td><strong>{{ gh_price($value->price) }}</strong></td>
        </tr>
        @empty
        <tr class="sc-empty-row">
            <td colspan="4" class="py-4 text-center">
                <div class="sc-empty-state">
                    <span class="sc-empty-emoji" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="2"/><circle cx="9.2" cy="9.5" r="1.25" fill="currentColor"/><circle cx="14.8" cy="9.5" r="1.25" fill="currentColor"/><path d="M8.5 15.8c.9-1.6 2.1-2.3 3.5-2.3s2.6.7 3.5 2.3" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"/></svg></span>
                    <h5 class="sc-empty-title mb-1">{{ gh_t('Data Not Found') }}</h5>
                    <p class="sc-empty-desc mb-2">{{ gh_t('Your cart is currently empty.') }}</p>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-bag-shopping me-1"></i> {{ gh_t('Continue Shopping') }}</a>
                </div>
            </td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="3" class="text-end px-4">{{ gh_t('Subtotal') }}</th>
            <td><span id="net_total"><strong>{{ gh_price($subtotal) }}</strong></span></td>
        </tr>
        <tr>
            <th colspan="3" class="text-end px-4">{{ gh_t('Delivery Charge') }}</th>
            <td><span id="cart_shipping_cost"><strong>{{ gh_price($shipping) }}</strong></span></td>
        </tr>
        @if($discount > 0)
        <tr>
            <th colspan="3" class="text-end px-4 text-success">{{ gh_t('Discount') }} @if(Session::get('coupon'))<small>({{ Session::get('coupon') }})</small>@endif</th>
            <td><span id="cart_discount_cost" class="text-success"><strong>-{{ gh_price($discount) }}</strong></span></td>
        </tr>
        @endif
        <tr>
            <th colspan="3" class="text-end px-4">{{ gh_t('Grand Total') }}</th>
            <td><span id="grand_total"><strong class="text-primary">{{ gh_price(max(0, ($subtotal + $shipping) - $discount)) }}</strong></span></td>
        </tr>
    </tfoot>
</table>
</div>
@if(Cart::instance('shopping')->count() > 0)
    @include('frontEnd.layouts.partials.coupon_box')
@endif
