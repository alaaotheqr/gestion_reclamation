
<?php

use App\Http\Controllers\Admin\ReclamationController as AdminReclamationController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\AgentReclamationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuiviController;
use App\Http\Controllers\ReclamationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Tableau de bord : DashboardController prépare la page selon le rôle
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications internes (cloche du header)
    Route::post('/notifications/tout-lire', [NotificationController::class, 'toutLire'])
        ->name('notifications.toutLire');

    Route::post('/notifications/{notification}/lire', [NotificationController::class, 'lire'])
        ->name('notifications.lire');
});

/*
|--------------------------------------------------------------------------
| ZONES PAR RÔLE
|--------------------------------------------------------------------------
*/

// ===== ZONE EMPLOYÉ / CLIENT (Personne 2) =====

$routesDemandeur = function () {

    Route::get('/test', fn () =>
        'Bienvenue dans votre espace ' . strtoupper(auth()->user()->role)
    )->name('test');

    // Gestion des réclamations
    Route::resource('reclamations', ReclamationController::class);

    Route::post(
        'reclamations/{reclamation}/commentaires',
        [ReclamationController::class, 'commenter']
    )->name('reclamations.commenter');

    Route::get(
        'reclamations/{reclamation}/pieces/{piece}',
        [ReclamationController::class, 'telecharger']
    )->whereNumber('piece')->name('reclamations.telecharger');

    // Suivi des réclamations
    Route::get('/suivi', [SuiviController::class, 'index'])->name('suivi.index');
    Route::get('/suivi/{reclamation}', [SuiviController::class, 'show'])->name('suivi.show');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::patch('/notifications/{id}/lue', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::patch('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');
};

// Zone employé
Route::middleware(['auth', 'role:employe'])
    ->prefix('employe')
    ->name('employe.')
    ->group($routesDemandeur);

// Zone client
Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group($routesDemandeur);


// ===== ZONE AGENT (Personne 3) =====

Route::middleware(['auth', 'role:agent'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {

        Route::get('/test', fn () => 'Bienvenue dans la zone AGENT')
            ->name('test');

        // Traitement des réclamations
        Route::get('/reclamations', [AgentReclamationController::class, 'index'])
            ->name('reclamations.index');

        Route::patch(
            '/reclamations/{reclamation}/statut',
            [AgentReclamationController::class, 'updateStatut']
        )->name('reclamations.updateStatut');

        Route::post(
            '/reclamations/{reclamation}/commentaires',
            [AgentReclamationController::class, 'storeCommentaire']
        )->name('reclamations.storeCommentaire');

        // Notifications de l'agent
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');

        Route::patch('/notifications/{id}/lue', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');
    });


// ===== ZONE ADMINISTRATEUR (Personnes 4 et 5) =====

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/test', fn () => 'Bienvenue dans la zone ADMIN')
            ->name('test');

        // Gestion des utilisateurs
        Route::resource('utilisateurs', UtilisateurController::class)
            ->except(['show', 'destroy'])
            ->parameters(['utilisateurs' => 'utilisateur']);

        Route::patch(
            'utilisateurs/{utilisateur}/actif',
            [UtilisateurController::class, 'basculerActif']
        )->name('utilisateurs.actif');

        // Gestion des services
        Route::resource('services', ServiceController::class)
            ->except(['show'])
            ->parameters(['services' => 'service']);

        // Supervision des réclamations
        Route::get('reclamations', [AdminReclamationController::class, 'index'])
            ->name('reclamations.index');

        Route::get('reclamations/{reclamation}', [AdminReclamationController::class, 'show'])
            ->name('reclamations.show');

        Route::patch(
            'reclamations/{reclamation}/statut',
            [AdminReclamationController::class, 'updateStatut']
        )->name('reclamations.statut');

        Route::patch(
            'reclamations/{reclamation}/attribuer',
            [AdminReclamationController::class, 'attribuer']
        )->name('reclamations.attribuer');

        Route::post(
            'reclamations/{reclamation}/reponse',
            [AdminReclamationController::class, 'repondre']
        )->name('reclamations.reponse');
    });

require __DIR__.'/auth.php';
