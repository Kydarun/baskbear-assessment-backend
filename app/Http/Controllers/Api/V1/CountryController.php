<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Http\Resources\V1\CountryResource;

/**
 * @group Geography
 * 
 * APIs for listing supported countries and their regional settings (tax, currency).
 */
class CountryController extends Controller
{
    /**
     * List supported countries
     * 
     * Get a list of all countries where the coffee shop operates.
     */
    public function index()
    {
        $countries = Country::all();
        return CountryResource::collection($countries);
    }
}
