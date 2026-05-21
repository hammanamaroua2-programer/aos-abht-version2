<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Exception;

class AuthController extends Controller
{
    /**
     * Afficher page login
     * // Affichage du formulaire de connexion
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Traiter login
     * // Authentification de l'adhérent et redirection selon le rôle
     */
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email'    => 'required|email',
                'password' => 'required',
            ]);

            $adherent = Adherent::where('email', $request->email)->first();

            // // Vérification des identifiants
            if (!$adherent || !Hash::check($request->password, $adherent->password)) {
                return back()->withErrors([
                    'email' => 'Email ou mot de passe incorrect.',
                ]);
            }

            // // Vérification de la confirmation du paiement
            if (!$adherent->paiement_confirme) {
                return back()->withErrors([
                    'email' => 'Votre compte est en attente de confirmation par l\'admin.',
                ]);
            }

            // // Vérification du statut du compte
            if ($adherent->statut !== 'actif') {
                return back()->withErrors([
                    'email' => 'Votre compte est inactif. Contactez l\'administration.',
                ]);
            }

            // // Connexion de l'adhérent
            Auth::guard('adherent')->login($adherent, $request->remember);
            session(['just_logged_in' => true]);

            // // Redirection vers le tableau de bord approprié
            return match ($adherent->role) {
                'admin'     => redirect()->route('admin.dashboard'),
                'comptable' => redirect()->route('comptable.dashboard'),
                default     => redirect()->route('membre.dashboard'),
            };
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la connexion.');
        }
    }

    /**
     * Déconnexion
     * // Fermeture de la session utilisateur
     */
    public function logout(Request $request)
    {
        try {
            Auth::guard('adherent')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login');
        } catch (Exception $e) {
            return redirect()->route('login');
        }
    }
}
