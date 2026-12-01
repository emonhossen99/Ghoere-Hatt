<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'reference_type',
        'reference_id',
        'action_url',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public static function recordOrder(Order $order): ?self
    {
        if (!$order->id) {
            return null;
        }

        $inv = $order->invoice_id ?: $order->id;
        $customerName = $order->customer?->name ?? $order->shipping?->name ?? 'Customer';

        return static::create([
            'type' => 'order',
            'title' => 'New Order #' . $inv,
            'message' => $customerName . ' placed an order totaling ' . number_format((float) $order->amount) . '.',
            'reference_type' => 'order',
            'reference_id' => $order->id,
            'action_url' => '/admin/order/invoice/' . $inv,
            'is_read' => false,
        ]);
    }
}