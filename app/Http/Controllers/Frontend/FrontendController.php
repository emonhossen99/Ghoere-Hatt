<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\CreatePage;
use App\Models\District;
use App\Models\Product;
use App\Models\Review;
use App\Models\ShippingCharge;
use App\Models\Subcategory;
use Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Session;

class FrontendController extends Controller
{
    public function index()
    {
        $homeData = Cache::remember('store_home_data_v1', 300, function () {
            $sliders = Banner::where(['status' => 1, 'category_id' => 1])
                ->select('id', 'image', 'link')
                ->get();

            $sliderbottomads = Banner::where(['status' => 1, 'category_id' => 5])
                ->select('id', 'image', 'link')
                ->limit(3)
                ->get();

            $footertopads = Banner::where(['status' => 1, 'category_id' => 6])
                ->select('id', 'image', 'link')
                ->limit(2)
                ->get();

            // Only display categories that actually have at least 1 active product
            $topcategories = Category::where('status', 1)
                ->select('id', 'name', 'slug', 'image')
                ->whereHas('products', fn ($q) => $q->where('status', 1))
                ->withCount(['products' => fn ($q) => $q->where('status', 1)])
                ->get();

            $hotdeal_top = Product::where(['status' => 1, 'topsale' => 1])
                ->orderBy('id', 'DESC')
                ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
                ->with(['image', 'prosizes', 'procolors'])
                ->limit(12)
                ->get();

            $hotdeal_bottom = Product::where(['status' => 1, 'topsale' => 1])
                ->orderBy('id', 'DESC')
                ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
                ->with(['image', 'prosizes', 'procolors'])
                ->skip(12)
                ->limit(12)
                ->get();

            $homeproducts = Category::where(['front_view' => 1, 'status' => 1])
                ->whereHas('products', fn ($q) => $q->where('status', 1))
                ->orderBy('id', 'ASC')
                ->select('id', 'name', 'slug', 'image')
                ->with([
                    'products' => fn ($q) => $q
                        ->where('status', 1)
                        ->select('id', 'name', 'slug', 'category_id', 'new_price', 'old_price', 'stock')
                        ->with(['image', 'prosizes', 'procolors'])
                        ->orderBy('id', 'DESC'),
                ])
                ->get()
                ->map(function ($cat) {
                    $cat->setRelation('products', $cat->products->take(12));
                    return $cat;
                })
                ->filter(fn ($cat) => $cat->products->isNotEmpty())
                ->values();

            $explore_products = Product::where('status', 1)
                ->orderBy('id', 'DESC')
                ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
                ->with(['image', 'prosizes', 'procolors'])
                ->paginate(18, ['*'], 'page', 1)
                ->withPath(route('home.more_products'));

            return compact('sliders', 'topcategories', 'hotdeal_top', 'hotdeal_bottom', 'homeproducts', 'sliderbottomads', 'footertopads', 'explore_products');
        });

        return view('frontEnd.layouts.pages.index', $homeData);
    }

    private function catalogResponse(Request $request, string $view, array $data)
    {
        if ($request->boolean('infinite') || $request->ajax()) {
            $products = $data['products'];
            $html = '';
            foreach ($products as $value) {
                $html .= view('frontEnd.layouts.partials.product_card', [
                    'value' => $value,
                    'eager' => false,
                ])->render();
            }

            return response()->json([
                'html' => $html,
                'next_url' => $products->nextPageUrl(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'first_item' => $products->firstItem() ?? 0,
                'last_item' => $products->lastItem() ?? 0,
                'total' => $products->total(),
            ]);
        }

        return view($view, $data);
    }

    public function moreProducts(Request $request)
    {
        $products = Product::where('status', 1)
            ->orderBy('id', 'DESC')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->with(['image', 'prosizes', 'procolors'])
            ->paginate(18)
            ->withPath(route('home.more_products'));

        return $this->catalogResponse($request, 'frontEnd.layouts.pages.index', compact('products'));
    }

    private function applyCatalogFilters($query, Request $request)
    {
        if ($request->sort == 1) {
            $query->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $query->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $query->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $query->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $query->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $query->orderBy('name', 'desc');
        } else {
            $query->latest();
        }

        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('new_price', [(int) $request->min_price, (int) $request->max_price]);
        }

        return $query;
    }

