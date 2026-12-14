<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memoire;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StatistiqueController extends Controller
{
    /**
     * Tableau de bord statistique des mémoires.
     *
     * Le chef de département ne voit que sa filière ; le bibliothécaire
     * et l'administrateur voient l'ensemble du fonds documentaire.
     */
    public function index(): View
    {
        $user = Auth::user();
        abort_unless(
            $user->hasAnyRole(['admin', 'chef_departement', 'bibliothecaire']),
            403,
            'Accès réservé à l’administration.'
        );

        $requete = Memoire::query();

        if ($user->hasRole('chef_departement')) {
            $requete->where('filiere_id', $user->filiere_id);
        }

        $parStatut = (clone $requete)
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $total = (int) $parStatut->sum();

        $indicateurs = [
            'total' => $total,
            'publies' => (int) ($parStatut['archive'] ?? 0),
            'attente_chef' => (int) ($parStatut['soumis'] ?? 0),
            'attente_biblio' => (int) ($parStatut['valide_chef_dep'] ?? 0),
            'rejetes' => (int) ($parStatut['rejete'] ?? 0),
            'taux_plagiat_moyen' => (clone $requete)->whereNotNull('taux_plagiat')->avg('taux_plagiat'),
        ];

        $parFiliere = (clone $requete)
            ->leftJoin('filieres', 'filieres.id', '=', 'memoires.filiere_id')
            ->selectRaw("COALESCE(filieres.nom, 'Filière non renseignée') as libelle, count(*) as total")
            ->groupBy('libelle')
            ->orderByDesc('total')
            ->get();

        $parAnnee = (clone $requete)
            ->selectRaw("COALESCE(NULLIF(annee, ''), 'Année non renseignée') as libelle, count(*) as total")
            ->groupBy('libelle')
            ->orderByDesc('total')
            ->get();

        $libellesStatut = [
            'soumis' => 'En attente du chef de département',
            'valide_chef_dep' => 'En attente du bibliothécaire',
            'archive' => 'Publiés au catalogue',
            'rejete' => 'Rejetés',
        ];

        $repartitionStatut = collect($libellesStatut)
            ->map(fn (string $libelle, string $statut) => [
                'libelle' => $libelle,
                'total' => (int) ($parStatut[$statut] ?? 0),
            ])
            ->values();

        return view('admin.statistiques', compact('indicateurs', 'parFiliere', 'parAnnee', 'repartitionStatut'));
    }
}
