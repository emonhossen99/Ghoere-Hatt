@extends('frontEnd.layouts.master') @section('title','Shopping Cart') @section('content')
<section class="breadcrumb-section">
 <div class="container">
  <div class="row">
   <div class="col-sm-12">
    <div class="custom-breadcrumb">
     <ul>
      <li><a href="{{route('home')}}">{{ gh_t('Home') }}</a></li>
      <li>
       <a><i class="fa-solid fa-angles-right"></i> </a>
      </li>
      <li><a href="">{{ gh_t('Shopping Cart') }}</a></li>
     </ul>
    </div>
   </div>
  </div>
 </div>
</section>
<!-- breadcrumb end -->
<section class="sc-cart-page">
 @php
     $subtotal = Cart::instance('shopping')->subtotal();
     $subtotal = (float) str_replace([',', '.00'], '', (string) $subtotal);
     view()->share('subtotal', $subtotal);
     $shipping = (float) (Session::get('shipping') ? Session::get('shipping') : 0);
     $discount = (float) \App\Models\Coupon::recalculateSessionDiscount($subtotal);
     $currCode = gh_currency_code();
 @endphp
 <div class="container">
  <div class="row g-3" id="cartlist">
   <div class="col-lg-8">
    <div class="sc-cart-card">
     <div class="cart-title">
      <h4>{{ gh_t('Shopping Cart') }}</h4>
     </div>
     <div class="sc-cart-body">
      <div class="table-responsive">
       <table class="table align-middle mb-0">
        <thead>
         <tr>
          <th>{{ gh_t('Image') }}</th>
          <th>{{ gh_t('Product') }}</th>
          <th>{{ gh_t('Price') }}</th>
          <th>{{ gh_t('Qty') }}</th>
          <th>{{ gh_t('Total') }}</th>
          <th>{{ gh_t('Remove') }}</th>
         </tr>
        </thead>
        <tbody>
         @foreach($data as $value)
         <tr>
          <td><img height="36" width="36" style="object-fit:cover;border-radius:4px;" src="{{ \App\Helpers\MediaHelper::url($value->options->image ?? '') }}" alt="{{ $value->name }}" /></td>
          <td class="cart_name">
              <a href="{{ route('product', $value->options->slug) }}" class="text-dark fw-semibold text-decoration-none">{{ $value->name }}</a>
          </td>
          <td>{{ gh_price($value->price) }}</td>
          <td>
           <div class="qty-cart sc-cart-qty">
            <div class="quantity">
             <button type="button" class="minus cart_decrement" data-id="{{$value->rowId}}">-</button>
             <input type="text" value="{{$value->qty}}" readonly placeholder="{{ gh_t('Qty') }}" />
             <button type="button" class="plus cart_increment" data-id="{{$value->rowId}}">+</button>
            </div>
           </div>
          </td>
          <td><strong>{{ gh_price($value->price * $value->qty) }}</strong></td>
          <td>
           <button type="button" class="remove-cart cart_remove" data-id="{{$value->rowId}}"><i data-feather="x"></i></button>
          </td>
         </tr>
         @endforeach
        </tbody>
       </table>
      </div>
     </div>
    </div>
   </div>
   <div class="col-lg-4">
    <div class="cart-summary">
     <h5>{{ gh_t('Cart Summary') }}</h5>
     <table class="table mb-2">
      <tbody>
       <tr>
        <td>{{ gh_t('Items') }}</td>
        <td class="text-end">{{Cart::instance('shopping')->count()}} ({{ gh_t('Qty') }})</td>
       </tr>
       <tr>
        <td>{{ gh_t('Subtotal') }}</td>
        <td class="text-end">{{ gh_price($subtotal) }}</td>
       </tr>
       <tr>
        <td>{{ gh_t('Shipping') }}</td>
        <td class="text-end">{{ gh_price($shipping) }}</td>
       </tr>
       <tr>
        <td>{{ gh_t('Discount') }}</td>
        <td class="text-end {{ $discount > 0 ? 'text-success fw-bold' : '' }}">{{ $discount > 0 ? '-' : '' }}{{ gh_price($discount) }}</td>
       </tr>
       <tr>
        <td><strong>{{ gh_t('Total') }}</strong></td>
        <td class="text-end"><strong class="text-primary">{{ gh_price(max(0, ($subtotal + $shipping) - $discount)) }}</strong></td>
       </tr>
      </tbody>
     </table>

     @include('frontEnd.layouts.partials.coupon_box')

     <a href="{{route('customer.checkout')}}" class="go_cart"><i class="fa-solid fa-bag-shopping me-1"></i> {{ gh_t('Proceed to Checkout') }}</a>
    </div>
   </div>
  </div>
 </div>
</section>
@php
    $cartTrackItems = collect($data)->map(function($item) use ($currCode) {
        return [
            'item_id' => (string) $item->id,
            'item_name' => (string) $item->name,
            'price' => gh_convert($item->price),
            'item_brand' => (string) ($item->options->brand ?? ''),
            'item_category' => (string) ($item->options->category ?? ''),
            'item_variant' => trim(implode(' / ', array_filter([$item->options->product_size ?? null, $item->options->product_color ?? null]))),
            'currency' => $currCode,
            'quantity' => max(1, (int) $item->qty),
        ];
    })->values();
@endphp
@endsection
@push('script')
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (typeof window.scTrack === "function") {
        window.scTrack("view_cart", {
            currency: @json($currCode),
            value: {{ gh_convert($subtotal) }},
            items: @json($cartTrackItems)
        });
    }
});
</script>
@endpush
