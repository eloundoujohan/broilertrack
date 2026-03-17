<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LotController;
use App\Http\Controllers\AlimentController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\ConsommationController;
use App\Http\Controllers\MortaliteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VenteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici toutes les routes de l'application
|
*/

// -------------------------
// Dashboard
// -------------------------
Route::get('/', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth');

// -------------------------
// Routes protégées par auth
// -------------------------
Route::middleware(['auth'])->group(function () {

    // Lots
    Route::resource('lots', LotController::class);

    // Aliments
    Route::resource('aliments', AlimentController::class);

    // Vaccinations
    Route::resource('vaccinations', VaccinationController::class);

    // Consommations
    Route::resource('consommations', ConsommationController::class);

    // Mortalités
    Route::resource('mortalites', MortaliteController::class);

    // Ventes
    Route::resource('ventes', VenteController::class);

    // Déconnexion
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

// -------------------------
// Auth routes (Breeze / Jetstream / Fortify)
// -------------------------
require __DIR__.'/auth.php';