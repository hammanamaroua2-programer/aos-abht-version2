<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\CommissionMembre;
use App\Models\CommissionAnnonce;
use App\Models\CommissionReunion;
use App\Models\CommissionVote;
use App\Models\CommissionVoteReponse;
use App\Models\Adherent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class CommissionController extends Controller
{
    /**
     * Liste toutes les commissions
     * // Récupération et affichage de la liste des commissions avec pagination
     */
    public function index()
    {
        try {
            $user = Auth::guard('adherent')->user();

            if ($user->isAdmin()) {
                $commissions = Commission::with('president', 'membres')->latest()->paginate(10);
            } else {
                // // Le membre voit ses commissions ainsi que les commissions publiques actives
                $commissions = Commission::with('president', 'membres')
                    ->where('statut', 'active')
                    ->latest()
                    ->paginate(10);
            }

            return view('commissions.index', compact('commissions'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des commissions.');
        }
    }

    /**
     * Créer commission (Admin)
     * // Affichage du formulaire de création de commission pour l'administrateur
     */
    public function create()
    {
        try {
            $adherents = Adherent::where('statut', 'actif')->orderBy('nom')->get();
            return view('commissions.create', compact('adherents'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du formulaire.');
        }
    }

    /**
     * Enregistrer commission
     * // Validation des données et création de la commission avec ses membres initiaux
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom'          => 'required|string|max:255',
                'type'         => 'required',
                'autre_type'   => 'nullable|string',
                'description'  => 'nullable|string',
                'president_id' => 'required|exists:adherents,id',
                'statut'       => 'required|in:active,inactive',
                'membres'      => 'nullable|array',
            ]);

            $commission = Commission::create([
                'nom'          => $request->nom,
                'type'         => $request->type,
                'autre_type'   => $request->autre_type,
                'description'  => $request->description,
                'president_id' => $request->president_id,
                'statut'       => $request->statut,
            ]);

            // // Ajout automatique du président comme membre de la commission
            CommissionMembre::create([
                'commission_id' => $commission->id,
                'adherent_id'   => $request->president_id,
                'role'          => 'president',
                'statut'        => 'accepte',
            ]);

            // // Ajout des membres sélectionnés lors de la création
            if ($request->membres) {
                foreach ($request->membres as $membreId) {
                    if ($membreId != $request->president_id) {
                        CommissionMembre::create([
                            'commission_id' => $commission->id,
                            'adherent_id'   => $membreId,
                            'role'          => 'membre',
                            'statut'        => 'accepte',
                        ]);
                    }
                }
            }

            return redirect()->route('commissions.show', $commission)->with('success', 'Commission créée avec succès !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * Voir une commission
     * // Affichage détaillé d'une commission avec ses annonces, réunions et votes
     */
    public function show(Commission $commission)
    {
        try {
            $commission->load(['president', 'membres.adherent', 'annonces.auteur', 'reunions', 'votes.reponses']);
            $user = Auth::guard('adherent')->user();
            $isMembre = $commission->isMembre($user->id);
            $isPresident = $commission->isPresident($user->id);
            $adherents = Adherent::where('statut', 'actif')->orderBy('nom')->get();
            $dejaMembre = $commission->membres->pluck('adherent_id')->toArray();

            return view('commissions.show', compact('commission', 'isMembre', 'isPresident', 'adherents', 'dejaMembre'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement de la commission.');
        }
    }

    /**
     * Formulaire modification
     * // Modification des informations d'une commission existante
     */
    public function edit(Commission $commission)
    {
        try {
            $adherents = Adherent::where('statut', 'actif')->orderBy('nom')->get();
            return view('commissions.edit', compact('commission', 'adherents'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du formulaire.');
        }
    }

    /**
     * Mettre à jour commission
     * // Mise à jour des données de la commission
     */
    public function update(Request $request, Commission $commission)
    {
        try {
            $request->validate([
                'nom'         => 'required|string|max:255',
                'description' => 'nullable|string',
                'statut'      => 'required|in:active,inactive',
            ]);

            $commission->update($request->only(['nom', 'description', 'statut', 'autre_type']));

            return redirect()->route('commissions.show', $commission)->with('success', 'Commission modifiée!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * Supprimer commission
     * // Suppression définitive d'une commission
     */
    public function destroy(Commission $commission)
    {
        try {
            $commission->delete();
            return redirect()->route('commissions.index')->with('success', 'Commission supprimée.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * Demander à rejoindre une commission
     * // Soumission d'une demande d'adhésion par un membre
     */
    public function rejoindre(Commission $commission)
    {
        try {
            $adherentId = Auth::guard('adherent')->id();

            $existe = CommissionMembre::where('commission_id', $commission->id)
                ->where('adherent_id', $adherentId)->exists();

            if ($existe) {
                return back()->with('error', 'Demande déjà envoyée ou vous êtes déjà membre !');
            }

            CommissionMembre::create([
                'commission_id' => $commission->id,
                'adherent_id'   => $adherentId,
                'role'          => 'membre',
                'statut'        => 'en_attente',
            ]);

            return back()->with('success', 'Demande envoyée !');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'envoi de la demande.');
        }
    }

    /**
     * Accepter un nouveau membre
     * // Approbation d'une demande d'adhésion
     */
    public function accepterMembre(CommissionMembre $membre)
    {
        try {
            $membre->update(['statut' => 'accepte']);
            return back()->with('success', 'Membre accepté!');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'acceptation.');
        }
    }

    /**
     * Refuser un nouveau membre
     * // Refus d'une demande d'adhésion
     */
    public function refuserMembre(CommissionMembre $membre)
    {
        try {
            $membre->update(['statut' => 'refuse']);
            return back()->with('success', 'Membre refusé.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du refus.');
        }
    }

    /**
     * Retirer un membre
     * // Suppression d'un membre de la commission
     */
    public function retirerMembre(CommissionMembre $membre)
    {
        try {
            $membre->delete();
            return back()->with('success', 'Membre retiré.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du retrait du membre.');
        }
    }

    /**
     * Ajouter un membre directement
     * // Ajout manuel d'un membre par un président ou administrateur
     */
    public function ajouterMembre(Request $request, Commission $commission)
    {
        try {
            $request->validate(['adherent_id' => 'required|exists:adherents,id']);

            $existe = CommissionMembre::where('commission_id', $commission->id)
                ->where('adherent_id', $request->adherent_id)->exists();

            if ($existe) {
                return back()->with('error', 'Cet adhérent est déjà membre !');
            }

            CommissionMembre::create([
                'commission_id' => $commission->id,
                'adherent_id'   => $request->adherent_id,
                'role'          => 'membre',
                'statut'        => 'accepte',
            ]);

            return back()->with('success', 'Membre ajouté !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'ajout.');
        }
    }

    /**
     * Publier une annonce
     * // Publication d'une information ou d'une demande d'inscription
     */
    public function publierAnnonce(Request $request, Commission $commission)
    {
        try {
            $request->validate([
                'titre'               => 'required|string|max:255',
                'contenu'             => 'required|string',
                'type'                => 'required|in:annonce,inscription_ouverte',
                'inscription_ouverte' => 'nullable|boolean',
                'max_inscrits'        => 'nullable|integer|min:1',
                'date_limite'         => 'nullable|date',
            ]);

            CommissionAnnonce::create([
                'commission_id'       => $commission->id,
                'titre'               => $request->titre,
                'contenu'             => $request->contenu,
                'type'                => $request->type,
                'inscription_ouverte' => $request->type === 'inscription_ouverte',
                'max_inscrits'        => $request->max_inscrits,
                'date_limite'         => $request->date_limite,
                'created_by'          => Auth::guard('adherent')->id(),
            ]);

            return back()->with('success', 'Annonce publiée !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la publication.');
        }
    }

    /**
     * Planifier une réunion
     * // Création d'une nouvelle réunion pour la commission
     */
    public function creerReunion(Request $request, Commission $commission)
    {
        try {
            $request->validate([
                'titre'        => 'required|string|max:255',
                'date_reunion' => 'required|date',
                'heure'        => 'nullable',
                'lieu'         => 'nullable|string',
                'ordre_du_jour'=> 'nullable|string',
            ]);

            CommissionReunion::create([
                'commission_id'  => $commission->id,
                'titre'          => $request->titre,
                'date_reunion'   => $request->date_reunion,
                'heure'          => $request->heure,
                'lieu'           => $request->lieu,
                'ordre_du_jour'  => $request->ordre_du_jour,
                'statut'         => 'planifiee',
                'created_by'     => Auth::guard('adherent')->id(),
            ]);

            return back()->with('success', 'Réunion planifiée !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la planification.');
        }
    }

    /**
     * Enregistrer le compte-rendu
     * // Ajout du compte-rendu d'une réunion terminée
     */
    public function compteRendu(Request $request, CommissionReunion $reunion)
    {
        try {
            $request->validate(['compte_rendu' => 'required|string']);
            $reunion->update([
                'compte_rendu' => $request->compte_rendu,
                'statut'       => 'terminee',
            ]);
            return back()->with('success', 'Compte-rendu ajouté !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement.');
        }
    }

    /**
     * Créer un vote
     * // Lancement d'une consultation ou d'un vote au sein de la commission
     */
    public function creerVote(Request $request, Commission $commission)
    {
        try {
            $request->validate([
                'question' => 'required|string|max:255',
                'options'  => 'required|array|min:2',
                'date_fin' => 'nullable|date',
            ]);

            CommissionVote::create([
                'commission_id' => $commission->id,
                'question'      => $request->question,
                'options'       => $request->options,
                'date_fin'      => $request->date_fin,
                'statut'        => 'ouvert',
                'created_by'    => Auth::guard('adherent')->id(),
            ]);

            return back()->with('success', 'Vote créé !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la création du vote.');
        }
    }

    /**
     * Enregistrer un vote
     * // Enregistrement du choix d'un membre pour un vote en cours
     */
    public function voter(Request $request, CommissionVote $vote)
    {
        try {
            $request->validate(['choix' => 'required|string']);
            $adherentId = Auth::guard('adherent')->id();

            if ($vote->aVote($adherentId)) {
                return back()->with('error', 'Vous avez déjà voté !');
            }

            CommissionVoteReponse::create([
                'vote_id'     => $vote->id,
                'adherent_id' => $adherentId,
                'choix'       => $request->choix,
            ]);

            return back()->with('success', 'Vote enregistré !');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'enregistrement du vote.');
        }
    }
}
