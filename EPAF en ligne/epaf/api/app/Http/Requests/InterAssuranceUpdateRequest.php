<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InterAssuranceUpdateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}
