@extends('layouts.admin')

@section('title', 'Mémoires à valider | [SGM]-ENEAM')
@section('page-title', 'Mémoires à valider')
@section('page-subtitle', 'Examinez les dépôts soumis, consultez le document PDF et validez ou publiez les mémoires selon votre rôle.')

@section('content')
    @php
        $user = Auth::user();
        $isChefDep = $user->hasRole('chef_departement');
        $isBiblio = $user->hasRole('bibliothecaire');
        $isAdmin = $user->hasRole('admin');

        $nbEnAttenteChef = $memoires->where('statut', 'soumis')->count();
        $nbEnAttenteBiblio = $memoires->where('statut', 'valide_chef_dep')->count();
        $nbPublies = $memoires->where('statut', 'archive')->count();
    @endphp

    <!-- Indicateurs clés -->
    <div class="admin-stats-grille" style="margin-bottom: 24px;">
        @if($isChefDep || $isAdmin)
            <div class="admin-stat-carte">
                <p class="admin-stat-label">En attente (Chef de dép.)</p>
                <p class="admin-stat-valeur" style="color: var(--bleu, #2342ae);">{{ $nbEnAttenteChef }}</p>
            </div>
        @endif

        @if($isBiblio || $isAdmin)
            <div class="admin-stat-carte">
                <p class="admin-stat-label">Validés (En attente publication)</p>
                <p class="admin-stat-valeur" style="color: #d97706;">{{ $nbEnAttenteBiblio }}</p>
            </div>
        @endif

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Mémoires rendus publics</p>
            <p class="admin-stat-valeur" style="color: #16a34a;">{{ $nbPublies }}</p>
        </div>
    </div>

    <!-- Liste des mémoires à traiter -->
    <div class="admin-carte" style="background: var(--fond-bandeau, #ffffff); border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 24px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
            <div>
                <h2 style="font-size: 17px; font-weight: 700; color: var(--texte-titre, #242d3a); margin: 0;">
                    @if($isChefDep)
                        Dépôts de votre département à examiner
                    @elseif($isBiblio)
                        Mémoires validés par les départements
                    @else
                        Ensemble des mémoires du circuit de validation
                    @endif
                </h2>
                <p style="font-size: 13px; color: var(--texte-discret, #64738a); margin: 4px 0 0;">
                    Vérifiez le document PDF et le taux de similarité avant d'appliquer votre décision.
                </p>
            </div>

            <!-- Filtre rapide par statut -->
            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                <button type="button" class="sgm-filter-btn active" data-filter="all" style="padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: var(--rayon, 6px); border: 1px solid var(--bleu, #2342ae); background: var(--bleu, #2342ae); color: #ffffff; cursor: pointer;">
                    Tous ({{ $memoires->count() }})
                </button>
                <button type="button" class="sgm-filter-btn" data-filter="soumis" style="padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: var(--rayon, 6px); border: 1px solid var(--separateur, #cad4e0); background: #ffffff; color: var(--texte, #3a4352); cursor: pointer;">
                    À valider
                </button>
                <button type="button" class="sgm-filter-btn" data-filter="valide_chef_dep" style="padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: var(--rayon, 6px); border: 1px solid var(--separateur, #cad4e0); background: #ffffff; color: var(--texte, #3a4352); cursor: pointer;">
                    Prêts à publier
                </button>
                <button type="button" class="sgm-filter-btn" data-filter="archive" style="padding: 6px 12px; font-size: 12.5px; font-weight: 600; border-radius: var(--rayon, 6px); border: 1px solid var(--separateur, #cad4e0); background: #ffffff; color: var(--texte, #3a4352); cursor: pointer;">
                    Publics
                </button>
            </div>
        </div>

        @if($memoires->isEmpty())
            <div style="text-align: center; padding: 36px 16px; color: var(--texte-discret, #64738a); font-size: 14px;">
                Aucun mémoire en attente de validation pour le moment.
            </div>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 13.5px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--bordure-bandeau, #e9ecf7); color: var(--texte-discret, #64738a); font-size: 12px; text-transform: uppercase;">
                            <th style="padding: 12px 10px;">Étudiant &amp; Filière</th>
                            <th style="padding: 12px 10px;">Titre du mémoire</th>
                            <th style="padding: 12px 10px;">Document &amp; Plagiat</th>
                            <th style="padding: 12px 10px;">Statut</th>
                            <th style="padding: 12px 10px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($memoires as $memoire)
                            <tr class="sgm-memoire-row" data-statut="{{ $memoire->statut }}" style="border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7); vertical-align: top;">
                                <!-- Étudiant -->
                                <td style="padding: 14px 10px; min-width: 170px;">
                                    <div style="font-weight: 700; color: var(--texte-titre, #242d3a);">
                                        {{ strtoupper($memoire->etudiant->user->name ?? $memoire->etudiant->nom ?? 'Étudiant') }}
                                        {{ $memoire->etudiant->user->prenom ?? $memoire->etudiant->prenom ?? '' }}
                                    </div>
                                    <div style="font-size: 12px; color: var(--texte-discret, #64738a); margin-top: 2px;">
                                        Mat. : {{ $memoire->etudiant->matricule ?? 'N/A' }}
                                    </div>
                                    <div style="font-size: 12px; font-weight: 600; color: var(--bleu, #2342ae); margin-top: 2px;">
                                        {{ $memoire->filiere->nom ?? 'Filière #' . $memoire->filiere_id }}
                                    </div>
                                </td>

                                <!-- Titre & Mots-clés -->
                                <td style="padding: 14px 10px; max-width: 340px;">
                                    <div style="font-weight: 700; color: var(--texte-titre, #242d3a); line-height: 1.4;">
                                        {{ $memoire->titre }}
                                    </div>
                                    <div style="font-size: 12px; color: var(--texte-discret, #64738a); margin-top: 4px;">
                                        Mots-clés : {{ $memoire->mots_cles }}
                                    </div>
                                    @if($memoire->encadreur_nom || $memoire->encadreur)
                                        <div style="font-size: 12px; color: var(--texte, #3a4352); margin-top: 2px;">
                                            Encadreur : {{ $memoire->encadreur ? ($memoire->encadreur->prenom . ' ' . $memoire->encadreur->name) : $memoire->encadreur_nom }}
                                        </div>
                                    @endif
                                    <div style="font-size: 11.5px; color: var(--texte-discret, #64738a); margin-top: 4px;">
                                        Déposé le {{ $memoire->created_at?->format('d/m/Y à H:i') }}
                                    </div>
                                </td>

                                <!-- Lien PDF + Badge Taux de Plagiat -->
                                <td style="padding: 14px 10px; white-space: nowrap;">
                                    <div style="display: flex; flex-direction: column; gap: 6px; align-items: flex-start;">
                                        <a
                                            href="{{ asset('storage/' . $memoire->fichier_pdf) }}"
                                            target="_blank"
                                            style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; background: var(--fond-page, #f9fafb); border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); color: var(--texte-titre, #242d3a); text-decoration: none; font-size: 12.5px; font-weight: 600;"
                                        >
                                            <i class="bi bi-file-earmark-pdf" style="color: #dc2626;"></i>
                                            <span>Ouvrir PDF</span>
                                        </a>

                                        @if(!is_null($memoire->taux_plagiat))
                                            @php
                                                $taux = (float) $memoire->taux_plagiat;
                                                $plagiatBg = $taux >= 30 ? '#fee2e2' : ($taux >= 15 ? '#fef3c7' : '#dcfce7');
                                                $plagiatColor = $taux >= 30 ? '#991b1b' : ($taux >= 15 ? '#92400e' : '#166534');
                                            @endphp
                                            <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 999px; font-size: 11.5px; font-weight: 700; background: {{ $plagiatBg }}; color: {{ $plagiatColor }};">
                                                <i class="bi bi-shield-exclamation"></i>
                                                <span>Similarité : {{ number_format($taux, 1) }} %</span>
                                            </span>
                                        @else
                                            <span style="font-size: 11.5px; color: var(--texte-discret, #64738a);">
                                                Non analysé
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Badge Statut -->
                                <td style="padding: 14px 10px; white-space: nowrap;">
                                    @if($memoire->statut === 'soumis')
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #fef3c7; color: #92400e;">
                                            En attente Chef Dép.
                                        </span>
                                    @elseif($memoire->statut === 'valide_chef_dep')
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #dbeafe; color: #1e40af;">
                                            Validé (Attente Biblio)
                                        </span>
                                    @elseif($memoire->statut === 'archive')
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #dcfce7; color: #166534;">
                                            Public (Catalogue)
                                        </span>
                                    @elseif($memoire->statut === 'rejete')
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #fee2e2; color: #991b1b;">
                                            Rejeté
                                        </span>
                                    @else
                                        <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #f1f5f9; color: #475569;">
                                            {{ ucfirst($memoire->statut) }}
                                        </span>
                                    @endif
                                </td>

                                <!-- Actions selon rôle -->
                                <td style="padding: 14px 10px; text-align: right; white-space: nowrap;">
                                    <div style="display: inline-flex; gap: 8px; align-items: center; justify-content: flex-end; flex-wrap: wrap;">

                                        {{-- Raccourci Vérifier le taux de plagiat (avant validation) --}}
                                        @if(($isChefDep || $isAdmin) && $memoire->statut === 'soumis' && Route::has('plagiat.index'))
                                            <a
                                                href="{{ route('plagiat.index', ['memoire' => $memoire->id]) }}"
                                                style="
                                                    display: inline-flex;
                                                    align-items: center;
                                                    gap: 6px;
                                                    background: #fefce8;
                                                    color: #854d0e;
                                                    border: 1px solid #fde047;
                                                    padding: 6px 11px;
                                                    border-radius: var(--rayon, 6px);
                                                    font-size: 12.5px;
                                                    font-weight: 600;
                                                    text-decoration: none;
                                                "
                                                title="Lancer la détection de plagiat sur ce mémoire"
                                            >
                                                <i class="bi bi-shield-check"></i>
                                                <span>Vérifier le taux de plagiat</span>
                                            </a>
                                        @endif

                                        {{-- 1. Actions Chef de département (ou Admin) --}}
                                        @if(($isChefDep || $isAdmin) && $memoire->statut === 'soumis')
                                            <form method="POST" action="{{ route('admin.memoires.valider-chef', $memoire) }}" style="margin: 0;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="valider">
                                                <button type="submit" style="background: var(--bleu-bouton, #2a52c0); color: #ffffff; border: none; padding: 7px 12px; border-radius: var(--rayon, 6px); font-size: 12.5px; font-weight: 600; cursor: pointer;">
                                                    Valider
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                onclick="ouvrirModalRejet({{ $memoire->id }}, '{{ addslashes($memoire->titre) }}')"
                                                style="background: #ffffff; color: #dc2626; border: 1px solid #fecaca; padding: 6px 11px; border-radius: var(--rayon, 6px); font-size: 12.5px; font-weight: 600; cursor: pointer;"
                                            >
                                                Rejeter
                                            </button>
                                        @endif

                                        {{-- 2. Actions Bibliothécaire (ou Admin) --}}
                                        @if(($isBiblio || $isAdmin) && $memoire->statut === 'valide_chef_dep')
                                            <form method="POST" action="{{ route('admin.memoires.publier', $memoire) }}" style="margin: 0;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="visibilite" value="public">
                                                <button type="submit" style="background: #16a34a; color: #ffffff; border: none; padding: 7px 12px; border-radius: var(--rayon, 6px); font-size: 12.5px; font-weight: 600; cursor: pointer;">
                                                    Rendre public
                                                </button>
                                            </form>
                                        @elseif(($isBiblio || $isAdmin) && $memoire->statut === 'archive')
                                            <form method="POST" action="{{ route('admin.memoires.publier', $memoire) }}" style="margin: 0;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="visibilite" value="prive">
                                                <button type="submit" style="background: #ffffff; color: var(--texte, #3a4352); border: 1px solid var(--separateur, #cad4e0); padding: 6px 11px; border-radius: var(--rayon, 6px); font-size: 12.5px; font-weight: 600; cursor: pointer;">
                                                    Masquer du catalogue
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modale simple pour motif de rejet (Chef de département) -->
    <div id="sgm-rejet-modal" style="display: none; position: fixed; inset: 0; background: rgba(24, 30, 43, 0.55); z-index: 2000; align-items: center; justify-content: center; padding: 16px;">
        <div style="background: #ffffff; border-radius: var(--rayon, 6px); max-width: 460px; width: 100%; padding: 24px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);">
            <h3 style="margin: 0 0 8px; font-size: 16px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                Motif du rejet
            </h3>
            <p id="sgm-rejet-titre" style="margin: 0 0 14px; font-size: 13px; color: var(--texte-discret, #64738a);"></p>

            <form id="sgm-rejet-form" method="POST" action="">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="rejeter">

                <div style="margin-bottom: 16px;">
                    <label for="commentaire_rejet" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                        Observation à transmettre à l'étudiant
                    </label>
                    <textarea
                        id="commentaire_rejet"
                        name="commentaire_rejet"
                        rows="3"
                        required
                        placeholder="Ex : Veuillez corriger la page de garde ou le résumé avant de soumettre à nouveau."
                        style="width: 100%; padding: 10px; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 13.5px; background: #ffffff; color: var(--texte-titre, #242d3a); outline: none;"
                    ></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="fermerModalRejet()" style="padding: 8px 14px; border: 1px solid var(--separateur, #cad4e0); background: #ffffff; border-radius: var(--rayon, 6px); font-size: 13px; font-weight: 600; cursor: pointer;">
                        Annuler
                    </button>
                    <button type="submit" style="padding: 8px 14px; border: none; background: #dc2626; color: #ffffff; border-radius: var(--rayon, 6px); font-size: 13px; font-weight: 600; cursor: pointer;">
                        Confirmer le rejet
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Filtre par statut côté client
        document.querySelectorAll('.sgm-filter-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const filter = btn.getAttribute('data-filter');

                document.querySelectorAll('.sgm-filter-btn').forEach(function (b) {
                    b.style.background = '#ffffff';
                    b.style.color = '#3a4352';
                    b.style.borderColor = '#cad4e0';
                });
                btn.style.background = '#2342ae';
                btn.style.color = '#ffffff';
                btn.style.borderColor = '#2342ae';

                document.querySelectorAll('.sgm-memoire-row').forEach(function (row) {
                    if (filter === 'all' || row.getAttribute('data-statut') === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });

        // Gestion modale de rejet
        function ouvrirModalRejet(memoireId, titre) {
            const modal = document.getElementById('sgm-rejet-modal');
            const form = document.getElementById('sgm-rejet-form');
            const titreEl = document.getElementById('sgm-rejet-titre');

            form.action = '/administration/memoires/' + memoireId + '/valider-chef';
            titreEl.textContent = 'Mémoire : ' + titre;
            modal.style.display = 'flex';
        }

        function fermerModalRejet() {
            document.getElementById('sgm-rejet-modal').style.display = 'none';
        }
    </script>
@endsection
