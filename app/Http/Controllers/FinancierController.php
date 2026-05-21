<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Depense;
use App\Models\Pret;
use App\Models\PretRemboursement;
use App\Models\AgentTracabilite;
use App\Models\Adherent;
use App\Models\Aide;
use App\Models\AideBeneficiaire;
use App\Models\Parametre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class FinancierController extends Controller
{
    /**
     * Dashboard financier
     * // Affichage du tableau de bord financier avec indicateurs et listes paginées
     */
    public function index()
    {
        try {
            $budget = Budget::anneeEnCours();
            $annee = date('Y');

            $totalDepenses = Depense::where('annee', $annee)->sum('montant');
            $totalPrets = Pret::where('statut', 'en_cours')->sum('montant_restant');
            $totalAides = Depense::where('annee', $annee)->where('categorie', 'aide')->sum('montant');

            $dernieresDepenses = Depense::with('auteur')
                ->where('annee', $annee)
                ->where('type', 'manuelle')
                ->latest()
                ->take(10)
                ->get();

            $prets = Pret::with('adherent')->latest()->paginate(10);
            $agents = AgentTracabilite::with('auteur')->latest()->paginate(10);

            $depensesParCategorie = Depense::where('annee', $annee)
                ->selectRaw('categorie, sum(montant) as total')
                ->groupBy('categorie')->pluck('total', 'categorie');

            $adherents = Adherent::where('statut', 'actif')->orderBy('nom')->get();

            $typesAide = [
                'entree_scolaire' => '🎒 Entrée Scolaire',
                'hajj'            => '🕌 Hajj',
                'naissance'       => '👶 Naissance',
                'mariage'         => '💍 Mariage',
                'deces'           => '🖤 Décès',
                'panier_ramadan'  => '🌙 Panier Ramadan',
                'estivage'        => '🏖️ Aide Estivage',
                'autre'           => '📋 Autre',
            ];

            $montantsAides = [
                'entree_scolaire' => Parametre::get('montant_entree_scolaire', 0),
                'naissance'       => Parametre::get('montant_naissance', 0),
                'mariage'         => Parametre::get('montant_mariage', 0),
                'deces'           => Parametre::get('montant_deces', 0),
                'panier_ramadan'  => Parametre::get('montant_panier_ramadan', 0),
                'estivage'        => Parametre::get('montant_estivage', 0),
                'hajj'            => Parametre::get('montant_hajj', 0),
            ];

            $aides = Aide::where('statut', 'ouvert')->get();
            $villesEstivage = Parametre::getJson('villes_estivage', []);
            $moisEstivage = Parametre::getJson('mois_estivage', []);

            return view('financier.index', compact(
                'budget', 'totalDepenses', 'totalPrets', 'totalAides',
                'dernieresDepenses', 'prets', 'agents',
                'depensesParCategorie', 'adherents',
                'aides', 'montantsAides', 'typesAide',
                'villesEstivage', 'moisEstivage'
            ));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des données financières.');
        }
    }

    /**
     * Configurer le budget
     * // Définition du budget annuel et des seuils d'alerte
     */
    public function setBudget(Request $request)
    {
        try {
            $request->validate([
                'annee'         => 'required|integer',
                'montant_total' => 'required|numeric|min:0',
                'alerte_seuil'  => 'required|integer|min:1|max:99',
                'notes'         => 'nullable|string',
            ]);

            $budget = Budget::firstOrCreate(['annee' => $request->annee]);
            $depensesExistantes = $budget->montant_depense;

            $budget->update([
                'montant_total'   => $request->montant_total,
                'montant_restant' => $request->montant_total - $depensesExistantes,
                'alerte_seuil'    => $request->alerte_seuil,
                'notes'           => $request->notes,
            ]);

            return back()->with('success', 'Budget mis à jour !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour du budget.');
        }
    }

    /**
     * Ajouter une dépense
     * // Enregistrement manuel d'une dépense et mise à jour du budget
     */
    public function ajouterDepense(Request $request)
    {
        try {
            $request->validate([
                'titre'        => 'required|string|max:255',
                'montant'      => 'required|numeric|min:0',
                'categorie'    => 'required',
                'date_depense' => 'required|date',
                'beneficiaire_aide_id' => 'nullable|exists:adherents,id|required_without:autre_nom',
                'autre_nom'            => 'nullable|string|required_without:beneficiaire_aide_id',
            ]);

            // // Validation des montants plafonds pour les aides
            if ($request->categorie === 'aide') {
                $type = $request->type_aide;
                $max = match ($type) {
                    'entree_scolaire' => Parametre::get('montant_entree_scolaire', 1500),
                    'hajj'            => Parametre::get('montant_hajj_1', 20000),
                    'naissance'       => Parametre::get('montant_naissance', 1000),
                    'mariage'         => Parametre::get('montant_mariage', 3000),
                    'deces'           => Parametre::get('montant_deces', 2000),
                    'panier_ramadan'  => Parametre::get('montant_panier_ramadan', 500),
                    'estivage'        => Parametre::get('montant_estivage', 5000),
                    default           => 9999999
                };

                if ($request->montant > $max) {
                    return back()->withErrors(['montant' => "Le montant ne peut pas dépasser la valeur autorisée ($max DH) pour ce type d'aide."])->withInput();
                }
            }

            $annee = date('Y', strtotime($request->date_depense));
            $categorie = $request->categorie;

            if ($categorie === 'autre') {
                $categorie = $request->sous_categorie === 'autre_libre' ? 'autre' : ($request->sous_categorie ?? 'autre');
            }

            $nom = $request->autre_nom;
            if ($request->beneficiaire_aide_id) {
                $adherent = Adherent::find($request->beneficiaire_aide_id);
                $nom = $adherent ? $adherent->nom . ' ' . $adherent->prenom : null;
            }

            $depense = Depense::create([
                'annee'            => $annee,
                'titre'            => $request->titre,
                'montant'          => $request->montant,
                'categorie'        => $categorie,
                'type'             => 'manuelle',
                'date_depense'     => $request->date_depense,
                'description'      => $request->description,
                'created_by'       => Auth::guard('adherent')->id(),
                'beneficiaire_nom' => $nom,
                'type_aide'        => $request->type_aide,
            ]);

            // // Gestion automatique des bénéficiaires d'aides
            if ($request->categorie === 'aide' && $request->beneficiaire_aide_id && $request->aide_id) {
                $aide = Aide::find($request->aide_id);
                if ($aide) {
                    $noteEstivage = null;
                    if ($aide->type === 'estivage') {
                        if ($request->estivage_type === 'appartement') {
                            $noteEstivage = 'Appartement — Ville: ' . $request->estivage_ville . ' — Mois: ' . $request->estivage_mois;
                        } elseif ($request->estivage_type === 'argent') {
                            $noteEstivage = 'Paiement en argent';
                        }
                    }

                    $existe = AideBeneficiaire::where('aide_id', $request->aide_id)
                        ->where('adherent_id', $request->beneficiaire_aide_id)->exists();

                    if (!$existe) {
                        AideBeneficiaire::create([
                            'aide_id'         => $request->aide_id,
                            'adherent_id'     => $request->beneficiaire_aide_id,
                            'montant_accorde' => $request->montant,
                            'nb_cheques'      => 1,
                            'mode_paiement'   => $request->mode_paiement_fin ?? 'especes',
                            'numero_cheque'   => $request->numero_cheque_fin,
                            'statut'          => 'approuve',
                            'note'            => $noteEstivage,
                            'date_traitement' => now(),
                        ]);
                    }
                }
            }

            // // Mise à jour du budget
            $budget = Budget::firstOrCreate(['annee' => $annee], ['montant_total' => 0, 'montant_restant' => 0, 'montant_depense' => 0, 'alerte_seuil' => 20]);
            $budget->ajouterDepense($request->montant);

            return back()->with('success', 'Dépense ajoutée !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'ajout : ' . $e->getMessage());
        }
    }

    /**
     * Supprimer une dépense
     * // Suppression d'une dépense et réajustement du budget correspondant
     */
    public function supprimerDepense(Depense $depense)
    {
        try {
            $budget = Budget::where('annee', $depense->annee)->first();
            if ($budget) {
                $budget->montant_depense -= $depense->montant;
                $budget->montant_restant += $depense->montant;
                $budget->save();
            }
            $depense->delete();
            return back()->with('success', 'Dépense supprimée !');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * Créer un prêt
     * // Enregistrement d'un prêt avec calcul des échéances
     */
    public function creerPret(Request $request)
    {
        try {
            $request->validate([
                'adherent_id'   => 'required|exists:adherents,id',
                'montant_total' => 'required|numeric|min:0',
                'nb_echeances'  => 'required|integer|min:1',
                'date_debut'    => 'required|date',
                'notes'         => 'nullable|string',
            ]);

            $montantEcheance = $request->montant_total / $request->nb_echeances;

            Pret::create([
                'adherent_id'      => $request->adherent_id,
                'montant_total'    => $request->montant_total,
                'montant_rembourse'=> 0,
                'montant_restant'  => $request->montant_total,
                'nb_echeances'     => $request->nb_echeances,
                'montant_echeance' => $montantEcheance,
                'date_debut'       => $request->date_debut,
                'statut'           => 'en_cours',
                'notes'            => $request->notes,
                'created_by'       => Auth::guard('adherent')->id(),
            ]);

            return back()->with('success', 'Prêt créé !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la création du prêt.');
        }
    }

    /**
     * Ajouter un remboursement
     * // Enregistrement du remboursement partiel ou total d'un prêt
     */
    public function ajouterRemboursement(Request $request, Pret $pret)
    {
        try {
            $request->validate([
                'montant'             => 'required|numeric|min:0',
                'date_remboursement'  => 'required|date',
                'mode_paiement'       => 'required',
                'numero_cheque'       => 'nullable|string',
            ]);

            PretRemboursement::create([
                'pret_id'            => $pret->id,
                'montant'            => $request->montant,
                'date_remboursement' => $request->date_remboursement,
                'mode_paiement'      => $request->mode_paiement,
                'numero_cheque'      => $request->numero_cheque,
                'notes'              => $request->notes,
                'created_by'         => Auth::guard('adherent')->id(),
            ]);

            $pret->montant_rembourse += $request->montant;
            $pret->montant_restant -= $request->montant;

            if ($pret->montant_restant <= 0) {
                $pret->montant_restant = 0;
                $pret->statut = 'rembourse';
                $pret->date_fin = now();
            }
            $pret->save();

            return back()->with('success', 'Remboursement enregistré !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors du remboursement.');
        }
    }

    /**
     * Ajouter un agent
     * // Enregistrement d'une opération liée à un agent
     */
    public function ajouterAgent(Request $request)
    {
        try {
            $request->validate([
                'nom'            => 'required|string|max:255',
                'matricule'      => 'required|string|max:100',
                'montant'        => 'required|numeric|min:0',
                'type_operation' => 'nullable|string',
                'date_operation' => 'required|date',
                'note'           => 'nullable|string',
            ]);

            AgentTracabilite::create([
                'nom'            => $request->nom,
                'prenom'         => $request->prenom ?? '',
                'matricule'      => $request->matricule,
                'montant'        => $request->montant,
                'type_operation' => $request->type_operation,
                'note'           => $request->note,
                'date_operation' => $request->date_operation,
                'created_by'     => Auth::guard('adherent')->id(),
            ]);

            return back()->with('success', 'Agent enregistré !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement de l\'agent.');
        }
    }

    /**
     * Supprimer un agent
     * // Suppression d'un agent de la liste de traçabilité
     */
    public function supprimerAgent(AgentTracabilite $agent)
    {
        try {
            $agent->delete();
            return back()->with('success', 'Agent supprimé.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * Historique personnel
     * // Affichage de l'historique financier propre à l'adhérent connecté
     */
    public function monHistorique()
    {
        try {
            $adherentId = Auth::guard('adherent')->id();

            $mesAides = AideBeneficiaire::where('adherent_id', $adherentId)
                ->with('aide')->where('statut', 'approuve')->get();

            $mesPrets = Pret::where('adherent_id', $adherentId)
                ->with('remboursements')->get();

            $totalRecu = $mesAides->sum('montant_accorde');
            $totalPrets = $mesPrets->sum('montant_total');
            $totalRembourse = $mesPrets->sum('montant_rembourse');

            return view('financier.historique', compact('mesAides', 'mesPrets', 'totalRecu', 'totalPrets', 'totalRembourse'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement de l\'historique.');
        }
    }
}
