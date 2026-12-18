<aside class="admin-sidebar">
    <div class="admin-sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-logo">
            [SGM]-ENEAM
        </a>
        <span class="admin-sidebar-badge">
            @if(Auth::user()->hasRole('admin'))
                Administrateur
            @elseif(Auth::user()->hasRole('chef_departement'))
                Chef de Département
            @elseif(Auth::user()->hasRole('bibliothecaire'))
                Bibliothécaire
            @else
                Administration
            @endif
        </span>
    </div>

    <nav class="admin-sidebar-nav" aria-label="Navigation administration">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="admin-nav-lien {{ request()->routeIs('admin.dashboard') ? 'est-actif' : '' }}">
            <span class="admin-nav-lien-gauche">
                <i class="bi bi-house-door-fill nav-icone"></i>
                <span>Accueil</span>
            </span>
        </a>

        <!-- Mémoires (Menu déroulant) -->
        <!-- Mémoires (Menu déroulant) -->
        <div class="admin-nav-accordeon {{ request()->routeIs('admin.memoires.*', 'admin.archives-base.*', 'admin.archives.*', 'plagiat.*') ? 'est-ouvert' : '' }}">
            <button type="button" class="admin-nav-lien" onclick="toggleAdminMenu(this)">
                <span class="admin-nav-lien-gauche">
                    <i class="bi bi-tag-fill nav-icone"></i>
                    <span>Mémoires</span>
                </span>
                <i class="bi bi-chevron-down nav-chevron"></i>
            </button>
            <ul class="admin-sous-menu">
                <li>
                    <a href="{{ route('admin.memoires.index') }}"
                       class="admin-sous-lien {{ request()->routeIs('admin.memoires.index') ? 'est-actif' : '' }}">
                        À valider
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.memoires.archives') }}"
                       class="admin-sous-lien {{ request()->routeIs('admin.memoires.archives') ? 'est-actif' : '' }}">
                        Archives publiées
                    </a>
                </li>
                @if(Auth::user()->hasAnyRole(['bibliothecaire', 'admin']))
                    <li>
                        <a href="{{ route('admin.archives.create') }}"
                           class="admin-sous-lien {{ request()->routeIs('admin.archives.*') ? 'est-actif' : '' }}">
                            Importer un ancien mémoire
                        </a>
                    </li>
                @endif
                <li>
                    <a href="{{ route('plagiat.index') }}"
                       class="admin-sous-lien {{ request()->routeIs('plagiat.*') ? 'est-actif' : '' }}">
                        Détecteur de plagiat
                    </a>
                </li>
                <li>
                    <a href="{{ route('catalogue-index') }}" target="_blank" class="admin-sous-lien">
                        Catalogue public
                    </a>
                </li>
            </ul>
        </div>


        @if(Auth::user()->hasRole('admin'))
            <!-- Référentiel : filières et années académiques -->
            <div class="admin-nav-accordeon {{ request()->routeIs('admin.filieres.*', 'admin.annees.*') ? 'est-ouvert' : '' }}">
                <button type="button" class="admin-nav-lien" onclick="toggleAdminMenu(this)">
                    <span class="admin-nav-lien-gauche">
                        <i class="bi bi-diagram-3-fill nav-icone"></i>
                        <span>Filières & Années</span>
                    </span>
                    <i class="bi bi-chevron-down nav-chevron"></i>
                </button>
                <ul class="admin-sous-menu">
                    <li>
                        <a href="{{ route('admin.filieres.index') }}"
                           class="admin-sous-lien {{ request()->routeIs('admin.filieres.*') ? 'est-actif' : '' }}">
                            Filières
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.annees.index') }}"
                           class="admin-sous-lien {{ request()->routeIs('admin.annees.*') ? 'est-actif' : '' }}">
                            Années académiques
                        </a>
                    </li>
                </ul>
            </div>
        @endif

        <!-- Statistiques -->
        <a href="{{ route('admin.statistiques') }}"
           class="admin-nav-lien {{ request()->routeIs('admin.statistiques') ? 'est-actif' : '' }}">
            <span class="admin-nav-lien-gauche">
                <i class="bi bi-bar-chart-fill nav-icone"></i>
                <span>Statistiques</span>
            </span>
        </a>

        <!-- Comptes (Ouvert par défaut ou sur les pages membres, identique à la maquette) -->
        <div class="admin-nav-accordeon {{ request()->routeIs('admin.membres.*') ? 'est-ouvert' : '' }}">
            <button type="button" class="admin-nav-lien" onclick="toggleAdminMenu(this)">
                <span class="admin-nav-lien-gauche">
                    <i class="bi bi-person-circle nav-icone"></i>
                    <span>Comptes</span>
                </span>
                <i class="bi bi-chevron-down nav-chevron"></i>
            </button>
            <ul class="admin-sous-menu">
                @if(Auth::user()->hasRole('admin'))
                    <li>
                        <a href="{{ route('admin.membres.index') }}"
                           class="admin-sous-lien {{ request()->routeIs('admin.membres.*') ? 'est-actif' : '' }}">
                            Utilisateurs
                        </a>
                    </li>
                @endif
                <li>
                    <a href="{{ route('profile.edit') }}" class="admin-sous-lien">
                        Mon profil
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="admin-sous-lien">
                            Se Déconnecter
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <script>
        function toggleAdminMenu(bouton) {
            const parent = bouton.closest('.admin-nav-accordeon');
            parent.classList.toggle('est-ouvert');
        }
    </script>
</aside>
