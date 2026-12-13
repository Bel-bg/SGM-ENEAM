@extends('layouts.admin')

@section('title', 'Tableau de bord Administration | [SGM]-ENEAM')
@section('page-title', 'Vue d’ensemble')

@section('content')
    <!-- Indicateurs clés -->
    <div class="admin-stats-grille">
        <div class="admin-stat-carte">
            <p class="admin-stat-label">Étudiants enregistrés</p>
            <p class="admin-stat-valeur">{{ \App\Models\Etudiant::count() }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Personnel Administration</p>
            <p class="admin-stat-valeur">
                {{ \App\Models\User::whereHas('roles', fn($q) => $q->whereIn('nom', ['admin', 'chef_departement', 'bibliothecaire']))->count() }}
            </p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Mémoires publiés</p>
            <p class="admin-stat-valeur" style="color: var(--bleu, #2342ae);">
                {{ \App\Models\Memoire::where('statut', 'archive')->count() }}
            </p>
        </div>
    </div>

    <!-- Bloc de bienvenue / Actions rapides -->
    <div class="admin-carte">
        <h2 style="font-size: 18px; font-weight: 700; margin: 0 0 10px;">
            Bienvenue, {{ Auth::user()->prenom ?? Auth::user()->name }}
        </h2>
        <p style="font-size: 14px; color: var(--texte-discret); margin: 0 0 18px;">
            Utilisez le menu latéral à gauche pour gérer les mémoires, valider les dépôts ou administrer les accès du personnel de l'ENEAM.
        </p>

        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            @if(Auth::user()->hasAnyRole(['bibliothecaire', 'admin']))
                <a
                    href="{{ route('admin.archives.create') }}"
                    style="background: var(--bleu-bouton, #2a52c0); color: #ffffff; padding: 9px 16px; border-radius: var(--rayon, 6px); font-size: 13.5px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;"
                >
                    <i class="bi bi-cloud-arrow-up"></i>
                    <span>Importer un ancien mémoire</span>
                </a>
            @endif

            <a
                href="{{ route('admin.memoires.index') }}"
                style="background: #ffffff; color: var(--texte-titre, #242d3a); border: 1px solid var(--separateur, #cad4e0); padding: 9px 16px; border-radius: var(--rayon, 6px); font-size: 13.5px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;"
            >
                <i class="bi bi-journal-check"></i>
                <span>Mémoires à valider</span>
            </a>

            <a
                href="{{ route('admin.memoires.archives') }}"
                style="background: #ffffff; color: var(--texte-titre, #242d3a); border: 1px solid var(--separateur, #cad4e0); padding: 9px 16px; border-radius: var(--rayon, 6px); font-size: 13.5px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;"
            >
                <i class="bi bi-archive"></i>
                <span>Archives publiées</span>
            </a>
        </div>
    </div>
@endsection
