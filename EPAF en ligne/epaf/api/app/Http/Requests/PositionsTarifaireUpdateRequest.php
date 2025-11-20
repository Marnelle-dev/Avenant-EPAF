<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PositionsTarifaireUpdateRequest extends FormRequest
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
            'Code' => ['required', 'max:255', 'string'],
            'Description' => ['required', 'max:255', 'string'],
            'Cetegorie' => ['required', 'max:255'],
            'UniteStatistique' => ['required', 'max:255'],
            'Etat' => ['required', 'numeric'],
        ];
    }
}
