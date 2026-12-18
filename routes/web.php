<?php

use App\Http\Controllers\Admin\AdminInvitationController;
use App\Http\Controllers\Admin\ArchiveImportController;
use App\Http\Controllers\Admin\MemoireController as AdminMemoireController;
use App\Http\Controllers\Admin\MemoireValidationController;
use App\Http\Controllers\Admin\StatistiqueController;
use App\Http\Controllers\Auth\EtudiantAuthController;
use App\Http\Controllers\Etudiant\FavoriController;
use App\Http\Controllers\Etudiant\MemoireController;
use App\Http\Controllers\PlagiarismController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
| Routes Publiques
*/
Route::get('/', function () {
    $filieres = class_exists(\App\Models\Filiere::class) ? \App\Models\Filiere::orderBy('nom')->get() : collect();
    $anneesMemoires = \App\Models\Memoire::query()
        ->where('statut', 'archive')
        ->whereNotNull('annee')
        ->where('annee', '!=', '')
        ->distinct()
        ->orderByDesc('annee')
        ->pluck('annee');

    return view('landing.index', compact('filieres', 'anneesMemoires'));
})->name('landing-index');

Route::get('/catalogue', function (Request $request) {
    $user = Auth::user();
    $estEtudiant = $user && $user->hasRole('etudiant');

    $relations = ['etudiant.user', 'filiere', 'anneeAcademique'];
    if ($estEtudiant) {
        $relations['favoris'] = fn ($q) => $q->where('user_id', $user->id);
    }

    $query = \App\Models\Memoire::with($relations)
        ->where('statut', 'archive');

    if ($request->filled('filiere')) {
        $query->where('filiere_id', $request->filiere);
    }

    if ($request->filled('annee')) {
        $anneeFiltre = trim((string) $request->annee);
        $query->where(function ($q) use ($anneeFiltre) {
            $q->where('annee', $anneeFiltre)
                ->orWhere('annee_academique_id', $anneeFiltre);
        });
    }

    if ($request->filled('q')) {
        $recherche = trim((string) $request->q);
        $query->where(function ($q) use ($recherche) {
            $q->where('titre', 'like', "%{$recherche}%")
                ->orWhere('auteur', 'like', "%{$recherche}%")
                ->orWhere('mots_cles', 'like', "%{$recherche}%")
                ->orWhere('resume', 'like', "%{$recherche}%")
                ->orWhere('encadreur_nom', 'like', "%{$recherche}%")
                ->orWhere('filiere', 'like', "%{$recherche}%")
                ->orWhere('annee', 'like', "%{$recherche}%")
                ->orWhereHas('etudiant', function ($eq) use ($recherche) {
                    $eq->where('matricule', 'like', "%{$recherche}%")
                        ->orWhereHas('user', function ($uq) use ($recherche) {
                            $uq->where('name', 'like', "%{$recherche}%")
                                ->orWhere('prenom', 'like', "%{$recherche}%");
                        });
                });
        });
    }

    $tri = $request->input('tri', 'recent');
    match ($tri) {
        'ancien' => $query->oldest(),
        'titre' => $query->orderBy('titre'),
        'annee_desc' => $query->orderByDesc('annee')->latest(),
        default => $query->latest(),
    };

    $memoires = $query->get();
    $filieres = class_exists(\App\Models\Filiere::class) ? \App\Models\Filiere::orderBy('nom')->get() : collect();
    $annees = class_exists(\App\Models\AnneeAcademique::class) ? \App\Models\AnneeAcademique::orderByDesc('id')->get() : collect();
    $anneesMemoires = \App\Models\Memoire::query()
        ->where('statut', 'archive')
        ->whereNotNull('annee')
        ->where('annee', '!=', '')
        ->distinct()
        ->orderByDesc('annee')
        ->pluck('annee');

    return view('catalogue.index', compact('memoires', 'filieres', 'annees', 'anneesMemoires', 'tri'));
})->name('catalogue-index');

Route::get('/catalogue/memoires/{memoire}/fichier', [MemoireValidationController::class, 'fichier'])->name('catalogue.fichier');

