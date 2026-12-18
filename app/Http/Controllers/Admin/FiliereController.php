<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class FiliereController extends Controller
{
    public function index(Request $request): View
    {
        $this->autoriserAdmin();

        $filieres = Filiere::query()->orderBy('nom')->get();
        $filiereEnEdition = $request->filled('modifier')
            ? Filiere::find($request->integer('modifier'))
            : null;

        return view('admin.referentiel.filieres', [
            'filieres' => $filieres,
            'filiereEnEdition' => $filiereEnEdition,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->autoriserAdmin();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:filieres,code'],
            'nom' => ['required', 'string', 'max:255', 'unique:filieres,nom'],
        ], [
            'code.unique' => 'Ce code de filière existe déjà.',
            'nom.unique' => 'Cette filière existe déjà.',
        ]);

        Filiere::create([
            'code' => mb_strtoupper(trim($validated['code'])),
            'nom' => trim($validated['nom']),
        ]);

        return redirect()
            ->route('admin.filieres.index')
            ->with('success', 'Filière ajoutée avec succès.');
    }

    public function update(Request $request, Filiere $filiere): RedirectResponse
    {
        $this->autoriserAdmin();

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('filieres', 'code')->ignore($filiere->id),
            ],
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('filieres', 'nom')->ignore($filiere->id),
            ],
        ], [
            'code.unique' => 'Ce code de filière existe déjà.',
            'nom.unique' => 'Cette filière existe déjà.',
        ]);

        $filiere->update([
            'code' => mb_strtoupper(trim($validated['code'])),
            'nom' => trim($validated['nom']),
        ]);

        return redirect()
            ->route('admin.filieres.index')
            ->with('success', 'Filière mise à jour.');
    }

    public function destroy(Filiere $filiere): RedirectResponse
    {
        $this->autoriserAdmin();

        try {
            $filiere->delete();
        } catch (Throwable) {
            return redirect()
                ->route('admin.filieres.index')
                ->withErrors(['filiere' => 'Cette filière est utilisée par des étudiants ou des mémoires. Elle ne peut pas être supprimée.']);
        }

        return redirect()
            ->route('admin.filieres.index')
            ->with('success', 'Filière supprimée.');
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
