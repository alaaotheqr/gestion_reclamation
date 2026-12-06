<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AgentReclamationController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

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

// Routes du profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Routes communes aux demandeurs
$routesDemandeur = function () {
    Route::get('/test', fn () =>
        'Bienvenue dans votre espace ' . strtoupper(auth()->user()->role)
    )->name('test');
};

// Espace employé
Route::middleware(['auth', 'role:employe'])
    ->prefix('employe')
    ->name('employe.')
    ->group(function () use ($routesDemandeur) {

        $routesDemandeur();

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{id}/lue', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::patch('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');
    });

// Espace client
Route::middleware(['auth', 'role:client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () use ($routesDemandeur) {

        $routesDemandeur();

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/{id}/lue', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');

        Route::patch('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');
    });

// Espace agent
Route::middleware(['auth', 'role:agent'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {

        Route::get('/reclamations', [AgentReclamationController::class, 'index'])
            ->name('reclamations.index');

        Route::patch('/reclamations/{reclamation}/statut', [AgentReclamationController::class, 'updateStatut'])
            ->name('reclamations.updateStatut');

        Route::post('/reclamations/{reclamation}/commentaires', [AgentReclamationController::class, 'storeCommentaire'])
            ->name('reclamations.storeCommentaire');

        // Notifications de l'agent
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::patch('/notifications/tout-lire', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.readAll');

        Route::patch('/notifications/{id}/lue', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');
    });

// Espace administrateur
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/test', fn () =>
            'Bienvenue dans la zone ADMIN'
        )->name('test');
    });

require __DIR__.'/auth.php';