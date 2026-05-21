<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adherent;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Adherent::create([
            'nom'               => 'Admin',
            'prenom'            => 'AOS',
            'cin'               => 'AB123456',
            'email'             => 'admin@aos.ma',
            'password'          => Hash::make('admin123'),
            'matricule'         => 'MAT001',
            'grade'             => 'Directeur',
            'echelle'           => 15,
            'type'              => 'statutaire',
            'role'              => 'admin',
            'statut'            => 'actif',
            'paiement_confirme' => true,
            'date_adhesion'     => now(),
        ]);
    }
}
