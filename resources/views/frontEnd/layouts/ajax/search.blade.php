@if(count($products) > 0)
<div class="search_product_list">
    <div class="search-panel-header px-3 pt-2 pb-1">
        <span class="search-section-label">{{ gh_t('Matching Products') }}</span>
    </div>
    <ul class="search-results-ul">
        @foreach($products as $value)
        <li>
            <a href="{{ route('product', $value->slug) }}" class="search-result-item">
                <div class="search_img">
                    <img src="{{ \App\Helpers\MediaHelper::url($value->image?->image) }}" alt="{{ $value->name }}" width="48" height="48" loading="lazy">
                </div>
                <div class="search_content">
                    <p class="name">{{ Str::limit($value->name, 65) }}</p>
                    <p class="price">
                        <span>{{ gh_price($value->new_price) }}</span>
                        @if($value->old_price && $value->old_price > $value->new_price)
                            <del>{{ gh_price($value->old_price) }}</del>
                        @endif
                    </p>
                </div>
            </a>
        </li>
        @endforeach
    </ul>
</div>
@else
<div class="p-4 text-center text-muted" style="font-size: 13.5px;">
    <i class="fa-solid fa-magnifying-glass mb-2 d-block" style="font-size: 18px; opacity: .5;"></i>
    {{ gh_t('No matching products found.') }}
</div>
@endif
