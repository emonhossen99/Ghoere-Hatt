<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'meta_title')) {
                    $table->string('meta_title', 255)->nullable()->after('slug');
                }
                if (!Schema::hasColumn('products', 'meta_keywords')) {
                    $table->text('meta_keywords')->nullable()->after('meta_description');
                }
                if (!Schema::hasColumn('products', 'meta_image')) {
                    $table->string('meta_image', 255)->nullable()->after('meta_keywords');
                }
                if (!Schema::hasColumn('products', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('stock');
                }
            });
        }

        if (Schema::hasTable('create_pages')) {
            Schema::table('create_pages', function (Blueprint $table) {
                if (!Schema::hasColumn('create_pages', 'meta_title')) {
                    $table->string('meta_title', 255)->nullable()->after('title');
                }
                if (!Schema::hasColumn('create_pages', 'meta_description')) {
                    $table->text('meta_description')->nullable()->after('meta_title');
                }
                if (!Schema::hasColumn('create_pages', 'meta_keywords')) {
                    $table->text('meta_keywords')->nullable()->after('meta_description');
                }
                if (!Schema::hasColumn('create_pages', 'meta_image')) {
                    $table->string('meta_image', 255)->nullable()->after('meta_keywords');
                }
            });
        }

        if (Schema::hasTable('ecom_pixels')) {
            Schema::table('ecom_pixels', function (Blueprint $table) {
                if (!Schema::hasColumn('ecom_pixels', 'platform')) {
                    $table->string('platform', 40)->default('facebook')->after('id');
                }
                if (!Schema::hasColumn('ecom_pixels', 'name')) {
                    $table->string('name', 120)->nullable()->after('platform');
                }
            });
        }

        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'meta_title')) {
                    $table->string('meta_title', 255)->nullable()->after('description');
                }
                if (!Schema::hasColumn('general_settings', 'og_image')) {
                    $table->string('og_image', 255)->nullable()->after('meta_keywords');
                }
                if (!Schema::hasColumn('general_settings', 'static_pages_meta')) {
                    $table->longText('static_pages_meta')->nullable()->after('og_image');
                }
                if (!Schema::hasColumn('general_settings', 'facebook_domain_verification')) {
                    $table->string('facebook_domain_verification', 255)->nullable()->after('static_pages_meta');
                }
                if (!Schema::hasColumn('general_settings', 'google_site_verification')) {
                    $table->string('google_site_verification', 255)->nullable()->after('facebook_domain_verification');
                }
                if (!Schema::hasColumn('general_settings', 'custom_css')) {
                    $table->longText('custom_css')->nullable()->after('google_site_verification');
                }
                if (!Schema::hasColumn('general_settings', 'custom_head_html')) {
                    $table->longText('custom_head_html')->nullable()->after('custom_css');
                }
                if (!Schema::hasColumn('general_settings', 'custom_body_html')) {
                    $table->longText('custom_body_html')->nullable()->after('custom_head_html');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                foreach (['meta_title', 'meta_keywords', 'meta_image'] as $col) {
                    if (Schema::hasColumn('products', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('create_pages')) {
            Schema::table('create_pages', function (Blueprint $table) {
                foreach (['meta_title', 'meta_description', 'meta_keywords', 'meta_image'] as $col) {
                    if (Schema::hasColumn('create_pages', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('ecom_pixels')) {
            Schema::table('ecom_pixels', function (Blueprint $table) {
                foreach (['platform', 'name'] as $col) {
                    if (Schema::hasColumn('ecom_pixels', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                $cols = [
                    'meta_title',
                    'og_image',
                    'static_pages_meta',
                    'facebook_domain_verification',
                    'google_site_verification',
                    'custom_css',
                    'custom_head_html',
                    'custom_body_html',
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
