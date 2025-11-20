<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InscriptionStoreRequest extends FormRequest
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
            'name' => ['required', 'max:155', 'string'],
            'username' => ['required', 'max:25', 'string', 'unique:users,username'],
            'email' => ['required', 'max:155', 'email', 'unique:users,email'],
            'mobile' => ['required', 'max:15', 'string'],
            'password' => ['required'],
        ];
    }

    public function messages()
    {
        return [
        
            'name.required' => 'Le champ nom est requis.',
            'name.max' => 'Le champ nom ne doit pas dépasser :max caractères.',
            'name.string' => 'Le champ nom doit être une chaîne de caractères.',
            'username.required' => 'Le champ nom d\'utilisateur est requis.',
            'username.max' => 'Le champ nom d\'utilisateur ne doit pas dépasser :max caractères.',
            'username.string' => 'Le champ nom d\'utilisateur doit être une chaîne de caractères.',
            'username.unique' => 'Le nom d\'utilisateur est déjà utilisé.',
            'email.required' => 'Le champ email est requis.',
            'email.max' => 'Le champ email ne doit pas dépasser :max caractères.',
            'email.email' => 'Le champ email doit être une adresse email valide.',
            'email.unique' => 'L\'adresse email est déjà utilisée.',
            'mobile.required' => 'Le champ mobile est requis.',
            'mobile.max' => 'Le champ mobile ne doit pas dépasser :max caractères.',
            'mobile.string' => 'Le champ mobile doit être une chaîne de caractères.',
            'password.required' => 'Le champ mot de passe est requis.',
        ];
    }
}
