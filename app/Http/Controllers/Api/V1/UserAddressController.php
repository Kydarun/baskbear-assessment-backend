<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\UserAddress;
use App\Http\Resources\V1\UserAddressResource;
use App\Http\Requests\Api\V1\StoreUserAddressRequest;
use App\Http\Requests\Api\V1\UpdateUserAddressRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

/**
 * @group User Profile
 * 
 * APIs for managing the authenticated user's delivery addresses and location settings.
 */
class UserAddressController extends Controller
{
    /**
     * List user addresses
     * 
     * Get all saved addresses for the authenticated user.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $addresses = UserAddress::where('user_id', $user->id)->latest()->get();
        return UserAddressResource::collection($addresses);
    }

    /**
     * Save an address
     * 
     * Create a new delivery address including spatial coordinates for precise delivery mapping.
     */
    public function store(StoreUserAddressRequest $request)
    {
        $user = $request->user();
        $validated = $request->validated();

        return DB::transaction(function () use ($user, $validated) {
            $isFirstAddress = !UserAddress::where('user_id', $user->id)->exists();
            $setAsDefault = $isFirstAddress || (!empty($validated['is_default']));

            if ($setAsDefault) {
                UserAddress::where('user_id', $user->id)->update(['is_default' => false]);
            }

            $address = new UserAddress();
            $address->user_id = $user->id;
            $address->label = $validated['label'] ?? null;
            $address->address_line_1 = $validated['address_line_1'];
            $address->address_line_2 = $validated['address_line_2'] ?? null;
            $address->city = $validated['city'] ?? null;
            $address->state = $validated['state'];
            $address->postcode = $validated['postcode'];
            $address->is_default = $setAsDefault;

            if (isset($validated['latitude']) && isset($validated['longitude'])) {
                $address->coordinates = DB::raw("ST_PointFromText('POINT({$validated['longitude']} {$validated['latitude']})')");
            }

            $address->save();

            return new UserAddressResource($address);
        });
    }

    /**
     * Update address
     * 
     * Update details or coordinates of an existing delivery address.
     */
    public function update(UpdateUserAddressRequest $request, string $id)
    {
        $user = $request->user();
        $address = UserAddress::where('user_id', $user->id)->findOrFail($id);
        $validated = $request->validated();

        return DB::transaction(function () use ($address, $user, $validated) {
            if (!empty($validated['is_default'])) {
                UserAddress::where('user_id', $user->id)
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->fill($validated);

            if (isset($validated['latitude']) && isset($validated['longitude'])) {
                $address->coordinates = DB::raw("ST_PointFromText('POINT({$validated['longitude']} {$validated['latitude']})')");
            }

            $address->save();

            return new UserAddressResource($address);
        });
    }

    /**
     * Delete address
     */
    public function destroy(Request $request, string $id)
    {
        $user = $request->user();
        $address = UserAddress::where('user_id', $user->id)->findOrFail($id);
        $address->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
