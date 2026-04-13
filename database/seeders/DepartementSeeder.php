<?php

namespace Database\Seeders;

use App\Models\Departement;
use Illuminate\Database\Seeder;

class DepartementSeeder extends Seeder
{
    public function run(): void
    {
        $departements = [
            [
                'nom'              => 'Direction des Études et de la Planification Urbaine',
                'description'      => 'Responsable des études urbaines et planification territoriale.',
                'chef_departement' => 'M. Hassan Alaoui',
            ],
            [
                'nom'              => 'Direction du Contrôle et de la Conformité',
                'description'      => 'Contrôle de la conformité des constructions.',
                'chef_departement' => 'Mme. Fatima Benali',
            ],
            [
                'nom'              => 'Direction des Systèmes d\'Information',
                'description'      => 'Gestion des systèmes informatiques et SIG.',
                'chef_departement' => 'M. Youssef Idrissi',
            ],
            [
                'nom'              => 'Direction Administrative et Financière',
                'description'      => 'Gestion administrative et finances.',
                'chef_departement' => 'Mme. Khadija Tahiri',
            ],
            [
                'nom'              => 'Division de la Communication',
                'description'      => 'Communication institutionnelle et relations publiques.',
                'chef_departement' => 'M. Omar Berrada',
            ],
            [
                'nom'              => 'Direction de l\'Urbanisme Opérationnel',
                'description'      => 'Mise en œuvre des projets urbains.',
                'chef_departement' => 'M. Khalid Messoudi',
            ],
        ];

        foreach ($departements as $dept) {
            Departement::create($dept);
        }
    }
}