<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'is_seen')) {
                $table->boolean('is_seen')->default(false)->after('order_status');
            }
            if (!Schema::hasColumn('orders', 'seen_at')) {
                $table->timestamp('seen_at')->nullable()->after('is_seen');
            }
            if (!Schema::hasColumn('orders', 'courier_name')) {
                $table->string('courier_name', 50)->nullable()->after('note');
            }
            if (!Schema::hasColumn('orders', 'consignment_id')) {
                $table->string('consignment_id', 100)->nullable()->after('courier_name');
            }
            if (!Schema::hasColumn('orders', 'tracking_code')) {
                $table->string('tracking_code', 100)->nullable()->after('consignment_id');
            }
        });

        // Pre-existing historical orders should not blink as unseen on initial rollout
        DB::table('orders')->update(['is_seen' => 1, 'seen_at' => now()]);
    }

    public function down(): void
    {
        if (!Schema::hasTable('orders')) {
            return;
        }

        Schema::table('orders', function (Blueprint $table) {
            foreach (['is_seen', 'seen_at', 'courier_name', 'consignment_id', 'tracking_code'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
