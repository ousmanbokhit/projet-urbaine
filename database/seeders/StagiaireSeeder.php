<?php

namespace Database\Seeders;

use App\Models\Stagiaire;
use Illuminate\Database\Seeder;

class StagiaireSeeder extends Seeder
{
    public function run(): void
    {
        $noms    = ['El Amrani','Benali','Tahiri','Idrissi','Alaoui','Chraibi','Berrada','Filali','Ziani','Ouazzani',
                    'Benkiran','Tazi','Hajji','Lahlou','Fassi','El Mansouri','Kettani','Lyoussi','Bensouda','El Harrak'];
        $prenoms = ['Youssef','Fatima','Mohamed','Khadija','Omar','Sara','Hassan','Nadia','Rachid','Zineb',
                    'Hamza','Maryam','Anas','Hajar','Soufiane','Imane','Mehdi','Asma','Karim','Samira'];
        $niveaux = ['Bac','Licence','Master','Ingénieur','Doctorat','Technicien'];
        $etablissements = [
            'ENSAO Oujda','Faculté des Sciences Oujda','EST Oujda',
            'ENCG Oujda','Faculté de Droit Oujda','ENSA Oujda',
            'Université Mohammed Premier Oujda','ISPITS Oujda',
        ];
        $specialites = [
            'Génie Civil','Informatique','Urbanisme','Architecture','Droit Public',
            'Gestion','Géographie','Systèmes d\'Information Géographique','Finance','Communication',
        ];

        for ($i = 0; $i < 50; $i++) {
            $nom    = $noms[array_rand($noms)];
            $prenom = $prenoms[array_rand($prenoms)];

            Stagiaire::create([
                'nom'           => $nom,
                'prenom'        => $prenom,
                'cin'           => 'BJ' . str_pad($i + 100000, 6, '0', STR_PAD_LEFT),
                'date_naissance'=> now()->subYears(rand(20, 28))->subDays(rand(0, 365)),
                'telephone'     => '06' . str_pad(rand(10000000, 99999999), 8, '0'),
                'email'         => strtolower($prenom) . '.' . strtolower(str_replace(' ', '', $nom)) . $i . '@gmail.com',
                'adresse'       => rand(1, 200) . ' Rue Hassan II, Oujda',
                'niveau_etude'  => $niveaux[array_rand($niveaux)],
                'etablissement' => $etablissements[array_rand($etablissements)],
                'specialite'    => $specialites[array_rand($specialites)],
            ]);
        }
    }
}