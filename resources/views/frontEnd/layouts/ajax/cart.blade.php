@php
    $subtotal = Cart::instance('shopping')->subtotal();
    $subtotal = str_replace(',', '', $subtotal);
    $subtotal = str_replace('.00', '', $subtotal);
    $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
    $discount = Session::get('discount') ? Session::get('discount') : 0;
@endphp
<table class="cart_table table table-bordered table-striped text-center mb-0">
    <thead>
        <tr>
            <th style="width: 15%;">{{ gh_t('Delete') }}</th>
            <th style="width: 45%;">{{ gh_t('Product') }}</th>
            <th style="width: 20%;">{{ gh_t('Quantity') }}</th>
            <th style="width: 20%;">{{ gh_t('Price') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach(Cart::instance('shopping')->content() as $value)
        <tr>
            <td>
                <a href="javascript:void(0);" class="cart_remove" data-id="{{ $value->rowId }}" title="{{ gh_t('Remove') }}"><i class="fas fa-trash text-danger"></i></a>
            </td>
            <td class="text-start">
                <a href="{{ route('product', $value->options->slug) }}" class="d-inline-flex align-items-center gap-2 text-dark fw-semibold text-decoration-none">
                    <img src="{{ \App\Helpers\MediaHelper::url($value->options->image ?? '') }}" alt="{{ $value->name }}" style="height:34px;width:34px;object-fit:cover;border-radius:4px;" />
                    <span>{{ Str::limit($value->name, 26) }}</span>
                </a>
                @if($value->options->product_size)
                <p class="mb-0 mt-1 small text-muted">{{ gh_t('Size') }}: {{ $value->options->product_size }}</p>
                @endif
                @if($value->options->product_color)
                <p class="mb-0 small text-muted">{{ gh_t('Color') }}: {{ $value->options->product_color }}</p>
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
        @endforeach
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
        <tr>
            <th colspan="3" class="text-end px-4">{{ gh_t('Grand Total') }}</th>
            <td><span id="grand_total"><strong class="text-primary">{{ gh_price($subtotal + $shipping) }}</strong></span></td>
        </tr>
    </tfoot>
</table>
