<?php
namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'order_type' => $this->order_type,
            'status' => $this->status,
            'delivery_fee' => (float) $this->delivery_fee,
            'tax_amount' => (float) $this->tax_amount,
            'total_amount' => (float) $this->total_amount,
            'currency_code' => $this->currency_code,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toIso8601String(),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'outlet' => new OutletResource($this->whenLoaded('outlet')),
            'delivery_address' => new UserAddressResource($this->whenLoaded('deliveryAddress'))
        ];
    }
}