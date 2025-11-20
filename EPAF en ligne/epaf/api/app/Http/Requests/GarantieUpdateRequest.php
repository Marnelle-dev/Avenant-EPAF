<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GarantieUpdateRequest extends FormRequest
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
            'RisqueOrdinaires' => ['required', 'max:255', 'string'],
            'AutresRisques' => ['required', 'max:255', 'string'],
            'RisquesDeGuerres' => ['required', 'max:255', 'string'],
        ];
    }
}
