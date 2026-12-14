@php
    $etudiantId = Auth::user()->etudiant?->id;
    $dernierMemoire = $etudiantId
        ? \App\Models\Memoire::where('etudiant_id', $etudiantId)->latest()->first()
        : null;

    $statutLibelle = match($dernierMemoire->statut ?? null) {
        'soumis'           => 'Statut : Soumis (en attente du département)',
        'en_correction'    => 'Statut : En cours de correction',
        'valide_encadreur' => 'Statut : Validé par l’encadreur',
        'valide_chef_dep'  => 'Statut : Validé par le département',
        'soutenu'          => 'Statut : Soutenu',
        'archive'          => 'Statut : Publié dans le catalogue',
        'rejete'           => 'Statut : Rejeté - Action requise',
        default            => 'Consultez le statut et les impressions',
    };
    $nbFavoris = Auth::user()->favoris()->count();
@endphp

<!-- Grille des modules SGM-ENEAM -->
<div class="etudiant-grille">

    <!-- Carte 1 : Mon mémoire -->
    <section class="etudiant-carte">
        <div class="etudiant-carte-haut">
            <div class="etudiant-icone icone-bleu">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/>
                </svg>
            </div>
            <div>
                <h2 class="etudiant-carte-titre">Mon mémoire</h2>
                <p class="etudiant-carte-desc">Déposez votre thème, vos versions et suivez l'avancement de validation.</p>
            </div>
        </div>

        <div class="etudiant-carte-liens">
            <a href="{{ route('etudiant.upload') }}" class="etudiant-lien-item">
                <div>
                    <strong>Soumettre un mémoire</strong>
                    <span>Déposez le document PDF et les informations du sujet</span>
                </div>
                <span class="etudiant-fleche">
                    <svg xmlns="http://w3.org" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                    </svg>
                </span>
            </a>

            <a href="{{ route('etudiant.suivi') }}" class="etudiant-lien-item">
                <div>
                    <strong>Suivi & Statistiques</strong>
                    <span>{{ $statutLibelle }}</span>
                </div>
                <span class="etudiant-fleche">
                    <svg xmlns="http://w3.org" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                    </svg>
                </span>
            </a>
        </div>
    </section>

    <!-- Carte 2 : Bibliothèque & Favoris -->
    <section class="etudiant-carte">
        <div class="etudiant-carte-haut">
            <div class="etudiant-icone icone-violet">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17 3H7c-1.1 0-2 .9-2 2v16l7-3 7 3V5c0-1.1-.9-2-2-2z"/>
                </svg>
            </div>
            <div>
                <h2 class="etudiant-carte-titre">Bibliothèque & Favoris</h2>
                <p class="etudiant-carte-desc">Explorez les anciens mémoires de l'ENEAM et gérez vos favoris.</p>
            </div>
        </div>

        <div class="etudiant-carte-liens">
            <a href="{{ route('catalogue-index') }}" class="etudiant-lien-item">
                <div>
                    <strong>Consulter le catalogue</strong>
                    <span>Recherchez par filière, année académique ou mot-clé</span>
                </div>
                <span class="etudiant-fleche">
                    <svg xmlns="http://w3.org" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                    </svg>
                </span>
            </a>

            <a href="{{ route('etudiant.favoris') }}" class="etudiant-lien-item">
                <div>
                    <strong>Mes mémoires favoris</strong>
                    <span>{{ $nbFavoris }} {{ $nbFavoris > 1 ? 'mémoires sauvegardés' : 'mémoire sauvegardé' }}</span>
                </div>
                <span class="etudiant-fleche">
                    <svg xmlns="http://w3.org" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                    </svg>
                </span>
            </a>
        </div>
    </section>

    <!-- Carte 3 : Test de Plagiat -->
    <section class="etudiant-carte">
        <div class="etudiant-carte-haut">
            <div class="etudiant-icone icone-cyan">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                </svg>
            </div>
            <div>
                <h2 class="etudiant-carte-titre">Test de Plagiat</h2>
                <p class="etudiant-carte-desc">Vérifiez le taux de plagiat d'un mémoire</p>
            </div>
        </div>

        <div class="etudiant-carte-liens">
            <a href="{{ route('plagiat.index') }}" class="etudiant-lien-item">
                <div>
                    <strong>Taux de Plagiat</strong>
                    <span>Importer votre mémoire pour tester avant soumission</span>
                </div>
                <span class="etudiant-fleche">
                    <svg xmlns="http://w3.org" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                    </svg>
                </span>
            </a>
        </div>
    </section>


    <!-- Carte 4 : Mon profil --> 
    <section class="etudiant-carte">
        <div class="etudiant-carte-haut">
            <div class="etudiant-icone icone-vert">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>
            <div>
                <h2 class="etudiant-carte-titre">Mon profil</h2>
                <p class="etudiant-carte-desc">Vérifiez vos informations académiques et votre adresse de contact.</p>
            </div>
        </div>

        <div class="etudiant-carte-liens">
            <a href="{{ route('etudiant.profile') }}" class="etudiant-lien-item">
                <div>
                    <strong>Informations personnelles</strong>
                    <span>{{ Auth::user()->email }}</span>
                </div>
                <span class="etudiant-fleche">
                    <svg xmlns="http://w3.org" width="16" height="16" fill="currentColor" class="bi bi-chevron-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/>
                    </svg>
                </span>
            </a>
        </div>
    </section>

</div>
