<?php

namespace App\Http\Requests\Api;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest {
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
        $userId = auth()->id();

        return [
            'name'                => 'nullable|string|max:255',
            'user_name'           => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'user_name')->ignore($userId),
            ],
            'email'               => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone_number'        => [
                'nullable',
                'string',
                'max:25',
                Rule::unique('users', 'phone_number')->ignore($userId),
            ],
            'avatar'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'agency_id'           => 'nullable|integer|exists:agencies,id',
            'badge_number'        => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|integer|min:0',
            'office_address'      => 'nullable|string|max:500',
            'bio'                 => 'nullable|string|max:1000',
            'specialities'        => 'nullable|array',
            'specialities.*'      => 'nullable|string|max:255',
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
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            Helper::jsonResponse(false, 'Validation Failed', 422, ['errors' => $validator->errors()])
        );
    }
}
