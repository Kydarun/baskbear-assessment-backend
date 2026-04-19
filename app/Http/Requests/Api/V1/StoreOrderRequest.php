<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'outlet_id' => 'required|exists:outlets,id',
            'order_type' => 'required|in:delivery,pickup,dine_in',
            'delivery_address_id' => 'required_if:order_type,delivery|exists:user_addresses,id',
            'voucher_id' => 'nullable|exists:vouchers,id',
            'notes' => 'nullable|string'
        ];
    }
}
