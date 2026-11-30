<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memoire;
use App\Services\Plagiarism\TextExtractor;
use App\Services\Plagiarism\UploadAssembler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class MemoireController extends Controller
{
    public function __construct(private readonly UploadAssembler $uploads) {}

    public function index(): View
    {
        $this->uploads->cleanupStale((int) request()->user()->id);

        $memoires = Memoire::query()
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.memoires.index', [
            'memoires' => $memoires,
            'corpusCount' => Memoire::query()->whereNotNull('texte')->count(),
        ]);
    }

    public function uploadChunk(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'uuid'],
            'slot' => ['required', Rule::in(['corpus'])],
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

    public function store(Request $request, TextExtractor $extractor): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'uuid'],
            'total' => ['required', 'integer', 'min:1', 'max:500'],
            'titre' => ['required', 'string', 'max:255'],
            'auteur' => ['required', 'string', 'max:255'],
            'annee' => ['nullable', 'string', 'max:20'],
            'filiere' => ['nullable', 'string', 'max:255'],
        ]);

        $userId = (int) $request->user()->id;
        $uploadId = $validated['upload_id'];

        try {
            $path = $this->uploads->assemble($userId, $uploadId, 'corpus', (int) $validated['total']);

            $text = $extractor->extract($path);
            $fichier = "memoires/{$uploadId}.pdf";

            Storage::disk('local')->put($fichier, (string) file_get_contents($path));

            $memoire = Memoire::query()->create([
                'titre' => $validated['titre'],
                'auteur' => $validated['auteur'],
                'annee' => $validated['annee'] ?? null,
                'filiere' => $validated['filiere'] ?? null,
                'fichier' => $fichier,
                'texte' => $text,
            ]);

            return response()->json([
                'message' => 'Mémoire ajouté à la base de comparaison.',
                'memoire' => [
                    'id' => $memoire->id,
                    'titre' => $memoire->titre,
                    'auteur' => $memoire->auteur,
                    'annee' => $memoire->annee,
                    'filiere' => $memoire->filiere,
                ],
            ], 201);
        } catch (InvalidArgumentException|RuntimeException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Impossible d’enregistrer ce mémoire. Réessaie avec un autre fichier.',
            ], 500);
        } finally {
            $this->uploads->delete($userId, $uploadId);
        }
    }

    public function destroy(Memoire $memoire): JsonResponse
    {
        if ($memoire->fichier) {
            Storage::disk('local')->delete($memoire->fichier);
        }

        $memoire->delete();

        return response()->json(['message' => 'Mémoire retiré de la base de comparaison.']);
    }
}
