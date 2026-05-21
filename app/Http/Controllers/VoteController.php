<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\VoteReponse;
use App\Models\VoteCommentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class VoteController extends Controller
{
    /**
     * Enregistrer un nouveau vote (Admin uniquement)
     * // Création d'une nouvelle consultation avec options et visibilité restreinte
     */
    public function store(Request $request)
    {
        try {
            $user = Auth::guard('adherent')->user();
            if ($user->role !== 'admin') {
                return back()->with('error', 'Accès refusé.');
            }

            $request->validate([
                'question'     => 'required|string|max:500',
                'options'      => 'required|array|min:2',
                'options.*'    => 'required|string|max:100',
                'visible_pour' => 'required|in:bureau,tous',
                'date_fin'     => 'nullable|date|after:today',
            ]);

            Vote::create([
                'question'     => $request->question,
                'options'      => array_values(array_filter($request->options)),
                'visible_pour' => $request->visible_pour,
                'date_fin'     => $request->date_fin,
                'statut'       => 'ouvert',
                'created_by'   => $user->id,
            ]);

            return back()->with('success', 'Vote créé avec succès !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la création du vote.');
        }
    }

    /**
     * Enregistrer une réponse au vote
     * // Enregistrement du choix d'un adhérent pour une consultation en cours
     */
    public function voter(Request $request, Vote $vote)
    {
        try {
            $user = Auth::guard('adherent')->user();

            if (!$vote->peutVoter($user)) {
                return back()->with('error', 'Vous ne pouvez pas voter.');
            }
            if ($vote->aVote($user->id)) {
                return back()->with('error', 'Vous avez déjà voté.');
            }
            if (!in_array($request->choix, $vote->options)) {
                return back()->with('error', 'Choix invalide.');
            }

            VoteReponse::create([
                'vote_id'     => $vote->id,
                'adherent_id' => $user->id,
                'choix'       => $request->choix,
            ]);

            return back()->with('success', 'Vote enregistré !');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'enregistrement du vote.');
        }
    }

    /**
     * Ajouter un commentaire à un vote
     * // Publication d'un commentaire lié à un vote spécifique
     */
    public function commenter(Request $request, Vote $vote)
    {
        try {
            $user = Auth::guard('adherent')->user();

            if (!$vote->peutVoir($user)) {
                return back()->with('error', 'Accès refusé.');
            }

            $request->validate([
                'contenu' => 'required|string|max:1000',
            ]);

            VoteCommentaire::create([
                'vote_id'     => $vote->id,
                'adherent_id' => $user->id,
                'contenu'     => $request->contenu,
            ]);

            return back()->with('success', 'Commentaire ajouté !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'ajout du commentaire.');
        }
    }

    /**
     * Supprimer un commentaire
     * // Suppression d'un commentaire par son auteur ou un administrateur
     */
    public function supprimerCommentaire(VoteCommentaire $commentaire)
    {
        try {
            $user = Auth::guard('adherent')->user();

            if ($user->role !== 'admin' && $commentaire->adherent_id !== $user->id) {
                return back()->with('error', 'Accès refusé.');
            }

            $commentaire->delete();
            return back()->with('success', 'Commentaire supprimé.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * Fermer le vote
     * // Clôture d'une consultation par l'administrateur
     */
    public function fermer(Vote $vote)
    {
        try {
            $user = Auth::guard('adherent')->user();
            if ($user->role !== 'admin') {
                return back()->with('error', 'Accès refusé.');
            }
            $vote->update(['statut' => 'ferme']);
            return back()->with('success', 'Vote fermé.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la clôture.');
        }
    }

    /**
     * Supprimer le vote
     * // Suppression définitive d'un vote et de ses données associées
     */
    public function destroy(Vote $vote)
    {
        try {
            $user = Auth::guard('adherent')->user();
            if ($user->role !== 'admin') {
                return back()->with('error', 'Accès refusé.');
            }
            $vote->delete();
            return back()->with('success', 'Vote supprimé.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}
