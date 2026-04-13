<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'stagiaire_id'     => 'required|exists:stagiaires,id',
            'departement_id'   => 'required|exists:departements,id',
            'encadrant_id'     => 'required|exists:encadrants,id',
            'theme'            => 'required|string|max:255',
            'date_debut'       => 'required|date',
            'date_fin'         => 'required|date|after:date_debut',
            'type_stage'       => 'required|in:PFE,PFA,Observation,Immersion,Autre',
            'statut'           => 'required|in:En_attente,En_cours,Terminé,Annulé',
            'convention_signee'=> 'boolean',
            'rapport_remis'    => 'boolean',
            'note_finale'      => 'nullable|numeric|min:0|max:20',
            'appreciation'     => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'stagiaire_id.required'   => 'Le stagiaire est obligatoire.',
            'stagiaire_id.exists'     => 'Le stagiaire sélectionné est invalide.',
            'departement_id.required' => 'Le département est obligatoire.',
            'encadrant_id.required'   => 'L\'encadrant est obligatoire.',
            'theme.required'          => 'Le thème du stage est obligatoire.',
            'date_debut.required'     => 'La date de début est obligatoire.',
            'date_fin.required'       => 'La date de fin est obligatoire.',
            'date_fin.after'          => 'La date de fin doit être après la date de début.',
            'note_finale.max'         => 'La note ne peut pas dépasser 20.',
        ];
    }
}