<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Services\Plagiarism\PlagiarismAnalyzer;
use App\Services\Plagiarism\TextExtractor;
use Illuminate\Support\Facades\Storage;

class MemoireController extends Controller
{
    /**
     * Affiche le formulaire de dépôt de mémoire.
     */
    public function create()
    {
        $filieres = class_exists(Filiere::class) ? Filiere::orderBy('nom')->get() : collect();
        $annees = class_exists(AnneeAcademique::class) ? AnneeAcademique::orderByDesc('id')->get() : collect();
        
        $encadreurs = User::whereHas('roles', function ($q) {
    $q->where('nom', 'like', '%encadreur%');
})->orderBy('name')->get();


        return view('etudiant.upload', compact('filieres', 'annees', 'encadreurs'));
    }

    /**
     * Enregistre le mémoire et le fichier PDF soumis par l'étudiant.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'               => ['required', 'string', 'max:255'],
            'filiere_id'          => ['required', 'integer'],
            'annee_academique_id' => ['required', 'integer'],
            'encadreur_id'        => ['nullable', 'integer'],
            'mots_cles'           => ['required', 'string', 'max:255'],
            'resume'              => ['required', 'string', 'min:50'],
            'fichier_pdf'         => ['required', 'file', 'mimes:pdf', 'max:20480'], // 20 Mo max
            'certifie_original'   => ['accepted'],
        ], [
            'fichier_pdf.required' => 'Veuillez sélectionner le fichier PDF de votre mémoire.',
            'fichier_pdf.mimes'    => 'Le document doit obligatoirement être au format PDF.',
            'fichier_pdf.max'      => 'La taille du fichier PDF ne doit pas dépasser 20 Mo.',
            'resume.min'           => 'Le résumé doit contenir au moins 50 caractères.',
            'certifie_original.accepted' => 'Vous devez certifier l’authenticité de votre travail.',
        ]);

        $user = Auth::user();
        $etudiantId = $user->etudiant->id ?? $user->id;

        // Stockage sécurisé du PDF dans storage/app/public/memoires
        $file = $request->file('fichier_pdf');
        $nomFichier = time() . '_' . Str::slug(Str::limit($validated['titre'], 50)) . '.pdf';
        $cheminPdf = $file->storeAs('memoires', $nomFichier, 'public');

        // Analyse anti-plagiat automatique contre les mémoires publics existants
        $tauxPlagiat = 0;
        try {
            $texteSoumis = $extractor->extract(Storage::disk('public')->path($cheminPdf));

            $references = Memoire::query()
                ->whereNotNull('texte')
                ->get()
                ->map(fn (Memoire $m): array => [
                    'id'      => $m->id,
                    'titre'   => (string) $m->titre,
                    'auteur'  => $m->auteur,
                    'annee'   => $m->annee,
                    'filiere' => $m->filiere,
                    'text'    => (string) $m->texte,
                ])
                ->all();

            if (!empty($references)) {
                $analyse = $analyzer->analyze($references, $texteSoumis);
                // Adapte la clé selon le retour de PlagiarismAnalyzer ('overall_score', 'score', 'rate', etc.)
                $tauxPlagiat = $analyse['overall_score'] ?? $analyse['score'] ?? $analyse['percentage'] ?? 0;
            }
        } catch (\Throwable $e) {
            report($e);
        }

        Memoire::create([
            'etudiant_id'         => $etudiantId,
            'titre'               => $validated['titre'],
            'filiere_id'          => $validated['filiere_id'],
            'annee_academique_id' => $validated['annee_academique_id'],
            'encadreur_id'        => $validated['encadreur_id'] ?? null,
            'encadreur_nom'       => $request->input('encadreur_nom'),
            'mots_cles'           => $validated['mots_cles'],
            'resume'              => $validated['resume'],
            'fichier_pdf'         => $cheminPdf,
            'statut'              => 'soumis',
            'taux_plagiat'        => $tauxPlagiat,
        ]);


        return redirect()
            ->route('etudiant.dashboard')
            ->with('status', 'Votre mémoire a été déposé avec succès et transmis pour validation.');
    }
}
