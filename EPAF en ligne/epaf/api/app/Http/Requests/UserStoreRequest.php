<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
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
            'username' => ['required', 'max:10', 'string'],
            'email' => ['required', 'unique:users,email', 'email'],
            'mobile' => ['required', 'max:255', 'string'],
            'password' => ['required'],
            'roles' => ['required', 'array'],
        ];
    }

    public function messages()
    {
        return [
            'name' => ['required' => 'Le nom est requis', 'max:255' => 'Le nom ne doit pas dépasser 255 caractères', 'string' => 'Le nom doit être une chaîne de caractères'],
            'username' => ['required' => 'Le nom d\'utilisateur est requis', 'max:255' => 'Le nom d\'utilisateur ne doit pas dépasser 255 caractères', 'string' => 'Le nom d\'utilisateur doit être une chaîne de caractères'],
            'email' => ['required' => 'L\'adresse e-mail est requise', 'unique:users,email' => 'L\'adresse e-mail est déjà utilisée', 'email' => 'L\'adresse e-mail doit être valide'],
            'email.unique' => 'L\'adresse e-mail est déjà utilisée.',
            'mobile' => ['required' => 'Le numéro de téléphone est requis', 'max:255' => 'Le numéro de téléphone ne doit pas dépasser 255 caractères', 'string' => 'Le numéro de téléphone doit être une chaîne de caractères'],
            'password' => ['required' => 'Le mot de passe est requis'],
            'roles.required' => 'Le champ rôles est requis.',
            
        ];
    }
}
