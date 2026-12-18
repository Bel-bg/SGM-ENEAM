<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use App\Services\Memoire\GeminiResumeExtractor;
use App\Services\Plagiarism\PlagiarismAnalyzer;
use App\Services\Plagiarism\TextExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class MemoireController extends Controller
{
    public function __construct(
        private readonly TextExtractor $extractor,
        private readonly PlagiarismAnalyzer $analyzer,
        private readonly GeminiResumeExtractor $resumeExtractor,
    ) {}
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
            'filiere_id'          => ['required', 'integer', Rule::exists('filieres', 'id')],
            'annee_academique_id' => ['required', 'integer', Rule::exists('annee_academiques', 'id')],
            'encadreur_id'        => ['nullable', 'integer', Rule::exists('users', 'id')],
            'mots_cles'           => ['required', 'string', 'max:255'],
            'fichier_pdf'         => ['required', 'file', 'mimes:pdf', 'max:20480'], // 20 Mo max
            'certifie_original'   => ['accepted'],
        ], [
            'fichier_pdf.required' => 'Veuillez sélectionner le fichier PDF de votre mémoire.',
            'fichier_pdf.mimes'    => 'Le document doit obligatoirement être au format PDF.',
            'fichier_pdf.max'      => 'La taille du fichier PDF ne doit pas dépasser 20 Mo.',
            'certifie_original.accepted' => 'Vous devez certifier l’authenticité de votre travail.',
        ]);

        $user = Auth::user();
        $etudiantId = $user->etudiant?->id;

        // Sans fiche étudiant, le mémoire serait rattaché au compte utilisateur.
        if ($etudiantId === null) {
            return back()
                ->withInput()
                ->withErrors(['etudiant' => 'Votre fiche étudiant est introuvable. Contactez l’administration avant de déposer un mémoire.']);
        }

        // Stockage du PDF dans storage/app/public/memoires (servi par une route protégée)
        $file = $request->file('fichier_pdf');
        $nomFichier = time() . '_' . Str::slug(Str::limit($validated['titre'], 50)) . '.pdf';
        $cheminPdf = $file->storeAs('memoires', $nomFichier, 'public');

        if ($cheminPdf === false) {
            return back()
                ->withInput()
                ->withErrors(['fichier_pdf' => 'Impossible d’enregistrer le fichier PDF.']);
        }

        $cheminAbsolu = Storage::disk('public')->path($cheminPdf);

        // Le mémoire est enregistré avant les analyses : un échec de Gemini ou de
        // l'analyse anti-plagiat ne doit pas annuler un dépôt déjà reçu.
        $memoire = Memoire::create([
            'etudiant_id'         => $etudiantId,
            'titre'               => $validated['titre'],
            'filiere_id'          => $validated['filiere_id'],
            'annee_academique_id' => $validated['annee_academique_id'],
            'encadreur_id'        => $validated['encadreur_id'] ?? null,
            'encadreur_nom'       => $request->input('encadreur_nom'),
            'mots_cles'           => $validated['mots_cles'],
            'resume'              => null,
            'fichier_pdf'         => $cheminPdf,
            'statut'              => 'soumis',
            'taux_plagiat'        => 0,
        ]);

        // Détection et extraction exacte du résumé depuis les 10 premières pages via Gemini
        $resumeDetecte = $this->detecterResume($cheminAbsolu, $memoire);

        // Analyse anti-plagiat automatique contre les mémoires publics existants
        $this->analyserPlagiat($cheminAbsolu, $memoire);

        $message = $resumeDetecte
            ? 'Votre mémoire a été déposé avec succès (résumé détecté automatiquement) et transmis pour validation.'
            : 'Votre mémoire a été déposé et transmis pour validation. Le résumé n’a pas pu être détecté automatiquement : l’administration le complétera.';

        return redirect()
            ->route('etudiant.dashboard')
            ->with('status', $message);
    }

    /**
     * Détecte le résumé dans les 10 premières pages et l'enregistre sur le mémoire.
     * En cas d'échec, le mémoire reste déposé et l'erreur est journalisée.
     */
    private function detecterResume(string $cheminAbsolu, Memoire $memoire): bool
    {
        try {
            $texteDixPages = $this->extractor->extractFirstPages($cheminAbsolu, 10);
            $resumeExtrait = $this->resumeExtractor->extract($texteDixPages);
        } catch (Throwable $e) {
            Log::warning('Résumé non détecté au dépôt d’un mémoire.', [
                'memoire_id' => $memoire->id,
                'exception'  => $e->getMessage(),
            ]);

            return false;
        }

        $memoire->update(['resume' => $resumeExtrait]);

        return true;
    }

    /**
     * Compare le mémoire déposé au corpus, par lots, pour borner la mémoire vive.
     * Le taux retenu est le score le plus élevé trouvé dans les lots.
     */
    private function analyserPlagiat(string $cheminAbsolu, Memoire $memoire): void
    {
        try {
            $texteSoumis = $this->extractor->extract($cheminAbsolu);
        } catch (Throwable $e) {
            Log::warning('Analyse anti-plagiat impossible : texte du PDF illisible.', [
                'memoire_id' => $memoire->id,
                'exception'  => $e->getMessage(),
            ]);

            return;
        }

        $tauxPlagiat = 0.0;
        $corpusLu = false;

        Memoire::query()
            ->whereNotNull('texte')
            ->select(['id', 'titre', 'auteur', 'annee', 'filiere', 'texte'])
            ->chunkById(25, function ($memoires) use ($texteSoumis, &$tauxPlagiat, &$corpusLu): void {
                $references = $memoires
                    ->map(fn (Memoire $m): array => [
                        'id'      => $m->id,
                        'titre'   => (string) $m->titre,
                        'auteur'  => $m->auteur,
                        'annee'   => $m->annee,
                        'filiere' => $m->filiere,
                        'text'    => (string) $m->texte,
                    ])
                    ->all();

                try {
                    $analyse = $this->analyzer->analyze($references, $texteSoumis);
                } catch (Throwable) {
                    return;
                }

                $corpusLu = true;
                $tauxPlagiat = max($tauxPlagiat, (float) ($analyse['global_score'] ?? 0));
            });

        if (! $corpusLu) {
            return;
        }

        $memoire->update(['taux_plagiat' => $tauxPlagiat]);
    }
}
