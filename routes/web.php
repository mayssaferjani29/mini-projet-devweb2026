<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EnfantController;
use App\Http\Controllers\VaccinationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'application CarnetVax
|--------------------------------------------------------------------------
| Chaque route associe une URL et une méthode HTTP à une méthode de contrôleur.
| Les groupes « guest » et « auth » filtrent l'accès selon l'état de connexion.
*/

// Page d'accueil : redirige vers le tableau de bord
Route::get('/', fn () => redirect()->route('enfants.index'));

// Routes réservées aux visiteurs NON connectés
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login']);
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register']);
});

// Routes réservées aux utilisateurs connectés (sinon redirection vers /connexion)
Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

    // CRUD des enfants : génère index, create, store, show, edit, update, destroy
    Route::resource('enfants', EnfantController::class)->parameters(['enfants' => 'enfant']);

    // CRUD des vaccinations (le contrôleur vérifie le rôle médecin)
    Route::post('/enfants/{enfant}/vaccinations', [VaccinationController::class, 'store'])->name('vaccinations.store');
    Route::put('/vaccinations/{vaccination}', [VaccinationController::class, 'update'])->name('vaccinations.update');
    Route::delete('/vaccinations/{vaccination}', [VaccinationController::class, 'destroy'])->name('vaccinations.destroy');
});
