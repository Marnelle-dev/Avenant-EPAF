<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContratStoreRequest extends FormRequest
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
           
            'NIU' => ['required', 'max:255', 'string'],
            'Duree' => ['required', 'max:25', 'string'],
            'DateDebut' => ['required', 'date'],
            'DateFin' => ['required', 'date'],
            'TypeContrat' => ['required', 'max:255', 'string'],
            'ValeurDevise' => ['required', 'max:15', 'string'],
            'Unite' => ['required', 'max:15', 'string'],
            'garantie_id' => ['required', 'exists:garanties,id'],
            'Designation' => ['required', 'max:255', 'string'],
            'Nature' => ['required', 'max:255', 'string'],
            'Specifictes' => ['required', 'max:255', 'string'],
            'Conditionnement' => ['required', 'max:255', 'string'],
            'DescriptionConditionnement' => ['required', 'max:255', 'string'],
            'poids' => ['required', 'max:25', 'string'],
            //'NumeroBL' => ['required', 'max:25', 'string'],
            'Marque' => ['required', 'max:255', 'string'],
            'Paysdepart' => ['required', 'max:255', 'string'],
            'NomTransporteur' => ['required', 'max:255', 'string'],
            'NomNavire' => ['required', 'max:255', 'string'],
            'TypeNavire' => ['required', 'max:255', 'string'],
            'LieuChargement' => ['required', 'max:255', 'string'],
            'LieuDechargement' => ['required', 'max:255', 'string'],
            'document' => ['required', 'file', 'mimes:pdf,doc,docx,jpeg,jpg,png', 'max:4048'],
            //'document' => ['required', 'string', 'regex:/^[^\s]+$/'],
        ];
    }

     public function messages()
    {
    return [
        'NIU.required' => 'Le nom du bénéficiaire de l\'assurance est requis',
        'Duree.required' => 'La durée est requise',
        'Duree.max' => 'La durée ne doit pas dépasser 255 caractères',
        'Duree.string' => 'La durée doit être une chaîne de caractères',
        'DateDebut.required' => 'La date de début est requise',
        'DateDebut.date' => 'La date de début doit être une date valide',
        'DateFin.required' => 'La date de fin est requise',
        'DateFin.date' => 'La date de fin doit être une date valide',
        'TypeContrat.required' => 'Le type de contrat est requis',
        'TypeContrat.max' => 'Le type de contrat ne doit pas dépasser 255 caractères',
        'TypeContrat.string' => 'Le type de contrat doit être une chaîne de caractères',
        'ValeurDevise.required' => 'La valeur devise  est requise',
        'ValeurDevise.max' => 'La valeur ne doit pas dépasser 255 caractères',
        'ValeurDevise.string' => 'La valeur en devise doit être une chaîne de caractères',
        'garantie_id.required' => 'La garantie est requise',
        'garantie_id.exists' => 'La garantie sélectionnée n\'existe pas',
        'Designation.required' => 'La désignation est requise',
        'Designation.max' => 'La désignation ne doit pas dépasser 255 caractères',
        'Designation.string' => 'La désignation doit être une chaîne de caractères',
        'Nature.required' => 'La nature est requise',
        'Nature.max' => 'La nature ne doit pas dépasser 255 caractères',
        'Nature.string' => 'La nature doit être une chaîne de caractères',
        'Specifictes.required' => 'Les spécificités sont requises',
        'Specifictes.max' => 'Les spécificités ne doivent pas dépasser 255 caractères',
        'Specifictes.string' => 'Les spécificités doivent être une chaîne de caractères',
        'Conditionnement.required' => 'Le conditionnement est requis',
        'Conditionnement.max' => 'Le conditionnement ne doit pas dépasser 255 caractères',
        'Conditionnement.string' => 'Le conditionnement doit être une chaîne de caractères',
        'DescriptionConditionnement.required' => 'La description du conditionnement est requise',
        'DescriptionConditionnement.max' => 'La description du conditionnement ne doit pas dépasser 255 caractères',
        'DescriptionConditionnement.string' => 'La description du conditionnement doit être une chaîne de caractères',
        'ValeurDevise.numeric' => 'La valeur en  doit être un nombre',
        'poids.required' => 'Le poids est requis',
        'poids.max' => 'Le poids ne doit pas dépasser 25 caractères',
        'poids.string' => 'Le poids doit être une chaîne de caractères',
        'NumeroBL.required' => 'Le numéro de bon de livraison est requis',
        'NumeroBL.max' => 'Le numéro de bon de livraison ne doit pas dépasser 10 caractères',
        'NumeroBL.string' => 'Le numéro de bon de livraison doit être une chaîne',
        'Marque.max' => 'Le numéro de bon de livraison ne doit pas dépasser 10 caractères',
        'Marque.string' => 'La marque doit être une chaîne',

        'Paysdepart.required' => 'Le pays de départ est requis',
        'Paysdepart.max' => 'Le pays de départ ne doit pas dépasser 255 caractères',
        'NomTransporteur.required' => 'Le nom du transporteur est requis.',
        'NomTransporteur.max' => 'Le nom du transporteur ne doit pas dépasser 255 caractères.',
        'NomNavire.required' => 'Le nom du navire est requis.',
        'NomNavire.max' => 'Le nom du navire ne doit pas dépasser 255 caractères.',
        'TypeNavire.required' => 'Le type de navire est requis.',
        'TypeNavire.max' => 'Le type de navire ne doit pas dépasser 255 caractères.',
        'LieuChargement.required' => 'Le lieu de chargement est requis.',
        'LieuChargement.max' => 'Le lieu de chargement ne doit pas dépasser 255 caractères.',
        'LieuDechargement.required' => 'Le lieu de déchargement est requis.',
        'LieuDechargement.max' => 'Le lieu de déchargement ne doit pas dépasser 255 caractères.',
        'document.required' => 'Le champ de téléchargement du document est requis.',
        'document.file' => 'Le fichier téléchargé doit être un document valide.',
        'document.mimes' => 'Seuls les fichiers PDF, DOC et DOCX JPEG, PNG sont autorisés.',
        'document.max' => 'La taille maximale du fichier est de 4 Mo.',
        //'document.regex' => 'Le titre du document ne doit pas contenir d\'espaces.',
        
    ];
 }

}
