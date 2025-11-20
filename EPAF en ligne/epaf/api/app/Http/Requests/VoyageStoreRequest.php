<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoyageStoreRequest extends FormRequest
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
            'LieuSejour' => ['required', 'max:255', 'string'],
            'Paysdepart' => ['required', 'max:255', 'string'],
            'DureeSejour' => ['required', 'max:255', 'string'],
            'NomTransporteur' => ['required', 'max:255', 'string'],
            'NomNavire' => ['required', 'max:255', 'string'],
            'TypeNavire' => ['required', 'max:255', 'string'],
            'TypeTransport' => ['required', 'max:255', 'string'],
            'LieuChargement' => ['required', 'max:255', 'string'],
            'LieuDechargement' => ['required', 'max:255', 'string'],
            'module_id' => ['required', 'exists:modules,id'],
            'contrat_id' => ['required', 'exists:contrats,id'],
        ];
    }
}
