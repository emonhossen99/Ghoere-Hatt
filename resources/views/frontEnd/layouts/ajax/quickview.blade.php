<div class="modal-view quick-product">
	<button class="close-modal">x</button>
	<div class="quick-product-img">
		<img src="{{asset($data->image->image)}}" alt="">
	</div>
	<div class="quick-product-content">
		<div class="product-details-cart">
            <p class="name">{{$data->name}}</p>
             <p style="display: none;" class="product_star"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i> ({{$data->reviews_count}} {{ gh_t('Reviews') }})</p>
            <p class="details-price">{{ gh_price($data->new_price) }} @if($data->old_price)<del>{{ gh_price($data->old_price) }}</del>@endif</p>
            <div class="details_short">
                {!! \App\Helpers\HtmlSanitizer::clean($data->short_description) !!}
            </div>
            <form action="{{route('cart.store')}}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{$data->id}}">                
                
                <div class="qty-cart">
                    <div class="quantity">
                        <span class="minus">-</span>
                        <input type="text" name="qty" value="1" placeholder="{{ gh_t('Qty') }}" />
                        <span class="plus">+</span>
                    </div>
                    <button type="submit" class="add-to-cart cart_store" data-id="{{$data->id}}">{{ gh_t('Add to Cart') }}</button>
                </div>
            </form>
            <a href="{{route('product',['id'=>$data->id])}}" style="display: none;" class="details-wishlist">Go To Details</a>
            <div class="col-12 mt-3 delivery_details">
                <table class="table">
                    <tbody>                                    
                        <tr>
                            <td class="sc-clean-font">
                               {{ gh_t('Category') }}: {{ $data->category->name }}
                            </td>                                        
                        </tr>
                        <tr>
                            <td class="sc-clean-font">
                               {{ gh_t('Brand') }}: {{ $data->brand ? $data->brand->name : '' }}
                            </td>                                        
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
	</div>
</div>
<script src="{{asset('public/frontEnd/js/jquery-3.6.3.min.js')}}"></script>
<script>
	$('.close-modal').on('click',function(){
        $("#custom-modal").hide();
        $("#page-overlay").hide();
     });
</script>
<script>
    $(document).ready(function() {
        $('.minus').click(function () {
            var $input = $(this).parent().find('input');
            var count = parseInt($input.val()) - 1;
            count = count < 1 ? 1 : count;
            $input.val(count);
            $input.change();
            return false;
        });
        $('.plus').click(function () {
            var $input = $(this).parent().find('input');
            $input.val(parseInt($input.val()) + 1);
            $input.change();
            return false;
        });
        if (typeof window.scTrack === "function") {
            @php $qvCurr = gh_currency_code(); @endphp
            window.scTrack("view_item", {
                currency: @json($qvCurr),
                value: {{ gh_convert($data->new_price) }},
                items: [{
                    item_id: @json((string) $data->id),
                    item_name: @json($data->name),
                    price: {{ gh_convert($data->new_price) }},
                    item_brand: @json($data->brand ? $data->brand->name : ''),
                    item_category: @json($data->category ? $data->category->name : ''),
                    currency: @json($qvCurr),
                    quantity: 1
                }]
            });
        }
    });
</script>
<!-- cart js start -->