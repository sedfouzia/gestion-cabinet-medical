<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Compte Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@cabinet.ma',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Compte Médecin
        User::create([
            'name' => 'Dr. Karim',
            'email' => 'medecin@cabinet.ma',
            'password' => Hash::make('medecin123'),
            'role' => 'medecin',
        ]);

        // Compte Patient
        User::create([
            'name' => 'Patient Ali',
            'email' => 'patient@cabinet.ma',
            'password' => Hash::make('patient123'),
            'role' => 'patient',
        ]);

        // Seed ordonnances
        $this->call(OrdonnanceSeeder::class);
    }
}
