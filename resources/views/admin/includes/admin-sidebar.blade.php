{{-- Sidebar Administration SGM-ENEAM (Design épuré sur fond blanc, groupes repliables et palette officielle) --}}
<aside
    id="sgm-admin-sidebar"
    style="
        width: 260px;
        min-width: 260px;
        background-color: var(--fond-bandeau, #ffffff);
        border-right: 1px solid var(--bordure-bandeau, #e9ecf7);
        min-height: calc(100vh - 73px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-family: var(--police, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif);
        transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), min-width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
        position: sticky;
        top: 73px;
        align-self: flex-start;
        z-index: 900;
    "
>
    <div style="padding: 1rem 0.75rem; display: flex; flex-direction: column; gap: 0.5rem;">
        {{-- Barre supérieure : Bouton de réduction de la sidebar --}}
        <div
            id="sgm-sidebar-top-row"
            style="
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0.25rem 0.5rem 0.75rem;
                border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);
                margin-bottom: 0.25rem;
            "
        >
            <span
                class="sgm-sidebar-text"
                style="
                    font-size: 0.7rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.06em;
                    color: var(--texte-discret, #64738a);
                    white-space: nowrap;
                    overflow: hidden;
                "
            >
                Navigation
            </span>

            <button
                id="sgm-sidebar-collapse-btn"
                type="button"
                title="Réduire / Agrandir le menu"
                aria-label="Réduire ou agrandir le menu latéral"
                style="
                    background: var(--fond-page, #f9fafb);
                    border: 1px solid var(--bordure-bandeau, #e9ecf7);
                    color: var(--texte, #3a4352);
                    width: 28px;
                    height: 28px;
                    border-radius: var(--rayon, 6px);
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    transition: all 0.2s ease;
                    flex-shrink: 0;
                "
            >
                <i id="sgm-collapse-icon" class="bi bi-chevron-left" style="font-size: 0.85rem; transition: transform 0.25s ease;"></i>
            </button>
        </div>

        {{-- Lien principal : Tableau de bord --}}
        <a
            href="{{ route('dashboard') }}"
            class="sgm-nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}"
            data-active="{{ request()->routeIs('dashboard') ? '1' : '0' }}"
            title="Tableau de bord"
            style="
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.6rem 0.75rem;
                border-radius: var(--rayon, 6px);
                text-decoration: none;
                font-size: 0.88rem;
                font-weight: {{ request()->routeIs('dashboard') ? '600' : '500' }};
                color: {{ request()->routeIs('dashboard') ? 'var(--bleu, #2342ae)' : 'var(--texte, #3a4352)' }};
                background-color: {{ request()->routeIs('dashboard') ? '#f0f4ff' : 'transparent' }};
                border-left: 3px solid {{ request()->routeIs('dashboard') ? 'var(--bleu, #2342ae)' : 'transparent' }};
                transition: background-color 0.18s ease, color 0.18s ease;
                white-space: nowrap;
                overflow: hidden;
            "
        >
            <i class="bi bi-grid-1x2" style="font-size: 1.05rem; flex-shrink: 0; color: {{ request()->routeIs('dashboard') ? 'var(--bleu, #2342ae)' : 'var(--texte-discret, #64738a)' }};"></i>
            <span class="sgm-sidebar-text">Tableau de bord</span>
        </a>

        {{-- GROUPE 1 : Gestion des Mémoires --}}
        <div class="sgm-nav-group" style="margin-top: 0.35rem;">
            <button
                type="button"
                class="sgm-group-toggle"
                aria-expanded="true"
                style="
                    width: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    background: transparent;
                    border: none;
                    padding: 0.45rem 0.65rem;
                    cursor: pointer;
                    color: var(--texte-discret, #64738a);
                    font-size: 0.72rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    border-radius: var(--rayon, 6px);
                    transition: color 0.18s ease, background-color 0.18s ease;
                    white-space: nowrap;
                    overflow: hidden;
                "
            >
                <span class="sgm-sidebar-text">Mémoires & Soutenances</span>
                <i class="bi bi-chevron-down sgm-group-arrow" style="font-size: 0.75rem; transition: transform 0.25s ease; flex-shrink: 0;"></i>
            </button>

            <div
                class="sgm-group-content"
                style="
                    overflow: hidden;
                    max-height: 300px;
                    opacity: 1;
                    transition: max-height 0.28s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.22s ease;
                    display: flex;
                    flex-direction: column;
                    gap: 0.2rem;
                    margin-top: 0.2rem;
                "
            >
                <a
                    href="{{ Route::has('admin.memoires.index') ? route('admin.memoires.index') : '#' }}"
                    class="sgm-nav-item"
                    data-active="{{ request()->routeIs('admin.memoires.*') ? '1' : '0' }}"
                    title="Dépôts & Validation"
                    style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        padding: 0.55rem 0.75rem;
                        border-radius: var(--rayon, 6px);
                        text-decoration: none;
                        font-size: 0.87rem;
                        font-weight: {{ request()->routeIs('admin.memoires.*') ? '600' : '500' }};
                        color: {{ request()->routeIs('admin.memoires.*') ? 'var(--bleu, #2342ae)' : 'var(--texte, #3a4352)' }};
                        background-color: {{ request()->routeIs('admin.memoires.*') ? '#f0f4ff' : 'transparent' }};
                        border-left: 3px solid {{ request()->routeIs('admin.memoires.*') ? 'var(--bleu, #2342ae)' : 'transparent' }};
                        transition: background-color 0.18s ease, color 0.18s ease;
                        white-space: nowrap;
                        overflow: hidden;
                    "
                >
                    <i class="bi bi-journal-check" style="font-size: 1.05rem; flex-shrink: 0; color: {{ request()->routeIs('admin.memoires.*') ? 'var(--bleu, #2342ae)' : 'var(--texte-discret, #64738a)' }};"></i>
                    <span class="sgm-sidebar-text">Dépôts & Validation</span>
                </a>

                <a
                    href="{{ Route::has('admin.soutenances.index') ? route('admin.soutenances.index') : '#' }}"
                    class="sgm-nav-item"
                    data-active="{{ request()->routeIs('admin.soutenances.*') ? '1' : '0' }}"
                    title="Soutenances"
                    style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        padding: 0.55rem 0.75rem;
                        border-radius: var(--rayon, 6px);
                        text-decoration: none;
                        font-size: 0.87rem;
                        font-weight: {{ request()->routeIs('admin.soutenances.*') ? '600' : '500' }};
                        color: {{ request()->routeIs('admin.soutenances.*') ? 'var(--bleu, #2342ae)' : 'var(--texte, #3a4352)' }};
                        background-color: {{ request()->routeIs('admin.soutenances.*') ? '#f0f4ff' : 'transparent' }};
                        border-left: 3px solid {{ request()->routeIs('admin.soutenances.*') ? 'var(--bleu, #2342ae)' : 'transparent' }};
                        transition: background-color 0.18s ease, color 0.18s ease;
                        white-space: nowrap;
                        overflow: hidden;
                    "
                >
                    <i class="bi bi-calendar-event" style="font-size: 1.05rem; flex-shrink: 0; color: {{ request()->routeIs('admin.soutenances.*') ? 'var(--bleu, #2342ae)' : 'var(--texte-discret, #64738a)' }};"></i>
                    <span class="sgm-sidebar-text">Soutenances</span>
                </a>

                <a
                    href="{{ Route::has('admin.catalogue.index') ? route('admin.catalogue.index') : route('catalogue-index') }}"
                    class="sgm-nav-item"
                    data-active="{{ request()->routeIs('admin.catalogue.*') ? '1' : '0' }}"
                    title="Publication Catalogue"
                    style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        padding: 0.55rem 0.75rem;
                        border-radius: var(--rayon, 6px);
                        text-decoration: none;
                        font-size: 0.87rem;
                        font-weight: {{ request()->routeIs('admin.catalogue.*') ? '600' : '500' }};
                        color: {{ request()->routeIs('admin.catalogue.*') ? 'var(--bleu, #2342ae)' : 'var(--texte, #3a4352)' }};
                        background-color: {{ request()->routeIs('admin.catalogue.*') ? '#f0f4ff' : 'transparent' }};
                        border-left: 3px solid {{ request()->routeIs('admin.catalogue.*') ? 'var(--bleu, #2342ae)' : 'transparent' }};
                        transition: background-color 0.18s ease, color 0.18s ease;
                        white-space: nowrap;
                        overflow: hidden;
                    "
                >
                    <i class="bi bi-book" style="font-size: 1.05rem; flex-shrink: 0; color: {{ request()->routeIs('admin.catalogue.*') ? 'var(--bleu, #2342ae)' : 'var(--texte-discret, #64738a)' }};"></i>
                    <span class="sgm-sidebar-text">Publication Catalogue</span>
                </a>
            </div>
        </div>

        {{-- GROUPE 2 : Administration & Référentiel --}}
        <div class="sgm-nav-group" style="margin-top: 0.35rem;">
            <button
                type="button"
                class="sgm-group-toggle"
                aria-expanded="true"
                style="
                    width: 100%;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    background: transparent;
                    border: none;
                    padding: 0.45rem 0.65rem;
                    cursor: pointer;
                    color: var(--texte-discret, #64738a);
                    font-size: 0.72rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    border-radius: var(--rayon, 6px);
                    transition: color 0.18s ease, background-color 0.18s ease;
                    white-space: nowrap;
                    overflow: hidden;
                "
            >
                <span class="sgm-sidebar-text">Administration</span>
                <i class="bi bi-chevron-down sgm-group-arrow" style="font-size: 0.75rem; transition: transform 0.25s ease; flex-shrink: 0;"></i>
            </button>

            <div
                class="sgm-group-content"
                style="
                    overflow: hidden;
                    max-height: 300px;
                    opacity: 1;
                    transition: max-height 0.28s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.22s ease;
                    display: flex;
                    flex-direction: column;
                    gap: 0.2rem;
                    margin-top: 0.2rem;
                "
            >
                <a
                    href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}"
                    class="sgm-nav-item"
                    data-active="{{ request()->routeIs('admin.users.*') ? '1' : '0' }}"
                    title="Utilisateurs & Rôles"
                    style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        padding: 0.55rem 0.75rem;
                        border-radius: var(--rayon, 6px);
                        text-decoration: none;
                        font-size: 0.87rem;
                        font-weight: {{ request()->routeIs('admin.users.*') ? '600' : '500' }};
                        color: {{ request()->routeIs('admin.users.*') ? 'var(--bleu, #2342ae)' : 'var(--texte, #3a4352)' }};
                        background-color: {{ request()->routeIs('admin.users.*') ? '#f0f4ff' : 'transparent' }};
                        border-left: 3px solid {{ request()->routeIs('admin.users.*') ? 'var(--bleu, #2342ae)' : 'transparent' }};
                        transition: background-color 0.18s ease, color 0.18s ease;
                        white-space: nowrap;
                        overflow: hidden;
                    "
                >
                    <i class="bi bi-people" style="font-size: 1.05rem; flex-shrink: 0; color: {{ request()->routeIs('admin.users.*') ? 'var(--bleu, #2342ae)' : 'var(--texte-discret, #64738a)' }};"></i>
                    <span class="sgm-sidebar-text">Utilisateurs & Rôles</span>
                </a>

                <a
                    href="{{ Route::has('admin.filieres.index') ? route('admin.filieres.index') : '#' }}"
                    class="sgm-nav-item"
                    data-active="{{ request()->routeIs('admin.filieres.*') ? '1' : '0' }}"
                    title="Filières & Années"
                    style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        padding: 0.55rem 0.75rem;
                        border-radius: var(--rayon, 6px);
                        text-decoration: none;
                        font-size: 0.87rem;
                        font-weight: {{ request()->routeIs('admin.filieres.*') ? '600' : '500' }};
                        color: {{ request()->routeIs('admin.filieres.*') ? 'var(--bleu, #2342ae)' : 'var(--texte, #3a4352)' }};
                        background-color: {{ request()->routeIs('admin.filieres.*') ? '#f0f4ff' : 'transparent' }};
                        border-left: 3px solid {{ request()->routeIs('admin.filieres.*') ? 'var(--bleu, #2342ae)' : 'transparent' }};
                        transition: background-color 0.18s ease, color 0.18s ease;
                        white-space: nowrap;
                        overflow: hidden;
                    "
                >
                    <i class="bi bi-diagram-3" style="font-size: 1.05rem; flex-shrink: 0; color: {{ request()->routeIs('admin.filieres.*') ? 'var(--bleu, #2342ae)' : 'var(--texte-discret, #64738a)' }};"></i>
                    <span class="sgm-sidebar-text">Filières & Années</span>
                </a>

                <a
                    href="{{ Route::has('admin.statistiques') ? route('admin.statistiques') : '#' }}"
                    class="sgm-nav-item"
                    data-active="{{ request()->routeIs('admin.statistiques') ? '1' : '0' }}"
                    title="Statistiques"
                    style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        padding: 0.55rem 0.75rem;
                        border-radius: var(--rayon, 6px);
                        text-decoration: none;
                        font-size: 0.87rem;
                        font-weight: {{ request()->routeIs('admin.statistiques') ? '600' : '500' }};
                        color: {{ request()->routeIs('admin.statistiques') ? 'var(--bleu, #2342ae)' : 'var(--texte, #3a4352)' }};
                        background-color: {{ request()->routeIs('admin.statistiques') ? '#f0f4ff' : 'transparent' }};
                        border-left: 3px solid {{ request()->routeIs('admin.statistiques') ? 'var(--bleu, #2342ae)' : 'transparent' }};
                        transition: background-color 0.18s ease, color 0.18s ease;
                        white-space: nowrap;
                        overflow: hidden;
                    "
                >
                    <i class="bi bi-bar-chart" style="font-size: 1.05rem; flex-shrink: 0; color: {{ request()->routeIs('admin.statistiques') ? 'var(--bleu, #2342ae)' : 'var(--texte-discret, #64738a)' }};"></i>
                    <span class="sgm-sidebar-text">Statistiques</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Pied de sidebar discret : Retour site public --}}
    <div style="padding: 0.75rem; border-top: 1px solid var(--bordure-bandeau, #e9ecf7);">
        <a
            href="{{ route('landing-index') }}"
            class="sgm-nav-item"
            data-active="0"
            title="Voir le site public"
            style="
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.55rem 0.75rem;
                border-radius: var(--rayon, 6px);
                text-decoration: none;
                font-size: 0.84rem;
                font-weight: 500;
                color: var(--texte-discret, #64738a);
                transition: background-color 0.18s ease, color 0.18s ease;
                white-space: nowrap;
                overflow: hidden;
            "
        >
            <i class="bi bi-box-arrow-up-right" style="font-size: 0.95rem; flex-shrink: 0;"></i>
            <span class="sgm-sidebar-text">Site public</span>
        </a>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sgm-admin-sidebar');
            const collapseBtn = document.getElementById('sgm-sidebar-collapse-btn');
            const collapseIcon = document.getElementById('sgm-collapse-icon');
            const topRow = document.getElementById('sgm-sidebar-top-row');

            if (!sidebar) return;

            let isSidebarCollapsed = false;

            // 1. Animation de fermeture / ouverture des groupes d'onglets (accordéon simple)
            sidebar.querySelectorAll('.sgm-group-toggle').forEach(function (toggle) {
                const group = toggle.closest('.sgm-nav-group');
                const content = group ? group.querySelector('.sgm-group-content') : null;
                const arrow = toggle.querySelector('.sgm-group-arrow');

                toggle.addEventListener('mouseenter', function () {
                    toggle.style.color = 'var(--bleu, #2342ae)';
                    toggle.style.backgroundColor = 'var(--fond-page, #f9fafb)';
                });

                toggle.addEventListener('mouseleave', function () {
                    toggle.style.color = 'var(--texte-discret, #64738a)';
                    toggle.style.backgroundColor = 'transparent';
                });

                toggle.addEventListener('click', function () {
                    if (!content) return;

                    // Si la sidebar est réduite en mode icônes, on la rouvre d'abord
                    if (isSidebarCollapsed) {
                        setSidebarCollapsed(false);
                        return;
                    }

                    const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
                    if (isExpanded) {
                        toggle.setAttribute('aria-expanded', 'false');
                        content.style.maxHeight = '0px';
                        content.style.opacity = '0';
                        if (arrow) arrow.style.transform = 'rotate(-90deg)';
                    } else {
                        toggle.setAttribute('aria-expanded', 'true');
                        content.style.maxHeight = content.scrollHeight + 'px';
                        content.style.opacity = '1';
                        if (arrow) arrow.style.transform = 'rotate(0deg)';
                    }
                });
            });

            // 2. Animation de réduction latérale (mode compact icônes seules)
            function setSidebarCollapsed(collapsed) {
                isSidebarCollapsed = collapsed;
                const texts = sidebar.querySelectorAll('.sgm-sidebar-text');
                const groupToggles = sidebar.querySelectorAll('.sgm-group-toggle');
                const groupContents = sidebar.querySelectorAll('.sgm-group-content');
                const navItems = sidebar.querySelectorAll('.sgm-nav-item');

                if (collapsed) {
                    sidebar.style.width = '68px';
                    sidebar.style.minWidth = '68px';
                    if (collapseIcon) collapseIcon.style.transform = 'rotate(180deg)';
                    if (topRow) topRow.style.justifyContent = 'center';

                    texts.forEach(function (el) { el.style.display = 'none'; });
                    groupToggles.forEach(function (el) { el.style.display = 'none'; });
                    groupContents.forEach(function (el) {
                        el.style.maxHeight = '400px';
                        el.style.opacity = '1';
                    });
                    navItems.forEach(function (el) {
                        el.style.justifyContent = 'center';
                        el.style.padding = '0.6rem';
                    });
                } else {
                    sidebar.style.width = '260px';
                    sidebar.style.minWidth = '260px';
                    if (collapseIcon) collapseIcon.style.transform = 'rotate(0deg)';
                    if (topRow) topRow.style.justifyContent = 'space-between';

                    texts.forEach(function (el) { el.style.display = 'inline'; });
                    groupToggles.forEach(function (el) {
                        el.style.display = 'flex';
                        el.setAttribute('aria-expanded', 'true');
                        const arrow = el.querySelector('.sgm-group-arrow');
                        if (arrow) arrow.style.transform = 'rotate(0deg)';
                    });
                    navItems.forEach(function (el) {
                        el.style.justifyContent = 'flex-start';
                        el.style.padding = '0.55rem 0.75rem';
                    });
                }
            }

            if (collapseBtn) {
                collapseBtn.addEventListener('mouseenter', function () {
                    collapseBtn.style.borderColor = 'var(--bleu, #2342ae)';
                    collapseBtn.style.color = 'var(--bleu, #2342ae)';
                });
                collapseBtn.addEventListener('mouseleave', function () {
                    collapseBtn.style.borderColor = 'var(--bordure-bandeau, #e9ecf7)';
                    collapseBtn.style.color = 'var(--texte, #3a4352)';
                });
                collapseBtn.addEventListener('click', function () {
                    setSidebarCollapsed(!isSidebarCollapsed);
                });
            }

            // 3. Effet de survol sobre sur les onglets
            sidebar.querySelectorAll('.sgm-nav-item').forEach(function (item) {
                const isActive = item.getAttribute('data-active') === '1';
                const icon = item.querySelector('i');

                item.addEventListener('mouseenter', function () {
                    if (!isActive) {
                        item.style.backgroundColor = 'var(--fond-page, #f9fafb)';
                        item.style.color = 'var(--bleu, #2342ae)';
                        if (icon) icon.style.color = 'var(--bleu, #2342ae)';
                    }
                });

                item.addEventListener('mouseleave', function () {
                    if (!isActive) {
                        item.style.backgroundColor = 'transparent';
                        item.style.color = 'var(--texte, #3a4352)';
                        if (icon) icon.style.color = 'var(--texte-discret, #64738a)';
                    }
                });
            });
        })();
    </script>
</aside>
