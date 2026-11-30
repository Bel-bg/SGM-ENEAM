<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memoire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemoireValidationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Memoire::with(['etudiant', 'filiere', 'anneeAcademique'])->latest();

        if ($user->hasRole('chef_departement')) {
            // Uniquement les mémoires de la filière du chef de département
            $query->where('filiere_id', $user->filiere_id);
        } elseif ($user->hasRole('bibliothecaire')) {
            // Uniquement ceux validés par le chef de département (ou déjà publiés/archivés)
            $query->whereIn('statut', ['valide_chef_dep', 'archive']);
        }
        // Si 'admin', pas de restriction : il voit tout

        $memoires = $query->get();

return view('admin.memoires.a-valider', compact('memoires'));
    }

    /**
     * Action du Chef de département (ou Admin) : Valider ou Rejeter le mémoire
     */
    public function validerChefDep(Request $request, Memoire $memoire)
    {
        $user = Auth::user();
        abort_unless($user->hasAnyRole(['admin', 'chef_departement']), 403);

        if ($user->hasRole('chef_departement') && $memoire->filiere_id !== $user->filiere_id) {
            abort(403, 'Ce mémoire n’appartient pas à votre département.');
        }

        if ($request->input('action') === 'rejeter') {
            $memoire->update([
                'statut' => 'rejete',
                'commentaire_rejet' => $request->input('commentaire_rejet', 'Rejeté par le chef de département.'),
            ]);

            return back()->with('status', 'Le mémoire a été rejeté et renvoyé à l’étudiant.');
        }

        $memoire->update([
            'statut' => 'valide_chef_dep',
            'commentaire_rejet' => null,
        ]);

        return back()->with('status', 'Mémoire validé et transmis au bibliothécaire.');
    }

    /**
     * Action du Bibliothécaire (ou Admin) : Rendre public (archiver) ou masquer du catalogue
     */
    public function publierBibliothecaire(Request $request, Memoire $memoire)
    {
        $user = Auth::user();
        abort_unless($user->hasAnyRole(['admin', 'bibliothecaire']), 403);

        $nouveauStatut = $request->input('visibilite') === 'public' ? 'archive' : 'valide_chef_dep';
        $memoire->update(['statut' => $nouveauStatut]);

        $message = $nouveauStatut === 'archive'
            ? 'Le mémoire est désormais public dans le catalogue ENEAM.'
            : 'Le mémoire a été retiré du catalogue public.';

        return back()->with('status', $message);
    }
    public function archives()
{
    $memoires = Memoire::with(['etudiant', 'filiere', 'anneeAcademique'])
        ->where('statut', 'archive')
        ->latest()
        ->get();

    return view('admin.memoires.archives', compact('memoires'));
}

}
