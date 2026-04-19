<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Http\Resources\V1\VoucherResource;

/**
 * @group Promotions
 */
class VoucherController extends Controller
{
    /**
     * List available vouchers
     * 
     * Get a list of all active vouchers that users can use with an explicit code.
     */
    public function index()
    {
        $now = now();
        $vouchers = Voucher::where(function ($q) use ($now) {
            $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
        })->where(function ($q) use ($now) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
        })->get();

        return VoucherResource::collection($vouchers);
    }
}
