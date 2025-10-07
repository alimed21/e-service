<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFavoriteRequest extends FormRequest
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
            'favoritable_type' => ['required', 'string', Rule::in(['service', 'news'])],
            'favoritable_id' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'favoritable_type.required' => 'Le type d\'élément est requis',
            'favoritable_type.in' => 'Le type d\'élément doit être "service" ou "news"',
            'favoritable_id.required' => 'L\'identifiant de l\'élément est requis',
            'favoritable_id.integer' => 'L\'identifiant doit être un nombre entier',
        ];
    }
}
