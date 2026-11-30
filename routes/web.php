<?php

use App\Http\Controllers\Admin\AdminInvitationController;
use App\Http\Controllers\Auth\EtudiantAuthController;
use App\Http\Controllers\Etudiant\MemoireController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MemoireValidationController;

/*
| Routes Publiques
*/
Route::get('/', function () {
    return view('landing.index');
})->name('landing-index');

Route::get('/catalogue', function () {
    return view('catalogue.index');
})->name('catalogue-index');

Route::get('/catalogue', function (\Illuminate\Http\Request $request) {
    $query = \App\Models\Memoire::with(['etudiant', 'filiere', 'anneeAcademique'])
        ->where('statut', 'archive');

    if ($request->filled('filiere')) {
        $query->where('filiere_id', $request->filiere);
    }

    if ($request->filled('annee')) {
        $query->where('annee_academique_id', $request->annee);
    }

    $memoires = $query->latest()->get();
    $filieres = class_exists(\App\Models\Filiere::class) ? \App\Models\Filiere::orderBy('nom')->get() : collect();
    $annees = class_exists(\App\Models\AnneeAcademique::class) ? \App\Models\AnneeAcademique::orderByDesc('id')->get() : collect();

    return view('catalogue.index', compact('memoires', 'filieres', 'annees'));
})->name('catalogue-index');

Route::get('/catalogue/details/{memoire?}', function ($memoire = null) {
    $doc = $memoire
        ? \App\Models\Memoire::with(['etudiant', 'filiere', 'anneeAcademique'])
            ->where('statut', 'archive')
            ->findOrFail($memoire)
        : \App\Models\Memoire::with(['etudiant', 'filiere', 'anneeAcademique'])
            ->where('statut', 'archive')
            ->latest()
            ->first();

    $suggestions = \App\Models\Memoire::with(['etudiant', 'filiere'])
        ->where('statut', 'archive')
        ->when($doc, fn($q) => $q->where('id', '!=', $doc->id))
        ->latest()
        ->take(4)
        ->get();

    return view('catalogue.details', [
        'memoire' => $doc,
        'suggestions' => $suggestions,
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
| Espace Authentifié (Redirection, Étudiant & Administration)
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

        Route::post('/upload', function (\Illuminate\Http\Request $request) {
            abort_unless(Auth::user()->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');
            return app(MemoireController::class)->store($request);
        })->name('memoires.store');
        Route::get('/suivi', function () {
    abort_unless(Auth::user()->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');
    return view('etudiant.suivi');
})->name('suivi');

        Route::get('/profil', function () {
            abort_unless(Auth::user()->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');
            return view('etudiant.profile');
        })->name('profile');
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
         Route::get('/memoires', [MemoireValidationController::class, 'index'])->name('memoires.index');
        Route::patch('/memoires/{memoire}/valider-chef', [MemoireValidationController::class, 'validerChefDep'])->name('memoires.valider-chef');
        Route::patch('/memoires/{memoire}/publier', [MemoireValidationController::class, 'publierBibliothecaire'])->name('memoires.publier');
        Route::get('/memoires/archives', [MemoireValidationController::class, 'archives'])->name('memoires.archives');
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

require __DIR__.'/auth.php';
