<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'amount',
        'min_order',
        'max_discount',
        'usage_limit',
        'used_count',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'amount' => 'float',
        'min_order' => 'float',
        'max_discount' => 'float',
        'usage_limit' => 'integer',
        'used_count' => 'integer',
        'expires_at' => 'date',
        'status' => 'boolean',
    ];

    /**
     * Validate eligibility and compute discount for a given subtotal.
     */
    public function validateForSubtotal(float $subtotal): array
    {
        if (!$this->status) {
            return ['valid' => false, 'message' => 'This coupon is currently inactive.', 'discount' => 0.0];
        }

        if ($this->expires_at && $this->expires_at->endOfDay()->isPast()) {
            return ['valid' => false, 'message' => 'This coupon has expired.', 'discount' => 0.0];
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'message' => 'This coupon usage limit has been reached.', 'discount' => 0.0];
        }

        if ($subtotal <= 0) {
            return ['valid' => false, 'message' => 'Your cart is empty.', 'discount' => 0.0];
        }

        if ($this->min_order > 0 && $subtotal < $this->min_order) {
            return [
                'valid' => false,
                'message' => 'Minimum order amount of ' . gh_price($this->min_order) . ' is required for this coupon.',
                'discount' => 0.0,
            ];
        }

        return [
            'valid' => true,
            'message' => 'Coupon applied successfully!',
            'discount' => $this->calculateDiscount($subtotal),
        ];
    }

    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $discount = $this->type === 'percent'
            ? ($subtotal * $this->amount) / 100
            : $this->amount;

        if ($this->type === 'percent' && $this->max_discount !== null && $this->max_discount > 0) {
            $discount = min($discount, $this->max_discount);
        }

        return round(min(max(0.0, $discount), $subtotal), 2);
    }

    /**
     * Recompute or clear session coupon discount when cart items change.
     */
    public static function recalculateSessionDiscount(float $subtotal): float
    {
        $code = Session::get('coupon');
        if (!$code || !Schema::hasTable('coupons')) {
            return (float) Session::get('discount', 0);
        }

        $coupon = self::where('code', strtoupper(trim((string) $code)))->first();
        if (!$coupon) {
            Session::forget(['coupon', 'discount']);
            return 0.0;
        }

        $result = $coupon->validateForSubtotal($subtotal);
        if (!$result['valid']) {
            Session::forget(['coupon', 'discount']);
            return 0.0;
        }

        Session::put('discount', $result['discount']);
        return $result['discount'];
    }

    /**
     * Increment coupon usage and clear session coupon state after checkout completes.
     */
    public static function consumeSessionCoupon(): void
    {
        $code = Session::get('coupon');
        if ($code && Schema::hasTable('coupons')) {
            self::where('code', strtoupper(trim((string) $code)))->increment('used_count');
        }
        Session::forget(['coupon', 'discount']);
    }
}
