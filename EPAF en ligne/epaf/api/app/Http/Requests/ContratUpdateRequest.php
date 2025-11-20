<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContratUpdateRequest extends FormRequest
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
            //'NumContrat' => ['required', 'max:255', 'string'],
            //'NoPolice' => ['required', 'max:255', 'string'],
            'Duree' => ['required', 'max:255', 'string'],
            'DateDebut' => ['required', 'date'],
            'DateFin' => ['required', 'date'],
            'TypeContrat' => ['required', 'max:255', 'string'],
            //'DateSouscription' => ['required', 'date'],
            //'DateSignature' => ['required', 'date'],
            'assure_id' => ['required', 'exists:assures,id'],
            'ValeurAssurance' => ['required', 'max:255', 'string'],
            'statut_id' => ['required', 'exists:statuts,id'],
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'garantie_id' => ['required', 'exists:garanties,id'],
        ];
    }
}
