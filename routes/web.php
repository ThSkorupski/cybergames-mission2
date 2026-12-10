<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EspaceClientController;
use App\Http\Controllers\ForfaitController;
use App\Http\Controllers\JeuController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

// visiteurs non connectés
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formulaire'])->name('login');
    Route::post('/login', [AuthController::class, 'connexion']);
});

// utilisateurs connectés et actifs
Route::middleware(['auth', 'actif'])->group(function () {
    Route::get('/', [AccueilController::class, 'index'])->name('accueil');
    Route::post('/logout', [AuthController::class, 'deconnexion'])->name('logout');

    // espace client : le contrôleur vérifie que le voucher appartient à la personne connectée
    Route::get('/mes-vouchers/{voucher}', [EspaceClientController::class, 'choisirMachine'])->name('vouchers.choisir');
    Route::post('/mes-vouchers/{voucher}/demarrer', [EspaceClientController::class, 'demarrer'])->name('vouchers.demarrer');

    // réservé au personnel et à l'admin
    Route::middleware('personnel')->prefix('personnel')->name('personnel.')->group(function () {
        Route::get('/', [AccueilController::class, 'personnel'])->name('accueil');
        Route::resource('clients', ClientController::class)->except('show');
        Route::resource('forfaits', ForfaitController::class)->except('show');
        Route::resource('vouchers', VoucherController::class)->except('show');
        Route::resource('machines', MachineController::class)->except('show');
        // parameters() : Laravel devinerait mal le singulier de ces mots français
        Route::resource('categories', CategorieController::class)->except('show')->parameters(['categories' => 'categorie']);
        Route::resource('jeux', JeuController::class)->except('show')->parameters(['jeux' => 'jeu']);
    });
});
