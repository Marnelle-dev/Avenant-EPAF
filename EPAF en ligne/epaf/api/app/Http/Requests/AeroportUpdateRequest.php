<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AeroportUpdateRequest extends FormRequest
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
            'CodeAeroport' => ['required', 'max:255', 'string'],
            'Pays' => ['required', 'max:255', 'string'],
            'statut_id' => ['required', 'exists:statuts,id'],
        ];
    }
}
