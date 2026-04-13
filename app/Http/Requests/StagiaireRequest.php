<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StagiaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $stagiaireId = $this->route('stagiaire')?->id;

        return [
            'nom'           => 'required|string|max:100',
            'prenom'        => 'required|string|max:100',
            'cin'           => 'required|string|max:20|unique:stagiaires,cin,' . $stagiaireId,
            'date_naissance'=> 'required|date|before:today',
            'telephone'     => 'nullable|string|max:20',
            'email'         => 'nullable|email|unique:stagiaires,email,' . $stagiaireId,
            'adresse'       => 'nullable|string',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'niveau_etude'  => 'required|in:Bac,Licence,Master,Ingénieur,Doctorat,Technicien',
            'etablissement' => 'required|string|max:150',
            'specialite'    => 'required|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'            => 'Le nom est obligatoire.',
            'prenom.required'         => 'Le prénom est obligatoire.',
            'cin.required'            => 'Le CIN est obligatoire.',
            'cin.unique'              => 'Ce CIN est déjà utilisé.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.before'   => 'La date de naissance doit être dans le passé.',
            'email.email'             => 'L\'adresse email n\'est pas valide.',
            'email.unique'            => 'Cet email est déjà utilisé.',
            'photo.image'             => 'Le fichier doit être une image.',
            'photo.max'               => 'La photo ne doit pas dépasser 2 Mo.',
            'niveau_etude.required'   => 'Le niveau d\'étude est obligatoire.',
            'etablissement.required'  => 'L\'établissement est obligatoire.',
            'specialite.required'     => 'La spécialité est obligatoire.',
        ];
    }
}