<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'primary_color')) {
                    $table->string('primary_color', 20)->default('#fe5200')->after('status');
                }
                if (!Schema::hasColumn('general_settings', 'secondary_color')) {
                    $table->string('secondary_color', 20)->default('#0f172a')->after('primary_color');
                }
                if (!Schema::hasColumn('general_settings', 'header_color')) {
                    $table->string('header_color', 20)->default('#ffffff')->after('secondary_color');
                }
                if (!Schema::hasColumn('general_settings', 'header_text_color')) {
                    $table->string('header_text_color', 20)->default('#0f172a')->after('header_color');
                }
                if (!Schema::hasColumn('general_settings', 'button_color')) {
                    $table->string('button_color', 20)->default('#fe5200')->after('header_text_color');
                }
                if (!Schema::hasColumn('general_settings', 'button_text_color')) {
                    $table->string('button_text_color', 20)->default('#ffffff')->after('button_color');
                }
                if (!Schema::hasColumn('general_settings', 'footer_color')) {
                    $table->string('footer_color', 20)->default('#0f172a')->after('button_text_color');
                }
                if (!Schema::hasColumn('general_settings', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('description');
                }
                if (!Schema::hasColumn('general_settings', 'meta_keywords')) {
                    $table->text('meta_keywords')->nullable()->after('meta_description');
                }
            });
        }

        // Performance indexes on hot query paths
        $this->addIndexIfMissing('products', ['status', 'topsale'], 'idx_products_status_topsale');
        $this->addIndexIfMissing('products', ['status', 'category_id'], 'idx_products_status_cat');
        $this->addIndexIfMissing('products', ['status', 'subcategory_id'], 'idx_products_status_subcat');
        $this->addIndexIfMissing('products', ['status', 'childcategory_id'], 'idx_products_status_childcat');
        $this->addIndexIfMissing('products', ['slug'], 'idx_products_slug');

        $this->addIndexIfMissing('categories', ['status', 'front_view'], 'idx_categories_status_front');
        $this->addIndexIfMissing('categories', ['parent_id', 'status'], 'idx_categories_parent_status');
        $this->addIndexIfMissing('categories', ['slug'], 'idx_categories_slug');

        $this->addIndexIfMissing('subcategories', ['category_id', 'status'], 'idx_subcategories_cat_status');
        $this->addIndexIfMissing('subcategories', ['slug'], 'idx_subcategories_slug');

        $this->addIndexIfMissing('childcategories', ['subcategory_id', 'status'], 'idx_childcategories_sub_status');
        $this->addIndexIfMissing('childcategories', ['slug'], 'idx_childcategories_slug');

        $this->addIndexIfMissing('productimages', ['product_id'], 'idx_productimages_pid');
        $this->addIndexIfMissing('productsizes', ['product_id'], 'idx_productsizes_pid');
        $this->addIndexIfMissing('productcolors', ['product_id'], 'idx_productcolors_pid');

        $this->addIndexIfMissing('orders', ['order_status', 'created_at'], 'idx_orders_status_created');
        $this->addIndexIfMissing('orders', ['customer_id'], 'idx_orders_customer_id');
        $this->addIndexIfMissing('orders', ['invoice_id'], 'idx_orders_invoice_id');

        $this->addIndexIfMissing('shippings', ['order_id'], 'idx_shippings_order_id');
        $this->addIndexIfMissing('shippings', ['phone'], 'idx_shippings_phone');
        $this->addIndexIfMissing('payments', ['order_id'], 'idx_payments_order_id');
        $this->addIndexIfMissing('order_details', ['order_id'], 'idx_order_details_order_id');
        $this->addIndexIfMissing('reviews', ['product_id', 'status'], 'idx_reviews_pid_status');
    }

    private function addIndexIfMissing(string $table, array $columns, string $indexName): void
    {
        if (!Schema::hasTable($table)) {
            return;
        }
        foreach ($columns as $col) {
            if (!Schema::hasColumn($table, $col)) {
                return;
            }
        }

        $exists = collect(DB::select("SHOW INDEX FROM `{$table}`"))
            ->pluck('Key_name')
            ->contains($indexName);

        if (!$exists) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
                $blueprint->index($columns, $indexName);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $cols = [
                    'primary_color', 'secondary_color', 'header_color',
                    'header_text_color', 'button_color', 'button_text_color',
                    'footer_color', 'meta_description', 'meta_keywords',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('general_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
