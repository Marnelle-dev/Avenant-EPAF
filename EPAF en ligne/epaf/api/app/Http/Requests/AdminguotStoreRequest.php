<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminguotStoreRequest extends FormRequest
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
            'username' => ['required', 'max:255', 'string'],
            'nomprenom' => ['required', 'max:255', 'string'],
            'email' => ['required', 'email'],
            'mobile' => ['required', 'max:255', 'string'],
            'password' => ['required'],
            'etat' => ['required', 'max:255', 'string'],
        ];
    }
}
