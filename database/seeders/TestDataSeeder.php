<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Adherent;
use App\Models\Aide;
use App\Models\AideBeneficiaire;
use App\Models\Evenement;
use App\Models\Budget;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer tous les comptes sauf admin original
        Adherent::where('email', '!=', 'admin@aos.ma')->delete();

        // ===== ADMIN =====
        Adherent::updateOrCreate(
            ['email' => 'admin@aos.ma'],
            [
                'nom'               => 'Errafiy',
                'prenom'            => 'Hicham',
                'cin'               => 'AB123456',
                'matricule'         => 'ADM001',
                'grade'             => 'Directeur',
                'echelle'           => 11,
                'type'              => 'statutaire',
                'role'              => 'admin',
                'statut'            => 'actif',
                'password'          => Hash::make('admin123'),
                'paiement_confirme' => true,
                'date_adhesion'     => now(),
                'telephone'         => '0600000001',
            ]
        );

        // ===== COMPTABLE =====
        Adherent::updateOrCreate(
            ['email' => 'comptable@aos.ma'],
            [
                'nom'               => 'Alaoui',
                'prenom'            => 'Fatima',
                'cin'               => 'CD789012',
                'matricule'         => 'CPT001',
                'grade'             => 'Comptable',
                'echelle'           => 9,
                'type'              => 'statutaire',
                'role'              => 'comptable',
                'statut'            => 'actif',
                'password'          => Hash::make('comptable123'),
                'paiement_confirme' => true,
                'date_adhesion'     => now(),
                'telephone'         => '0600000002',
            ]
        );

        // ===== MEMBRE =====
        $membre = Adherent::updateOrCreate(
            ['email' => 'membre@aos.ma'],
            [
                'nom'               => 'Hammana',
                'prenom'            => 'Maroua',
                'cin'               => 'EF345678',
                'matricule'         => 'MBR001',
                'grade'             => 'Ingénieur',
                'echelle'           => 8,
                'type'              => 'statutaire',
                'role'              => 'membre',
                'statut'            => 'actif',
                'password'          => Hash::make('membre123'),
                'paiement_confirme' => true,
                'date_adhesion'     => now(),
                'telephone'         => '0600000003',
            ]
        );

        // ===== BUDGET =====
        Budget::updateOrCreate(
            ['annee' => date('Y')],
            [
                'montant_total'    => 500000,
                'montant_restant'  => 500000,
                'montant_depense'  => 0,
                'alerte_seuil'     => 20,
                'notes'            => 'Budget annuel ' . date('Y'),
            ]
        );

        // ===== EVENEMENT =====
        Evenement::updateOrCreate(
            ['titre' => 'Sortie Annuelle AOS-ABHT 2025'],
            [
                'description'     => 'Sortie annuelle des membres de l\'association. Au programme: visite, déjeuner et activités.',
                'date_evenement'  => now()->addDays(30),
                'heure_debut'     => '09:00',
                'heure_fin'       => '18:00',
                'lieu'            => 'Agadir, Maroc',
                'places_total'    => 50,
                'places_restantes'=> 50,
                'statut'          => 'ouvert',
                'created_by'      => Adherent::where('role','admin')->first()->id,
            ]
        );

        // ===== AIDES =====
        $admin = Adherent::where('role','admin')->first();

        $aide1 = Aide::updateOrCreate(
            ['titre' => 'Aide Rentrée Scolaire 2025'],
            [
                'type'             => 'entree_scolaire',
                'description'      => 'Aide financière pour la rentrée scolaire des enfants des adhérents.',
                'montant_fixe'     => 1500,
                'nb_cheques'       => 1,
                'mode'             => 'annonce',
                'modes'            => 'annonce',
                'statut'           => 'ouvert',
                'date_limite'      => now()->addDays(60),
                'max_beneficiaires'=> 100,
                'created_by'       => $admin->id,
            ]
        );

        $aide2 = Aide::updateOrCreate(
            ['titre' => 'Panier Ramadan 1446H'],
            [
                'type'             => 'panier_ramadan',
                'description'      => 'Distribution de paniers alimentaires pendant le mois de Ramadan.',
                'montant_fixe'     => 500,
                'nb_cheques'       => 1,
                'mode'             => 'directe',
                'modes'            => 'directe',
                'statut'           => 'ouvert',
                'created_by'       => $admin->id,
            ]
        );

        $aide3 = Aide::updateOrCreate(
            ['titre' => 'Aide Mariage 2025'],
            [
                'type'             => 'mariage',
                'description'      => 'Aide accordée aux adhérents à l\'occasion de leur mariage.',
                'montant_fixe'     => 3000,
                'nb_cheques'       => 1,
                'mode'             => 'annonce',
                'modes'            => 'annonce',
                'statut'           => 'ouvert',
                'created_by'       => $admin->id,
            ]
        );

        // Aide directe pour le membre
        AideBeneficiaire::updateOrCreate(
            ['aide_id' => $aide2->id, 'adherent_id' => $membre->id],
            [
                'montant_accorde'  => 500,
                'nb_cheques'       => 1,
                'mode_paiement'    => 'especes',
                'statut'           => 'approuve',
                'date_traitement'  => now(),
            ]
        );

        // Update budget
        $budget = Budget::where('annee', date('Y'))->first();
        if($budget) {
            $budget->montant_depense = 500;
            $budget->montant_restant = 500000 - 500;
            $budget->save();
        }

        $this->command->info('✅ Données de test créées!');
        $this->command->info('');
        $this->command->info('👤 ADMIN     → admin@aos.ma       / admin123');
        $this->command->info('💼 COMPTABLE → comptable@aos.ma   / comptable123');
        $this->command->info('👥 MEMBRE    → membre@aos.ma      / membre123');
    }
}
