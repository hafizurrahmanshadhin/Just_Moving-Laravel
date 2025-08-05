<?php

namespace App\Http\Requests\Api;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class ValuationRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, Rule|array|string>
     */
    public function rules(): array {
        $userId = $this->user()->id;

        return [
            'name'         => 'required|string',
            'email'        => 'required|email',
            'phone_number' => 'required|string',
            'post_code'    => [
                'required',
                'string',
                'max:50',
                Rule::unique('valuations')->where(function ($query) use ($userId) {
                    return $query->where('user_id', $userId);
                }),
            ],
            'price_from'   => 'required|numeric|min:0',
            'price_to'     => 'required|numeric|gte:price_from',
            'description'  => 'required|string',
            'date'         => 'required|date',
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
