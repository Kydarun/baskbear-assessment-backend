<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserAddressRequest extends FormRequest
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
            'label'          => 'nullable|string|max:255',
            'address_line_1' => 'sometimes|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city'           => 'sometimes|nullable|string|max:100',
            'state'          => 'sometimes|string|max:100',
            'postcode'       => 'sometimes|string|max:20',
            'is_default'     => 'boolean',
            'latitude'       => 'sometimes|numeric',
            'longitude'      => 'sometimes|numeric',
        ];
    }
}
