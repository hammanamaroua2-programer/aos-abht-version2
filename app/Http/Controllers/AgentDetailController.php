<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;
use Exception;

class AgentDetailController extends Controller
{
    /**
     * Liste des agents
     * // Affichage de la liste des agents avec pagination
     */
    public function index()
    {
        try {
            $agents = Agent::latest()->paginate(10);
            return view('agents_details.index', compact('agents'));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement des agents.');
        }
    }

    /**
     * Formulaire création
     * // Affichage du formulaire de création d'un agent
     */
    public function create()
    {
        return view('agents_details.create');
    }

    /**
     * Enregistrer nouvel agent
     * // Validation et enregistrement d'un nouvel agent
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom'               => 'required|string|max:255',
                'prenom'            => 'required|string|max:255',
                'cin'               => 'required|string|unique:agents,cin',
                'telephone'         => 'nullable|string|max:15',
                'email_personnelle' => 'nullable|email|max:255',
                'adresse'           => 'nullable|string|max:255',
            ]);

            Agent::create([
                'nom'               => $request->nom,
                'prenom'            => $request->prenom,
                'cin'               => $request->cin,
                'telephone'         => $request->telephone,
                'email_personnelle' => $request->email_personnelle,
                'adresse'           => $request->adresse,
            ]);

            return redirect()->route('agents_details.index')->with('success', 'Agent créé avec succès !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * Afficher un agent
     * // Consultation des détails d'un agent
     */
    public function show(Agent $agent)
    {
        try {
            return view('agents_details.show', compact('agent'));
        } catch (Exception $e) {
            return back()->with('error', 'Agent introuvable.');
        }
    }

    /**
     * Formulaire modification
     * // Modification des informations d'un agent
     */
    public function edit(Agent $agent)
    {
        return view('agents_details.edit', compact('agent'));
    }

    /**
     * Mettre à jour
     * // Mise à jour des données d'un agent
     */
    public function update(Request $request, Agent $agents_detail)
    {
        try {
            $request->validate([
                'nom'               => 'required|string|max:255',
                'prenom'            => 'required|string|max:255',
                'cin'               => 'required|string|unique:agents,cin,' . $agents_detail->id,
                'telephone'         => 'nullable|string|max:15',
                'email_personnelle' => 'nullable|email|max:255',
                'adresse'           => 'nullable|string|max:255',
            ]);

            $agents_detail->update([
                'nom'               => $request->nom,
                'prenom'            => $request->prenom,
                'cin'               => $request->cin,
                'telephone'         => $request->telephone,
                'email_personnelle' => $request->email_personnelle,
                'adresse'           => $request->adresse,
            ]);

            return redirect()->route('agents_details.index')->with('success', 'Agent modifié avec succès !');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    /**
     * Supprimer
     * // Suppression d'un agent
     */
    public function destroy(Agent $agent)
    {
        try {
            $agent->delete();
            return redirect()->route('agents_details.index')->with('success', 'Agent supprimé');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}
