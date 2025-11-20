<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartenaireStoreRequest extends FormRequest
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
            'NomPartenaire' => ['required', 'max:255', 'string'],
            'Telephone' => ['required', 'max:255', 'string'],
            'NiuPartenaire' => ['required', 'max:255', 'string'],
            'Email' => ['required', 'email'],
            'AdressePartenaire' => ['required', 'max:255', 'string'],
            //'CodeA' => ['required', 'max:255', 'string'],
            'type_partenaire_id' => ['required', 'exists:type_partenaires,id'],
            'name' => ['required', 'max:255', 'string'],
            'username' => ['required', 'max:255', 'string'],
            'email' => ['required', 'unique:users,email', 'email'],
            'NiuPartenaire' => ['required', 'max:255', 'string'],
            'password' => ['required'],   
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'max' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
            'string' => 'Le champ :attribute doit être une chaîne de caractères.',
            'email' => 'Le champ :attribute doit être une adresse email valide.',
            'exists' => 'La sélection du :attribute est invalide.',
            'unique' => 'Le champ :attribute existe déjà dans la base de données.',
        ];
    }

}
