<?php

use App\Http\Controllers\Admin\ReclamationController as AdminReclamationController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\UtilisateurController;
use App\Http\Controllers\AgentReclamationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuiviController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReclamationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // L'agent est envoyé directement vers sa page de réclamations
    if (auth()->user()->role === 'agent') {
        return redirect()->route('agent.reclamations.index');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications internes (cloche du header) - pour tous les rôles
    Route::post('/notifications/tout-lire', [NotificationController::class, 'toutLire'])->name('notifications.toutLire');
    Route::post('/notifications/{notification}/lire', [NotificationController::class, 'lire'])->name('notifications.lire');
});
/*
|--------------------------------------------------------------------------
| ZONES PAR RÔLE
| Chaque membre ajoute ses routes dans la zone qui correspond.
|--------------------------------------------------------------------------
*/

// ===== ZONE EMPLOYÉ / CLIENT (Personne 2) =====
// Les deux ont les MÊMES pages et les MÊMES droits.
// Personne 2 : écrire les routes UNE SEULE FOIS ici, elles marchent pour les deux zones.
$routesDemandeur = function () {
    // Route de test (à supprimer plus tard)
    Route::get('/test', fn () => 'Bienvenue dans votre espace ' . strtoupper(auth()->user()->role))->name('test');
    // Personne 2 : ajouter ici les routes des réclamations (dépôt, liste, détail...)
    Route::resource('reclamations', ReclamationController::class );   // Gestion des réclamations
    Route::post('reclamations/{reclamation}/commentaires', [ReclamationController::class, 'commenter'])->name('reclamations.commenter'); // Ajouter un commentaire
    Route::get('reclamations/{reclamation}/pieces/{piece}', [ReclamationController::class, 'telecharger'])->whereNumber('piece')->name('reclamations.telecharger');  // Télécharger une pièce jointe


    // Partie 4 : suivi des réclamations (statut, historique, réponses)
    Route::get('/suivi', [SuiviController::class, 'index'])->name('suivi.index');
    Route::get('/suivi/{reclamation}', [SuiviController::class, 'show'])->name('suivi.show');

    // Page "Mes notifications"
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/lue', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::patch('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
};

// Zone employé : 127.0.0.1:8000/employe/...
Route::middleware(['auth', 'role:employe'])
    ->prefix('employe')
    ->name('employe.')
    ->group($routesDemandeur);

// Zone client : 127.0.0.1:8000/client/...
Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group($routesDemandeur);

// ===== ZONE AGENT (Personne 3) =====
Route::middleware(['auth', 'role:agent'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {
        Route::get('/test', fn () => 'Bienvenue dans la zone AGENT')->name('test');

        // Personne 3 : traitement des réclamations
        Route::get('/reclamations', [AgentReclamationController::class, 'index'])->name('reclamations.index');
        Route::patch('/reclamations/{reclamation}/statut', [AgentReclamationController::class, 'updateStatut'])->name('reclamations.updateStatut');
        Route::post('/reclamations/{reclamation}/commentaires', [AgentReclamationController::class, 'storeCommentaire'])->name('reclamations.storeCommentaire');

        // Notifications de l'agent
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
        Route::patch('/notifications/{id}/lue', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    });

// ===== ZONE ADMINISTRATEUR (Personnes 4 et 5) =====
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/test', fn () => 'Bienvenue dans la zone ADMIN')->name('test');

        // Personne 4 : gestion des utilisateurs, des services, supervision

        // Gestion des utilisateurs (création, modification, désactivation, rôles)
        Route::resource('utilisateurs', UtilisateurController::class)
            ->except(['show', 'destroy'])
            ->parameters(['utilisateurs' => 'utilisateur']);
        Route::patch('utilisateurs/{utilisateur}/actif', [UtilisateurController::class, 'basculerActif'])->name('utilisateurs.actif');

        // Gestion des services (CRUD)
        Route::resource('services', ServiceController::class)
            ->except(['show'])
            ->parameters(['services' => 'service']);

        // Supervision des réclamations
        Route::get('reclamations', [AdminReclamationController::class, 'index'])->name('reclamations.index');
        Route::get('reclamations/{reclamation}', [AdminReclamationController::class, 'show'])->name('reclamations.show');
        Route::patch('reclamations/{reclamation}/statut', [AdminReclamationController::class, 'updateStatut'])->name('reclamations.statut');
        Route::post('reclamations/{reclamation}/reponse', [AdminReclamationController::class, 'repondre'])->name('reclamations.reponse');
        // Personne 5 : statistiques
    });

require __DIR__.'/auth.php';