    public function hotdeals(Request $request)
    {
        $query = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->with(['image', 'prosizes', 'procolors']);

        $this->applyCatalogFilters($query, $request);
        $products = $query->paginate(24)->withQueryString();

        return $this->catalogResponse($request, 'frontEnd.layouts.pages.hotdeals', compact('products'));
    }

    public function category($slug, Request $request)
    {
        $category = Category::where(['slug' => $slug, 'status' => 1])->firstOrFail();

        $priceStats = Product::where(['status' => 1, 'category_id' => $category->id])
            ->selectRaw('COALESCE(MIN(new_price), 0) as min_price, COALESCE(MAX(new_price), 0) as max_price')
            ->first();
        $min_price = $priceStats->min_price ?? 0;
        $max_price = $priceStats->max_price ?? 0;

        $products = Product::where(['status' => 1, 'category_id' => $category->id])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'stock')
            ->with(['image', 'prosizes', 'procolors']);

        $subcategories = Subcategory::where(['category_id' => $category->id, 'status' => 1])
            ->select('id', 'category_id', 'subcategoryName', 'slug')
            ->get();

        $this->applyCatalogFilters($products, $request);

        $selectedSubcategories = array_filter((array) $request->input('subcategory', []));
        if (!empty($selectedSubcategories)) {
            $products->whereIn('subcategory_id', $selectedSubcategories);
        }

        $products = $products->paginate(24)->withQueryString();

