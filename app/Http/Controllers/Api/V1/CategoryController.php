<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\V1\CategoryResource;
use Illuminate\Http\Request;

/**
 * @group Product Menu
 * 
 * APIs for category-based product navigation.
 */
class CategoryController extends Controller
{
    /**
     * List all categories
     * 
     * Returns a list of all product categories including their associated products and thumbnails.
     */
    public function index(Request $request)
    {
        $categories = Category::with([
            'products' => function ($q) use ($request) {
                $q->active()->forLocale(app()->getLocale());

                if ($request->has('outlet_id')) {
                    $q->whereDoesntHave('outletAvailability', function ($q) use ($request) {
                        $q->where('outlet_id', $request->outlet_id)
                            ->where('is_available', false);
                    });
                }
            },
            'products.images',
            'products.modifierGroups.modifiers',
            'products.tags'
        ])->get();
        return CategoryResource::collection($categories);
    }

    /**
     * Show category details
     * 
     * Get a single category and its nested products.
     */
    public function show(Request $request, string $id)
    {
        $category = Category::with([
            'products' => function ($q) use ($request) {
                $q->active()->forLocale(app()->getLocale());

                if ($request->has('outlet_id')) {
                    $q->whereDoesntHave('outletAvailability', function ($q) use ($request) {
                        $q->where('outlet_id', $request->outlet_id)
                            ->where('is_available', false);
                    });
                }
            },
            'products.images',
            'products.modifierGroups.modifiers',
            'products.tags'
        ])->findOrFail($id);
        return new CategoryResource($category);
    }
}
