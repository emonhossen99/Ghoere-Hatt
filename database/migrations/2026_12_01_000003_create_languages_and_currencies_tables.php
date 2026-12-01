<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('languages')) {
            Schema::create('languages', function (Blueprint $table) {
                $table->id();
                $table->string('name', 80);
                $table->string('code', 15)->unique();
                $table->string('flag', 20)->nullable();
                $table->enum('direction', ['ltr', 'rtl'])->default('ltr');
                $table->longText('translations')->nullable();
                $table->boolean('is_default')->default(false);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('currencies')) {
            Schema::create('currencies', function (Blueprint $table) {
                $table->id();
                $table->string('name', 80);
                $table->string('code', 10)->unique();
                $table->string('symbol', 15);
                $table->decimal('exchange_rate', 14, 6)->default(1.000000);
                $table->enum('position', ['left', 'right'])->default('left');
                $table->unsignedTinyInteger('decimals')->default(0);
                $table->boolean('is_default')->default(false);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'show_language_switcher')) {
                    $table->boolean('show_language_switcher')->default(true)->after('custom_body_html');
                }
                if (!Schema::hasColumn('general_settings', 'show_currency_switcher')) {
                    $table->boolean('show_currency_switcher')->default(true)->after('show_language_switcher');
                }
            });
        }

        $now = now();

        if (DB::table('languages')->count() === 0) {
            DB::table('languages')->insert([
                ['name' => 'English', 'code' => 'en', 'flag' => '🇺🇸', 'direction' => 'ltr', 'is_default' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Bengali (বাংলা)', 'code' => 'bn', 'flag' => '🇧🇩', 'direction' => 'ltr', 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Arabic (العربية)', 'code' => 'ar', 'flag' => '🇸🇦', 'direction' => 'rtl', 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Chinese (中文)', 'code' => 'zh', 'flag' => '🇨🇳', 'direction' => 'ltr', 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Japanese (日本語)', 'code' => 'ja', 'flag' => '🇯🇵', 'direction' => 'ltr', 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        if (DB::table('currencies')->count() === 0) {
            DB::table('currencies')->insert([
                ['name' => 'Bangladeshi Taka', 'code' => 'BDT', 'symbol' => '৳', 'exchange_rate' => 1.000000, 'position' => 'left', 'decimals' => 0, 'is_default' => 1, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'US Dollar', 'code' => 'USD', 'symbol' => '$', 'exchange_rate' => 0.008400, 'position' => 'left', 'decimals' => 2, 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Saudi Riyal', 'code' => 'SAR', 'symbol' => 'SAR ', 'exchange_rate' => 0.031500, 'position' => 'left', 'decimals' => 2, 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Chinese Yuan', 'code' => 'CNY', 'symbol' => '¥', 'exchange_rate' => 0.061000, 'position' => 'left', 'decimals' => 2, 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Japanese Yen', 'code' => 'JPY', 'symbol' => '¥', 'exchange_rate' => 1.280000, 'position' => 'left', 'decimals' => 0, 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Euro', 'code' => 'EUR', 'symbol' => '€', 'exchange_rate' => 0.007800, 'position' => 'left', 'decimals' => 2, 'is_default' => 0, 'status' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('languages');
        Schema::dropIfExists('currencies');
        if (Schema::hasTable('general_settings')) {
            Schema::table('general_settings', function (Blueprint $table) {
                foreach (['show_language_switcher', 'show_currency_switcher'] as $col) {
                    if (Schema::hasColumn('general_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
