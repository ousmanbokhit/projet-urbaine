<?php

namespace Database\Seeders;

use App\Models\Stage;
use App\Models\Stagiaire;
use App\Models\Encadrant;
use App\Models\Departement;
use Illuminate\Database\Seeder;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        $stagiaires   = Stagiaire::pluck('id')->toArray();
        $encadrants   = Encadrant::pluck('id')->toArray();
        $departements = Departement::pluck('id')->toArray();
        $types        = ['PFE','PFA','Observation','Immersion','Autre'];
        $statuts      = ['En_attente','En_cours','Terminé','Annulé'];
        $themes       = [
            'Étude d\'impact environnemental du projet de tramway d\'Oujda',
            'Numérisation du cadastre urbain via SIG',
            'Analyse des permis de construire 2023-2024',
            'Conception d\'un système de gestion des infractions d\'urbanisme',
            'Cartographie des zones inondables de la ville d\'Oujda',
            'Développement d\'une application mobile de signalement urbain',
            'Étude de faisabilité du plan d\'aménagement de la zone industrielle',
            'Audit du système d\'information géographique de l\'agence',
            'Plan de communication institutionnelle de l\'AUO',
            'Élaboration du schéma directeur d\'aménagement 2030',
        ];

        for ($i = 0; $i < 80; $i++) {
            $debut  = now()->subMonths(rand(1, 18))->addDays(rand(0, 30));
            $fin    = (clone $debut)->addDays(rand(30, 180));
            $statut = $statuts[array_rand($statuts)];

            Stage::create([
                'stagiaire_id'     => $stagiaires[array_rand($stagiaires)],
                'departement_id'   => $departements[array_rand($departements)],
                'encadrant_id'     => $encadrants[array_rand($encadrants)],
                'theme'            => $themes[array_rand($themes)],
                'date_debut'       => $debut->format('Y-m-d'),
                'date_fin'         => $fin->format('Y-m-d'),
                'duree_jours'      => $debut->diffInDays($fin),
                'type_stage'       => $types[array_rand($types)],
                'statut'           => $statut,
                'convention_signee'=> rand(0, 1),
                'rapport_remis'    => $statut === 'Terminé' ? rand(0, 1) : false,
                'note_finale'      => $statut === 'Terminé' ? rand(10, 20) : null,
                'appreciation'     => $statut === 'Terminé' ? ['Très bien','Bien','Assez bien','Excellent'][array_rand(['Très bien','Bien','Assez bien','Excellent'])] : null,
            ]);
        }
    }
}