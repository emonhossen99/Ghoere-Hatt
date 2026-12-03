<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Toastr;

class ShoppingController extends Controller
{
    private function shoppingSubtotal(): float
    {
        $raw = (string) Cart::instance('shopping')->subtotal();
        return max(0.0, (float) str_replace(',', '', $raw));
    }

    private function recalcCartCoupon(): float
    {
        return Coupon::recalculateSessionDiscount($this->shoppingSubtotal());
    }
    private function buildProductTrackPayload($product, int $qty, ?string $size = null, ?string $color = null): array
    {
        $price = (float) ($product->new_price ?? $product->price ?? 0);
        $variant = trim(implode(' / ', array_filter([$size, $color])));

        return [
            'currency' => 'BDT',
            'value' => $price * $qty,
            'items' => [[
                'item_id' => (string) $product->id,
                'item_name' => (string) $product->name,
                'price' => $price,
                'item_brand' => (string) ($product->brand?->name ?? ''),
                'item_category' => (string) ($product->category?->name ?? ''),
                'item_variant' => $variant,
                'currency' => 'BDT',
                'quantity' => $qty,
            ]],
        ];
    }

    private function withTrackHeader($response, string $eventName, array $payload)
    {
        return $response->header('X-GH-Track', base64_encode(json_encode([
            'event' => $eventName,
            'data' => $payload,
        ])));
    }

    public function addTocartGet($id, $qty = 1, Request $request = null)
    {
        $quantity = max(1, min(100, (int) $qty));
        $productInfo = Product::where(['id' => (int) $id, 'status' => 1])
            ->with(['image', 'category:id,name', 'brand:id,name'])
            ->firstOrFail();

        $cartinfo = Cart::instance('shopping')->add([
            'id' => $productInfo->id,
            'name' => $productInfo->name,
            'qty' => $quantity,
            'price' => $productInfo->new_price,
            'options' => [
                'image' => $productInfo->image ? $productInfo->image->image : 'public/frontEnd/images/no-image.png',
                'old_price' => $productInfo->old_price,
                'slug' => $productInfo->slug,
                'purchase_price' => $productInfo->purchase_price,
                'category' => $productInfo->category?->name ?? '',
                'brand' => $productInfo->brand?->name ?? '',
            ],
        ]);

        $this->recalcCartCoupon();
        $payload = $this->buildProductTrackPayload($productInfo, $quantity);
        return $this->withTrackHeader(response()->json($cartinfo), 'add_to_cart', $payload);
    }

    public function cart_show()
    {
        $data = Cart::instance('shopping')->content();
        return view('frontEnd.layouts.pages.cart', compact('data'));
    }

