@php
    $cartContent = Cart::instance('shopping')->content();
    $cartCount = Cart::instance('shopping')->count();
    $subtotal = str_replace([',', '.00'], '', (string) Cart::instance('shopping')->subtotal());
@endphp
<a href="{{ route('customer.checkout') }}" aria-label="{{ gh_t('Shopping Cart') }}">
    <p class="margin-shopping">
        <i class="fa-solid fa-cart-shopping"></i>
        <span>{{ $cartCount }}</span>
    </p>
</a>
<div class="cshort-summary">
    <div class="sc-mini-cart-header">
        <span><i class="fa-solid fa-bag-shopping me-1"></i> {{ gh_t('Your Cart') }}</span>
        <span class="sc-mini-cart-badge">{{ $cartCount }} {{ gh_t('Items') }}</span>
    </div>
    @if($cartContent->isNotEmpty())
        <ul class="sc-mini-cart-list">
            @foreach($cartContent as $value)
            <li class="sc-mini-cart-item">
                <a href="{{ route('product', $value->options->slug ?? $value->id) }}" class="sc-mini-cart-thumb">
                    <img src="{{ \App\Helpers\MediaHelper::url($value->options->image ?? '') }}" alt="{{ $value->name }}" width="48" height="48" loading="lazy" />
                </a>
                <div class="sc-mini-cart-info">
                    <a href="{{ route('product', $value->options->slug ?? $value->id) }}" class="sc-mini-cart-title">{{ Str::limit($value->name, 34) }}</a>
                    <div class="sc-mini-cart-meta">
                        <span>{{ gh_t('Qty') }}: {{ $value->qty }}</span>
                        @if(!empty($value->options->product_size))
                            <span>• {{ $value->options->product_size }}</span>
                        @endif
                        @if(!empty($value->options->product_color))
                            <span>• {{ $value->options->product_color }}</span>
                        @endif
                    </div>
                    <div class="sc-mini-cart-price">{{ gh_price((float) $value->price * (int) $value->qty) }}</div>
                </div>
                <button type="button" class="remove-cart cart_remove sc-mini-cart-remove" data-id="{{ $value->rowId }}" aria-label="{{ gh_t('Remove') }} {{ $value->name }}" title="{{ gh_t('Remove') }}">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </li>
            @endforeach
        </ul>
        <div class="sc-mini-cart-footer">
            <div class="sc-mini-cart-total">
                <span>{{ gh_t('Subtotal') }}</span>
                <strong>{{ gh_price((float) $subtotal) }}</strong>
            </div>
            <div class="sc-mini-cart-actions">
                <a href="{{ route('cart.show') }}" class="sc-mini-view-btn"><i class="fa-solid fa-cart-plus me-1"></i> {{ gh_t('View Cart') }}</a>
                <a href="{{ route('customer.checkout') }}" class="go_cart"><i class="fa-solid fa-bag-shopping me-1"></i> {{ gh_t('Checkout') }}</a>
            </div>
        </div>
    @else
        <div class="sc-mini-cart-empty">
            <i class="fa-solid fa-cart-arrow-down"></i>
            <p>{{ gh_t('Your cart is currently empty') }}</p>
        </div>
    @endif
</div>
