<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\AideController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// // Chargement des statistiques
Route::get('/dashboard-stats', [StatistiqueController::class, 'dashboardStats']);

// // Récupération des aides
Route::get('/toutes-aides', [AideController::class, 'indexApi']);
Route::get('/aides-adherent/{adherentId}', [AideController::class, 'adherentAidesApi']);
Route::get('/montant-aide/{type}', [AideController::class, 'montantAideApi']);
