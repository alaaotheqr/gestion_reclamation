<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReclamationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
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

        // Personne 3 : ajouter ici les routes du traitement des réclamations
    });

// ===== ZONE ADMINISTRATEUR (Personnes 4 et 5) =====
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/test', fn () => 'Bienvenue dans la zone ADMIN')->name('test');

        // Personne 4 : gestion des utilisateurs, des services, supervision
        // Personne 5 : statistiques
    });

require __DIR__.'/auth.php';