        return $this->catalogResponse($request, 'frontEnd.layouts.pages.category', compact('category', 'products', 'subcategories', 'min_price', 'max_price'));
    }

    public function subcategory($slug, Request $request)
    {
        $subcategory = Subcategory::where(['slug' => $slug, 'status' => 1])->firstOrFail();

        $priceStats = Product::where(['status' => 1, 'subcategory_id' => $subcategory->id])
            ->selectRaw('COALESCE(MIN(new_price), 0) as min_price, COALESCE(MAX(new_price), 0) as max_price')
            ->first();
        $min_price = $priceStats->min_price ?? 0;
        $max_price = $priceStats->max_price ?? 0;

        $products = Product::where(['status' => 1, 'subcategory_id' => $subcategory->id])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'subcategory_id', 'stock')
            ->with(['image', 'prosizes', 'procolors']);

        $childcategories = Childcategory::where(['subcategory_id' => $subcategory->id, 'status' => 1])
            ->select('id', 'subcategory_id', 'childcategoryName', 'slug')
            ->get();

        $this->applyCatalogFilters($products, $request);

        $selectedChildcategories = array_filter((array) $request->input('childcategory', []));
        if (!empty($selectedChildcategories)) {
            $products->whereIn('childcategory_id', $selectedChildcategories);
        }

        $products = $products->paginate(24)->withQueryString();

        $impproducts = Cache::remember('store_topsale_sidebar_v1', 600, function () {
            return Product::where(['status' => 1, 'topsale' => 1])
                ->with('image')
                ->limit(6)
                ->select('id', 'name', 'slug')
                ->get();
        });

        return $this->catalogResponse($request, 'frontEnd.layouts.pages.subcategory', compact('subcategory', 'products', 'impproducts', 'childcategories', 'max_price', 'min_price'));
    }

    public function products($slug, Request $request)
    {
        $childcategory = Childcategory::where(['slug' => $slug, 'status' => 1])->firstOrFail();
        $childcategories = Childcategory::where(['subcategory_id' => $childcategory->subcategory_id, 'status' => 1])
            ->select('id', 'subcategory_id', 'childcategoryName', 'slug')
            ->get();

        $priceStats = Product::where(['status' => 1, 'childcategory_id' => $childcategory->id])
            ->selectRaw('COALESCE(MIN(new_price), 0) as min_price, COALESCE(MAX(new_price), 0) as max_price')
            ->first();
        $min_price = $priceStats->min_price ?? 0;
        $max_price = $priceStats->max_price ?? 0;

        $products = Product::where(['status' => 1, 'childcategory_id' => $childcategory->id])
            ->with(['category', 'image', 'prosizes', 'procolors'])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'subcategory_id', 'childcategory_id', 'stock');

        $this->applyCatalogFilters($products, $request);

        $products = $products->paginate(24)->withQueryString();

        $impproducts = Cache::remember('store_topsale_sidebar_v1', 600, function () {
            return Product::where(['status' => 1, 'topsale' => 1])
                ->with('image')
                ->limit(6)
                ->select('id', 'name', 'slug')
                ->get();
        });

        return $this->catalogResponse($request, 'frontEnd.layouts.pages.childcategory', compact('childcategory', 'products', 'impproducts', 'min_price', 'max_price', 'childcategories'));
    }

    public function details($slug)
    {
        $ver = Cache::get('store_catalog_ver', 1);
        $cacheKey = 'store_product_' . md5((string) $slug) . '_v' . $ver;

        $detailData = Cache::remember($cacheKey, 300, function () use ($slug) {
            $details = Product::where(['slug' => $slug, 'status' => 1])
                ->with([
                    'image',
                    'images',
                    'category:id,name,slug',
                    'subcategory:id,subcategoryName,slug',
                    'childcategory:id,childcategoryName,slug',
                    'brand:id,name',
                    'procolors.color',
                    'prosizes.size',
                ])
                ->first();

            if (!$details) {
                return null;
            }

            $products = Product::where(['category_id' => $details->category_id, 'status' => 1])
                ->where('id', '!=', $details->id)
                ->with(['image', 'prosizes', 'procolors'])
                ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
                ->limit(12)
                ->get();

            $reviews = Review::where(['product_id' => $details->id, 'status' => 'active'])
                ->select('id', 'product_id', 'name', 'ratting', 'review', 'created_at')
                ->latest()
                ->get();

            return [
                'details' => $details,
                'products' => $products,
                'reviews' => $reviews,
            ];
        });

        if (!$detailData) {
            abort(404);
        }

        $details = $detailData['details'];
        $products = $detailData['products'];
        $reviews = $detailData['reviews'];
        $productcolors = $details->procolors;
        $productsizes = $details->prosizes;

        $shippingcharge = Cache::remember('store_active_shipping_v1', 600, function () {
            return ShippingCharge::where('status', 1)->get();
        });

        return view('frontEnd.layouts.pages.details', compact('details', 'products', 'shippingcharge', 'productcolors', 'productsizes', 'reviews'));
    }

    public function quickview(Request $request)
    {
        $data['data'] = Product::where(['id' => $request->id, 'status' => 1])
            ->with(['image', 'images', 'category', 'brand'])
            ->withCount('reviews')
            ->first();

        if (!$data['data']) {
            return response('', 404);
        }

        return response(view('frontEnd.layouts.ajax.quickview', $data)->render());
    }

    public function livesearch(Request $request)
    {
        $keyword = trim((string) $request->keyword);
        $category = $request->category;

        if ($keyword === '' && empty($category)) {
            $products = [];
            return view('frontEnd.layouts.ajax.search', compact('products'));
        }

        $products = Product::select('id', 'name', 'slug', 'new_price', 'old_price')
            ->where('status', 1)
            ->with('image')
            ->when($keyword !== '', fn ($q) => $q->where('name', 'LIKE', '%' . $keyword . '%'))
            ->when(!empty($category), fn ($q) => $q->where('category_id', $category))
            ->limit(10)
            ->get();

        return view('frontEnd.layouts.ajax.search', compact('products'));
    }

    public function searchSuggestions(Request $request)
    {
        $cacheKey = 'store_popular_search_terms_v1';
        $pool = Cache::remember($cacheKey, 300, function () {
            $productTerms = Product::where('status', 1)
                ->orderByDesc('topsale')
                ->orderByDesc('id')
                ->limit(24)
                ->pluck('name')
                ->map(function ($name) {
                    $clean = preg_replace('/code\s*:.*$/i', '', (string) $name);
                    $words = preg_split('/\s+/', trim($clean));
                    return strtolower(implode(' ', array_slice($words, 0, 3)));
                });

            $categoryTerms = Category::where('status', 1)
                ->whereHas('products', fn ($q) => $q->where('status', 1))
                ->pluck('name')
                ->map(fn ($n) => strtolower(trim((string) $n)));

            return $categoryTerms->merge($productTerms)
                ->map(fn ($t) => trim($t, " \t\n\r\0\x0B,-|"))
                ->filter(fn ($t) => strlen($t) >= 2)
                ->unique()
                ->values()
                ->all();
        });

        $items = collect($pool);
        if ($request->boolean('refresh')) {
            $items = $items->shuffle();
        }

        return response()->json([
            'popular' => $items->take(10)->values(),
        ]);
    }

    public function search(Request $request)
    {
        $keyword = trim((string) $request->keyword);
        $products = Product::select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->where('status', 1)
            ->with(['image', 'prosizes', 'procolors'])
            ->when($keyword !== '', fn ($q) => $q->where('name', 'LIKE', '%' . $keyword . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->category));

        $this->applyCatalogFilters($products, $request);
        $products = $products->paginate(24)->withQueryString();

        return $this->catalogResponse($request, 'frontEnd.layouts.pages.search', compact('products', 'keyword'));
    }

    public function shipping_charge(Request $request)
    {
        $shipping = ShippingCharge::where(['id' => $request->id, 'status' => 1])->first();
        if ($shipping) {
            Session::put('shipping', $shipping->amount);
        }
        return view('frontEnd.layouts.ajax.cart');
    }

    public function contact(Request $request)
    {
        return view('frontEnd.layouts.pages.contact');
    }

    public function page($slug)
    {
        $page = CreatePage::where(['slug' => $slug, 'status' => 1])->firstOrFail();
        return view('frontEnd.layouts.pages.page', compact('page'));
    }

    public function districts(Request $request)
    {
        $areas = District::where(['district' => $request->id])->pluck('area_name', 'id');
        return response()->json($areas);
    }

    public function campaign($slug)
    {
        $campaign_data = Campaign::where('slug', $slug)->with('images')->firstOrFail();
        $product = Product::where('id', $campaign_data->product_id)
            ->where('status', 1)
            ->with('image')
            ->firstOrFail();

        Cart::instance('shopping')->destroy();
        Cart::instance('shopping')->add([
            'id' => $product->id,
            'name' => $product->name,
            'qty' => 1,
            'price' => $product->new_price,
            'options' => [
                'slug' => $product->slug,
                'image' => $product->image ? $product->image->image : 'public/frontEnd/images/no-image.png',
                'old_price' => $product->old_price,
                'purchase_price' => $product->purchase_price,
            ],
        ]);

        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $select_charge = $shippingcharge->first();
        Session::put('shipping', $select_charge ? $select_charge->amount : 0);

        return view('frontEnd.layouts.pages.campaign.campaign', compact('campaign_data', 'product', 'shippingcharge'));
    }

    public function offers(Request $request)
    {
        $products = Product::where('status', 1)
            ->whereNotNull('old_price')
            ->whereColumn('old_price', '>', 'new_price')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'stock')
            ->with(['image', 'prosizes', 'procolors']);

        $this->applyCatalogFilters($products, $request);
        $products = $products->paginate(24)->withQueryString();

        return $this->catalogResponse($request, 'frontEnd.layouts.pages.offers', compact('products'));
    }

    public function sitemap()
    {
        $categories = Category::where('status', 1)->select('slug', 'updated_at')->get();
        $products = Product::where('status', 1)->select('slug', 'updated_at')->latest('id')->limit(500)->get();
        $pages = CreatePage::where('status', 1)->select('slug', 'updated_at')->get();

        return response()
            ->view('frontEnd.sitemap', compact('categories', 'products', 'pages'))
            ->header('Content-Type', 'application/xml');
    }

    public function switchLocale(string $code)
    {
        $language = \App\Models\Language::where('code', strtolower($code))->where('status', 1)->first();
        if ($language) {
            Session::put('locale', $language->code);
        }
        return redirect()->back();
    }

    public function switchCurrency(string $code)
    {
        $currency = \App\Models\Currency::where('code', strtoupper($code))->where('status', 1)->first();
        if ($currency) {
            Session::put('currency', $currency->code);
        }
        return redirect()->back();
    }
}
