<?php

use App\Http\Controllers\Bibliothecaire\MemoireController;
use App\Http\Controllers\Bibliothecaire\TableauDeBordController;
use App\Http\Middleware\EnsureBibliothecaire;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureBibliothecaire::class])
    ->prefix('bibliothecaire')
    ->name('bibliothecaire.')
    ->group(function () {
        Route::get('/', TableauDeBordController::class)->name('dashboard');

        Route::get('memoires', [MemoireController::class, 'index'])->name('memoires.index');
        Route::get('memoires/numeriser', [MemoireController::class, 'create'])->name('memoires.create');
        Route::post('memoires/numeriser', [MemoireController::class, 'store'])->name('memoires.store');
        Route::get('memoires/importer-lot', [MemoireController::class, 'createImport'])->name('memoires.importer-lot');
        Route::post('memoires/importer-lot', [MemoireController::class, 'storeImportDraft'])->name('memoires.importer-lot.store');
        Route::post('memoires/brouillons/publier', [MemoireController::class, 'publierTousLesDrafts'])->name('memoires.brouillons.publier');
        Route::get('memoires/{memoire}/modifier', [MemoireController::class, 'editDraft'])->whereNumber('memoire')->name('memoires.brouillons.edit');
        Route::patch('memoires/{memoire}/modifier', [MemoireController::class, 'updateDraft'])->whereNumber('memoire')->name('memoires.brouillons.update');
        Route::post('memoires/{memoire}/publier-archive', [MemoireController::class, 'publierDraft'])->whereNumber('memoire')->name('memoires.archives.publier');
        Route::delete('memoires/{memoire}/archive', [MemoireController::class, 'destroyArchive'])->whereNumber('memoire')->name('memoires.archives.destroy');
        Route::get('memoires/{memoire}', [MemoireController::class, 'show'])->whereNumber('memoire')->name('memoires.show');
        Route::get('memoires/{memoire}/fichier', [MemoireController::class, 'fichier'])->whereNumber('memoire')->name('memoires.fichier');
        Route::patch('memoires/{memoire}/valider', [MemoireController::class, 'valider'])->whereNumber('memoire')->name('memoires.valider');
        Route::patch('memoires/{memoire}/rejeter', [MemoireController::class, 'rejeter'])->whereNumber('memoire')->name('memoires.rejeter');
    });
