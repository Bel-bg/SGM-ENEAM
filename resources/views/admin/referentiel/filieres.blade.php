@extends('layouts.admin')

@section('title', 'Filières | [SGM]-ENEAM')
@section('page-title', 'Gestion des filières')
@section('page-subtitle', 'Ajoutez, modifiez ou supprimez les filières de l’ENEAM.')

@section('content')
    @if ($errors->any())
        <div style="margin-bottom: 18px; padding: 12px 16px; background: #fef2f2; border-left: 4px solid #dc2626; border-radius: var(--rayon, 6px); color: #991b1b; font-size: 13.5px;">
            <strong style="display: block; margin-bottom: 4px;">Veuillez corriger les erreurs suivantes :</strong>
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-carte" style="margin-bottom: 28px;">
        <div style="margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
            <h2 style="font-size: 17px; font-weight: 700; color: var(--texte-titre, #242d3a); margin: 0;">
                {{ $filiereEnEdition ? 'Modifier la filière' : 'Ajouter une filière' }}
            </h2>
        </div>

        @if ($filiereEnEdition)
            <form method="POST" action="{{ route('admin.filieres.update', $filiereEnEdition->id) }}">
                @csrf
                @method('PATCH')
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label for="edit-code" class="connexion-label">Code <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="edit-code" name="code" maxlength="20" class="connexion-input"
                               value="{{ old('code', $filiereEnEdition->code) }}" required>
                    </div>
                    <div>
                        <label for="edit-nom" class="connexion-label">Nom de la filière <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="edit-nom" name="nom" maxlength="255" class="connexion-input"
                               value="{{ old('nom', $filiereEnEdition->nom) }}" required>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="connexion-bouton" style="max-width: 240px;">Enregistrer les modifications</button>
                    <a href="{{ route('admin.filieres.index') }}" style="font-size: 13px; font-weight: 600; color: var(--texte-discret, #64738a); text-decoration: none;">Annuler</a>
                </div>
            </form>
        @else
            <form method="POST" action="{{ route('admin.filieres.store') }}">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label for="code" class="connexion-label">Code <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="code" name="code" maxlength="20" class="connexion-input"
                               value="{{ old('code') }}" placeholder="Ex. : IG" required>
                    </div>
                    <div>
                        <label for="nom" class="connexion-label">Nom de la filière <span style="color: #dc2626;">*</span></label>
                        <input type="text" id="nom" name="nom" maxlength="255" class="connexion-input"
                               value="{{ old('nom') }}" placeholder="Ex. : Informatique de Gestion" required>
                    </div>
                </div>
                <button type="submit" class="connexion-bouton" style="max-width: 240px;">Ajouter la filière</button>
            </form>
        @endif
    </div>

    <div class="admin-carte" style="overflow-x: auto;">
        <h2 style="font-size: 16px; font-weight: 700; margin: 0 0 16px; color: var(--texte-titre, #242d3a);">
            Filières ({{ $filieres->count() }})
        </h2>

        @if ($filieres->isEmpty())
            <p style="margin: 0; font-size: 13.5px; color: var(--texte-discret, #64738a); padding: 16px 0;">
                Aucune filière enregistrée pour le moment.
            </p>
        @else
            <table style="width: 100%; border-collapse: collapse; font-size: 13.5px; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--bordure-bandeau, #e9ecf7); color: var(--texte-discret, #64738a); font-size: 12px; text-transform: uppercase;">
                        <th style="padding: 12px 10px;">Code</th>
                        <th style="padding: 12px 10px;">Nom</th>
                        <th style="padding: 12px 10px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($filieres as $filiere)
                        <tr style="border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
                            <td style="padding: 12px 10px; font-weight: 700; color: var(--texte-titre, #242d3a);">{{ $filiere->code }}</td>
                            <td style="padding: 12px 10px;">{{ $filiere->nom }}</td>
                            <td style="padding: 12px 10px; text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="{{ route('admin.filieres.index', ['modifier' => $filiere->id]) }}"
                                       style="background: #ffffff; color: var(--texte, #3a4352); border: 1px solid var(--separateur, #cad4e0); padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;">
                                        Modifier
                                    </a>
                                    <form method="POST" action="{{ route('admin.filieres.destroy', $filiere->id) }}" style="margin: 0;"
                                          onsubmit="return confirm('Supprimer cette filière ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
