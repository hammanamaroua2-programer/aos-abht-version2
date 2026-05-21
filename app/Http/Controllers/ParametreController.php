<?php

namespace App\Http\Controllers;

use App\Models\Parametre;
use App\Models\Adherent;
use Illuminate\Http\Request;
use Exception;

class ParametreController extends Controller
{
    /**
     * Index des paramètres
     * // Chargement et affichage des configurations globales du système
     */
    public function index()
    {
        try {
            $montantsAides = [
                'entree_scolaire' => Parametre::get('montant_entree_scolaire', 1500),
                'hajj_1'          => Parametre::get('montant_hajj_1', 10000),
                'hajj_plus'       => Parametre::get('montant_hajj_plus', 20000),
                'naissance'       => Parametre::get('montant_naissance', 1000),
                'mariage'         => Parametre::get('montant_mariage', 3000),
                'deces'           => Parametre::get('montant_deces', 2000),
                'panier_ramadan'  => Parametre::get('montant_panier_ramadan', 500),
                'pret_max'        => Parametre::get('montant_pret_max', 50000),
                'estivage'        => Parametre::get('montant_estivage', 5000),
            ];

            $villesEstivage = Parametre::getJson('villes_estivage', [
                ['nom' => 'Agadir',     'montant' => 3000],
                ['nom' => 'Marrakech',  'montant' => 2500],
                ['nom' => 'Casablanca', 'montant' => 2000],
                ['nom' => 'Tanger',     'montant' => 2800],
                ['nom' => 'Ifrane',     'montant' => 2200],
            ]);

            $montantEstivage = Parametre::get('montant_estivage', 5000);
            $moisEstivage    = Parametre::getJson('mois_estivage', ['Juillet', 'Août', 'Septembre']);

            $adherents     = Adherent::orderBy('nom')->get();
            $membresBureau = Adherent::where('is_bureau', true)->pluck('id')->toArray();

            return view('parametres.index', compact(
                'montantsAides', 'villesEstivage',
                'montantEstivage', 'moisEstivage',
                'adherents', 'membresBureau'
            ));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des paramètres.');
        }
    }

    /**
     * Sauvegarder les membres du bureau
     * // Mise à jour de la liste des membres appartenant au bureau
     */
    public function saveBureau(Request $request)
    {
        try {
            Adherent::where('is_bureau', true)->update(['is_bureau' => false]);
            if ($request->bureau) {
                Adherent::whereIn('id', $request->bureau)->update(['is_bureau' => true]);
            }
            return back()->with('success', 'Membres du bureau mis à jour !');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la mise à jour du bureau.');
        }
    }

    /**
     * Sauvegarder les montants des aides
     * // Mise à jour des plafonds financiers pour les différents types d'aides
     */
    public function saveMontants(Request $request)
    {
        try {
            $request->validate([
                'montant_entree_scolaire' => 'required|numeric|min:0',
                'montant_hajj_1'          => 'required|numeric|min:0',
                'montant_hajj_plus'       => 'required|numeric|min:0',
                'montant_naissance'       => 'required|numeric|min:0',
                'montant_mariage'         => 'required|numeric|min:0',
                'montant_deces'           => 'required|numeric|min:0',
                'montant_panier_ramadan'  => 'required|numeric|min:0',
                'montant_pret_max'        => 'required|numeric|min:0',
            ]);

            $keys = [
                'montant_entree_scolaire', 'montant_hajj_1', 'montant_hajj_plus',
                'montant_naissance', 'montant_mariage', 'montant_deces',
                'montant_panier_ramadan', 'montant_pret_max'
            ];

            foreach ($keys as $key) {
                Parametre::set($key, $request->$key, 'number', 'montants_aides');
            }

            return back()->with('success', 'Montants mis à jour !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour des montants.');
        }
    }

    /**
     * Sauvegarder les paramètres d'estivage
     * // Configuration des villes, mois et tarifs pour l'aide estivage
     */
    public function saveEstivage(Request $request)
    {
        try {
            $request->validate([
                'montant_estivage' => 'required|numeric|min:0',
                'villes'           => 'required|array|min:1',
                'villes.*.nom'     => 'required|string',
                'villes.*.montant' => 'required|numeric|min:0',
                'mois'             => 'required|array|min:1',
            ]);

            Parametre::set('montant_estivage', $request->montant_estivage, 'number', 'estivage');
            Parametre::set('villes_estivage', json_encode($request->villes), 'json', 'estivage');
            Parametre::set('mois_estivage', json_encode($request->mois), 'json', 'estivage');

            return back()->with('success', 'Paramètres estivage mis à jour !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour des paramètres estivage.');
        }
    }

    /**
     * Sauvegarder les rôles
     * // Attribution massive des rôles (admin, comptable, membre) aux adhérents
     */
    public function saveRoles(Request $request)
    {
        try {
            $request->validate([
                'roles' => 'required|array',
            ]);

            foreach ($request->roles as $adherentId => $role) {
                if (in_array($role, ['admin', 'comptable', 'membre'])) {
                    Adherent::where('id', $adherentId)->update(['role' => $role]);
                }
            }

            return back()->with('success', 'Rôles mis à jour !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour des rôles.');
        }
    }
}
