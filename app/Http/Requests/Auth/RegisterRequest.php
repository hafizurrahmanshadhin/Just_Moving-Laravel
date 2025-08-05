<?php

namespace App\Http\Requests\Auth;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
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
        $rules = [
            'name'                  => 'required|string|max:255',
            'user_name'             => 'nullable|string|max:255|unique:users,user_name',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'password'              => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8|same:password',
            'phone_number'          => 'nullable|string|max:25|unique:users,phone_number',
            'role'                  => 'required|string|in:admin,agent,agency,user',
            'avatar'                => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'address'               => 'nullable|string|max:255',
            'agency_id'             => 'nullable|integer|exists:agencies,id',
            'badge_number'          => 'nullable|string|max:255',
            'years_of_experience'   => 'nullable|integer|min:0',
            'office_address'        => 'nullable|string|max:500',
            'post_code'             => 'nullable|string|max:50',
        ];

        if ($this->input('role') === 'agent') {
            $rules['agency_id']           = 'required|integer|exists:agencies,id';
            $rules['badge_number']        = 'required|string|max:255';
            $rules['years_of_experience'] = 'required|integer|min:0';
            $rules['office_address']      = 'required|string|max:500';
            $rules['post_code']           = 'required|string|max:50';
        }

        return $rules;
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
