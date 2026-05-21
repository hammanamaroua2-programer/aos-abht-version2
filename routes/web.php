<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdherentController;
use App\Http\Controllers\AideController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\FinancierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParametreController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\VoteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| // Définition des routes web de l'application
*/

// // Authentification et Inscription
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/inscription', [AdherentController::class, 'create'])->name('inscription');
Route::post('/inscription', [AdherentController::class, 'store'])->name('inscription.store');

// // Routes protégées par authentification
Route::middleware(['auth:adherent'])->group(function () {

    // // Tableaux de bord par rôle
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard')->middleware('role:admin');
    Route::get('/comptable/dashboard', [DashboardController::class, 'comptable'])->name('comptable.dashboard')->middleware('role:comptable');
    Route::get('/membre/dashboard', [DashboardController::class, 'membre'])->name('membre.dashboard')->middleware('role:membre');

    // // Profil utilisateur
    Route::get('/profil', fn() => view('profil'))->name('profil');
    Route::post('/profil/update', [AdherentController::class, 'updateProfil'])->name('profil.update');

    // // Gestion des Adhérents
    Route::middleware('role:admin,comptable')->group(function() {
        Route::resource('adherents', AdherentController::class);
        Route::post('/adherents/{adherent}/confirmer-paiement', [AdherentController::class, 'confirmerPaiement'])->name('adherents.confirmerPaiement');
    });

    // // Gestion des Agents
    Route::middleware('role:admin,comptable')->group(function() {
        Route::resource('agents', AgentController::class);
    });

    // // Gestion des Aides
    Route::middleware('role:admin,comptable')->group(function() {
        Route::resource('aides', AideController::class);
        Route::post('/aides/{aide}/ajouter-beneficiaire', [AideController::class, 'ajouterBeneficiaire'])->name('aides.ajouterBeneficiaire');
        Route::post('/aides/beneficiaire/{beneficiaire}/approuver', [AideController::class, 'approuver'])->name('aides.approuver');
        Route::post('/aides/beneficiaire/{beneficiaire}/refuser', [AideController::class, 'refuser'])->name('aides.refuser');
        Route::post('/aides/{aide}/fermer', [AideController::class, 'fermer'])->name('aides.fermer');
    });
    Route::post('/aides/{aide}/demander', [AideController::class, 'demanderAide'])->name('aides.demander');
    Route::get('/mes-aides', [AideController::class, 'mesAides'])->name('mes.aides');
    Route::post('/aides/beneficiaire/{beneficiaire}/estivage-choix', [AideController::class, 'fairChoixEstivage'])->name('aides.estivageChoix');

    // // Événements
    Route::resource('evenements', EvenementController::class);
    Route::post('/evenements/{evenement}/inscrire', [EvenementController::class, 'inscrire'])->name('evenements.inscrire');
    Route::post('/evenements/{evenement}/annuler', [EvenementController::class, 'annulerInscription'])->name('evenements.annuler');

    // // Commissions
    Route::resource('commissions', CommissionController::class);
    Route::post('/commissions/{commission}/rejoindre', [CommissionController::class, 'rejoindre'])->name('commissions.rejoindre');
    Route::post('/commissions/{commission}/ajouter-membre', [CommissionController::class, 'ajouterMembre'])->name('commissions.ajouterMembre');
    Route::post('/commissions/membres/{membre}/accepter', [CommissionController::class, 'accepterMembre'])->name('commissions.accepterMembre');
    Route::post('/commissions/membres/{membre}/refuser', [CommissionController::class, 'refuserMembre'])->name('commissions.refuserMembre');
    Route::delete('/commissions/membres/{membre}/retirer', [CommissionController::class, 'retirerMembre'])->name('commissions.retirerMembre');
    Route::post('/commissions/{commission}/annonce', [CommissionController::class, 'publierAnnonce'])->name('commissions.annonce');
    Route::post('/commissions/{commission}/reunion', [CommissionController::class, 'creerReunion'])->name('commissions.reunion');
    Route::post('/commissions/reunions/{reunion}/compte-rendu', [CommissionController::class, 'compteRendu'])->name('commissions.compteRendu');
    Route::post('/commissions/{commission}/vote', [CommissionController::class, 'creerVote'])->name('commissions.vote');
    Route::post('/commissions/votes/{vote}/voter', [CommissionController::class, 'voter'])->name('commissions.voter');

    // // Gestion Financière
    Route::middleware('role:admin,comptable')->group(function() {
        Route::get('/financier', [FinancierController::class, 'index'])->name('financier.index');
        Route::post('/financier/budget', [FinancierController::class, 'setBudget'])->name('financier.budget');
        Route::post('/financier/depense', [FinancierController::class, 'ajouterDepense'])->name('financier.depense');
        Route::post('/financier/agent', [FinancierController::class, 'ajouterAgent'])->name('financier.agent');
        Route::delete('/financier/agent/{agent}', [FinancierController::class, 'supprimerAgent'])->name('financier.agent.delete');
        Route::delete('/financier/depense/{depense}', [FinancierController::class, 'supprimerDepense'])->name('financier.depense.delete');
        Route::post('/financier/pret', [FinancierController::class, 'creerPret'])->name('financier.pret');
        Route::post('/financier/pret/{pret}/remboursement', [FinancierController::class, 'ajouterRemboursement'])->name('financier.remboursement');
        Route::get('/statistiques', fn() => view('statistiques.index'))->name('statistiques.index');
    });
    Route::get('/mon-historique', [FinancierController::class, 'monHistorique'])->name('mon.historique');

    // // Gestion des Votes
    Route::post('/votes/{vote}/voter', [VoteController::class, 'voter'])->name('votes.voter');
    Route::post('/votes/{vote}/commenter', [VoteController::class, 'commenter'])->name('votes.commenter');
    Route::delete('/vote-commentaires/{commentaire}', [VoteController::class, 'supprimerCommentaire'])->name('votes.commentaires.supprimer');

    Route::middleware('role:admin')->group(function () {
        Route::post('/votes', [VoteController::class, 'store'])->name('votes.store');
        Route::post('/votes/{vote}/fermer', [VoteController::class, 'fermer'])->name('votes.fermer');
        Route::delete('/votes/{vote}', [VoteController::class, 'destroy'])->name('votes.destroy');
    });

    // // Paramètres système
    Route::middleware('role:admin')->group(function() {
        Route::get('/parametres', [ParametreController::class, 'index'])->name('parametres.index');
        Route::post('/parametres/montants', [ParametreController::class, 'saveMontants'])->name('parametres.montants');
        Route::post('/parametres/estivage', [ParametreController::class, 'saveEstivage'])->name('parametres.estivage');
        Route::post('/parametres/roles', [ParametreController::class, 'saveRoles'])->name('parametres.roles');
        Route::post('/parametres/bureau', [ParametreController::class, 'saveBureau'])->name('parametres.bureau');
    });

});
