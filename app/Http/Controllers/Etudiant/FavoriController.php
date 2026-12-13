<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Favori;
use App\Models\Memoire;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FavoriController extends Controller
{
    /**
     * Affiche la liste des mémoires ajoutés en favoris par l'étudiant connecté.
     */
    public function index(): View
    {
        $user = Auth::user();
        abort_unless($user && $user->hasRole('etudiant'), 403, 'Accès réservé aux étudiants.');

        $favoris = $user->memoiresFavoris()
            ->with(['etudiant.user', 'filiere', 'anneeAcademique'])
            ->where('statut', 'archive')
            ->orderByDesc('favoris.created_at')
            ->get();

        return view('etudiant.favoris', compact('favoris'));
    }

    /**
     * Ajoute ou retire un mémoire des favoris de l'étudiant connecté.
     */
    public function toggle(Request $request, Memoire $memoire): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user && $user->hasRole('etudiant'), 403, 'Seuls les étudiants peuvent gérer des favoris.');
        abort_unless($memoire->statut === 'archive', 404, 'Ce mémoire n’est pas disponible dans le catalogue.');

        $existant = Favori::query()
            ->where('user_id', $user->id)
            ->where('memoire_id', $memoire->id)
            ->first();

        if ($existant) {
            $existant->delete();
            $estFavori = false;
            $message = 'Mémoire retiré de vos favoris.';
        } else {
            Favori::create([
                'user_id' => $user->id,
                'memoire_id' => $memoire->id,
            ]);
            $estFavori = true;
            $message = 'Mémoire ajouté à vos favoris.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'favori' => $estFavori,
                'message' => $message,
                'total' => $user->favoris()->count(),
            ]);
        }

        return back()->with('status', $message);
    }
}
