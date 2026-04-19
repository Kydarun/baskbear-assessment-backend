<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use App\Http\Resources\V1\OutletResource;
use Illuminate\Http\Request;

/**
 * @group Outlets
 * 
 * APIs for finding coffee shop locations and checking branch details.
 */
class OutletController extends Controller
{
    /**
     * List all outlets
     * 
     * Get a list of all branches. Can be filtered by country to show relevant stores.
     * 
     * @queryParam country_id integer Filter stores by country.
     */
    public function index(Request $request)
    {
        $query = Outlet::query();

        if ($request->has('country_id')) {
            $query->where('country_id', $request->input('country_id'));
        }

        return OutletResource::collection($query->get());
    }
}
