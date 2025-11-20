<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssureStoreRequest extends FormRequest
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
            'Nom' => ['required', 'max:255', 'string'],
            'RaisonSociale' => ['nullable', 'max:255', 'string'],
            //'NoRC' => ['nullable', 'max:255', 'string'],
            'NIU' => ['required', 'max:255', 'string'],
            'Mobile' => ['nullable', 'max:255', 'string'],
            'Adresse' => ['required', 'max:255', 'string'],
            'Ville' => ['required', 'max:255', 'string'],
            'departement_id' => ['required', 'exists:departements,id'],
        ];
    }
    
     public function message(){
        return [
            'Nom.required' => 'Le champ Nom est requis.',
            'Nom.max' => 'Le champ Nom ne doit pas dépasser :max caractères.',
            'Nom.string' => 'Le champ Nom doit être une chaîne de caractères.',
            
            'RaisonSociale.max' => 'Le champ Raison Sociale ne doit pas dépasser :max caractères.',
            'RaisonSociale.string' => 'Le champ Raison Sociale doit être une chaîne de caractères.',
            //'NoRC.max' => 'Le champ RCCM ne doit pas dépasser :max caractères.',
            'NoRC.string' => 'Le champ RCCM doit être une chaîne de caractères.',

            'NIU.required' => 'Le champ NIU est requis.',
            'NIU.max' => 'Le champ NIU ne doit pas dépasser :max caractères.',
            'NIU.string' => 'Le champ NIU doit être une chaîne de caractères.',

            'Mobile.max' => 'Le champ Mobile ne doit pas dépasser :max caractères.',
            'Mobile.string' => 'Le champ Mobile doit être une chaîne de caractères.',

            'Adresse.required' => 'Le champ Adresse est requis.',
            'Adresse.max' => 'Le champ Adresse ne doit pas dépasser :max caractères.',
            'Adresse.string' => 'Le champ Adresse doit être une chaîne de caractères.',

            'Ville.required' => 'Le champ Ville est requis.',
            'Ville.max' => 'Le champ Ville ne doit pas dépasser :max caractères.',
            'Ville.string' => 'Le champ Ville doit être une chaîne de caractères.',

            'departement_id.required' => 'Le champ Departement est requis.',
            'departement_id.exists' => 'Le département sélectionné n\'existe pas dans la base de données.',
        ];
    }

}
