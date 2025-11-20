<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContratDocumentStoreRequest extends FormRequest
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
            //'NomDocument' => ['required', 'max:255', 'string'],
            //'DocumentPath' => ['required', 'max:255', 'string'],
            'contrat_id' => ['required', 'exists:contrats,id'],
        ];
    }
}
