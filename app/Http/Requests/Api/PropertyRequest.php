<?php

namespace App\Http\Requests\Api;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PropertyRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array {
        return [
            'agency_id'             => 'nullable|exists:agencies,id',
            'property_type_id'      => 'required|exists:property_types,id',
            'garden_type_id'        => 'nullable|exists:garden_types,id',
            'property_name'         => 'required|string|max:255',
            'property_number'       => 'required|string|max:255|unique:properties,property_number',
            'property_location'     => 'required|string|max:255',
            'price'                 => 'required|numeric',
            'bedroom'               => 'required|integer',
            'bathroom'              => 'required|integer',
            'car_space'             => 'required|string',
            'property_size'         => 'required|integer',
            'construction_status'   => 'required|string',
            'sale_method'           => 'required|string',
            'keywords'              => 'required|string',
            'overview'              => 'required|string',
            'is_wild_card_property' => 'boolean',
            'documents'             => 'nullable|array',
            'documents.*'           => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'images'                => 'nullable|array',
            'images.*'              => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'amenities'             => 'nullable|array',
            'amenities.*'           => 'nullable|string|max:255',
            'garden_size'           => 'nullable|integer',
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
