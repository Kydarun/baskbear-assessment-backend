<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['order_number', 'user_id', 'outlet_id', 'voucher_id', 'discount_id', 'order_type', 'delivery_address_id', 'delivery_fee', 'tax_amount', 'currency_code', 'total_amount', 'notes', 'status'])]
class Order extends Model
{
    use SoftDeletes;
    /**
     * Generate a unique order number for the day starting from 1000
     */
    public static function generateDailyOrderNumber(): string
    {
        $todayMax = self::whereDate('created_at', now()->toDateString())
            ->max('order_number');

        if (!$todayMax) {
            return '1000';
        }

        return (string) ((int) $todayMax + 1);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }
    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class);
    }
    public function deliveryAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'delivery_address_id');
    }
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
