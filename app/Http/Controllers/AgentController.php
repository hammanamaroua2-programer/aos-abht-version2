<?php

namespace App\Http\Controllers;

use App\Models\AgentTracabilite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class AgentController extends Controller
{
    /**
     * Liste des agents
     * // Affichage de la liste des agents avec pagination
     */
    public function index()
    {
        try {
            $agents = AgentTracabilite::latest()->paginate(10);
            return view('agents.index', compact('agents'));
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
        return view('agents.create');
    }

    /**
     * Enregistrer nouvel agent
     * // Validation et enregistrement d'un nouvel agent dans la base de données
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nom'            => 'required|string|max:255',
                'prenom'         => 'nullable|string|max:255',
                'matricule'      => 'required|string|max:100',
                'email'          => 'nullable|email',
                'telephone'      => 'nullable|string',
                'adresse'        => 'nullable|string',
                'type_operation' => 'nullable|string|max:255',
                'note'           => 'nullable|string',
                'date_operation' => 'required|date',
            ]);

            AgentTracabilite::create([
                'nom'            => $request->nom,
                'prenom'         => $request->prenom,
                'matricule'      => $request->matricule,
                'email'          => $request->email,
                'telephone'         => $request->telephone,
                'adresse'           => $request->adresse,
                'montant'           => 0,
                'type_operation'    => $request->type_operation,
                'note'              => $request->note,
                'date_operation'    => $request->date_operation,
                'created_by'        => Auth::guard('adherent')->id(),
            ]);

            return redirect()->route('agents.index')->with('success', 'Agent ajouté avec succès!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement : ' . $e->getMessage());
        }
    }

    /**
     * Afficher un agent
     * // Consultation des détails d'un agent
     */
    public function show(AgentTracabilite $agent)
    {
        try {
            return view('agents.show', compact('agent'));
        } catch (Exception $e) {
            return back()->with('error', 'Agent introuvable.');
        }
    }

    /**
     * Formulaire modification
     * // Modification des informations d'un agent
     */
    public function edit(AgentTracabilite $agent)
    {
        return view('agents.edit', compact('agent'));
    }

    /**
     * Mettre à jour
     * // Mise à jour des données d'un agent
     */
    public function update(Request $request, AgentTracabilite $agent)
    {
        try {
            $request->validate([
                'nom'            => 'required|string|max:255',
                'matricule'      => 'required|string|max:100',
                'date_operation' => 'required|date',
            ]);

            $agent->update($request->except(['_token', '_method']));

            return redirect()->route('agents.index')->with('success', 'Agent modifié!');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    /**
     * Supprimer
     * // Suppression d'un agent
     */
    public function destroy(AgentTracabilite $agent)
    {
        try {
            $agent->delete();
            return back()->with('success', 'Agent supprimé!');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}
