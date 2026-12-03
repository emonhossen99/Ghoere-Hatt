<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('coupons')) {
            Schema::create('coupons', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->enum('type', ['fixed', 'percent'])->default('fixed');
                $table->decimal('amount', 10, 2);
                $table->decimal('min_order', 10, 2)->default(0);
                $table->decimal('max_discount', 10, 2)->nullable();
                $table->unsignedInteger('usage_limit')->nullable();
                $table->unsignedInteger('used_count')->default(0);
                $table->date('expires_at')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });

            $now = now();
            DB::table('coupons')->insert([
                [
                    'code' => 'SAVE50',
                    'type' => 'fixed',
                    'amount' => 50,
                    'min_order' => 200,
                    'max_discount' => null,
                    'usage_limit' => null,
                    'used_count' => 0,
                    'expires_at' => null,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'code' => 'WELCOME10',
                    'type' => 'percent',
                    'amount' => 10,
                    'min_order' => 100,
                    'max_discount' => 500,
                    'usage_limit' => null,
                    'used_count' => 0,
                    'expires_at' => null,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
