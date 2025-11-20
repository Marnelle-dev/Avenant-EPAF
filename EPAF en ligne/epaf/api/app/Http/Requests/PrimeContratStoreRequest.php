<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrimeContratStoreRequest extends FormRequest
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
            'Taux' => ['nullable', 'max:255', 'string'],
            'Montant' => ['required', 'numeric'],
            'Accessoires' => ['nullable', 'numeric'],
            'contrat_id' => ['required', 'exists:contrats,id'],
            'statut_id' => ['required', 'exists:statuts,id'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'user_id' => ['required', 'exists:users,id'],
        ];
    }
}
