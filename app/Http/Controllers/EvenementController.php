<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\EvenementInscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class EvenementController extends Controller
{
    /**
     * Liste des événements
     * // Affichage de la liste des événements avec pagination et informations sur le créateur
     */
    public function index()
    {
        try {
            $evenements = Evenement::with('createur')->latest()->paginate(10);
            return view('evenements.index', compact('evenements'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des événements.');
        }
    }

    /**
     * Formulaire création
     * // Affichage du formulaire de création d'un nouvel événement
     */
    public function create()
    {
        return view('evenements.create');
    }

    /**
     * Enregistrer nouvel événement
     * // Validation et enregistrement d'un nouvel événement dans la base de données
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'titre'          => 'required|string|max:255',
                'description'    => 'nullable|string',
                'date_evenement' => 'required|date|after:today',
                'heure_debut'    => 'nullable',
                'heure_fin'      => 'nullable',
                'lieu'           => 'nullable|string',
                'places_total'   => 'required|integer|min:1',
            ]);

            $evenement = Evenement::create([
                'titre'            => $request->titre,
                'description'      => $request->description,
                'date_evenement'   => $request->date_evenement,
                'heure_debut'      => $request->heure_debut,
                'heure_fin'        => $request->heure_fin,
                'lieu'             => $request->lieu,
                'places_total'     => $request->places_total,
                'places_restantes' => $request->places_total,
                'statut'           => 'ouvert',
                'created_by'       => Auth::guard('adherent')->id(),
            ]);

            return redirect()->route('evenements.show', $evenement)->with('success', 'Événement créé avec succès !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * Afficher détails événement
     * // Consultation des détails d'un événement et vérification de l'inscription de l'utilisateur
     */
    public function show(Evenement $evenement)
    {
        try {
            $evenement->load('inscriptions.adherent');
            $isInscrit = false;
            if (Auth::guard('adherent')->check()) {
                $isInscrit = $evenement->isInscrit(Auth::guard('adherent')->id());
            }
            return view('evenements.show', compact('evenement', 'isInscrit'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des détails.');
        }
    }

    /**
     * Formulaire édition
     * // Modification des informations d'un événement existant
     */
    public function edit(Evenement $evenement)
    {
        return view('evenements.edit', compact('evenement'));
    }

    /**
     * Mettre à jour événement
     * // Mise à jour des données de l'événement
     */
    public function update(Request $request, Evenement $evenement)
    {
        try {
            $request->validate([
                'titre'          => 'required|string|max:255',
                'description'    => 'nullable|string',
                'date_evenement' => 'required|date',
                'heure_debut'    => 'nullable',
                'heure_fin'      => 'nullable',
                'lieu'           => 'nullable|string',
                'places_total'   => 'required|integer|min:1',
                'statut'         => 'required|in:ouvert,ferme,annule',
            ]);

            $evenement->update($request->only([
                'titre', 'description', 'date_evenement',
                'heure_debut', 'heure_fin', 'lieu',
                'places_total', 'statut'
            ]));

            return redirect()->route('evenements.index')->with('success', 'Événement modifié !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour.');
        }
    }

    /**
     * Supprimer événement
     * // Suppression définitive d'un événement
     */
    public function destroy(Evenement $evenement)
    {
        try {
            $evenement->delete();
            return redirect()->route('evenements.index')->with('success', 'Événement supprimé.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * Inscription d'un membre
     * // Gestion de l'inscription d'un adhérent à un événement
     */
    public function inscrire(Evenement $evenement)
    {
        try {
            $adherentId = Auth::guard('adherent')->id();

            if ($evenement->statut !== 'ouvert') {
                return back()->with('error', 'Cet événement est fermé.');
            }

            if ($evenement->places_restantes <= 0) {
                return back()->with('error', 'Plus de places disponibles !');
            }

            if ($evenement->isInscrit($adherentId)) {
                return back()->with('error', 'Vous êtes déjà inscrit !');
            }

            EvenementInscription::create([
                'evenement_id' => $evenement->id,
                'adherent_id'  => $adherentId,
                'statut'       => 'inscrit',
            ]);

            $newPlaces = $evenement->places_restantes - 1;

            // // Clôture automatique de l'événement si toutes les places sont réservées
            $evenement->update([
                'places_restantes' => $newPlaces,
                'statut' => $newPlaces <= 0 ? 'ferme' : 'ouvert',
            ]);

            return back()->with('success', 'Inscription réussie !');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'inscription.');
        }
    }

    /**
     * Annuler inscription
     * // Annulation de l'inscription d'un adhérent et libération d'une place
     */
    public function annulerInscription(Evenement $evenement)
    {
        try {
            $adherentId = Auth::guard('adherent')->id();

            $inscription = EvenementInscription::where('evenement_id', $evenement->id)
                ->where('adherent_id', $adherentId)
                ->first();

            if ($inscription) {
                $inscription->update(['statut' => 'annule']);
                $evenement->increment('places_restantes');
            }

            return back()->with('success', 'Inscription annulée.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'annulation.');
        }
    }
}
