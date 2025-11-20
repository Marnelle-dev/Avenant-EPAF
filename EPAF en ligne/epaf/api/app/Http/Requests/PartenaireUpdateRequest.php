<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartenaireUpdateRequest extends FormRequest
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
            //'CodePartenaire' => ['required', 'max:255', 'string'],
            'NomPartenaire' => ['required', 'max:255', 'string'],
            'Telephone' => ['required', 'max:255', 'string'],
            'Mobile' => ['required', 'max:255', 'string'],
            'Email' => ['required', 'email'],
            //'LogoName' => ['required', 'max:255', 'string'],
            //'LogoPath' => ['required', 'max:255', 'string'],
            'type_partenaire_id' => ['required', 'exists:type_partenaires,id'],
           // 'statut_id' => ['required', 'exists:statuts,id'],
        ];
    }
}
