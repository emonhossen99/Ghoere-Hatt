<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\Announcement;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Childcategory;
use App\Models\Contact;
use App\Models\CreatePage;
use App\Models\Currency;
use App\Models\EcomPixel;
use App\Models\GeneralSetting;
use App\Models\GoogleTagManager;
use App\Models\IpBlock;
use App\Models\Language;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\PaymentGateway;
use App\Models\Product;
use App\Models\Review;
use App\Models\ShippingCharge;
use App\Models\SocialMedia;
use App\Models\Subcategory;
use App\Routing\AssetUrlGenerator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public const CACHE_KEY_SITE = 'store_site_shared_v1';

    public function register()
    {
        require_once app_path('Helpers/helpers.php');

        $this->app->singleton('url', function ($app) {
            $routes = $app['router']->getRoutes();
            $app->instance('routes', $routes);

            return new AssetUrlGenerator(
                $routes,
                $app->rebinding('request', function ($app, $request) {
                    $app['url']->setRequest($request);
                }),
                $app['config']['app.asset_url']
            );
        });
    }

    public static function clearSiteCache(): void
    {
        Cache::forget(self::CACHE_KEY_SITE);
        Cache::forget('store_home_data_v1');
        Cache::forget('store_popular_search_terms_v1');
        Cache::forget('store_active_shipping_v1');
        Cache::forget('store_topsale_sidebar_v1');
        Cache::forget('ip_blocks_map');
        Cache::put('store_catalog_ver', time(), 86400);
    }

    public function boot()
    {
        if (app()->runningInConsole() && !Schema::hasTable('general_settings')) {
            return;
        }

        // Register automatic cache invalidation when catalog or site settings change
        $cacheModels = [
            GeneralSetting::class,
            Category::class,
            Subcategory::class,
            Childcategory::class,
            Contact::class,
            SocialMedia::class,
            CreatePage::class,
            Brand::class,
            OrderStatus::class,
            EcomPixel::class,
            GoogleTagManager::class,
            Announcement::class,
            Banner::class,
            Product::class,
            Review::class,
            ShippingCharge::class,
            IpBlock::class,
            Language::class,
            Currency::class,
        ];

        foreach ($cacheModels as $modelClass) {
            $modelClass::saved(fn () => self::clearSiteCache());
            $modelClass::deleted(fn () => self::clearSiteCache());
        }

        $shared = Cache::remember(self::CACHE_KEY_SITE, 300, function () {
            $shurjopay = PaymentGateway::where(['status' => 1, 'type' => 'shurjopay'])->first();
            $generalsetting = GeneralSetting::where('status', 1)->first();

            $sidecategories = Category::where('parent_id', 0)
                ->where('status', 1)
                ->select('id', 'name', 'slug', 'status', 'image')
                ->get();

            $menucategories = Category::where('status', 1)
                ->whereHas('products', fn ($q) => $q->where('status', 1))
                ->select('id', 'name', 'slug', 'status', 'image')
                ->with([
                    'subcategories' => fn ($q) => $q
                        ->select('id', 'category_id', 'subcategoryName', 'slug', 'status')
                        ->where('status', 1)
                        ->with([
                            'childcategories' => fn ($q2) => $q2
                                ->select('id', 'subcategory_id', 'childcategoryName', 'slug', 'status')
                                ->where('status', 1),
                        ]),
                ])
                ->get();

            $contact = Contact::where('status', 1)->first();
            $socialicons = SocialMedia::where('status', 1)->get();
            $allPages = CreatePage::where('status', 1)->select('id', 'name', 'slug', 'title')->get();

            return [
                'shurjopay' => $shurjopay,
                'generalsetting' => $generalsetting,
                'sidecategories' => $sidecategories,
                'menucategories' => $menucategories,
                'contact' => $contact,
                'socialicons' => $socialicons,
                'pages' => $allPages->take(3),
                'pagesright' => $allPages->slice(3, 10),
                'cmnmenu' => $allPages,
                'brands' => Brand::where('status', 1)->select('id', 'name', 'slug', 'image')->get(),
                'orderstatus' => OrderStatus::select('id', 'name', 'slug')->get(),
                'pixels' => EcomPixel::where('status', 1)
                    ->select('id', 'platform', 'name', 'code')
                    ->get(),
                'gtm_code' => GoogleTagManager::where('status', 1)->select('id', 'code')->get(),
                'announcement' => Schema::hasTable('announcements') ? Announcement::where('status', 1)->first() : null,
                'activeLanguages' => Schema::hasTable('languages')
                    ? Language::where('status', 1)->orderByDesc('is_default')->orderBy('id')->get()
                    : collect(),
                'activeCurrencies' => Schema::hasTable('currencies')
                    ? Currency::where('status', 1)->orderByDesc('is_default')->orderBy('id')->get()
                    : collect(),
            ];
        });

        if (!empty($shared['shurjopay'])) {
            $sp = $shared['shurjopay'];
            Config::set(['shurjopay.apiCredentials.username' => $sp->username]);
            Config::set(['shurjopay.apiCredentials.password' => $sp->password]);
            Config::set(['shurjopay.apiCredentials.prefix' => $sp->prefix]);
            Config::set(['shurjopay.apiCredentials.return_url' => $sp->success_url]);
            Config::set(['shurjopay.apiCredentials.cancel_url' => $sp->return_url]);
            Config::set(['shurjopay.apiCredentials.base_url' => $sp->base_url]);
        }

        foreach ([
            'generalsetting',
            'sidecategories',
            'menucategories',
            'contact',
            'socialicons',
            'pages',
            'pagesright',
            'cmnmenu',
            'brands',
            'orderstatus',
            'pixels',
            'gtm_code',
            'announcement',
            'activeLanguages',
            'activeCurrencies',
        ] as $key) {
            View::share($key, $shared[$key] ?? collect());
        }

        // Record Admin Notification automatically on every new order
        Order::created(function (Order $order) {
            if (Schema::hasTable('admin_notifications')) {
                AdminNotification::recordOrder($order);
            }
        });

        // Only query admin header notifications on backend views
        View::composer('backEnd.*', function ($view) {
            $neworder = Order::where('order_status', '1')->count();
            $unseenOrderCount = Schema::hasColumn('orders', 'is_seen')
                ? Order::where('is_seen', false)->count()
                : $neworder;
            $pendingorder = Order::where('order_status', '1')
                ->latest()
                ->limit(9)
                ->with('customer:id,name,image')
                ->get(['id', 'invoice_id', 'customer_id', 'order_status', 'created_at']);

            $unreadNotificationCount = Schema::hasTable('admin_notifications')
                ? AdminNotification::where('is_read', false)->count()
                : $neworder;
            $headerNotifications = Schema::hasTable('admin_notifications')
                ? AdminNotification::latest('id')->limit(8)->get()
                : collect();

            $view->with('neworder', $neworder)
                ->with('unseenOrderCount', $unseenOrderCount)
                ->with('pendingorder', $pendingorder)
                ->with('unreadNotificationCount', $unreadNotificationCount)
                ->with('headerNotifications', $headerNotifications);
        });
    }
}
