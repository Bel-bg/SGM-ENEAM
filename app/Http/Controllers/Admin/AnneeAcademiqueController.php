<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AnneeAcademiqueController extends Controller
{
    public function index(Request $request): View
    {
        $this->autoriserAdmin();

        $annees = AnneeAcademique::query()->orderByDesc('libelle')->get();
        $anneeEnEdition = $request->filled('modifier')
            ? AnneeAcademique::find($request->integer('modifier'))
            : null;

        return view('admin.referentiel.annees', [
            'annees' => $annees,
            'anneeEnEdition' => $anneeEnEdition,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->autoriserAdmin();

        $validated = $request->validate([
            'libelle' => ['required', 'string', 'max:50', 'unique:annee_academiques,libelle'],
        ], [
            'libelle.required' => 'Le libellé de l’année académique est obligatoire.',
            'libelle.unique' => 'Cette année académique existe déjà.',
        ]);

        AnneeAcademique::create([
            'libelle' => trim($validated['libelle']),
        ]);

        return redirect()
            ->route('admin.annees.index')
            ->with('success', 'Année académique ajoutée avec succès.');
    }

    public function update(Request $request, AnneeAcademique $annee): RedirectResponse
    {
        $this->autoriserAdmin();

        $validated = $request->validate([
            'libelle' => [
                'required',
                'string',
                'max:50',
                Rule::unique('annee_academiques', 'libelle')->ignore($annee->id),
            ],
        ], [
            'libelle.required' => 'Le libellé de l’année académique est obligatoire.',
            'libelle.unique' => 'Cette année académique existe déjà.',
        ]);

        $annee->update([
            'libelle' => trim($validated['libelle']),
        ]);

        return redirect()
            ->route('admin.annees.index')
            ->with('success', 'Année académique mise à jour.');
    }

    public function destroy(AnneeAcademique $annee): RedirectResponse
    {
        $this->autoriserAdmin();

        try {
            $annee->delete();
        } catch (Throwable) {
            return redirect()
                ->route('admin.annees.index')
                ->withErrors(['annee' => 'Cette année académique est utilisée par des mémoires. Elle ne peut pas être supprimée.']);
        }

        return redirect()
            ->route('admin.annees.index')
            ->with('success', 'Année académique supprimée.');
    }

    private function autoriserAdmin(): void
    {
        abort_unless(
            Auth::user()?->hasRole('admin'),
            403,
            'Action réservée à l’administrateur.'
        );
    }
}
