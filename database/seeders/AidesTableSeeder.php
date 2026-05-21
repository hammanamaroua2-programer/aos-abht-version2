<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aide;

class AidesTableSeeder extends Seeder
{
    public function run()
    {
        // List of aides with their types (matching keys in $montantsAides)
        $aides = [
            ['nom' => 'Aide scolaire (Entrée scolaire)', 'type' => 'entree_scolaire'],
            ['nom' => 'Aide estivage (Été)', 'type' => 'estivage'],
            ['nom' => 'Hajj (1 personne)', 'type' => 'hajj_1'],
            ['nom' => 'Hajj (Groupe)', 'type' => 'hajj_plus'],
            ['nom' => 'Aide naissance', 'type' => 'naissance'],
            ['nom' => 'Aide mariage', 'type' => 'mariage'],
            ['nom' => 'Aide décès', 'type' => 'deces'],
            ['nom' => 'Panier Ramadan', 'type' => 'panier_ramadan'],
            ['nom' => 'Prêt maximum', 'type' => 'pret_max'],
        ];

        foreach ($aides as $aide) {
            Aide::firstOrCreate(
                ['type' => $aide['type']],
                ['nom' => $aide['nom']]
            );
        }
    }
}
