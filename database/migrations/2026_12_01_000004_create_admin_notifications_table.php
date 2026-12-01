<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('admin_notifications')) {
            Schema::create('admin_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('type', 40)->default('order')->index();
                $table->string('title', 191);
                $table->text('message')->nullable();
                $table->string('reference_type', 50)->nullable();
                $table->unsignedBigInteger('reference_id')->nullable()->index();
                $table->string('action_url', 255)->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });

            if (Schema::hasTable('orders')) {
                $orders = DB::table('orders')
                    ->leftJoin('customers', 'orders.customer_id', '=', 'customers.id')
                    ->select(
                        'orders.id',
                        'orders.invoice_id',
                        'orders.amount',
                        'orders.order_status',
                        'orders.created_at',
                        'customers.name as customer_name'
                    )
                    ->orderByDesc('orders.id')
                    ->limit(30)
                    ->get();

                $now = now();
                $rows = [];
                foreach ($orders as $order) {
                    $inv = $order->invoice_id ?: $order->id;
                    $custName = $order->customer_name ?: 'Customer';
                    $isRead = (int) $order->order_status !== 1;
                    $rows[] = [
                        'type' => 'order',
                        'title' => 'New Order #' . $inv,
                        'message' => $custName . ' placed an order totaling ' . number_format((float) $order->amount) . '.',
                        'reference_type' => 'order',
                        'reference_id' => $order->id,
                        'action_url' => '/admin/order/invoice/' . $inv,
                        'is_read' => $isRead ? 1 : 0,
                        'read_at' => $isRead ? $now : null,
                        'created_at' => $order->created_at ?? $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($rows)) {
                    DB::table('admin_notifications')->insert($rows);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};