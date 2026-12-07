<?php

namespace App\Http\Controllers\Bibliothecaire;

use App\Http\Controllers\Controller;
use App\Models\Memoire;
use Illuminate\View\View;

class TableauDeBordController extends Controller
{
    public function __invoke(): View
    {
        $compteurs = Memoire::query()
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        return view('bibliothecaire.dashboard.index', [
            'compteurs' => $compteurs,
            'aVerifier' => Memoire::where('statut', 'depose')
                ->with('filiere')
                ->oldest()
                ->take(6)
                ->get(),
        ]);
    }
}
