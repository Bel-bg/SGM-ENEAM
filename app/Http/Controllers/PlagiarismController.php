<?php

namespace App\Http\Controllers;

use App\Models\Memoire;
use App\Services\Plagiarism\PlagiarismAnalyzer;
use App\Services\Plagiarism\TextExtractor;
use App\Services\Plagiarism\UploadAssembler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class PlagiarismController extends Controller
{
    public function __construct(private readonly UploadAssembler $uploads) {}
    public function index(Request $request): View
    {
        $user = Auth::user();
        $this->uploads->cleanupStale((int) $user->id);

        $corpusCount = Memoire::query()->whereNotNull('texte')->count();
        $memoireCible = $request->filled('memoire') ? Memoire::find($request->integer('memoire')) : null;

        if ($user->hasAnyRole(['admin', 'chef_departement', 'bibliothecaire'])) {
            return view('admin.plagiat.index', [
                'corpusCount' => $corpusCount,
                'memoireCible' => $memoireCible,
            ]);
        }

        return view('etudiant.plagiat.index', [
            'corpusCount' => $corpusCount,
            'memoireCible' => $memoireCible,
        ]);
    }

    public function analyzeExisting(
        Memoire $memoire,
        TextExtractor $extractor,
        PlagiarismAnalyzer $analyzer,
    ): JsonResponse {
        try {
            $chemin = $memoire->fichier_pdf && Storage::disk('public')->exists($memoire->fichier_pdf)
                ? Storage::disk('public')->path($memoire->fichier_pdf)
                : ($memoire->fichier && Storage::disk('local')->exists($memoire->fichier)
                    ? Storage::disk('local')->path($memoire->fichier)
                    : null);

            if (! $chemin) {
                return response()->json(['message' => 'Le fichier PDF de ce mémoire est introuvable.'], 404);
            }

            $submittedText = $extractor->extract($chemin);

            $references = Memoire::query()
                ->whereNotNull('texte')
                ->where('id', '!=', $memoire->id)
                ->orderBy('id')
                ->get()
                ->map(fn (Memoire $ref): array => [
                    'id' => $ref->id,
                    'titre' => (string) $ref->titre,
                    'auteur' => $ref->auteur,
                    'annee' => $ref->annee,
                    'filiere' => $ref->filiere,
                    'text' => (string) $ref->texte,
                ])
                ->all();

            $result = $analyzer->analyze($references, $submittedText);

            $score = $result['overall_score'] ?? $result['score'] ?? $result['percentage'] ?? null;
            if ($score !== null) {
                $memoire->update(['taux_plagiat' => $score]);
            }

            return response()->json($result);
        } catch (Throwable $exception) {
            report($exception);
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }


    /**
     * Receive one fragment of the submitted PDF. Chunked uploads keep large
     * theses below PHP's upload_max_filesize / post_max_size limits.
     */
    public function uploadChunk(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'uuid'],
            'slot' => ['required', Rule::in(['submitted'])],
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

    public function analyze(
        Request $request,
        TextExtractor $extractor,
        PlagiarismAnalyzer $analyzer,
    ): JsonResponse {
        $validated = $request->validate([
            'submitted_upload_id' => ['required', 'uuid'],
            'submitted_total' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $userId = (int) $request->user()->id;
        $uploadId = $validated['submitted_upload_id'];

        try {
            $submittedPath = $this->uploads->assemble(
                $userId,
                $uploadId,
                'submitted',
                (int) $validated['submitted_total'],
            );

            $submittedText = $extractor->extract($submittedPath);

            $references = Memoire::query()
                ->whereNotNull('texte')
                ->orderBy('id')
                ->get()
                ->map(fn (Memoire $memoire): array => [
                    'id' => $memoire->id,
                    'titre' => (string) $memoire->titre,
                    'auteur' => $memoire->auteur,
                    'annee' => $memoire->annee,
                    'filiere' => $memoire->filiere,
                    'text' => (string) $memoire->texte,
                ])
                ->all();

            $result = $analyzer->analyze($references, $submittedText);

            return response()->json($result);
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Une erreur inattendue est survenue pendant l’analyse. Réessaie avec un autre fichier.',
            ], 500);
        } finally {
            $this->uploads->delete($userId, $uploadId);
        }
    }

    public function fichier(Memoire $memoire): BinaryFileResponse
    {
        abort_unless(
            $memoire->fichier && Storage::disk('local')->exists($memoire->fichier),
            404,
            'Le fichier de ce mémoire est introuvable.',
        );

        return response()->file(Storage::disk('local')->path($memoire->fichier), [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
