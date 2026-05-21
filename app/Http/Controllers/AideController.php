<?php

namespace App\Http\Controllers;

use App\Models\Aide;
use App\Models\AideBeneficiaire;
use App\Models\Adherent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class AideController extends Controller
{
    /**
     * Liste des aides
     * // Affichage des aides créées par l'utilisateur connecté
     */
    public function index()
    {
        try {
            $userId = Auth::guard('adherent')->id();
            $aides = Aide::where('created_by', $userId)
                ->with(['beneficiaires' => function ($q) {
                    $q->where('statut', 'en_attente')->with('adherent');
                }])
                ->latest()
                ->paginate(10);

            return view('aides.index', compact('aides'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des aides.');
        }
    }

    /**
     * Formulaire création
     * // Affichage du formulaire de création d'une nouvelle aide
     */
    public function create()
    {
        return view('aides.create');
    }

    /**
     * Enregistrer nouvelle aide
     * // Validation et enregistrement d'une nouvelle aide avec gestion de photo
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'titre'             => 'required|string|max:255',
                'type_aide'         => 'required|in:entree_scolaire,hajj,naissance,mariage,deces,panier_ramadan,estivage,pret,autre',
                'modes'             => 'required|array|min:1',
                'modes.*'           => 'in:annonce,directe',
                'autre_description' => 'nullable|string',
                'description'       => 'nullable|string',
                'montant_fixe'      => 'required|numeric|min:0',
                'mode_paiement'     => 'nullable|in:especes,cheque',
                'statut'            => 'required|in:ouvert,ferme',
                'date_limite'       => 'nullable|date',
                'max_beneficiaires' => 'nullable|integer|min:1',
                'photo'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $modesStr = implode(',', $request->modes);
            $photoName = null;

            // // Traitement de la photo si présente
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $photoName = time() . '_aide.' . $file->getClientOriginalExtension();
                $file->move(public_path('photos/aides'), $photoName);
            }

            $aide = Aide::create([
                'titre'             => $request->titre,
                'type'              => $request->type_aide,
                'autre_description' => $request->autre_description,
                'description'       => $request->description,
                'photo'             => $photoName,
                'montant_fixe'      => $request->montant_fixe,
                'nb_cheques'        => 1,
                'mode'              => $request->modes[0],
                'modes'             => $modesStr,
                'statut'            => $request->statut,
                'date_limite'       => $request->date_limite,
                'max_beneficiaires' => $request->max_beneficiaires,
                'created_by'        => Auth::guard('adherent')->id(),
            ]);

            return redirect()->route('aides.show', $aide)->with('success', 'Aide créée avec succès!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la création : ' . $e->getMessage());
        }
    }

    /**
     * Afficher détails aide
     * // Affichage des détails d'une aide et de ses bénéficiaires
     */
    public function show(Aide $aide)
    {
        try {
            $aide->load('beneficiaires.adherent', 'createur');
            $adherents = Adherent::where('statut', 'actif')->orderBy('nom')->get();
            $dejaBeneficiaire = $aide->beneficiaires->pluck('adherent_id')->toArray();
            return view('aides.show', compact('aide', 'adherents', 'dejaBeneficiaire'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des détails.');
        }
    }

    /**
     * Formulaire édition
     * // Affichage du formulaire de modification d'une aide
     */
    public function edit(Aide $aide)
    {
        return view('aides.edit', compact('aide'));
    }

    /**
     * Mettre à jour aide
     * // Mise à jour des informations d'une aide
     */
    public function update(Request $request, Aide $aide)
    {
        try {
            $request->validate([
                'titre'        => 'required|string|max:255',
                'montant_fixe' => 'required|numeric|min:0',
                'statut'       => 'required|in:ouvert,ferme',
                'photo'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $data = $request->only([
                'titre', 'description', 'autre_description',
                'montant_fixe', 'statut', 'date_limite', 'max_beneficiaires'
            ]);

            if ($request->hasFile('photo')) {
                if ($aide->photo && file_exists(public_path('photos/aides/' . $aide->photo))) {
                    unlink(public_path('photos/aides/' . $aide->photo));
                }
                $file = $request->file('photo');
                $photoName = time() . '_aide.' . $file->getClientOriginalExtension();
                $file->move(public_path('photos/aides'), $photoName);
                $data['photo'] = $photoName;
            }

            $aide->update($data);

            return redirect()->route('aides.show', $aide)->with('success', 'Aide modifiée!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * Supprimer aide
     * // Suppression définitive d'une aide et de son fichier image
     */
    public function destroy(Aide $aide)
    {
        try {
            if ($aide->photo && file_exists(public_path('photos/aides/' . $aide->photo))) {
                unlink(public_path('photos/aides/' . $aide->photo));
            }
            $aide->delete();
            return redirect()->route('aides.index')->with('success', 'Aide supprimée.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * Ajouter bénéficiaire
     * // Attribution manuelle d'une aide à un adhérent
     */
    public function ajouterBeneficiaire(Request $request, Aide $aide)
    {
        try {
            $request->validate([
                'adherent_id'     => 'required|exists:adherents,id',
                'montant_accorde' => 'required|numeric|min:0',
                'nb_cheques'      => 'nullable|integer|min:1',
                'note'            => 'nullable|string',
            ]);

            $existe = AideBeneficiaire::where('aide_id', $aide->id)
                ->where('adherent_id', $request->adherent_id)
                ->exists();

            if ($existe) {
                return back()->with('error', 'Cet adhérent bénéficie déjà de cette aide!');
            }

            AideBeneficiaire::create([
                'aide_id'          => $aide->id,
                'adherent_id'      => $request->adherent_id,
                'montant_accorde'  => $request->montant_accorde,
                'nb_cheques'       => $request->nb_cheques ?? 1,
                'mode_paiement'    => $request->mode_paiement ?? 'especes',
                'numero_cheque'    => $request->numero_cheque,
                'statut'           => 'approuve',
                'note'             => $request->note,
                'date_traitement'  => now(),
            ]);

            return back()->with('success', 'Bénéficiaire ajouté!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'ajout du bénéficiaire.');
        }
    }

    /**
     * Demander aide
     * // Soumission d'une demande d'aide par un adhérent
     */
    public function demanderAide(Request $request, Aide $aide)
    {
        try {
            $adherentId = Auth::guard('adherent')->id();

            if ($aide->statut !== 'ouvert') {
                return back()->with('error', 'Cette aide est fermée.');
            }

            $modes = explode(',', $aide->modes ?? $aide->mode);
            if (!in_array('annonce', $modes)) {
                return back()->with('error', 'Cette aide n\'est pas ouverte aux demandes.');
            }

            $existe = AideBeneficiaire::where('aide_id', $aide->id)
                ->where('adherent_id', $adherentId)->exists();

            if ($existe) {
                return back()->with('error', 'Vous avez déjà demandé cette aide!');
            }

            AideBeneficiaire::create([
                'aide_id'         => $aide->id,
                'adherent_id'     => $adherentId,
                'montant_accorde' => $aide->montant_fixe,
                'nb_cheques'      => $aide->nb_cheques,
                'statut'          => 'en_attente',
            ]);

            return back()->with('success', 'Demande envoyée avec succès!');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la soumission de la demande.');
        }
    }

    /**
     * Approuver demande
     * // Approbation d'une demande d'aide en attente
     */
    public function approuver(Request $request, AideBeneficiaire $beneficiaire)
    {
        try {
            $montant = $request->montant_accorde ?? $beneficiaire->montant_accorde;
            $aide = $beneficiaire->aide;

            $beneficiaire->update([
                'statut'          => 'approuve',
                'montant_accorde' => $montant,
                'nb_cheques'      => $request->nb_cheques ?? $beneficiaire->nb_cheques,
                'note'            => $request->note,
                'date_traitement' => now(),
                'choix_fait'      => $aide->type !== 'estivage',
            ]);

            return back()->with('success', 'Demande approuvée!');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'approbation.');
        }
    }

    /**
     * Refuser demande
     * // Refus d'une demande d'aide
     */
    public function refuser(Request $request, AideBeneficiaire $beneficiaire)
    {
        try {
            $beneficiaire->update([
                'statut'          => 'refuse',
                'note'            => $request->note,
                'date_traitement' => now(),
            ]);

            return back()->with('success', 'Demande refusée.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du refus.');
        }
    }

    /**
     * Mes aides
     * // Affichage de l'historique des aides de l'utilisateur connecté
     */
    public function mesAides()
    {
        try {
            $adherentId = Auth::guard('adherent')->id();
            $mesAides = AideBeneficiaire::where('adherent_id', $adherentId)
                ->with('aide')
                ->latest()
                ->paginate(10);

            $aidesDisponibles = Aide::where('statut', 'ouvert')
                ->whereDoesntHave('beneficiaires', function ($q) use ($adherentId) {
                    $q->where('adherent_id', $adherentId);
                })->get()->filter(function ($aide) {
                    $modes = explode(',', $aide->modes ?? $aide->mode);
                    return in_array('annonce', $modes);
                });

            $villesEstivage = \App\Models\Parametre::getJson('villes_estivage', []);
            $moisEstivage = \App\Models\Parametre::getJson('mois_estivage', []);

            return view('aides.mes_aides', compact('mesAides', 'aidesDisponibles', 'villesEstivage', 'moisEstivage'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement de vos aides.');
        }
    }

    /**
     * Choix estivage
     * // Sélection du type d'estivage pour les aides concernées
     */
    public function fairChoixEstivage(Request $request, AideBeneficiaire $beneficiaire)
    {
        try {
            $rules = [
                'estivage_type' => 'required|in:cheque,appartement',
            ];

            if ($request->estivage_type === 'appartement') {
                $rules['estivage_ville'] = 'required|string';
                $rules['estivage_mois']  = 'required|string';
            }

            $request->validate($rules);

            $montant = $beneficiaire->montant_accorde;

            if ($request->estivage_type === 'appartement' && $request->estivage_ville) {
                $villes = \App\Models\Parametre::getJson('villes_estivage', []);
                foreach ($villes as $ville) {
                    if ($ville['nom'] === $request->estivage_ville) {
                        $montant = $ville['montant'];
                        break;
                    }
                }
            }

            $beneficiaire->update([
                'estivage_type'   => $request->estivage_type,
                'estivage_ville'  => $request->estivage_ville,
                'estivage_mois'   => $request->estivage_mois,
                'montant_accorde' => $montant,
                'choix_fait'      => true,
            ]);

            return back()->with('success', 'Choix estivage enregistré!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement du choix.');
        }
    }

    /**
     * Fermer aide
     * // Clôture d'une aide ouverte
     */
    public function fermer(Aide $aide)
    {
        try {
            $aide->update(['statut' => 'ferme']);
            return back()->with('success', 'Aide fermée avec succès.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la clôture.');
        }
    }

    /**
     * API methods
     * // Méthodes API pour les aides
     */
    public function indexApi()
    {
        try {
            $aides = Aide::get(['id', 'titre', 'montant_fixe', 'type']);
            return response()->json([
                'success' => true,
                'data' => $aides
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des aides.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function adherentAidesApi($adherentId)
    {
        try {
            $aides = Aide::where('statut', 'ouvert')->get(['id', 'titre', 'montant_fixe', 'type']);
            return response()->json([
                'success' => true,
                'data' => $aides
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des aides de l\'adhérent.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function montantAideApi($type)
    {
        try {
            $montants = [
                'entree_scolaire' => \App\Models\Parametre::get('montant_entree_scolaire', 1500),
                'hajj'            => \App\Models\Parametre::get('montant_hajj_1', 10000),
                'naissance'       => \App\Models\Parametre::get('montant_naissance', 1000),
                'mariage'         => \App\Models\Parametre::get('montant_mariage', 3000),
                'deces'           => \App\Models\Parametre::get('montant_deces', 2000),
                'panier_ramadan'  => \App\Models\Parametre::get('montant_panier_ramadan', 500),
                'pret'            => \App\Models\Parametre::get('montant_pret_max', 50000),
                'estivage'        => \App\Models\Parametre::get('montant_estivage', 5000),
            ];
            return response()->json([
                'success' => true,
                'data' => ['montant' => $montants[$type] ?? 0]
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du montant.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
