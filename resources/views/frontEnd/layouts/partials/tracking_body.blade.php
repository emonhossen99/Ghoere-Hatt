@php
    $gs = $generalsetting ?? null;
    $gtmList = collect($gtm_code ?? [])->filter(fn($g) => !empty($g->code))->values();
    $flashedEvents = session('track_events', []);
@endphp

@foreach($gtmList as $gtm)
@php $gtmId = 'GTM-' . preg_replace('/^GTM-/i', '', trim((string) $gtm->code)); @endphp
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmId) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endforeach

<script>
(function (w) {
    if (w.scTrack) return;

    function toNum(v, fallback) {
        var n = parseFloat(v);
        return isNaN(n) ? (fallback || 0) : n;
    }

    function normalizeItems(rawItems) {
        if (!Array.isArray(rawItems)) return [];
        return rawItems.map(function (it) {
            return {
                item_id: String(it.item_id || it.id || ''),
                item_name: String(it.item_name || it.name || ''),
                price: toNum(it.price, 0),
                item_brand: String(it.item_brand || it.brand || ''),
                item_category: String(it.item_category || it.category || ''),
                item_variant: String(it.item_variant || it.variant || it.size || it.color || ''),
                currency: String(it.currency || w.scCurrencyCode || @json(gh_currency_code())),
                quantity: Math.max(1, parseInt(it.quantity || it.qty || 1, 10) || 1)
            };
        });
    }

    w.scTrack = function (eventName, payload) {
        payload = payload || {};
        var currency = String(payload.currency || w.scCurrencyCode || @json(gh_currency_code()));
        var items = normalizeItems(payload.items || []);
        var totalValue = payload.value !== undefined
            ? toNum(payload.value, 0)
            : items.reduce(function (sum, it) { return sum + (it.price * it.quantity); }, 0);
        var contentIds = items.map(function (it) { return it.item_id; }).filter(Boolean);
        var numItems = items.reduce(function (sum, it) { return sum + it.quantity; }, 0) || (payload.num_items || 1);
        var contents = items.map(function (it) {
            return {
                id: it.item_id,
                content_id: it.item_id,
                content_name: it.item_name,
                quantity: it.quantity,
                price: it.price,
                item_price: it.price
            };
        });

        // 1. GTM DataLayer (GA4 Ecommerce schema)
        w.dataLayer = w.dataLayer || [];
        if (eventName === 'search') {
            w.dataLayer.push({
                event: 'search',
                search_term: String(payload.search_term || '')
            });
        } else if (eventName === 'complete_registration') {
            w.dataLayer.push({ event: 'sign_up', method: payload.method || 'form' });
        } else if (eventName === 'contact') {
            w.dataLayer.push({ event: 'contact', contact_channel: payload.channel || 'site' });
        } else {
            var ecomObj = {
                currency: currency,
                value: totalValue,
                items: items
            };
            if (payload.transaction_id) ecomObj.transaction_id = String(payload.transaction_id);
            if (payload.shipping !== undefined) ecomObj.shipping = toNum(payload.shipping, 0);
            if (payload.payment_type) ecomObj.payment_type = String(payload.payment_type);
            if (payload.item_list_name) ecomObj.item_list_name = String(payload.item_list_name);

            w.dataLayer.push({ ecommerce: null });
            w.dataLayer.push({
                event: eventName,
                ecommerce: ecomObj
            });
        }

        // 2. Direct Google Analytics 4 (gtag)
        if (w.scTrackingConfig && w.scTrackingConfig.hasGa4 && typeof w.gtag === 'function') {
            if (eventName === 'search') {
                w.gtag('event', 'search', { search_term: String(payload.search_term || '') });
            } else if (eventName === 'complete_registration') {
                w.gtag('event', 'sign_up', { method: payload.method || 'form' });
            } else {
                var gaPayload = {
                    currency: currency,
                    value: totalValue,
                    items: items
                };
                if (payload.transaction_id) gaPayload.transaction_id = String(payload.transaction_id);
                if (payload.shipping !== undefined) gaPayload.shipping = toNum(payload.shipping, 0);
                if (payload.payment_type) gaPayload.payment_type = String(payload.payment_type);
                w.gtag('event', eventName, gaPayload);
            }
        }

        // 3. Facebook / Meta Pixel (fbq)
        if (typeof w.fbq === 'function') {
            var fbBase = {
                content_ids: contentIds,
                content_type: 'product',
                contents: contents,
                value: totalValue,
                currency: currency
            };
            if (items.length === 1 && items[0].item_name) fbBase.content_name = items[0].item_name;
            if (items.length === 1 && items[0].item_category) fbBase.content_category = items[0].item_category;

            switch (eventName) {
                case 'view_item':
                    w.fbq('track', 'ViewContent', fbBase);
                    break;
                case 'view_item_list':
                    w.fbq('trackCustom', 'ViewCategory', {
                        content_category: String(payload.item_list_name || ''),
                        content_ids: contentIds,
                        contents: contents,
                        currency: currency
                    });
                    break;
                case 'search':
                    w.fbq('track', 'Search', { search_string: String(payload.search_term || '') });
                    break;
                case 'add_to_cart':
                    w.fbq('track', 'AddToCart', fbBase);
                    break;
                case 'remove_from_cart':
                    w.fbq('trackCustom', 'RemoveFromCart', fbBase);
                    break;
                case 'view_cart':
                    w.fbq('trackCustom', 'ViewCart', Object.assign({}, fbBase, { num_items: numItems }));
                    break;
                case 'begin_checkout':
                    w.fbq('track', 'InitiateCheckout', Object.assign({}, fbBase, { num_items: numItems }));
                    break;
                case 'add_payment_info':
                    w.fbq('track', 'AddPaymentInfo', fbBase);
                    break;
                case 'purchase':
                    w.fbq('track', 'Purchase', Object.assign({}, fbBase, {
                        num_items: numItems,
                        order_id: String(payload.transaction_id || '')
                    }));
                    break;
                case 'complete_registration':
                    w.fbq('track', 'CompleteRegistration', { status: true });
                    break;
                case 'contact':
                    w.fbq('track', 'Contact', { content_name: String(payload.channel || 'Support') });
                    break;
            }
        }

        // 4. TikTok Pixel (ttq)
        if (w.ttq && typeof w.ttq.track === 'function') {
            var ttBase = {
                contents: contents,
                content_type: 'product',
                value: totalValue,
                currency: currency
            };
            switch (eventName) {
                case 'view_item':
                    w.ttq.track('ViewContent', ttBase);
                    break;
                case 'search':
                    w.ttq.track('Search', { query: String(payload.search_term || '') });
                    break;
                case 'add_to_cart':
                    w.ttq.track('AddToCart', ttBase);
                    break;
                case 'remove_from_cart':
                    w.ttq.track('RemoveFromCart', ttBase);
                    break;
                case 'view_cart':
                    w.ttq.track('ViewCart', ttBase);
                    break;
                case 'begin_checkout':
                    w.ttq.track('InitiateCheckout', ttBase);
                    break;
                case 'add_payment_info':
                    w.ttq.track('AddPaymentInfo', ttBase);
                    break;
                case 'purchase':
                    w.ttq.track('PlaceAnOrder', ttBase);
                    w.ttq.track('CompletePayment', ttBase);
                    break;
                case 'complete_registration':
                    w.ttq.track('CompleteRegistration', {});
                    break;
                case 'contact':
                    w.ttq.track('Contact', {});
                    break;
            }
        }

        // 5. Snapchat Pixel (snaptr)
        if (typeof w.snaptr === 'function') {
            var snapMap = {
                view_item: 'VIEW_CONTENT',
                search: 'SEARCH',
                add_to_cart: 'ADD_CART',
                begin_checkout: 'START_CHECKOUT',
                purchase: 'PURCHASE',
                complete_registration: 'SIGN_UP'
            };
            if (snapMap[eventName]) {
                w.snaptr('track', snapMap[eventName], {
                    currency: currency,
                    price: totalValue,
                    item_ids: contentIds,
                    number_items: numItems,
                    transaction_id: payload.transaction_id ? String(payload.transaction_id) : undefined,
                    search_string: payload.search_term ? String(payload.search_term) : undefined
                });
            }
        }

        // 6. Pinterest Tag (pintrk)
        if (typeof w.pintrk === 'function') {
            var pinMap = {
                view_item: 'pagevisit',
                search: 'search',
                add_to_cart: 'addtocart',
                begin_checkout: 'initiatecheckout',
                purchase: 'checkout',
                complete_registration: 'signup'
            };
            if (pinMap[eventName]) {
                w.pintrk('track', pinMap[eventName], {
                    value: totalValue,
                    currency: currency,
                    order_quantity: numItems,
                    order_id: payload.transaction_id ? String(payload.transaction_id) : undefined,
                    search_query: payload.search_term ? String(payload.search_term) : undefined,
                    line_items: items.map(function (it) {
                        return { product_id: it.item_id, product_name: it.item_name, product_price: it.price, product_quantity: it.quantity };
                    })
                });
            }
        }

        // 7. X (Twitter) Pixel (twq)
        if (typeof w.twq === 'function') {
            var twMap = {
                view_item: 'ViewContent',
                search: 'Search',
                add_to_cart: 'AddToCart',
                begin_checkout: 'InitiateCheckout',
                purchase: 'Purchase',
                complete_registration: 'CompleteRegistration'
            };
            if (twMap[eventName]) {
                w.twq('track', twMap[eventName], {
                    value: String(totalValue),
                    currency: currency,
                    num_items: numItems,
                    contents: contents
                });
            }
        }
    };

    @if(!empty($flashedEvents) && is_array($flashedEvents))
    var flashed = @json($flashedEvents);
    flashed.forEach(function (ev) {
        if (ev && ev.event) {
            w.scTrack(ev.event, ev.data || {});
        }
    });
    @endif
})(window);
</script>

@if(!empty($gs?->custom_body_html))
{!! $gs->custom_body_html !!}
@endif
