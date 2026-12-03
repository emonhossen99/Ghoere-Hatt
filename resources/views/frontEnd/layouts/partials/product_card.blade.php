@php
    $hasVariants = ($value->prosizes && $value->prosizes->isNotEmpty()) || ($value->procolors && $value->procolors->isNotEmpty());
    $discountPct = ($value->old_price && $value->old_price > $value->new_price)
        ? round((($value->old_price - $value->new_price) * 100) / $value->old_price)
        : 0;
    $imgUrl = \App\Helpers\MediaHelper::url($value->image?->image);
@endphp
<article class="product_item sc-product-tile">
    <div class="product_item_inner">
        @if($discountPct > 0)
        <div class="sale-badge">
            <span class="sale-badge-pill">-{{ $discountPct }}% {{ gh_t('OFF') }}</span>
        </div>
        @endif

        <div class="pro_quick_actions">
            <button type="button" class="pro_quick_btn quick_view" data-id="{{ $value->id }}" aria-label="{{ gh_t('Quick View') }} {{ $value->name }}" title="{{ gh_t('Quick View') }}">
                <i class="fa-regular fa-eye"></i>
            </button>
        </div>

        <div class="pro_img">
            <a href="{{ route('product', $value->slug) }}" aria-label="{{ $value->name }}">
                <img src="{{ $imgUrl }}"
                     alt="{{ $value->name }}"
                     width="300"
                     height="300"
                     loading="{{ !empty($eager) ? 'eager' : 'lazy' }}"
                     decoding="async" />
            </a>
        </div>

        <div class="pro_des">
            <h4 class="pro_name">
                <a href="{{ route('product', $value->slug) }}">{{ Str::limit($value->name, 75) }}</a>
            </h4>
            <div class="pro_price">
                <p>
                    <span>{{ gh_price($value->new_price) }}</span>
                    @if($value->old_price && $value->old_price > $value->new_price)
                    <del>{{ gh_price($value->old_price) }}</del>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="pro_btn sc-card-actions">
        @if($hasVariants)
            <button type="button" class="sc-card-btn sc-card-btn-cart quick_view" data-id="{{ $value->id }}">
                <i class="fa-solid fa-cart-plus"></i><span>{{ gh_t('Add to Cart') }}</span>
            </button>
            <a href="{{ route('product', $value->slug) }}" class="sc-card-btn sc-card-btn-order">
                <i class="fa-solid fa-bag-shopping"></i><span>{{ gh_t('Order Now') }}</span>
            </a>
        @else
            <button type="button" class="sc-card-btn sc-card-btn-cart addcartbutton" data-id="{{ $value->id }}">
                <i class="fa-solid fa-cart-plus"></i><span>{{ gh_t('Add to Cart') }}</span>
            </button>
            <form action="{{ route('cart.store') }}" method="POST" class="m-0">
                @csrf
                <input type="hidden" name="id" value="{{ $value->id }}" />
                <input type="hidden" name="qty" value="1" />
                <button type="submit" class="sc-card-btn sc-card-btn-order">
                    <i class="fa-solid fa-bag-shopping"></i><span>{{ gh_t('Order Now') }}</span>
                </button>
            </form>
        @endif
    </div>
</article>
