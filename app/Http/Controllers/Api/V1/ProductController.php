<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\V1\ProductResource;
use Illuminate\Http\Request;

/**
 * @group Products
 * 
 * APIs for listing and retrieving coffee shop products with localized pricing and modifiers.
 */
class ProductController extends Controller
{
    /**
     * List all products
     * 
     * Fetches products with their prices, modifiers, and images. 
     * Supports filtering by country or specific outlet stock levels.
     * 
     * @queryParam country_id integer Filter products available in this country.
     * @queryParam outlet_id integer Filter products available at this specific outlet.
     */
    public function index(Request $request)
    {
        $query = Product::active()
            ->with(['images', 'modifierGroups.modifiers', 'tags'])
            ->forLocale(app()->getLocale());

        if ($request->has('outlet_id')) {
            $query->whereDoesntHave('outletAvailability', function ($q) use ($request) {
                $q->where('outlet_id', $request->outlet_id)
                    ->where('is_available', false);
            });
        }

        $products = $query->get();
        return ProductResource::collection($products);
    }

    /**
     * Get product details
     * 
     * Retrieve full details for a product including its localized descriptions and custom options.
     */
    public function show(Request $request, string $id)
    {
        $product = Product::active()
            ->with(['images', 'modifierGroups.modifiers', 'tags'])
            ->forLocale(app()->getLocale())
            ->findOrFail($id);

        return new ProductResource($product);
    }
}
