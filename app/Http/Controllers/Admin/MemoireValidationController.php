<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memoire;
use App\Services\Plagiarism\TextExtractor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;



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
    /**
     * Action du Bibliothécaire (ou Admin) : Rendre public (archiver) ou masquer du catalogue
     */
    public function publierBibliothecaire(Request $request, Memoire $memoire, TextExtractor $extractor)
    {
        $user = Auth::user();
        abort_unless($user->hasAnyRole(['admin', 'bibliothecaire']), 403);

        $rendrePublic = $request->input('visibilite') === 'public';

        if ($rendrePublic) {
            $donneesPublication = ['statut' => 'archive'];

            // Indexation automatique dans la base anti-plagiat si le texte n'est pas encore extrait
            if (blank($memoire->texte) && $memoire->fichier_pdf && Storage::disk('public')->exists($memoire->fichier_pdf)) {
                try {
                    $cheminAbsolu = Storage::disk('public')->path($memoire->fichier_pdf);
                    $donneesPublication['texte'] = $extractor->extract($cheminAbsolu);
                } catch (Throwable $exception) {
                    report($exception);
                }
            }

            if (blank($memoire->auteur)) {
                $donneesPublication['auteur'] = $memoire->nomAuteur();
            }

            if (blank($memoire->getRawOriginal('filiere')) && $memoire->filiere_id) {
                $donneesPublication['filiere'] = $memoire->nomFiliere();
            }

            if (blank($memoire->annee)) {
                $donneesPublication['annee'] = $memoire->libelleAnnee() ?? date('Y');
            }

            $memoire->update($donneesPublication);

            return back()->with('status', 'Le mémoire est désormais public dans le catalogue et indexé dans la base anti-plagiat.');
        }

        // Si masqué du public : on le retire aussi du corpus actif (ou on repasse en valide_chef_dep)
        $memoire->update([
            'statut' => 'valide_chef_dep',
            'texte'  => null,
        ]);

        return back()->with('status', 'Le mémoire a été retiré du catalogue public.');
    }

    public function archives()
    {
        $memoires = Memoire::with(['etudiant', 'filiere', 'anneeAcademique'])
            ->where('statut', 'archive')
            ->latest()
            ->get();

        return view('admin.memoires.archives', compact('memoires'));
    }

    /**
     * Sert le document PDF d'un mémoire public (catalogue) ou accessible au personnel / auteur.
     */
    public function fichier(Memoire $memoire): BinaryFileResponse
    {
        $user = Auth::user();
        $estPublic = $memoire->statut === 'archive';
        $estPersonnel = $user?->hasAnyRole(['admin', 'chef_departement', 'bibliothecaire']) ?? false;
        $estProprietaire = $user && $memoire->etudiant_id !== null
            && ($memoire->etudiant_id === ($user->etudiant->id ?? $user->id));

        abort_unless($estPublic || $estPersonnel || $estProprietaire, 403, 'Accès non autorisé à ce document.');

        $cheminAbsolu = null;

        if ($memoire->fichier_pdf && Storage::disk('public')->exists($memoire->fichier_pdf)) {
            $cheminAbsolu = Storage::disk('public')->path($memoire->fichier_pdf);
        } elseif ($memoire->fichier && Storage::disk('local')->exists($memoire->fichier)) {
            $cheminAbsolu = Storage::disk('local')->path($memoire->fichier);
        }

        abort_if($cheminAbsolu === null, 404, 'Le fichier PDF de ce mémoire est introuvable.');

        return response()->file($cheminAbsolu, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
