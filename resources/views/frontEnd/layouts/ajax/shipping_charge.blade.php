@php
    $subtotal = Cart::instance('shopping')->subtotal();
    $subtotal=str_replace(',','',$subtotal);
    $subtotal=str_replace('.00', '',$subtotal);
    view()->share('subtotal',$subtotal);
    $shipping = Session::get('shipping')?Session::get('shipping'):0;
    $discount = Session::get('discount')?Session::get('discount'):0;
@endphp

<h5>{{ gh_t('Cart Summary') }}</h5>
    <table class="table">
        <tbody>
            <tr>
                <td>{{ gh_t('Items') }}</td>
                <td>{{ Cart::instance('shopping')->count() }} ({{ gh_t('Qty') }})</td>
            </tr>
            <tr>
                <td>{{ gh_t('Subtotal') }}</td>
                <td>{{ gh_price($subtotal) }}</td>
            </tr>
            <tr>
                <td>{{ gh_t('Shipping') }}</td>
                <td>{{ gh_price($shipping) }}</td>
            </tr>
            <tr>
                <td>{{ gh_t('Discount') }}</td>
                <td>{{ gh_price($discount) }}</td>
            </tr>
            <tr>
                <td>{{ gh_t('Total') }}</td>
                <td><strong>{{ gh_price(($subtotal + $shipping) - $discount) }}</strong></td>
            </tr>
        </tbody>
    </table>