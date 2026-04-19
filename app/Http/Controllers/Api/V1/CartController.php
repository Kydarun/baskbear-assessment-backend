<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Http\Resources\V1\CartResource;
use App\Http\Requests\Api\V1\StoreCartRequest;
use App\Http\Requests\Api\V1\UpdateCartRequest;
use Illuminate\Http\Request;

/**
 * @group Shopping Cart
 * 
 * APIs for managing items in the user's shopping cart before checkout.
 */
class CartController extends Controller
{
    /**
     * View cart
     * 
     * Retrieve all items currently in the authenticated user's shopping cart.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $cart = $user->cart()->with('product.prices')->get();
        return CartResource::collection($cart);
    }

    /**
     * Add to cart
     * 
     * Add a product to the cart with specified quantity and customization options.
     */
    public function store(StoreCartRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        $cartItem = Cart::create([
            'user_id' => $user->id,
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'options' => $validated['options'] ?? null
        ]);

        return new CartResource($cartItem->load(['product.prices']));
    }

    /**
     * Update cart item
     * 
     * Modify quantity or options of an existing item in the cart.
     */
    public function update(UpdateCartRequest $request, string $id)
    {
        $user = $request->user();

        $cartItem = $user->cart()->findOrFail($id);
        $validated = $request->validated();

        $cartItem->update($validated);

        return new CartResource($cartItem->load(['product.prices']));
    }

    /**
     * Remove from cart
     * 
     * Delete a specific item from the user's cart.
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();

        $cartItem = $user->cart()->findOrFail($id);
        $cartItem->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
