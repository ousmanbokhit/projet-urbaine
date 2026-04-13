<?php

namespace Database\Seeders;

use App\Models\Encadrant;
use Illuminate\Database\Seeder;

class EncadrantSeeder extends Seeder
{
    public function run(): void
    {
        $encadrants = [
            ['nom'=>'Alaoui','prenom'=>'Hassan','poste'=>'Directeur','email'=>'h.alaoui@auo.ma','telephone'=>'0536123401','departement_id'=>1],
            ['nom'=>'Ziani','prenom'=>'Rachid','poste'=>'Ingénieur Urbaniste','email'=>'r.ziani@auo.ma','telephone'=>'0536123402','departement_id'=>1],
            ['nom'=>'Benali','prenom'=>'Fatima','poste'=>'Directrice','email'=>'f.benali@auo.ma','telephone'=>'0536123403','departement_id'=>2],
            ['nom'=>'Chraibi','prenom'=>'Mohamed','poste'=>'Contrôleur Principal','email'=>'m.chraibi@auo.ma','telephone'=>'0536123404','departement_id'=>2],
            ['nom'=>'Idrissi','prenom'=>'Youssef','poste'=>'Directeur SI','email'=>'y.idrissi@auo.ma','telephone'=>'0536123405','departement_id'=>3],
            ['nom'=>'Ouazzani','prenom'=>'Sara','poste'=>'Développeuse SIG','email'=>'s.ouazzani@auo.ma','telephone'=>'0536123406','departement_id'=>3],
            ['nom'=>'Tahiri','prenom'=>'Khadija','poste'=>'Directrice Administrative','email'=>'k.tahiri@auo.ma','telephone'=>'0536123407','departement_id'=>4],
            ['nom'=>'Berrada','prenom'=>'Omar','poste'=>'Chef Division Communication','email'=>'o.berrada@auo.ma','telephone'=>'0536123408','departement_id'=>5],
            ['nom'=>'Messoudi','prenom'=>'Khalid','poste'=>'Directeur Urbanisme','email'=>'k.messoudi@auo.ma','telephone'=>'0536123409','departement_id'=>6],
            ['nom'=>'Filali','prenom'=>'Nadia','poste'=>'Architecte Urbaniste','email'=>'n.filali@auo.ma','telephone'=>'0536123410','departement_id'=>6],
        ];

        foreach ($encadrants as $enc) {
            Encadrant::create($enc);
        }
    }
}