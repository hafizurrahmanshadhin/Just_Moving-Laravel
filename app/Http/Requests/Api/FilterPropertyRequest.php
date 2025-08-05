<?php

namespace App\Http\Requests\Api;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class FilterPropertyRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            'sale_method'        => 'nullable|string|in:Buy_Property,Rent_Property',
            'location'           => 'nullable|string|max:255',
            'price_from'         => 'nullable|numeric|min:0',
            'price_to'           => 'nullable|numeric|min:0|gte:price_from',
            'bedrooms'           => 'nullable|integer|min:0',
            'bathrooms'          => 'nullable|integer|min:0',
            'property_size_from' => 'nullable|integer|min:0',
            'property_size_to'   => 'nullable|integer|min:0|gte:property_size_from',

            'garden_type_id'     => 'nullable|array',
            'garden_type_id.*'   => 'integer|exists:garden_types,id',

            'garden_size_from'   => 'nullable|integer|min:0',
            'garden_size_to'     => 'nullable|integer|min:0|gte:garden_size_from',
            'amenities'          => 'nullable|array',
            'amenities.*'        => 'string',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void {
        throw new HttpResponseException(
            Helper::jsonResponse(false, 'Validation Failed', 422, ['errors' => $validator->errors()])
        );
    }
}
