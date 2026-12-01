@php
    $currCode = gh_currency_code();
    $trackListItems = $products->getCollection()->map(function ($p) use ($listName, $currCode) {
        return [
            'item_id' => (string) $p->id,
            'item_name' => (string) $p->name,
            'price' => gh_convert($p->new_price),
            'item_category' => (string) $listName,
            'currency' => $currCode,
            'quantity' => 1,
        ];
    })->values()->all();
@endphp
<script>
document.addEventListener("DOMContentLoaded", function() {
    if (typeof window.scTrack === "function") {
        window.scTrack("view_item_list", {
            item_list_name: @json($listName),
            currency: @json($currCode),
            items: @json($trackListItems)
        });
    }
});
</script>
