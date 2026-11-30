<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')
<body>
    @include('includes.header')

    @section('page-title', 'Suivi de mon mémoire')
    @include('etudiant.includes.header')

    <main class="etudiant-dashboard-main">
        <div class="etudiant-dashboard-conteneur" style="max-width: 900px;">

            <!-- Retour au tableau de bord -->
            <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <a
                    href="{{ Route::has('etudiant.dashboard') ? route('etudiant.dashboard') : (Route::has('dashboard') ? route('dashboard') : url('/')) }}"
                    style="
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        text-decoration: none;
                        color: var(--bleu, #2342ae);
                        font-size: 14px;
                        font-weight: 600;
                    "
                >
                    <span> Retour au tableau de bord</span>
                </a>

                @if(Route::has('etudiant.upload'))
                    <a
                        href="{{ route('etudiant.upload') }}"
                        style="
                            background: var(--bleu-bouton, #2a52c0);
                            color: #ffffff;
                            text-decoration: none;
                            padding: 9px 16px;
                            border-radius: var(--rayon, 6px);
                            font-size: 13.5px;
                            font-weight: 600;
                        "
                    >
                        Nouveau dépôt
                    </a>
                @endif
            </div>

            @php
                $user = Auth::user();
                $etudiantId = $user->etudiant->id ?? $user->id;
                $listeMemoires = isset($memoires)
                    ? $memoires
                    : \App\Models\Memoire::with(['filiere', 'anneeAcademique', 'encadreur'])
                        ->where('etudiant_id', $etudiantId)
                        ->latest()
                        ->get();
            @endphp

            @if($listeMemoires->isEmpty())
                <section style="background: var(--fond-bandeau, #ffffff); border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 48px 24px; text-align: center;">
                    <h2 style="margin: 0 0 8px; font-size: 18px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                        Aucun mémoire déposé pour le moment
                    </h2>
                    <p style="margin: 0 0 22px; font-size: 14px; color: var(--texte-discret, #64738a);">
                        Vous n'avez pas encore soumis de document PDF sur la plateforme SGM-ENEAM.
                    </p>
                    @if(Route::has('etudiant.upload'))
                        <a
                            href="{{ route('etudiant.upload') }}"
                            style="
                                display: inline-block;
                                background: var(--bleu-bouton, #2a52c0);
                                color: #ffffff;
                                text-decoration: none;
                                padding: 11px 22px;
                                border-radius: var(--rayon, 6px);
                                font-size: 14px;
                                font-weight: 600;
                            "
                        >
                            Soumettre mon mémoire
                        </a>
                    @endif
                </section>
            @else
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    @foreach($listeMemoires as $memoire)
                        @php
                            $etape = match($memoire->statut) {
                                'soumis' => 1,
                                'en_correction' => 1,
                                'valide_encadreur' => 2,
                                'valide_chef_dep' => 2,
                                'soutenu', 'archive' => 3,
                                'rejete' => 0,
                                default => 1,
                            };

                            $badgeStyle = match($memoire->statut) {
                                'soumis' => ['bg' => '#1d4ed8', 'color' => '#ffffff', 'border' => '#1d4ed8', 'label' => 'Soumis — En attente du Chef de département'],
                                'en_correction' => ['bg' => '#b45309', 'color' => '#ffffff', 'border' => '#b45309', 'label' => 'Corrections demandées'],
                                'valide_encadreur' => ['bg' => '#0369a1', 'color' => '#ffffff', 'border' => '#0369a1', 'label' => 'Validé par l’encadreur'],
                                'valide_chef_dep' => ['bg' => '#854d0e', 'color' => '#ffffff', 'border' => '#854d0e', 'label' => 'Validé par le Chef de dép. — En attente de publication'],
                                'archive', 'soutenu' => ['bg' => '#166534', 'color' => '#ffffff', 'border' => '#166534', 'label' => 'Publié dans le catalogue ENEAM'],
                                'rejete' => ['bg' => '#991b1b', 'color' => '#ffffff', 'border' => '#991b1b', 'label' => 'Rejeté — Action requise'],
                                default => ['bg' => '#475569', 'color' => '#ffffff', 'border' => '#475569', 'label' => ucfirst($memoire->statut)],
                            };
                        @endphp

                        <section style="background: var(--fond-bandeau, #ffffff); border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 26px;">
                            
                            <!-- En-tête de la carte mémoire -->
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; padding-bottom: 18px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
                                <div style="max-width: 600px;">
                                    <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--texte-discret, #64738a); margin-bottom: 4px;">
                                        Déposé le {{ $memoire->created_at ? $memoire->created_at->format('d/m/Y à H:i') : '—' }}
                                        @if($memoire->anneeAcademique)
                                            • {{ $memoire->anneeAcademique->libelle ?? $memoire->anneeAcademique->annee ?? $memoire->anneeAcademique->nom ?? '' }}
                                        @endif
                                    </div>
                                    <h2 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--texte-titre, #242d3a); line-height: 1.35;">
                                        {{ $memoire->titre }}
                                    </h2>
                                </div>

                                <span style="
                                    display: inline-block;
                                    padding: 6px 12px;
                                    border-radius: 999px;
                                    font-size: 12.5px;
                                    font-weight: 700;
                                    background: {{ $badgeStyle['bg'] }};
                                    color: {{ $badgeStyle['color'] }};
                                    border: 1px solid {{ $badgeStyle['border'] }};
                                ">
                                    {{ $badgeStyle['label'] }}
                                </span>
                            </div>

                            <!-- Alerte si rejeté -->
                            @if($memoire->statut === 'rejete')
                                <div style="margin-top: 18px; background: #fef2f2; border: 1px solid #fecaca; border-left: 4px solid #dc2626; padding: 14px 16px; border-radius: var(--rayon, 6px);">
                                    <div style="font-size: 13.5px; font-weight: 700; color: #991b1b; margin-bottom: 4px;">
                                        Motif du rejet par le département :
                                    </div>
                                    <p style="margin: 0 0 10px; font-size: 13.5px; color: #7f1d1d;">
                                        {{ $memoire->commentaire_rejet ?? 'Veuillez corriger votre document et soumettre une nouvelle version.' }}
                                    </p>
                                    @if(Route::has('etudiant.upload'))
                                        <a href="{{ route('etudiant.upload') }}" style="font-size: 13px; font-weight: 700; color: #991b1b; text-decoration: underline;">
                                            Soumettre une version corrigée →
                                        </a>
                                    @endif
                                </div>
                            @else
                                <!-- Barre de progression des 3 étapes -->
                                <div style="margin-top: 22px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                                    <!-- Étape 1 -->
                                    <div style="padding: 12px 14px; border-radius: var(--rayon, 6px); border: 1px solid {{ $etape >= 2 ? '#2342ae' : 'var(--bordure-bandeau, #2342ae)' }}; background: {{ $etape >= 2 ? '#2342ae' : 'var(--fond-page, #f9fafb)' }};">
                                        <div style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: {{ $etape >= 1 ? '#ddd' : ' #ffffff' }};">
                                            Étape 1 • {{ $etape >= 1 ? 'Terminée' : 'En attente' }}
                                        </div>
                                        <div style="font-size: 13.5px; font-weight: 700; color: #ffffff; margin-top: 2px;">
                                            Dépôt étudiant
                                        </div>
                                    </div>

                                    <!-- Étape 2 -->
                                    <div style="padding: 12px 14px; border-radius: var(--rayon, 6px); border: 1px solid {{ $etape >= 2 ? '#2342ae' : 'var(--bordure-bandeau, #2342ae)' }}; background: {{ $etape >= 2 ? '#2342ae' : 'var(--fond-page, #f9fafb)' }};">
                                        <div style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: {{ $etape >= 2 ? '#ddd' : ' #ffffff' }};">
                                            Étape 2 • {{ $etape >= 2 ? 'Validée' : 'En cours' }}
                                        </div>
                                        <div style="font-size: 13.5px; font-weight: 700; color:  #ffffff; margin-top: 2px;">
                                            Validation Département
                                        </div>
                                    </div>

                                    <!-- Étape 3 -->
                                    <div style="padding: 12px 14px; border-radius: var(--rayon, 6px); border: 1px solid {{ $etape >= 3 ? '#166534' : 'var(--bordure-bandeau, #e9ecf7)' }}; background: {{ $etape >= 3 ? '#166534' : 'var(--fond-page, #f9fafb)' }};">
                                        <div style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: {{ $etape >= 3 ? '#ddd' : '#ffffff' }};">
                                            Étape 3 • {{ $etape >= 3 ? 'Publié' : 'En attente' }}
                                        </div>
                                        <div style="font-size: 13.5px; font-weight: 700; color: #ffffff; margin-top: 2px;">
                                            Diffusion Bibliothèque
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Métadonnées & Actions -->
                            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--bordure-bandeau, #e9ecf7); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                                <div style="display: flex; gap: 24px; flex-wrap: wrap; font-size: 13px; color: var(--texte, #3a4352);">
                                    <div>
                                        <span style="color: var(--texte-discret, #64738a);">Filière :</span>
                                        <strong>{{ $memoire->filiere->nom ?? '—' }}</strong>
                                    </div>
                                    <div>
                                        <span style="color: var(--texte-discret, #64738a);">Encadreur :</span>
                                        <strong>
                                            @if($memoire->encadreur)
                                                {{ $memoire->encadreur->prenom }} {{ $memoire->encadreur->name }}
                                            @elseif($memoire->encadreur_nom)
                                                {{ $memoire->encadreur_nom }}
                                            @else
                                                Non assigné
                                            @endif
                                        </strong>
                                    </div>
                                    @if(!is_null($memoire->taux_plagiat))
                                        <div>
                                            <span style="color: var(--texte-discret, #64738a);">Similitude :</span>
                                            <strong>{{ $memoire->taux_plagiat }} %</strong>
                                        </div>
                                    @endif
                                </div>

                                <div style="display: flex; gap: 10px; align-items: center;">
                                    @if($memoire->fichier_pdf)
                                        <a
                                            href="{{ asset('storage/' . $memoire->fichier_pdf) }}"
                                            target="_blank"
                                            style="
                                                padding: 8px 14px;
                                                border: 1px solid var(--separateur, #cad4e0);
                                                border-radius: var(--rayon, 6px);
                                                text-decoration: none;
                                                font-size: 13px;
                                                font-weight: 600;
                                                color: var(--texte-titre, #242d3a);
                                                background: #ffffff;
                                            "
                                        >
                                            Voir mon PDF
                                        </a>
                                    @endif

                                    @if($memoire->statut === 'archive')
                                        <a
                                            href="{{ route('catalogue-index') }}"
                                            style="
                                                padding: 8px 14px;
                                                border-radius: var(--rayon, 6px);
                                                text-decoration: none;
                                                font-size: 13px;
                                                font-weight: 600;
                                                color: #ffffff;
                                                background: var(--bleu-bouton, #2a52c0);
                                            "
                                        >
                                            Voir dans le catalogue
                                        </a>
                                    @endif
                                </div>
                            </div>

                        </section>
                    @endforeach
                </div>
            @endif

        </div>
    </main>

    @include('includes.footer')
</body>
</html>
