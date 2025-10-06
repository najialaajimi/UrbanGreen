<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\EvenementController;
use Illuminate\Support\Facades\Route;

// Route de test
Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel fonctionne!',
        'users_count' => \App\Models\Utilisateur::count(),
        'projects_count' => \App\Models\Projet::count(),
    ]);
});

// Routes publiques
Route::get('/', function () {
    return view('welcome');
});

// Authentification
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projets
    Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
    Route::get('/projets/create', [ProjetController::class, 'create'])->name('projets.create');
    Route::post('/projets', [ProjetController::class, 'store'])->name('projets.store');
    Route::get('/projets/{projet}', [ProjetController::class, 'show'])->name('projets.show');


    // Routes pour les événements
Route::resource('evenements', EvenementController::class);

    // Événements
    Route::get('/evenements', [EvenementController::class, 'index'])->name('evenements.index');
    Route::get('/evenements/create', [EvenementController::class, 'create'])->name('evenements.create');
    Route::post('/evenements', [EvenementController::class, 'store'])->name('evenements.store');
    Route::get('/evenements/{evenement}', [EvenementController::class, 'show'])->name('evenements.show');
Route::post('/evenements/{evenement}/inscrire', [EvenementController::class, 'inscrire'])->name('evenements.inscrire');
Route::post('/evenements/{evenement}/desinscrire', [EvenementController::class, 'desinscrire'])->name('evenements.desinscrire');
Route::get('/evenements/{evenement}/participants', [EvenementController::class, 'gestionParticipants'])->name('evenements.participants');
Route::post('/evenements/{evenement}/participants/{citoyen}/statut', [EvenementController::class, 'changerStatutParticipant'])->name('evenements.changer-statut-participant');
Route::get('/evenements/{evenement}/export-participants', [EvenementController::class, 'exporterParticipants'])->name('evenements.export-participants');
});