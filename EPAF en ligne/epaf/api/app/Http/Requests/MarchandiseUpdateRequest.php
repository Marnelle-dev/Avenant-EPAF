<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarchandiseUpdateRequest extends FormRequest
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
            'Designation' => ['required', 'max:255', 'string'],
            'Nature' => ['required', 'max:255', 'string'],
            'Specifictes' => ['required', 'max:255', 'string'],
            'Conditionnement' => ['required', 'max:255', 'string'],
            'DescriptionConditionnement' => ['required', 'max:255', 'string'],
            'contrat_id' => ['required', 'exists:contrats,id'],
            'ValeurDevise' => ['required', 'numeric'],
            'poids' => ['required', 'max:255', 'string'],
            'NumeroBL' => ['required', 'max:255', 'string'],
            'Marque' => ['required', 'max:255', 'string'],
        ];
    }
}
