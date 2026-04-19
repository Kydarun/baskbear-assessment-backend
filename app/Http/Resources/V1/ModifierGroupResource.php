<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModifierGroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'min_selections' => (int)$this->min_selections,
            'max_selections' => (int)$this->max_selections,
            'modifiers' => ModifierResource::collection($this->whenLoaded('modifiers')),
        ];
    }
}
