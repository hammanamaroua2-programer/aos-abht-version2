<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Exception;

class AdherentController extends Controller
{
    /**
     * Liste des adhérents
     * // Affichage de la liste des adhérents paginée
     */
    public function index()
    {
        try {
            $adherents = Adherent::latest()->paginate(10);
            return view('adherents.index', compact('adherents'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des adhérents.');
        }
    }

    /**
     * Formulaire création
     * // Affichage du formulaire de création d'adhérent
     */
    public function create()
    {
        return view('adherents.create');
    }

    /**
     * Enregistrer nouvel adhérent
     * // Enregistrement d'un nouvel adhérent avec validation des données
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom'               => 'required|string|max:255',
                'prenom'            => 'required|string|max:255',
                'cin'               => 'required|string|unique:adherents',
                'email'             => 'required|email|unique:adherents',
                'password'          => 'required|min:8',
                'matricule'         => 'required|string|unique:adherents',
                'grade'             => 'required|string',
                'echelle'           => 'required|integer|min:1',
                'type'              => 'required|in:statutaire,detache,retraite',
                'role'              => 'nullable|in:admin,comptable,membre',
                'statut'            => 'nullable|in:actif,inactif,en_attente',
                'telephone'         => 'nullable|digits:10',
                'adresse'           => 'nullable|string',
                'email_personnelle' => 'nullable|email',
            ]);

            // // Vérification des droits d'administration pour l'activation immédiate
            $isAdmin = Auth::guard('adherent')->check() && Auth::guard('adherent')->user()->isAdmin();

            Adherent::create([
                'nom'               => $request->nom,
                'prenom'            => $request->prenom,
                'cin'               => $request->cin,
                'email'             => $request->email,
                'email_personnelle' => $request->email_personnelle,
                'password'          => Hash::make($request->password),
                'matricule'         => $request->matricule,
                'grade'             => $request->grade,
                'echelle'           => $request->echelle,
                'type'              => $request->type,
                'telephone'         => $request->telephone,
                'adresse'           => $request->adresse,
                'role'              => $request->role ?? 'membre',
                'statut'            => $isAdmin ? ($request->statut ?? 'actif') : 'en_attente',
                'paiement_confirme' => $isAdmin ? true : false,
                'date_adhesion'     => now(),
            ]);

            if ($isAdmin) {
                return redirect()->route('adherents.index')->with('success', 'Adhérent créé avec succès!');
            }

            return redirect()->route('login')->with('success', 'Inscription envoyée! Attendez la confirmation.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * Afficher un adhérent
     * // Consultation des détails d'un adhérent
     */
    public function show(Adherent $adherent)
    {
        try {
            return view('adherents.show', compact('adherent'));
        } catch (Exception $e) {
            return back()->with('error', 'Adhérent introuvable.');
        }
    }

    /**
     * Formulaire modification
     * // Modification des informations d'un adhérent
     */
    public function edit(Adherent $adherent)
    {
        return view('adherents.edit', compact('adherent'));
    }

    /**
     * Mettre à jour
     * // Mise à jour des données d'un adhérent existant
     */
    public function update(Request $request, Adherent $adherent)
    {
        try {
            $request->validate([
                'nom'               => 'required|string|max:255',
                'prenom'            => 'required|string|max:255',
                'grade'             => 'required|string',
                'echelle'           => 'required|integer|min:1',
                'type'              => 'required|in:statutaire,detache,retraite',
                'telephone'         => 'nullable|digits:10',
                'adresse'           => 'nullable|string',
                'email_personnelle' => 'nullable|email',
            ]);

            $adherent->update($request->only([
                'nom', 'prenom', 'grade', 'echelle',
                'type', 'telephone', 'adresse',
                'role', 'statut', 'paiement_confirme',
                'email_personnelle',
            ]));

            return redirect()->route('adherents.index')->with('success', 'Adhérent mis à jour avec succès!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    /**
     * Supprimer
     * // Suppression définitive d'un adhérent
     */
    public function destroy(Adherent $adherent)
    {
        try {
            $adherent->delete();
            return redirect()->route('adherents.index')->with('success', 'Adhérent supprimé avec succès!');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }

    /**
     * Confirmer paiement (Admin)
     * // Confirmation du paiement et activation du compte adhérent
     */
    public function confirmerPaiement(Adherent $adherent)
    {
        try {
            $adherent->update([
                'paiement_confirme' => true,
                'statut' => 'actif',
            ]);

            return redirect()->back()->with('success', 'Paiement confirmé — Adhérent activé!');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la confirmation du paiement.');
        }
    }

    /**
     * Mise à jour du profil utilisateur
     * // Permet à l'adhérent de mettre à jour ses propres informations
     */
    public function updateProfil(Request $request)
    {
        try {
            $adherent = Auth::guard('adherent')->user();

            $request->validate([
                'nom'               => 'required|string|max:255',
                'prenom'            => 'required|string|max:255',
                'telephone'         => 'nullable|digits:10',
                'adresse'           => 'nullable|string',
                'password'          => 'nullable|min:8|confirmed',
                'photo'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'email_personnelle' => 'nullable|email',
            ]);

            $data = [
                'nom'               => $request->nom,
                'prenom'            => $request->prenom,
                'telephone'         => $request->telephone,
                'adresse'           => $request->adresse,
                'email_personnelle' => $request->email_personnelle,
            ];

            // // Traitement du téléchargement de la photo de profil
            if ($request->hasFile('photo')) {
                if ($adherent->photo && file_exists(public_path('photos/' . $adherent->photo))) {
                    unlink(public_path('photos/' . $adherent->photo));
                }
                $file = $request->file('photo');
                $filename = time() . '_' . $adherent->id . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('photos'), $filename);
                $data['photo'] = $filename;
            }

            if ($request->password) {
                $data['password'] = Hash::make($request->password);
            }

            $adherent->update($data);

            return back()->with('success', 'Profil mis à jour!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour du profil : ' . $e->getMessage());
        }
    }
}
