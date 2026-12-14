@extends('layouts.admin')

@section('title', 'Statistiques des mémoires | [SGM]-ENEAM')
@section('page-title', 'Statistiques des mémoires')
@section('page-subtitle', 'Suivez le volume, l’avancement et la qualité des mémoires du fonds documentaire.')

@section('content')
    @php
        $total = $indicateurs['total'];
        $pourcentage = fn (int $valeur) => $total > 0 ? round(($valeur / $total) * 100, 1) : 0;
    @endphp

    <!-- Indicateurs clés -->
    <div class="admin-stats-grille">
        <div class="admin-stat-carte">
            <p class="admin-stat-label">Total des mémoires</p>
            <p class="admin-stat-valeur">{{ $total }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Publiés au catalogue</p>
            <p class="admin-stat-valeur" style="color: #166534;">{{ $indicateurs['publies'] }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">En attente du bibliothécaire</p>
            <p class="admin-stat-valeur" style="color: #d97706;">{{ $indicateurs['attente_biblio'] }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">En attente du chef de département</p>
            <p class="admin-stat-valeur" style="color: var(--bleu, #2342ae);">{{ $indicateurs['attente_chef'] }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Rejetés</p>
            <p class="admin-stat-valeur" style="color: #b91c1c;">{{ $indicateurs['rejetes'] }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Taux de plagiat moyen</p>
            <p class="admin-stat-valeur">
                {{ $indicateurs['taux_plagiat_moyen'] !== null ? number_format((float) $indicateurs['taux_plagiat_moyen'], 1, ',', ' ').' %' : '—' }}
            </p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
        <!-- Répartition par filière -->
        <div class="admin-carte">
            <h2 style="margin: 0 0 16px; font-size: 16px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                Mémoires par filière
            </h2>

            @forelse($parFiliere as $ligne)
                <div style="margin-bottom: 14px;">
                    <div style="display: flex; justify-content: space-between; gap: 10px; font-size: 13.5px; margin-bottom: 5px;">
                        <span style="color: var(--texte, #3a4352);">{{ $ligne->libelle }}</span>
                        <strong style="color: var(--texte-titre, #242d3a);">{{ $ligne->total }}</strong>
                    </div>
                    <div style="height: 7px; background: var(--fond-page, #f9fafb); border-radius: 4px; overflow: hidden;">
                        <div style="width: {{ $total > 0 ? round(($ligne->total / $total) * 100, 1) : 0 }}%; height: 100%; background: var(--bleu, #2342ae);"></div>
                    </div>
                </div>
            @empty
                <p style="font-size: 13.5px; color: var(--texte-discret, #64738a); margin: 0;">Aucun mémoire enregistré.</p>
            @endforelse
        </div>

        <!-- Répartition par statut -->
        <div class="admin-carte">
            <h2 style="margin: 0 0 16px; font-size: 16px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                Répartition par statut
            </h2>

            <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
                <tbody>
                    @foreach($repartitionStatut as $ligne)
                        <tr style="border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
                            <td style="padding: 9px 0; color: var(--texte, #3a4352);">{{ $ligne['libelle'] }}</td>
                            <td style="padding: 9px 0; text-align: right; font-weight: 700; color: var(--texte-titre, #242d3a);">{{ $ligne['total'] }}</td>
                            <td style="padding: 9px 0; text-align: right; width: 70px; color: var(--texte-discret, #64738a);">{{ $pourcentage($ligne['total']) }} %</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Répartition par année -->
        <div class="admin-carte">
            <h2 style="margin: 0 0 16px; font-size: 16px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                Mémoires par année académique
            </h2>

            <table style="width: 100%; border-collapse: collapse; font-size: 13.5px;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 0 0 9px; font-size: 11.5px; letter-spacing: 0.04em; text-transform: uppercase; color: var(--texte-discret, #64738a);">Année</th>
                        <th style="text-align: right; padding: 0 0 9px; font-size: 11.5px; letter-spacing: 0.04em; text-transform: uppercase; color: var(--texte-discret, #64738a);">Mémoires</th>
                        <th style="text-align: right; padding: 0 0 9px; font-size: 11.5px; letter-spacing: 0.04em; text-transform: uppercase; color: var(--texte-discret, #64738a);">Part</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parAnnee as $ligne)
                        <tr style="border-top: 1px solid var(--bordure-bandeau, #e9ecf7);">
                            <td style="padding: 9px 0; color: var(--texte, #3a4352);">{{ $ligne->libelle }}</td>
                            <td style="padding: 9px 0; text-align: right; font-weight: 700; color: var(--texte-titre, #242d3a);">{{ $ligne->total }}</td>
                            <td style="padding: 9px 0; text-align: right; color: var(--texte-discret, #64738a);">{{ $pourcentage($ligne->total) }} %</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="padding: 9px 0; color: var(--texte-discret, #64738a);">Aucun mémoire enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
