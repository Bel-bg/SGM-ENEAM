<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Services\Memoire\GeminiMemoireExtractor;
use App\Services\Memoire\GeminiResumeExtractor;
use App\Services\Plagiarism\TextExtractor;
use App\Services\Plagiarism\UploadAssembler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ArchiveImportController extends Controller
{
    public function __construct(private readonly UploadAssembler $uploads) {}

    /**
     * Affiche le formulaire d'importation d'anciens mémoires pour le catalogue.
     */
    public function create(): View
    {
        $this->autoriserBibliothecaire();
        $this->uploads->cleanupStale((int) Auth::id());

        $filieres = Filiere::query()->orderBy('nom')->get();
        $annees = AnneeAcademique::query()->orderByDesc('libelle')->get();
        $memoiresImportes = Memoire::with('filiere')
            ->whereNull('etudiant_id')
            ->where('statut', 'archive')
            ->latest()
            ->paginate(10);

        return view('admin.memoires.importer', [
            'filieres' => $filieres,
            'annees' => $annees,
            'memoiresImportes' => $memoiresImportes,
        ]);
    }

    /**
     * Reçoit un fragment du PDF d'un ancien mémoire (contourne la limite PHP 2 Mo).
     */
    public function uploadChunk(Request $request): JsonResponse
    {
        $this->autoriserBibliothecaire();

        $validated = $request->validate([
            'upload_id' => ['required', 'uuid'],
            'slot' => ['required', Rule::in(['archive'])],
            'index' => ['required', 'integer', 'min:0', 'max:499'],
            'total' => ['required', 'integer', 'min:1', 'max:500'],
            'chunk' => ['required', 'file', 'max:2048'],
        ]);

        if ($validated['index'] >= $validated['total']) {
            return response()->json(['message' => 'Fragment invalide.'], 422);
        }

        $chunk = $validated['chunk'];

        if ($chunk->getSize() > UploadAssembler::CHUNK_MAX_BYTES) {
            return response()->json(['message' => 'Le fragment envoyé est trop volumineux.'], 422);
        }

        $this->uploads->storeChunk(
            (int) $request->user()->id,
            $validated['upload_id'],
            $validated['slot'],
            (int) $validated['index'],
            (string) file_get_contents($chunk->getRealPath()),
        );

        return response()->json([
            'received' => $validated['index'],
            'total' => $validated['total'],
        ]);
    }

    /**
     * Assemble les fragments envoyés depuis la dropzone et détecte automatiquement via Gemini
     * le résumé, le titre, les auteurs, les mots-clés, l'encadreur, l'année et la filière
     * afin que la bibliothécaire vérifie et complète avant publication.
     */
    public function analyzeResume(
        Request $request,
        TextExtractor $extractor,
        GeminiMemoireExtractor $memoireExtractor,
    ): JsonResponse {
        $this->autoriserBibliothecaire();

        $validated = $request->validate([
            'upload_id' => ['required', 'uuid'],
            'total' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $userId = (int) $request->user()->id;
        $uploadId = $validated['upload_id'];

        try {
            $cheminTemp = $this->uploads->assemble($userId, $uploadId, 'archive', (int) $validated['total']);
            $this->verifierSignaturePdf($cheminTemp);

            $texteDixPages = $extractor->extractFirstPages($cheminTemp, 10);
            $metadonnees = $memoireExtractor->extract($texteDixPages);
            $filiereDetectee = $this->trouverFiliere($metadonnees['filiere'] ?? null);
            $anneeDetectee = $this->trouverAnneeAcademique($metadonnees['annee'] ?? null);

            return response()->json([
                'upload_id' => $uploadId,
                'total' => (int) $validated['total'],
                'resume' => $metadonnees['resume'],
                'titre' => $metadonnees['titre'],
                'auteur' => $metadonnees['auteur'],
                'mots_cles' => $metadonnees['mots_cles'],
                'encadreur_nom' => $metadonnees['encadreur_nom'],
                'annee' => $metadonnees['annee'],
                'filiere' => $metadonnees['filiere'],
                'filiere_id' => $filiereDetectee?->id,
                'annee_academique_id' => $anneeDetectee?->id,
                'message' => 'Mémoire analysé avec succès. Vérifiez les informations détectées, choisissez l’année scolaire puis publiez au catalogue.',
            ]);
        } catch (InvalidArgumentException|RuntimeException $exception) {
            $this->uploads->delete($userId, $uploadId);

            return response()->json(['message' => $exception->getMessage()], 422);
        } catch (Throwable $exception) {
            $this->uploads->delete($userId, $uploadId);

            try {
                report($exception);
            } catch (Throwable) {
                // Ignore si le canal de log n'est pas accessible.
            }

            return response()->json([
                'message' => 'Impossible d’analyser ce PDF pour le moment. Réessayez avec un autre fichier.',
            ], 500);
        }
    }

    /**
     * Enregistre l'ancien mémoire et le publie directement dans le catalogue
     * après extraction/vérification du résumé exact via Gemini sur les 10 premières pages.
     */
    public function store(
        Request $request,
        TextExtractor $extractor,
        GeminiResumeExtractor $resumeExtractor,
    ): JsonResponse|RedirectResponse {
        $this->autoriserBibliothecaire();

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'auteur' => ['required', 'string', 'max:255'],
            'filiere_id' => ['required', 'integer', Rule::exists('filieres', 'id')],
            'annee_academique_id' => ['nullable', 'integer', Rule::exists('annee_academiques', 'id'), 'required_without:annee'],
            'annee' => ['nullable', 'string', 'max:20', 'required_without:annee_academique_id'],
            'encadreur_nom' => ['nullable', 'string', 'max:255'],
            'mots_cles' => ['nullable', 'string', 'max:255'],
            'resume' => ['nullable', 'string', 'max:10000'],
            'upload_id' => ['nullable', 'uuid', 'required_without:fichier_pdf'],
            'total' => ['nullable', 'integer', 'min:1', 'max:500', 'required_with:upload_id'],
            'fichier_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480', 'required_without:upload_id'],
        ], [
            'titre.required' => 'Le titre du mémoire est obligatoire.',
            'auteur.required' => 'Le nom de l’auteur est obligatoire.',
            'filiere_id.required' => 'Veuillez sélectionner la filière.',
            'annee.required' => 'L’année de soutenance est obligatoire.',
            'annee_academique_id.required_without' => 'Veuillez sélectionner l’année académique.',
            'annee.required_without' => 'Veuillez sélectionner l’année académique.',
            'fichier_pdf.required_without' => 'Veuillez sélectionner le fichier PDF du mémoire.',
            'fichier_pdf.mimes' => 'Le document doit obligatoirement être au format PDF.',
            'fichier_pdf.max' => 'Le fichier PDF ne doit pas dépasser 20 Mo en envoi direct.',
        ]);

        $userId = (int) $request->user()->id;
        $uploadId = $validated['upload_id'] ?? null;
        $cheminPdf = null;

        try {
            $cheminPdf = $this->stockerPdfImporte(
                $request,
                $userId,
                $validated['titre'],
                $uploadId,
                isset($validated['total']) ? (int) $validated['total'] : null,
            );

            $cheminAbsolu = Storage::disk('public')->path($cheminPdf);

            if ($uploadId !== null && filled($validated['resume'] ?? null)) {
                $resumeDetecte = trim((string) $validated['resume']);
            } else {
                $texteDixPages = $extractor->extractFirstPages($cheminAbsolu, 10);
                $resumeDetecte = $resumeExtractor->extract($texteDixPages);
            }

            $texte = $this->extraireTexteSansBloquer($cheminAbsolu, $extractor);
            $filiere = Filiere::findOrFail($validated['filiere_id']);
            $anneeAcademique = filled($validated['annee_academique_id'] ?? null)
                ? AnneeAcademique::find($validated['annee_academique_id'])
                : null;
            $libelleAnnee = $anneeAcademique?->libelle ?? trim((string) ($validated['annee'] ?? ''));

            $memoire = Memoire::create([
                'etudiant_id' => null,
                'filiere_id' => $filiere->id,
                'filiere' => $filiere->nom,
                'annee_academique_id' => $anneeAcademique?->id,
                'annee' => $libelleAnnee,
                'auteur' => trim($validated['auteur']),
                'titre' => trim($validated['titre']),
                'encadreur_nom' => filled($validated['encadreur_nom'] ?? null) ? trim($validated['encadreur_nom']) : null,
                'mots_cles' => filled($validated['mots_cles'] ?? null) ? trim($validated['mots_cles']) : null,
                'resume' => $resumeDetecte,
                'fichier_pdf' => $cheminPdf,
                'texte' => $texte,
                'statut' => 'archive',
                'certifie_original' => true,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Ancien mémoire importé et publié dans le catalogue avec succès.',
                    'texte_extrait' => filled($texte),
                    'memoire' => [
                        'id' => $memoire->id,
                        'titre' => $memoire->titre,
                        'auteur' => $memoire->auteur,
                        'filiere' => $filiere->nom,
                        'annee' => $memoire->annee,
                        'resume' => $memoire->resume,
                        'catalogue_url' => route('catalogue-details', $memoire->id),
                    ],
                ], 201);
            }

            return redirect()
                ->route('admin.archives.create')
                ->with('success', 'Ancien mémoire importé, résumé détecté automatiquement et publié dans le catalogue.');
        } catch (InvalidArgumentException|RuntimeException $exception) {
            if ($cheminPdf !== null) {
                Storage::disk('public')->delete($cheminPdf);
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return back()->withInput()->withErrors(['fichier_pdf' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            if ($cheminPdf !== null) {
                Storage::disk('public')->delete($cheminPdf);
            }

            try {
                report($exception);
            } catch (Throwable) {
                // Évite qu'un problème d'écriture de log masque l'erreur métier.
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Impossible d’importer ce mémoire pour le moment. Réessayez avec un fichier PDF valide.',
                ], 500);
            }

            return back()->withInput()->withErrors([
                'fichier_pdf' => 'Impossible d’importer ce mémoire pour le moment.',
            ]);
        } finally {
            if ($uploadId !== null) {
                $this->uploads->delete($userId, $uploadId);
            }
        }
    }

    /**
     * Affiche le formulaire de modification d'un ancien mémoire importé.
     */
    public function edit(Memoire $memoire): View
    {
        $this->autoriserBibliothecaire();
        $this->verifierArchiveImportee($memoire);

        return view('admin.memoires.importer-edit', [
            'memoire' => $memoire->load('filiere'),
            'filieres' => Filiere::query()->orderBy('nom')->get(),
            'annees' => AnneeAcademique::query()->orderByDesc('libelle')->get(),
        ]);
    }

    /**
     * Met à jour les métadonnées (et éventuellement le PDF) d'un ancien mémoire importé.
     */
    public function update(
        Request $request,
        Memoire $memoire,
        TextExtractor $extractor,
        GeminiResumeExtractor $resumeExtractor,
    ): JsonResponse|RedirectResponse {
        $this->autoriserBibliothecaire();
        $this->verifierArchiveImportee($memoire);

        $validated = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'auteur' => ['required', 'string', 'max:255'],
            'filiere_id' => ['required', 'integer', Rule::exists('filieres', 'id')],
            'annee_academique_id' => ['nullable', 'integer', Rule::exists('annee_academiques', 'id')],
            'annee' => ['nullable', 'string', 'max:20'],
            'encadreur_nom' => ['nullable', 'string', 'max:255'],
            'mots_cles' => ['nullable', 'string', 'max:255'],
            'resume' => ['nullable', 'string', 'max:5000'],
            'upload_id' => ['nullable', 'uuid'],
            'total' => ['nullable', 'integer', 'min:1', 'max:500', 'required_with:upload_id'],
            'fichier_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $userId = (int) $request->user()->id;
        $uploadId = $validated['upload_id'] ?? null;
        $ancienPdf = $memoire->fichier_pdf;
        $nouveauPdf = null;

        try {
            $filiere = Filiere::findOrFail($validated['filiere_id']);
            $anneeAcademique = filled($validated['annee_academique_id'] ?? null)
                ? AnneeAcademique::find($validated['annee_academique_id'])
                : null;

            $donnees = [
                'filiere_id' => $filiere->id,
                'filiere' => $filiere->nom,
                'annee_academique_id' => $anneeAcademique?->id ?? $memoire->annee_academique_id,
                'annee' => $anneeAcademique?->libelle ?? trim((string) ($validated['annee'] ?? $memoire->annee)),
                'auteur' => trim($validated['auteur']),
                'titre' => trim($validated['titre']),
                'encadreur_nom' => filled($validated['encadreur_nom'] ?? null) ? trim($validated['encadreur_nom']) : null,
                'mots_cles' => filled($validated['mots_cles'] ?? null) ? trim($validated['mots_cles']) : null,
                'resume' => filled($validated['resume'] ?? null) ? trim($validated['resume']) : null,
            ];

            if ($uploadId !== null || $request->hasFile('fichier_pdf')) {
                $nouveauPdf = $this->stockerPdfImporte(
                    $request,
                    $userId,
                    $validated['titre'],
                    $uploadId,
                    isset($validated['total']) ? (int) $validated['total'] : null,
                );

                $cheminAbsolu = Storage::disk('public')->path($nouveauPdf);
                $texteDixPages = $extractor->extractFirstPages($cheminAbsolu, 10);
                $donnees['resume'] = $resumeExtractor->extract($texteDixPages);
                $donnees['fichier_pdf'] = $nouveauPdf;
                $donnees['texte'] = $this->extraireTexteSansBloquer($cheminAbsolu, $extractor);
            }

            $memoire->update($donnees);

            if (isset($donnees['fichier_pdf']) && $ancienPdf && $ancienPdf !== $donnees['fichier_pdf']) {
                Storage::disk('public')->delete($ancienPdf);
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Mémoire mis à jour avec succès.',
                    'redirect_url' => route('admin.memoires.archives'),
                ]);
            }

            return redirect()
                ->route('admin.memoires.archives')
                ->with('success', 'Les informations de l’ancien mémoire ont été mises à jour.');
        } catch (InvalidArgumentException|RuntimeException $exception) {
            if ($nouveauPdf !== null) {
                Storage::disk('public')->delete($nouveauPdf);
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->getMessage()], 422);
            }

            return back()->withInput()->withErrors(['fichier_pdf' => $exception->getMessage()]);
        } finally {
            if ($uploadId !== null) {
                $this->uploads->delete($userId, $uploadId);
            }
        }
    }

    /**
     * Supprime définitivement un ancien mémoire importé et son PDF.
     */
    public function destroy(Memoire $memoire): RedirectResponse
    {
        $this->autoriserBibliothecaire();
        $this->verifierArchiveImportee($memoire);

        if ($memoire->fichier_pdf && Storage::disk('public')->exists($memoire->fichier_pdf)) {
            Storage::disk('public')->delete($memoire->fichier_pdf);
        }

        if ($memoire->fichier && Storage::disk('local')->exists($memoire->fichier)) {
            Storage::disk('local')->delete($memoire->fichier);
        }

        $memoire->delete();

        return back()->with('success', 'L’ancien mémoire et son fichier PDF ont été supprimés.');
    }

    private function trouverFiliere(?string $valeur): ?Filiere
    {
        $recherche = $this->normaliser($valeur);
        if ($recherche === '') {
            return null;
        }

        $filieres = Filiere::query()->get();

        return $filieres->first(function (Filiere $filiere) use ($recherche): bool {
            $nom = $this->normaliser($filiere->nom);
            $code = $this->normaliser($filiere->code);

            return $nom === $recherche
                || $code === $recherche
                || str_contains($recherche, $nom)
                || str_contains($nom, $recherche)
                || ($code !== '' && preg_match('/\b'.preg_quote($code, '/').'\b/u', $recherche) === 1);
        });
    }

    private function trouverAnneeAcademique(?string $valeur): ?AnneeAcademique
    {
        $recherche = $this->normaliser($valeur);
        if ($recherche === '') {
            return null;
        }

        $annees = AnneeAcademique::query()->get();

        return $annees->first(function (AnneeAcademique $annee) use ($recherche): bool {
            $libelle = $this->normaliser($annee->libelle);
            if ($libelle === '') {
                return false;
            }

            return $libelle === $recherche
                || str_contains($recherche, $libelle)
                || str_contains($libelle, $recherche);
        });
    }

    private function normaliser(?string $valeur): string
    {
        return preg_replace('/[^a-z0-9]/', '', mb_strtolower(trim((string) $valeur)));
    }

    private function autoriserBibliothecaire(): void
    {
        abort_unless(
            Auth::user()?->hasAnyRole(['admin', 'bibliothecaire']),
            403,
            'Action réservée au bibliothécaire ou à l’administrateur.'
        );
    }

    private function verifierArchiveImportee(Memoire $memoire): void
    {
        abort_unless(
            $memoire->estArchiveImportee(),
            403,
            'Seuls les anciens mémoires importés manuellement peuvent être modifiés ou supprimés ici.'
        );
    }

    private function stockerPdfImporte(
        Request $request,
        int $userId,
        string $titre,
        ?string $uploadId,
        ?int $total,
    ): string {
        $nomFichier = time().'_'.Str::slug(Str::limit($titre, 50) ?: 'memoire-archive').'.pdf';
        $cheminPublic = "memoires/{$nomFichier}";

        if ($uploadId !== null && $total !== null) {
            $cheminAssembleRelatif = "plagiat-uploads/{$userId}/{$uploadId}/archive.pdf";
            $localDisk = Storage::disk('local');
            $cheminTemp = ($localDisk->exists($cheminAssembleRelatif) && $localDisk->size($cheminAssembleRelatif) >= 1024)
                ? $localDisk->path($cheminAssembleRelatif)
                : $this->uploads->assemble($userId, $uploadId, 'archive', $total);
            $this->verifierSignaturePdf($cheminTemp);

            $contenu = fopen($cheminTemp, 'rb');
            if ($contenu === false) {
                throw new RuntimeException('Impossible de lire le fichier PDF assemblé.');
            }

            try {
                if (! Storage::disk('public')->put($cheminPublic, $contenu)) {
                    throw new RuntimeException('Impossible d’enregistrer le fichier PDF sur le disque public.');
                }
            } finally {
                fclose($contenu);
            }

            return $cheminPublic;
        }

        $fichier = $request->file('fichier_pdf');
        if (! $fichier) {
            throw new RuntimeException('Aucun fichier PDF fourni.');
        }

        $cheminEnregistre = $fichier->storeAs('memoires', $nomFichier, 'public');
        if ($cheminEnregistre === false) {
            throw new RuntimeException('Impossible d’enregistrer le fichier PDF.');
        }

        return $cheminEnregistre;
    }

    private function verifierSignaturePdf(string $chemin): void
    {
        $handle = fopen($chemin, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Le fichier PDF est illisible.');
        }

        try {
            $entete = fread($handle, 5);
        } finally {
            fclose($handle);
        }

        if ($entete !== '%PDF-') {
            throw new RuntimeException('Le fichier envoyé n’est pas un document PDF valide.');
        }
    }

    private function extraireTexteSansBloquer(string $cheminAbsolu, TextExtractor $extractor): ?string
    {
        try {
            return $extractor->extract($cheminAbsolu);
        } catch (Throwable $exception) {
            try {
                report($exception);
            } catch (Throwable) {
                // Ignore si le canal de log n'est pas accessible.
            }

            return null;
        }
    }
}
