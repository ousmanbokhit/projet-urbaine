<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrateur AUO',
            'email'    => 'admin@auo.ma',
            'password' => Hash::make('Admin@2025'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Gestionnaire Stages',
            'email'    => 'gestionnaire@auo.ma',
            'password' => Hash::make('Admin@2025'),
            'role'     => 'gestionnaire',
        ]);

        User::create([
            'name'     => 'Consultant',
            'email'    => 'consultant@auo.ma',
            'password' => Hash::make('Admin@2025'),
            'role'     => 'consultant',
        ]);
    }
}