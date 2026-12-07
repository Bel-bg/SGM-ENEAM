<?php

namespace App\Http\Controllers\Publique;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use Illuminate\View\View;

class AccueilController extends Controller
{
    public function __invoke(): View
    {
        return view('accueil.index', [
            'memoires' => Memoire::publies()->with('filiere', 'anneeAcademique')->latest()->take(3)->get(),
            'stats' => [
                'memoires' => Memoire::publies()->count(),
                'filieres' => Filiere::count(),
                'departements' => 0,
                'annees' => AnneeAcademique::count(),
            ],
            'departements' => collect(),
            'filieres' => Filiere::orderBy('nom')->get(),
            'annees' => AnneeAcademique::latest()->get(),
        ]);
    }
}
