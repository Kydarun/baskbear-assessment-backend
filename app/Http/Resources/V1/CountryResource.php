<?php
namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CountryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'locale' => $this->locale,
            'name' => $this->name,
            'flag_url' => $this->flag_url,
            'tax_percentage' => (float) $this->tax_percentage,
            'currency_code' => $this->currency_code ?? null
        ];
    }
}