    public function cart_store(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|integer|exists:products,id',
            'qty' => 'nullable|integer|min:1|max:100',
        ]);

        $product = Product::where(['id' => $request->id, 'status' => 1])
            ->with(['image', 'category:id,name', 'brand:id,name'])
            ->firstOrFail();

        $qty = max(1, min(100, (int) ($request->qty ?? 1)));

        Cart::instance('shopping')->add([
            'id' => $product->id,
            'name' => $product->name,
            'qty' => $qty,
            'price' => $product->new_price,
            'options' => [
                'slug' => $product->slug,
                'image' => $product->image ? $product->image->image : 'public/frontEnd/images/no-image.png',
                'old_price' => $product->old_price ?? $product->new_price,
                'purchase_price' => $product->purchase_price,
                'category' => $product->category?->name ?? '',
                'brand' => $product->brand?->name ?? '',
                'product_size' => $request->product_size,
                'product_color' => $request->product_color,
                'pro_unit' => $request->pro_unit,
            ],
        ]);

        $this->recalcCartCoupon();
        $payload = $this->buildProductTrackPayload($product, $qty, $request->product_size, $request->product_color);

        if ($request->ajax()) {
            return $this->withTrackHeader(
                response()->json(['status' => 'success', 'message' => 'Product added to cart']),
                'add_to_cart',
                $payload
            );
        }

        session()->flash('track_events', [['event' => 'add_to_cart', 'data' => $payload]]);
        Toastr::success('Product successfully add to cart', 'Success!');
        return redirect()->route('customer.checkout');
    }

    public function cart_remove(Request $request)
    {
        $removed = Cart::instance('shopping')->get($request->id);
        $trackPayload = null;
        if ($removed) {
            $qty = max(1, (int) $removed->qty);
            $price = (float) $removed->price;
            $trackPayload = [
                'currency' => 'BDT',
                'value' => $price * $qty,
                'items' => [[
                    'item_id' => (string) $removed->id,
                    'item_name' => (string) $removed->name,
                    'price' => $price,
                    'item_brand' => (string) ($removed->options->brand ?? ''),
                    'item_category' => (string) ($removed->options->category ?? ''),
                    'item_variant' => trim(implode(' / ', array_filter([$removed->options->product_size ?? null, $removed->options->product_color ?? null]))),
                    'currency' => 'BDT',
                    'quantity' => $qty,
                ]],
            ];
        }

        Cart::instance('shopping')->update($request->id, 0);
        $this->recalcCartCoupon();
        $data = Cart::instance('shopping')->content();
        $response = response()->view('frontEnd.layouts.ajax.cart', compact('data'));

        return $trackPayload ? $this->withTrackHeader($response, 'remove_from_cart', $trackPayload) : $response;
    }

    public function cart_increment(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        $trackPayload = null;
        if ($item) {
            $qty = min(100, (int) $item->qty + 1);
            Cart::instance('shopping')->update($request->id, $qty);
            $this->recalcCartCoupon();
            $trackPayload = [
                'currency' => 'BDT',
                'value' => (float) $item->price,
                'items' => [[
                    'item_id' => (string) $item->id,
                    'item_name' => (string) $item->name,
                    'price' => (float) $item->price,
                    'item_brand' => (string) ($item->options->brand ?? ''),
                    'item_category' => (string) ($item->options->category ?? ''),
                    'currency' => 'BDT',
                    'quantity' => 1,
                ]],
            ];
        }
        $data = Cart::instance('shopping')->content();
        $response = response()->view('frontEnd.layouts.ajax.cart', compact('data'));

        return $trackPayload ? $this->withTrackHeader($response, 'add_to_cart', $trackPayload) : $response;
    }

    public function cart_decrement(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        $trackPayload = null;
        if ($item && (int) $item->qty > 1) {
            $qty = max(1, (int) $item->qty - 1);
            Cart::instance('shopping')->update($request->id, $qty);
            $this->recalcCartCoupon();
            $trackPayload = [
                'currency' => 'BDT',
                'value' => (float) $item->price,
                'items' => [[
                    'item_id' => (string) $item->id,
                    'item_name' => (string) $item->name,
                    'price' => (float) $item->price,
                    'item_brand' => (string) ($item->options->brand ?? ''),
                    'item_category' => (string) ($item->options->category ?? ''),
                    'currency' => 'BDT',
                    'quantity' => 1,
                ]],
            ];
        }
        $data = Cart::instance('shopping')->content();
        $response = response()->view('frontEnd.layouts.ajax.cart', compact('data'));

        return $trackPayload ? $this->withTrackHeader($response, 'remove_from_cart', $trackPayload) : $response;
    }

    public function cart_count(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.cart_count', compact('data'));
    }

    public function mobilecart_qty(Request $request)
    {
        $data = Cart::instance('shopping')->count();
        return view('frontEnd.layouts.ajax.mobilecart_qty', compact('data'));
    }

    public function couponApply(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $code = strtoupper(trim((string) $request->code));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Invalid coupon code.'], 422);
            }
            Toastr::error('Invalid coupon code.', 'Failed!');
            return redirect()->back();
        }

        $subtotal = $this->shoppingSubtotal();
        $result = $coupon->validateForSubtotal($subtotal);

        if (!$result['valid']) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $result['message']], 422);
            }
            Toastr::error($result['message'], 'Failed!');
            return redirect()->back();
        }

        Session::put('coupon', $coupon->code);
        Session::put('discount', $result['discount']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'code' => $coupon->code,
                'discount' => $result['discount'],
                'cart_html' => view('frontEnd.layouts.ajax.cart')->render(),
            ]);
        }

        Toastr::success($result['message'], 'Success!');
        return redirect()->back();
    }

    public function couponRemove(Request $request)
    {
        Session::forget(['coupon', 'discount']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Coupon removed.',
                'cart_html' => view('frontEnd.layouts.ajax.cart')->render(),
            ]);
        }

        Toastr::info('Coupon removed.', 'Info');
        return redirect()->back();
    }
}
