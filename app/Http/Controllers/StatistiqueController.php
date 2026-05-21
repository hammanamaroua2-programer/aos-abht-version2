<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Adherent;
use App\Models\AideBeneficiaire;
use Exception;
 
class StatistiqueController extends Controller
{
    /**
     * Get dashboard statistics.
     * // Chargement des données statistiques
     */
    public function dashboardStats(Request $request)
    {
        try {
            $annee = $request->annee ?: date('Y');
            $type  = $request->type;
            
            $query = Adherent::query();
            if ($type) {
                $query->where('type', $type);
            }
 
            $adhesionsParMois = [];
            for ($i = 1; $i <= 12; $i++) {
                $q = Adherent::whereYear('created_at', $annee)->whereMonth('created_at', $i);
                if ($type) {
                    $q->where('type', $type);
                }
                $adhesionsParMois[] = $q->count();
            }
 
            $aidesCount = 0;
            try {
                $aidesCount = AideBeneficiaire::where('statut', 'en_attente')->count();
            } catch (Exception $e) {
                // Ignore error if table doesn't exist yet or other DB issue
            }
 
            return response()->json([
                'success' => true,
                'data' => [
                    'totalAdherents'   => $query->count(),
                    'enAttente'        => Adherent::where('statut', 'en_attente')->count(),
                    'demandes'         => $aidesCount,
                    'adhesionsParMois' => $adhesionsParMois,
                ]
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
