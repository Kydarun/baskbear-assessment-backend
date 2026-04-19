<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\V1\OrderResource;
use App\Http\Requests\Api\V1\StoreOrderRequest;


/**
 * @group Ordering & Checkout
 * 
 * APIs for managing the user's order lifecycle, from processing cart checkout to viewing history.
 */
class OrderController extends Controller
{
    /**
     * List user orders
     * 
     * Get a list of previous orders for the authenticated user, sorted by date.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = Order::where('user_id', $user->id)->with(['items.product', 'outlet', 'deliveryAddress'])->latest()->get();
        return OrderResource::collection($orders);
    }

    /**
     * Place an order
     * 
     * Converts a user's current cart into a formal order. Performs inventory checks at the 
     * specified outlet, calculates regional taxes based on the outlet's country, and 
     * applies the best available discount (or explicit voucher).
     */
    public function store(StoreOrderRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        // 1. Get Outlet and Country context
        $outlet = \App\Models\Outlet::with('country')->findOrFail($validated['outlet_id']);
        $country = $outlet->country;

        // 2. Fetch Cart Items with valid pricing for this country
        $cartItems = Cart::where('user_id', $user->id)->get();
        if ($cartItems->isEmpty()) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        $subtotal = 0;
        $orderItemData = [];

        foreach ($cartItems as $item) {
            // Find price for this product in this country
            $priceModel = \App\Models\ProductPrice::where('product_id', $item->product_id)
                ->where('country_id', $country->id)
                ->where('is_available', true)
                ->first();

            if (!$priceModel) {
                return response()->json(['error' => "Product #{$item->product_id} is not available in {$country->name}"], 422);
            }

            // Check if specifically out of stock at this outlet
            $isOutletAvailable = !\App\Models\OutletProductAvailability::where('outlet_id', $outlet->id)
                ->where('product_id', $item->product_id)
                ->where('is_available', false)
                ->exists();

            if (!$isOutletAvailable) {
                return response()->json(['error' => "Product #{$item->product_id} is currently out of stock at {$outlet->name}"], 422);
            }

            $itemPrice = (float) $priceModel->price;
            $modifierSurcharge = 0;
            $modifierSnapshots = [];

            // Handle Item Modifiers (Options)
            if (isset($item->options['modifiers']) && is_array($item->options['modifiers'])) {
                $modifiers = \App\Models\Modifier::whereIn('id', $item->options['modifiers'])->get();
                foreach ($modifiers as $modifier) {
                    $modifierSurcharge += (float) $modifier->price_adjustment;
                    $modifierSnapshots[] = [
                        'id' => $modifier->id,
                        'name' => $modifier->name, // Snapshot localized name
                        'price' => (float) $modifier->price_adjustment
                    ];
                }
            }

            $finalItemPrice = $itemPrice + $modifierSurcharge;
            $itemSubtotal = $finalItemPrice * $item->quantity;
            $subtotal += $itemSubtotal;

            $orderItemData[] = [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $finalItemPrice,
                'options' => array_merge($item->options ?? [], ['modifier_snapshot' => $modifierSnapshots]),
            ];
        }

        // 3. Handle Voucher
        $discountAmount = 0;
        if ($request->filled('voucher_id')) {
            $voucher = \App\Models\Voucher::findOrFail($validated['voucher_id']);
            $now = now();

            // Simple validation
            $isValid = ($voucher->starts_at === null || $voucher->starts_at <= $now) &&
                ($voucher->expires_at === null || $voucher->expires_at >= $now);

            if (!$isValid) {
                return response()->json(['error' => 'Voucher is expired or not yet active'], 422);
            }

            if ($voucher->min_spend && $subtotal < $voucher->min_spend) {
                return response()->json(['error' => "Minimum spend for this voucher is {$voucher->min_spend}"], 422);
            }

            if ($voucher->usage_limit && $voucher->orders()->count() >= $voucher->usage_limit) {
                return response()->json(['error' => 'Voucher usage limit reached'], 422);
            }

            if ($voucher->country_id && $voucher->country_id !== $country->id) {
                return response()->json(['error' => 'Voucher is not valid in this country'], 422);
            }

            if ($voucher->type === 'percentage') {
                $discountAmount = $subtotal * ($voucher->value / 100);
                if ($voucher->max_discount) {
                    $discountAmount = min($discountAmount, $voucher->max_discount);
                }
            } else {
                $discountAmount = min($voucher->value, $subtotal);
            }
        } else {
            // Check for best possible global discount (promotion)
            $now = now();
            $bestDiscount = \App\Models\Discount::where('is_active', true)
                ->where(function ($q) use ($now) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($q) use ($now) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
                })
                ->where(function ($q) use ($subtotal) {
                    $q->whereNull('min_spend')->orWhere('min_spend', '<=', $subtotal);
                })
                ->get()
                ->map(function ($d) use ($subtotal) {
                    $d->calculated_discount = ($d->type === 'percentage')
                        ? ($subtotal * ($d->value / 100))
                        : $d->value;
                    return $d;
                })
                ->sortByDesc('calculated_discount')
                ->first();

            if ($bestDiscount) {
                $discountAmount = min($bestDiscount->calculated_discount, $subtotal);
            }
        }

        // 4. Logistics & Tax
        $deliveryFee = $validated['order_type'] === 'delivery' ? 5.00 : 0;
        $taxableAmount = $subtotal - $discountAmount;
        $taxAmount = $taxableAmount * ($country->tax_percentage / 100);
        $totalAmount = $taxableAmount + $taxAmount + $deliveryFee;

        DB::beginTransaction();

        try {
            $order = Order::create([
                'order_number' => Order::generateDailyOrderNumber(),
                'user_id' => $user->id,
                'outlet_id' => $outlet->id,
                'voucher_id' => $validated['voucher_id'] ?? null,
                'order_type' => $validated['order_type'],
                'delivery_address_id' => $validated['delivery_address_id'] ?? null,
                'delivery_fee' => $deliveryFee,
                'tax_amount' => $taxAmount,
                'currency_code' => $country->currency_code,
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending'
            ]);

            foreach ($orderItemData as $data) {
                OrderItem::create(array_merge($data, ['order_id' => $order->id]));
            }

            Cart::where('user_id', $user->id)->delete();
            DB::commit();

            return new OrderResource($order->load('items.product'));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create order: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $user = $request->user();

        $order = Order::where('user_id', $user->id)->with(['items.product', 'outlet', 'deliveryAddress'])->findOrFail($id);
        return new OrderResource($order);
    }
}
