@extends('layouts.admin')

@section('title', 'Années académiques | [SGM]-ENEAM')
@section('page-title', 'Gestion des années académiques')
@section('page-subtitle', 'Ajoutez, modifiez ou supprimez les années académiques proposées aux étudiants et à l’import.')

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
                {{ $anneeEnEdition ? 'Modifier l’année académique' : 'Ajouter une année académique' }}
            </h2>
        </div>

        @if ($anneeEnEdition)
            <form method="POST" action="{{ route('admin.annees.update', $anneeEnEdition->id) }}">
                @csrf
                @method('PATCH')
                <div style="margin-bottom: 20px; max-width: 420px;">
                    <label for="edit-libelle" class="connexion-label">Libellé <span style="color: #dc2626;">*</span></label>
                    <input type="text" id="edit-libelle" name="libelle" maxlength="50" class="connexion-input"
                           value="{{ old('libelle', $anneeEnEdition->libelle) }}" placeholder="Ex. : 2026 - 2027" required>
                </div>
                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="connexion-bouton" style="max-width: 240px;">Enregistrer les modifications</button>
                    <a href="{{ route('admin.annees.index') }}" style="font-size: 13px; font-weight: 600; color: var(--texte-discret, #64738a); text-decoration: none;">Annuler</a>
                </div>
            </form>
        @else
            <form method="POST" action="{{ route('admin.annees.store') }}">
                @csrf
                <div style="margin-bottom: 20px; max-width: 420px;">
                    <label for="libelle" class="connexion-label">Libellé <span style="color: #dc2626;">*</span></label>
                    <input type="text" id="libelle" name="libelle" maxlength="50" class="connexion-input"
                           value="{{ old('libelle') }}" placeholder="Ex. : 2026 - 2027" required>
                </div>
                <button type="submit" class="connexion-bouton" style="max-width: 240px;">Ajouter l’année</button>
            </form>
        @endif
    </div>

    <div class="admin-carte" style="overflow-x: auto;">
        <h2 style="font-size: 16px; font-weight: 700; margin: 0 0 16px; color: var(--texte-titre, #242d3a);">
            Années académiques ({{ $annees->count() }})
        </h2>

        @if ($annees->isEmpty())
            <p style="margin: 0; font-size: 13.5px; color: var(--texte-discret, #64738a); padding: 16px 0;">
                Aucune année académique enregistrée pour le moment.
            </p>
        @else
            <table style="width: 100%; border-collapse: collapse; font-size: 13.5px; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--bordure-bandeau, #e9ecf7); color: var(--texte-discret, #64738a); font-size: 12px; text-transform: uppercase;">
                        <th style="padding: 12px 10px;">Libellé</th>
                        <th style="padding: 12px 10px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($annees as $annee)
                        <tr style="border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
                            <td style="padding: 12px 10px; font-weight: 700; color: var(--texte-titre, #242d3a);">{{ $annee->libelle }}</td>
                            <td style="padding: 12px 10px; text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="{{ route('admin.annees.index', ['modifier' => $annee->id]) }}"
                                       style="background: #ffffff; color: var(--texte, #3a4352); border: 1px solid var(--separateur, #cad4e0); padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;">
                                        Modifier
                                    </a>
                                    <form method="POST" action="{{ route('admin.annees.destroy', $annee->id) }}" style="margin: 0;"
                                          onsubmit="return confirm('Supprimer cette année académique ?')">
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
