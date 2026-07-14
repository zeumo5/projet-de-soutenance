<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\TableauBordController;
use App\Http\Controllers\FactureController;
use App\Http\Controllers\ConfigurationController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ComptabiliteController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\Auth\LoginController;

/*
 | Routes de l'application StockFactPME.
 | Toutes les routes de gestion sont protegees par l'authentification.
 */

// Authentification : accessibles sans etre connecte.
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');

Route::middleware(['auth'])->group(function () {

    // Deconnexion
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Tableau de bord et indicateurs (KPI)
    Route::get('/', [TableauBordController::class, 'index'])->name('dashboard');

    // Produits et categories
    Route::resource('produits', ProduitController::class);

    // Point de vente
    Route::get('/ventes/pos', [VenteController::class, 'pos'])->name('ventes.pos');
    Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');

    // Vente automatique : recherche d'un produit par code-barres (scanner / camera)
    Route::post('/produits/scan', [ProduitController::class, 'scanByBarcode'])->name('produits.scan');

    // Factures : liste, affichage et export PDF (modele issu de la configuration entreprise)
    Route::get('/factures', [FactureController::class, 'index'])->name('factures.index');
    Route::get('/apercu-facture', [FactureController::class, 'apercu'])->name('factures.apercu');
    Route::get('/factures/{facture}', [FactureController::class, 'show'])->name('factures.show');
    Route::get('/factures/{facture}/pdf', [FactureController::class, 'pdf'])->name('factures.pdf');

    // Configuration personnalisee de l'entreprise (identite, fiscalite, modele de facture)
    Route::get('/configuration/entreprise', [ConfigurationController::class, 'edit'])->name('configuration.entreprise');
    Route::post('/configuration/entreprise', [ConfigurationController::class, 'update'])->name('configuration.entreprise.save');

    // Clients (liste et gestion) et fournisseurs
    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/nouveau', [ClientController::class, 'create'])->name('clients.create');
    Route::get('/clients/modal', [ClientController::class, 'createModal'])->name('clients.modal');
    Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edition', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::get('/fournisseurs', [FournisseurController::class, 'index'])->name('fournisseurs.index');
    Route::get('/fournisseurs/nouveau', [FournisseurController::class, 'create'])->name('fournisseurs.create');
    Route::post('/fournisseurs', [FournisseurController::class, 'store'])->name('fournisseurs.store');
    Route::get('/fournisseurs/{fournisseur}/edition', [FournisseurController::class, 'edit'])->name('fournisseurs.edit');
    Route::put('/fournisseurs/{fournisseur}', [FournisseurController::class, 'update'])->name('fournisseurs.update');

    // Encaissements (paiements de factures, generation de l'ecriture)
    Route::get('/encaissements', [PaiementController::class, 'index'])->name('encaissements.index');
    Route::post('/encaissements', [PaiementController::class, 'store'])->name('encaissements.store');

    // Comptabilite OHADA (journaux, ecritures, grand livre, balance, etats financiers)
    Route::get('/comptabilite', [ComptabiliteController::class, 'index'])->name('comptabilite.index');
    Route::get('/comptabilite/grand-livre', [ComptabiliteController::class, 'grandLivre'])->name('comptabilite.grandlivre');
    Route::get('/comptabilite/balance', [ComptabiliteController::class, 'balance'])->name('comptabilite.balance');
    Route::get('/comptabilite/etats-financiers', [ComptabiliteController::class, 'etatsFinanciers'])->name('comptabilite.bilan');

    // Rapports financiers et indicateurs (KPI)
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
});
