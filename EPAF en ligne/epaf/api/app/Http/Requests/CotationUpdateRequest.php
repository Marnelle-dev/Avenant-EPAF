<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CotationUpdateRequest extends FormRequest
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
            'Taux' => ['required', 'max:255', 'string'],
            'Montant' => ['required', 'numeric'],
            'PrimeNette' => ['required', 'numeric'],
            'Accessoires' => ['required', 'numeric'],
            'Taxe' => ['required', 'numeric'],
            'contrat_id' => ['required', 'exists:contrats,id'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'user_id' => ['required', 'exists:users,id'],
            'statut_id' => ['required', 'exists:statuts,id'],
        ];
    }
}
