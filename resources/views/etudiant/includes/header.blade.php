<div class="etudiant-ruban">
    <div class="etudiant-ruban-conteneur">

        <!-- Gauche : Titre souligné d'un trait bleu -->
        <div class="etudiant-ruban-gauche">
            <h1 class="etudiant-titre">@yield('page-title', 'Tableau de bord')</h1>
            <span class="etudiant-titre-barre"></span>
        </div>

        <!-- Droite : Avatar + Infos + Bouton Se déconnecter -->
        <div class="etudiant-ruban-droite">
            <div class="etudiant-avatar" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
            </div>

            <div class="etudiant-infos">
                <span class="etudiant-statut">Connecté en tant que</span>
                <strong class="etudiant-nom">
                    {{ strtoupper(Auth::user()->name) }} {{ Auth::user()->prenom }}
                </strong>
                <span class="etudiant-details">
                    Matricule : {{ Auth::user()->etudiant->matricule ?? 'N/A' }} - Filière : {{ Auth::user()->etudiant->filiere ?? 'N/A' }}
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="etudiant-form-logout">
                @csrf
                <button type="submit" class="etudiant-btn-deconnexion">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>  
                    Se déconnecter
                </button>
            </form>
        </div>
    </div>
</div>
