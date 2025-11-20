<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssureUpdateRequest extends FormRequest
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
            'AssureNom' => ['required', 'max:255', 'string'],
            'AssureRaisonSocial' => ['nullable', 'max:255', 'string'],
            'AssureRCCM' => ['nullable', 'max:255', 'string'],
            'AssureNIU' => ['required', 'max:255', 'string'],
            'AssureActivite' => ['nullable', 'max:255', 'string'],
            'AssureAdresse' => ['required', 'max:255', 'string'],
            'AssureBP' => ['nullable', 'max:255', 'string'],
            'AssureVille' => ['required', 'max:255', 'string'],
            'AssurePays' => ['required', 'max:255', 'string'],
            'type_assure_id' => ['required', 'exists:type_assures,id'],
            'departement_id' => ['required', 'exists:departements,id'],
            'statut_id' => ['required', 'exists:statuts,id'],
        ];
    }
}
