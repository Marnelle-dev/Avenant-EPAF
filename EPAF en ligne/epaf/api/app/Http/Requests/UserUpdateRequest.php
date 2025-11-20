<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'max:255', 'string'],
            'username' => ['required', 'max:255', 'string'],
            'email' => [
                'required',
                Rule::unique('users', 'email')->ignore($this->user),
                'email',
            ],
            'mobile' => ['required', 'max:255', 'string'],
            'etat' => ['nullable', 'max:255', 'string'],
            'password' => ['nullable'],
            //'partenaire_id' => ['required', 'exists:partenaires,id'],
            //'assure_id' => ['required', 'exists:assures,id'],
            //'statut_id' => ['required', 'exists:statuts,id'],
            'roles' => 'array',
        ];
    }
}
