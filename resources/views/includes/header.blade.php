<style>
    #sgm-navbar {
        background: #fff;
        border-bottom: 1px solid #e9ecf7;
        width: 100%;
        position: sticky;
        top: 0;
        z-index: 1000;
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    #sgm-navbar * { box-sizing: border-box; }

    .sgm-topbar {
        height: 3px;
        width: 100%;
        background: linear-gradient(90deg, #2342ae 0%, #2342ae 82%, #facf24 82%, #facf24 100%);
    }

    .sgm-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0.6rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
    }

    /* Marque */
    .sgm-brand {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        text-decoration: none;
        flex-shrink: 0;
        min-width: 0;
    }
    .sgm-brand img {
        width: 40px;
        height: 40px;
        object-fit: contain;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .sgm-brand-text {
        font-family: 'Montserrat', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        color: #242d3a;
        line-height: 1.3;
        letter-spacing: -0.01em;
    }
    .sgm-brand-short { display: none; }

    /* Nav desktop */
    .sgm-nav {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }
    .sgm-dd { position: relative; padding: 0.5rem 0; }

    .sgm-nav-trigger,
    .sgm-nav-simple {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        text-decoration: none;
        color: #3a4352;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        white-space: nowrap;
        transition: color 0.2s ease;
    }
    .sgm-nav-simple { padding: 0.5rem 0; }
    .sgm-dd:hover .sgm-nav-trigger,
    .sgm-dd:focus-within .sgm-nav-trigger,
    .sgm-nav-simple:hover { color: #2342ae; }

    .sgm-chevron { transition: transform 0.25s ease; }
    .sgm-dd:hover .sgm-chevron,
    .sgm-dd:focus-within .sgm-chevron { transform: rotate(180deg); }

    /* Menus déroulants (hover + focus clavier, sans JS) */
    .sgm-menu {
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 230px;
        background: #fff;
        border: 1px solid #e9ecf7;
        border-radius: 6px;
        box-shadow: 0 12px 28px -6px rgba(24, 30, 43, 0.14);
        padding: 0.4rem;
        z-index: 1001;
        opacity: 0;
        visibility: hidden;
        transform: translateY(8px);
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0s linear 0.2s;
    }
    .sgm-menu-right { left: auto; right: 0; width: 250px; }
    .sgm-dd:hover .sgm-menu,
    .sgm-dd:focus-within .sgm-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
        transition-delay: 0s;
    }

    .sgm-sub {
        display: block;
        padding: 0.5rem 0.75rem;
        color: #3a4352;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 500;
        border-radius: 6px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .sgm-sub:hover { background: #f9fafb; color: #2342ae; }
    .sgm-sub-strong { font-weight: 600; color: #242d3a; }
    .sgm-sub small {
        display: block;
        font-size: 0.72rem;
        font-weight: 400;
        color: #64738a;
    }
    .sgm-menu-title {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64738a;
        letter-spacing: 0.05em;
        padding: 0.25rem 0.5rem 0.45rem;
        border-bottom: 1px solid #e9ecf7;
        margin-bottom: 0.3rem;
    }

    /* Droite */
    .sgm-actions {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-shrink: 0;
    }
    .sgm-cta {
        background: #2a52c0;
        color: #fff;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        white-space: nowrap;
        transition: background-color 0.2s ease;
    }
    .sgm-cta:hover { background: #1c378f; }

    .sgm-grid-btn {
        background: transparent;
        border: 1px solid transparent;
        cursor: pointer;
        padding: 0.4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .sgm-dd:hover .sgm-grid-btn,
    .sgm-dd:focus-within .sgm-grid-btn { background: #f9fafb; border-color: #e9ecf7; }

    .sgm-burger {
        display: none;
        background: transparent;
        border: 1px solid #cad4e0;
        border-radius: 6px;
        padding: 0.4rem;
        cursor: pointer;
        color: #242d3a;
        align-items: center;
        justify-content: center;
    }

    /* Menu mobile */
    #sgm-mobile-menu {
        display: none;
        background: #fff;
        border-top: 1px solid #e9ecf7;
        padding: 0.5rem 1rem 1rem;
        box-shadow: 0 10px 15px -3px rgba(24, 30, 43, 0.08);
        max-height: calc(100vh - 64px);
        overflow-y: auto;
    }
    .sgm-m-group { border-bottom: 1px solid #f1f3f9; }
    .sgm-m-group summary,
    .sgm-m-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.8rem 0.25rem;
        color: #242d3a;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        list-style: none;
    }
    .sgm-m-group summary::-webkit-details-marker { display: none; }
    .sgm-m-group summary::after {
        content: "";
        width: 0.45rem;
        height: 0.45rem;
        border-right: 2px solid #64738a;
        border-bottom: 2px solid #64738a;
        transform: rotate(45deg);
        transition: transform 0.2s ease;
        margin-right: 0.25rem;
    }
    .sgm-m-group[open] summary::after { transform: rotate(-135deg); }
    .sgm-m-group .sgm-sub { padding-left: 1rem; }
    .sgm-m-link-blue { color: #2342ae; }

    /* Breakpoints */
    @media (max-width: 1100px) {
        .sgm-nav { display: none; }
        .sgm-burger { display: inline-flex; }
        #sgm-mobile-menu.is-open { display: block; }
    }

    @media (max-width: 640px) {
        .sgm-container { padding: 0.5rem 1rem; gap: 0.6rem; }
        .sgm-brand { gap: 0.5rem; }
        .sgm-brand img { width: 34px; height: 34px; }
        .sgm-brand-text { font-size: 0.68rem; }
        .sgm-actions { gap: 0.4rem; }
        .sgm-cta { font-size: 0.74rem; padding: 0.45rem 0.7rem; }
        .sgm-actions .sgm-dd { display: none; } /* actions rapides dispo dans le menu mobile */
    }

    @media (max-width: 430px) {
        .sgm-brand-full { display: none; }
        .sgm-brand-short { display: inline; font-size: 0.9rem; letter-spacing: 0.02em; }
    }
</style>

<header id="sgm-navbar">
    <!-- Liseré supérieur accent bleu & jaune ENEAM -->
    <div class="sgm-topbar"></div>

    <div class="sgm-container">
        <!-- 1. GAUCHE : Logo + nom de l'école -->
        <a href="{{ route('landing-index') }}" class="sgm-brand">
            <img src="{{ asset('assets/eneam_logo.jpeg') }}" alt="Logo ENEAM" />
            <span class="sgm-brand-text">
                <span class="sgm-brand-full">École Nationale d'Économie<br />Appliquée et de Management</span>
                <span class="sgm-brand-short">ENEAM</span>
            </span>
        </a>

        <!-- 2. CENTRE : nav desktop -->
        <nav class="sgm-nav" aria-label="Navigation principale">
            <!-- L'ENEAM -->
            <div class="sgm-dd">
                <a href="#" class="sgm-nav-trigger">
                    <span>L'ENEAM</span>
                    <svg class="sgm-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </a>
                <div class="sgm-menu">
                    <a href="{{ route('landing-index') }}#presentation" class="sgm-sub">Présentation du SGM</a>
                    <a href="{{ route('landing-index') }}#filieres" class="sgm-sub">Filières & Départements</a>
                    <a href="{{ route('landing-index') }}#reglement" class="sgm-sub">Règlement des soutenances</a>
                </div>
            </div>

            <!-- CATALOGUE -->
            <div class="sgm-dd">
                <a href="{{ route('catalogue-index') }}" class="sgm-nav-trigger">
                    <span>CATALOGUE</span>
                    <svg class="sgm-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </a>
                <div class="sgm-menu">
                    <a href="{{ route('catalogue-index') }}" class="sgm-sub">Tous les mémoires validés</a>
                    <a href="{{ route('catalogue-index') }}" class="sgm-sub">Recherche par filière & année</a>
                    <a href="{{ route('catalogue-index') }}" class="sgm-sub">Mémoires les plus consultés</a>
                </div>
            </div>

            <!-- COMMENT ÇA MARCHE ? -->
            <div class="sgm-dd">
                <a href="{{ route('landing-index') }}#comment-ca-marche" class="sgm-nav-trigger">
                    <span>COMMENT ÇA MARCHE ?</span>
                    <svg class="sgm-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </a>
                <div class="sgm-menu">
                    <a href="{{ route('etudiant.login') }}" class="sgm-sub">Activer mon compte matricule</a>
                    <a href="{{ route('landing-index') }}#comment-ca-marche" class="sgm-sub">Circuit de dépôt & validation</a>
                    <a href="{{ route('landing-index') }}#normes" class="sgm-sub">Normes de dépôt PDF</a>
                </div>
            </div>

            <!-- ÉTUDIANTS -->
            <div class="sgm-dd">
                <a href="{{ route('landing-index') }}#comment-ca-marche" class="sgm-nav-trigger">
                    <span>ÉTUDIANTS</span>
                    <svg class="sgm-chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </a>
                <div class="sgm-menu">
                    <a href="{{ route('etudiant.login') }}" class="sgm-sub">BUE</a>
                    <a href="{{ route('landing-index') }}#comment-ca-marche" class="sgm-sub">BCS</a>
                    <a href="{{ route('landing-index') }}#normes" class="sgm-sub">CLUBS & ASSOCIATIONS</a>
                </div>
            </div>

            @guest
                <a href="{{ route('login') }}" class="sgm-nav-simple">SE CONNECTER</a>
            @endguest
        </nav>

        <!-- 3. DROITE : CTA + grille + burger -->
        <div class="sgm-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="sgm-cta">Dashboard</a>
            @else
                <a href="{{ route('etudiant.login') }}" class="sgm-cta">
                    {{ request()->routeIs('catalogue-index') ? 'Je suis Étudiant' : 'Espace étudiant' }}
                </a>
            @endauth

            <!-- Accès rapide (desktop / tablette) -->
            <div class="sgm-dd">
                <button type="button" aria-label="Accès rapide" class="sgm-grid-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3a4352" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                    </svg>
                </button>
                <div class="sgm-menu sgm-menu-right">
                    <div class="sgm-menu-title">ACTIONS RAPIDES</div>
                    <a href="{{ route('etudiant.login') }}" class="sgm-sub sgm-sub-strong">
                        Portail Étudiant
                        <small>Dépôt et suivi de mémoire</small>
                    </a>
                    <a href="{{ route('login') }}" class="sgm-sub sgm-sub-strong">
                        TAUX DE PLAGIAT
                        <small>Vérifier le taux de plagiat</small>
                    </a>
                </div>
            </div>

            <!-- Burger (visible <= 1100px) -->
            <button id="sgm-mobile-toggle" type="button" class="sgm-burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="sgm-mobile-menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
    </div>

    <!-- MENU MOBILE -->
    <div id="sgm-mobile-menu">
        <details class="sgm-m-group">
            <summary>L'ENEAM</summary>
            <a href="{{ route('landing-index') }}#presentation" class="sgm-sub">Présentation du SGM</a>
            <a href="{{ route('landing-index') }}#filieres" class="sgm-sub">Filières & Départements</a>
            <a href="{{ route('landing-index') }}#reglement" class="sgm-sub">Règlement des soutenances</a>
        </details>

        <details class="sgm-m-group">
            <summary>Catalogue</summary>
            <a href="{{ route('catalogue-index') }}" class="sgm-sub">Tous les mémoires validés</a>
            <a href="{{ route('catalogue-index') }}" class="sgm-sub">Recherche par filière & année</a>
            <a href="{{ route('catalogue-index') }}" class="sgm-sub">Mémoires les plus consultés</a>
        </details>

        <details class="sgm-m-group">
            <summary>Comment ça marche ?</summary>
            <a href="{{ route('etudiant.login') }}" class="sgm-sub">Activer mon compte matricule</a>
            <a href="{{ route('landing-index') }}#comment-ca-marche" class="sgm-sub">Circuit de dépôt & validation</a>
            <a href="{{ route('landing-index') }}#normes" class="sgm-sub">Normes de dépôt PDF</a>
        </details>

        <details class="sgm-m-group">
            <summary>Étudiants</summary>
            <a href="{{ route('etudiant.login') }}" class="sgm-sub">BUE</a>
            <a href="{{ route('landing-index') }}#comment-ca-marche" class="sgm-sub">BCS</a>
            <a href="{{ route('landing-index') }}#normes" class="sgm-sub">Clubs & Associations</a>
        </details>

        <details class="sgm-m-group">
            <summary>Actions rapides</summary>
            <a href="{{ route('etudiant.login') }}" class="sgm-sub">Portail Étudiant</a>
            <a href="{{ route('login') }}" class="sgm-sub">Taux de plagiat</a>
        </details>

        @guest
            <a href="{{ route('login') }}" class="sgm-m-link sgm-m-link-blue">Se connecter (Personnel)</a>
        @endguest
    </div>

    <script>
        (function () {
            var btn = document.getElementById('sgm-mobile-toggle');
            var menu = document.getElementById('sgm-mobile-menu');
            if (!btn || !menu) return;

            btn.addEventListener('click', function () {
                var open = menu.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            window.matchMedia('(min-width: 1101px)').addEventListener('change', function (e) {
                if (e.matches) {
                    menu.classList.remove('is-open');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>
</header>