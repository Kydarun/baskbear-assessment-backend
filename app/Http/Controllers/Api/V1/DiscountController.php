<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Http\Resources\V1\DiscountResource;

/**
 * @group Promotions
 * 
 * APIs for retrieving active global discounts and auto-applied promotions.
 */
class DiscountController extends Controller
{
    /**
     * List active promotions
     * 
     * Get all currently active global discounts that don't require an explicit voucher code.
     */
    public function index()
    {
        $now = now();
        $promotions = Discount::where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            })->get();

        return DiscountResource::collection($promotions);
    }
}
