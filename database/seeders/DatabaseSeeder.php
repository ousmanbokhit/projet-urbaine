<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            DepartementSeeder::class,
            EncadrantSeeder::class,
            StagiaireSeeder::class,
            StageSeeder::class,
        ]);
    }
}