Route::get('/catalogue/details/{memoire?}', function ($memoire = null) {
    $doc = $memoire
        ? \App\Models\Memoire::with(['etudiant.user', 'filiere', 'anneeAcademique', 'encadreur'])
            ->where('statut', 'archive')
            ->findOrFail($memoire)
        : \App\Models\Memoire::with(['etudiant.user', 'filiere', 'anneeAcademique', 'encadreur'])
            ->where('statut', 'archive')
            ->latest()
            ->first();

    $suggestions = \App\Models\Memoire::with(['etudiant.user', 'filiere'])
        ->where('statut', 'archive')
        ->when($doc, fn ($q) => $q->where('id', '!=', $doc->id))
        ->latest()
        ->take(4)
        ->get();

    $user = Auth::user();
    $estFavori = $doc && $user && $user->hasRole('etudiant')
        ? $doc->estFavoriPour($user)
        : false;

    return view('catalogue.details', [
        'memoire' => $doc,
        'suggestions' => $suggestions,
        'estFavori' => $estFavori,
    ]);
})->name('catalogue-details');

/*
| Authentification Invités (Étudiants OTP & Inscription Admin)
*/
Route::middleware('guest')->group(function () {
    Route::prefix('etudiant')->name('etudiant.')->group(function () {
        Route::get('/login', [EtudiantAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [EtudiantAuthController::class, 'sendOtp'])->name('send-otp');
        Route::get('/verify-otp', [EtudiantAuthController::class, 'showOtpForm'])->name('otp.form');
        Route::post('/verify-otp', [EtudiantAuthController::class, 'verifyOtp'])->name('otp.verify');
    });

    Route::get('/register', [AdminInvitationController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AdminInvitationController::class, 'completeRegistration'])->name('register.complete');
});

/*
| Espace Authentifié (Redirection, Étudiant, Plagiat & Administration)
*/
Route::middleware('auth')->group(function () {

    // Redirection intelligente selon le rôle
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->hasRole('etudiant')) {
            return redirect()->route('etudiant.dashboard');
        }

        if ($user->hasAnyRole(['admin', 'chef_departement', 'bibliothecaire'])) {
            return redirect()->route('admin.dashboard');
        }

        abort(403, 'Aucun rôle valide attribué à ce compte.');
    })->name('dashboard');

    // Espace Étudiant (/espace-etudiant/...)
    Route::prefix('espace-etudiant')->name('etudiant.')->group(function () {
        Route::get('/', function () {
            abort_unless(Auth::user()->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');
            return view('etudiant.index');
        })->name('dashboard');

        Route::get('/upload', function () {
            abort_unless(Auth::user()->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');
            return app(MemoireController::class)->create();
        })->name('upload');

        Route::post('/upload', function (Request $request) {
            abort_unless(Auth::user()->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');
            return app(MemoireController::class)->store($request);
        })->name('memoires.store');

        Route::get('/suivi', function () {
            $user = Auth::user();
            abort_unless($user->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');

            $memoires = $user->etudiant
                ? $user->etudiant->memoires()->with(['filiere', 'anneeAcademique', 'encadreur'])->latest()->get()
                : collect();

            return view('etudiant.suivi', compact('memoires'));
        })->name('suivi');

        Route::get('/favoris', [FavoriController::class, 'index'])->name('favoris');
        Route::post('/favoris/{memoire}', [FavoriController::class, 'toggle'])->name('favoris.toggle');

        Route::get('/profil', function () {
            abort_unless(Auth::user()->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');
            return view('etudiant.profile');
        })->name('profile');
    });

    // Module Détection de Plagiat (Onacisse)
    Route::prefix('plagiat')->name('plagiat.')->group(function () {
        Route::get('/', [PlagiarismController::class, 'index'])->name('index');
        Route::post('/televerser', [PlagiarismController::class, 'uploadChunk'])->name('upload');
                Route::post('/analyser-memoire/{memoire}', [PlagiarismController::class, 'analyzeExisting'])->name('analyze-existing');
Route::post('/analyser-memoire/{memoire}', [PlagiarismController::class, 'analyzeExisting'])->name('analyze-existing');

        Route::post('/analyser', [PlagiarismController::class, 'analyze'])->name('analyze');
        Route::get('/memoire/{memoire}/fichier', [PlagiarismController::class, 'fichier'])->name('memoire');
    });

    // Espace Administration (/administration/...)
    Route::prefix('administration')->name('admin.')->group(function () {
        Route::get('/', function () {
            abort_unless(
                Auth::user()->hasAnyRole(['admin', 'chef_departement', 'bibliothecaire']),
                403,
                'Accès réservé à l’administration.'
            );
            return view('admin.index');
        })->name('dashboard');

        // Circuit de validation Chef de département & Bibliothécaire
        Route::get('/memoires', [MemoireValidationController::class, 'index'])->name('memoires.index');
        Route::patch('/memoires/{memoire}/valider-chef', [MemoireValidationController::class, 'validerChefDep'])->name('memoires.valider-chef');
        Route::patch('/memoires/{memoire}/publier', [MemoireValidationController::class, 'publierBibliothecaire'])->name('memoires.publier');
        Route::get('/memoires/archives', [MemoireValidationController::class, 'archives'])->name('memoires.archives');
        Route::get('/memoires/{memoire}/fichier', [MemoireValidationController::class, 'fichier'])->name('memoires.fichier');

        // Statistiques des mémoires (Bibliothécaire, Chef de département, Admin)
        Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques');

        // Importation d'anciens mémoires dans le catalogue (Bibliothécaire / Admin)
        Route::prefix('archives')->name('archives.')->group(function () {
            Route::get('/importer', [ArchiveImportController::class, 'create'])->name('create');
            Route::post('/televerser', [ArchiveImportController::class, 'uploadChunk'])->name('upload');
            Route::post('/analyser-resume', [ArchiveImportController::class, 'analyzeResume'])->name('analyze-resume');
            Route::post('/', [ArchiveImportController::class, 'store'])->name('store');
            Route::get('/{memoire}/modifier', [ArchiveImportController::class, 'edit'])->name('edit');
            Route::match(['PUT', 'PATCH'], '/{memoire}', [ArchiveImportController::class, 'update'])->name('update');
            Route::delete('/{memoire}', [ArchiveImportController::class, 'destroy'])->name('destroy');
        });
                // Actions d'upload/suppression de la base anti-plagiat (utilisées par admin/memoires/index.blade.php)
        Route::post('/memoires/televerser', [AdminMemoireController::class, 'uploadChunk'])->name('memoires.upload');
        Route::post('/memoires', [AdminMemoireController::class, 'store'])->name('memoires.store');
        Route::delete('/memoires/{memoire}', [AdminMemoireController::class, 'destroy'])->name('memoires.destroy');

        // Importation d'anciens mémoires pour la base anti-plagiat (Onacisse)
        Route::prefix('archives-base')->name('archives-base.')->group(function () {
            Route::get('/', [AdminMemoireController::class, 'index'])->name('index');
            Route::post('/televerser', [AdminMemoireController::class, 'uploadChunk'])->name('upload');
            Route::post('/', [AdminMemoireController::class, 'store'])->name('store');
            Route::delete('/{memoire}', [AdminMemoireController::class, 'destroy'])->name('destroy');
        });

        // Référentiel : filières et années académiques (Admin)
        Route::prefix('filieres')->name('filieres.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\FiliereController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\FiliereController::class, 'store'])->name('store');
            Route::patch('/{filiere}', [\App\Http\Controllers\Admin\FiliereController::class, 'update'])->name('update');
            Route::delete('/{filiere}', [\App\Http\Controllers\Admin\FiliereController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('annees-academiques')->name('annees.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'store'])->name('store');
            Route::patch('/{annee}', [\App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'update'])->name('update');
            Route::delete('/{annee}', [\App\Http\Controllers\Admin\AnneeAcademiqueController::class, 'destroy'])->name('destroy');
        });

        // Gestion des membres & invitations
        Route::get('/membres', [AdminInvitationController::class, 'index'])->name('membres.index');
        Route::post('/membres/inviter', [AdminInvitationController::class, 'store'])->name('membres.store');
        Route::post('/membres/invitations/{user}/renvoyer', [AdminInvitationController::class, 'resend'])->name('membres.resend');
        Route::delete('/membres/invitations/{user}', [AdminInvitationController::class, 'destroy'])->name('membres.destroy');
    });

    // Profil utilisateur (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Alias de compatibilité pour la nouvelle page d'accueil
Route::get('/archives', fn (Request $request) => redirect()->route('catalogue-index', $request->query()))->name('archives.index');
Route::get('/depot-memoire', fn () => redirect()->route('etudiant.upload'))->name('etudiant.memoire.create');
Route::get('/connexion-etudiant', fn () => redirect()->route('etudiant.login'))->name('etudiant.connexion');
Route::get('/connexion-etudiant', fn () => redirect()->route('etudiant.login'))->name('etudiant.connexion');
Route::get('/archives/{memoire}', fn ($memoire) => redirect()->route('catalogue-details', $memoire))->name('archives.show');

Route::get('/accueil', function () {
    return view('accueil.index');
});

require __DIR__.'/auth.php';
require __DIR__.'/accueil.php';

// Le module /bibliothecaire n'est plus chargé : c'était une implémentation
// parallèle incomplète (middleware et service absents, colonnes inexistantes).
// Le circuit de validation et la numérisation passent par /administration.
// Fichiers conservés pour référence : routes/bibliothecaire.php et
// app/Http/Controllers/Bibliothecaire/.