<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Aide;
use App\Models\AideBeneficiaire;
use App\Models\Evenement;
use App\Models\EvenementInscription;
use App\Models\CommissionMembre;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class DashboardController extends Controller
{
    /**
     * Dashboard Administrateur
     * // Calcul des statistiques globales et récupération des données pour l'administrateur
     */
    public function admin()
    {
        try {
            session()->forget('just_logged_in');
            $user = Auth::guard('adherent')->user();

            $totalAdherents   = Adherent::count();
            $enAttente        = Adherent::where('statut', 'en_attente')->count();
            $statutaires      = Adherent::where('type', 'statutaire')->count();
            $detaches         = Adherent::where('type', 'detache')->count();
            $retraites        = Adherent::where('type', 'retraite')->count();
            
            $adhesionsParMois = Adherent::selectRaw('MONTH(created_at) as mois, count(*) as total')
                ->whereYear('created_at', date('Y'))
                ->groupBy('mois')
                ->pluck('total', 'mois');

            $demandes = AideBeneficiaire::where('statut', 'en_attente')->count();
            
            $demandesParType = Aide::withCount(['beneficiaires as en_attente_count' => function ($q) {
                $q->where('statut', 'en_attente');
            }])->get()->pluck('en_attente_count', 'type');

            $votes = Vote::with(['reponses.adherent', 'commentaires.adherent', 'createur'])
                ->latest()
                ->get();

            $membresBureau = Adherent::where('is_bureau', true)->get();

            return view('admin.dashboard', compact(
                'totalAdherents', 'enAttente', 'demandes',
                'statutaires', 'detaches', 'retraites',
                'demandesParType', 'adhesionsParMois',
                'votes', 'membresBureau'
            ));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du tableau de bord admin.');
        }
    }

    /**
     * Dashboard Comptable
     * // Accès simple au tableau de bord comptable
     */
    public function comptable()
    {
        try {
            session()->forget('just_logged_in');
            return view('comptable.dashboard');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du tableau de bord comptable.');
        }
    }

    /**
     * Dashboard Membre
     * // Récupération des informations personnelles, événements et aides pour l'adhérent
     */
    public function membre()
    {
        try {
            session()->forget('just_logged_in');
            $adherent = Auth::guard('adherent')->user();

            // Statistiques personnelles
            $nbMesAides    = AideBeneficiaire::where('adherent_id', $adherent->id)->count();
            $nbApprouvees  = AideBeneficiaire::where('adherent_id', $adherent->id)->where('statut', 'approuve')->count();
            $nbEvenements  = EvenementInscription::where('adherent_id', $adherent->id)->where('statut', 'inscrit')->count();
            $nbCommissions = CommissionMembre::where('adherent_id', $adherent->id)->where('statut', 'accepte')->count();

            // Aides disponibles (annoncées et non encore demandées)
            $aidesDisponibles = Aide::where('statut', 'ouvert')
                ->whereDoesntHave('beneficiaires', function ($q) use ($adherent) {
                    $q->where('adherent_id', $adherent->id);
                })
                ->get()
                ->filter(function ($a) {
                    return in_array('annonce', explode(',', $a->modes ?? $a->mode));
                })
                ->take(3);

            // Événements à venir (ouverts et non encore inscrits)
            $evenementsDisponibles = Evenement::where('statut', 'ouvert')
                ->where('date_evenement', '>=', now())
                ->whereDoesntHave('inscriptions', function ($q) use ($adherent) {
                    $q->where('adherent_id', $adherent->id)->where('statut', 'inscrit');
                })
                ->take(3)
                ->get();

            // Historique récent
            $mesDernieresAides = AideBeneficiaire::where('adherent_id', $adherent->id)
                ->with('aide')
                ->latest()
                ->take(5)
                ->get();

            $mesInscriptions = EvenementInscription::where('adherent_id', $adherent->id)
                ->where('statut', 'inscrit')
                ->with('evenement')
                ->latest()
                ->take(5)
                ->get();

            // Votes visibles
            $votes = Vote::with(['reponses.adherent', 'commentaires.adherent'])
                ->where(function ($q) use ($adherent) {
                    if ($adherent->is_bureau) {
                        $q->whereIn('visible_pour', ['bureau', 'tous']);
                    } else {
                        $q->where('visible_pour', 'tous');
                    }
                })
                ->latest()
                ->get();

            $membresBureau = Adherent::where('is_bureau', true)->get();

            return view('membre.dashboard', compact(
                'nbMesAides', 'nbApprouvees', 'nbEvenements', 'nbCommissions',
                'aidesDisponibles', 'evenementsDisponibles',
                'mesDernieresAides', 'mesInscriptions',
                'votes', 'membresBureau'
            ));
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors du chargement du tableau de bord membre.');
        }
    }
}
