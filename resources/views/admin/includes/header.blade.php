<header
    id="sgm-admin-header"
    style="
        background-color: var(--fond-bandeau, #ffffff);
        border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);
        width: 100%;
        position: sticky;
        top: 0;
        z-index: 1000;
        font-family: var(--police, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif);
    "
>
    <div
        id="sgm-admin-header-container"
        style="
            width: 100%;
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        "
    >
        <!-- EXTRÊME GAUCHE : Logo + Nom de l'école -->
        <a
            href="{{ Route::has('dashboard') ? route('dashboard') : url('/administration') }}"
            style="
                display: flex;
                align-items: center;
                gap: 0.85rem;
                text-decoration: none;
                flex-shrink: 0;
            "
        >
            <div style="position: relative; display: flex; align-items: center; justify-content: center;">
                <img
                    src="{{ asset('assets/eneam_logo.jpeg') }}"
                    alt="Logo ENEAM"
                    style="
                        width: 44px;
                        height: 44px;
                        object-fit: contain;
                        border-radius: 50%;
                    "
                />
            </div>

            <div style="display: flex; flex-direction: column;">
                <span
                    style="
                        font-family: var(--police-titre, 'Montserrat', sans-serif);
                        font-size: 0.84rem;
                        font-weight: 700;
                        color: var(--texte-titre, #242d3a);
                        line-height: 1.25;
                        letter-spacing: -0.01em;
                    "
                >
                    École Nationale d'Économie<br />
                    Appliquée et de Management
                </span>
            </div>
        </a>

        <!-- EXTRÊME DROITE : Cloche de notifications (fake UI) + Avatar + Déconnexion -->
        <div
            style="
                display: flex;
                align-items: center;
                gap: 1.15rem;
                flex-shrink: 0;
            "
        >

            <!-- 2. Avatar & Infos Utilisateur -->
            @php
                $user = Auth::user();
                $displayName = trim(($user->prenom ?? '') . ' ' . ($user->name ?? 'Administrateur'));
                $initials = strtoupper(substr($user->prenom ?? $user->name ?? 'A', 0, 1));
                $roleLabel = $user->role ?? 'Administration';
            @endphp

            <div style="display: flex; align-items: center; gap: 0.7rem;">
                @if (!empty($user->avatar))
                    <img
                        src="{{ asset($user->avatar) }}"
                        alt="{{ $displayName }}"
                        style="
                            width: 38px;
                            height: 38px;
                            border-radius: 50%;
                            object-fit: cover;
                            border: 2px solid var(--bordure-bandeau, #e9ecf7);
                        "
                    />
                @else
                    <div
                        style="
                            width: 38px;
                            height: 38px;
                            border-radius: 50%;
                            background-color: var(--bleu, #2342ae);
                            color: var(--texte-sur-fonce, #ffffff);
                            font-family: var(--police-titre, 'Montserrat', sans-serif);
                            font-size: 0.88rem;
                            font-weight: 700;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            flex-shrink: 0;
                        "
                    >
                        {{ $initials }}
                    </div>
                @endif

                <div id="sgm-admin-user-info" style="display: flex; flex-direction: column; line-height: 1.25;">
                    <span style="font-size: 0.84rem; font-weight: 700; color: var(--texte-titre, #242d3a);">
                        {{ $displayName }}
                    </span>
                    <span style="font-size: 0.72rem; color: var(--texte-discret, #64738a); font-weight: 500;">
                        {{ ucfirst($roleLabel) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const header = document.getElementById('sgm-admin-header');
            const container = document.getElementById('sgm-admin-header-container');
            const userInfo = document.getElementById('sgm-admin-user-info');
            const logoutText = document.getElementById('sgm-logout-text');
            const notifBtn = document.getElementById('sgm-notif-btn');
            const notifBadge = document.getElementById('sgm-notif-badge');
            const markReadBtn = document.getElementById('sgm-mark-read');
            const logoutBtn = document.getElementById('sgm-logout-btn');

            if (!header) return;

            function handleResize() {
                if (window.innerWidth <= 768) {
                    if (container) container.style.padding = '0.65rem 1rem';
                    if (userInfo) userInfo.style.display = 'none';
                    if (logoutText) logoutText.style.display = 'none';
                } else {
                    if (container) container.style.padding = '0.75rem 2rem';
                    if (userInfo) userInfo.style.display = 'flex';
                    if (logoutText) logoutText.style.display = 'inline';
                }
            }
            handleResize();
            window.addEventListener('resize', handleResize);

            header.querySelectorAll('.sgm-admin-dropdown').forEach(function (wrapper) {
                const menu = wrapper.querySelector('.sgm-admin-menu');
                let closeTimeout;

                wrapper.addEventListener('mouseenter', function () {
                    clearTimeout(closeTimeout);
                    if (notifBtn) {
                        notifBtn.style.borderColor = 'var(--bleu, #2342ae)';
                        notifBtn.style.color = 'var(--bleu, #2342ae)';
                    }
                    if (menu) {
                        menu.style.display = 'block';
                        requestAnimationFrame(function () {
                            menu.style.opacity = '1';
                            menu.style.transform = 'translateY(0)';
                        });
                    }
                });

                wrapper.addEventListener('mouseleave', function () {
                    if (notifBtn) {
                        notifBtn.style.borderColor = 'var(--bordure-bandeau, #e9ecf7)';
                        notifBtn.style.color = 'var(--texte, #3a4352)';
                    }
                    if (menu) {
                        menu.style.opacity = '0';
                        menu.style.transform = 'translateY(8px)';
                        closeTimeout = setTimeout(function () {
                            menu.style.display = 'none';
                        }, 180);
                    }
                });
            });

            if (markReadBtn) {
                markReadBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (notifBadge) notifBadge.style.display = 'none';
                    header.querySelectorAll('.sgm-notif-item').forEach(function (item) {
                        item.style.backgroundColor = 'transparent';
                    });
                });
            }

            if (logoutBtn) {
                logoutBtn.addEventListener('mouseenter', function () {
                    logoutBtn.style.backgroundColor = '#fef2f2';
                    logoutBtn.style.borderColor = '#fecaca';
                    logoutBtn.style.color = '#dc2626';
                });
                logoutBtn.addEventListener('mouseleave', function () {
                    logoutBtn.style.backgroundColor = 'var(--fond-page, #f9fafb)';
                    logoutBtn.style.borderColor = 'var(--separateur, #cad4e0)';
                    logoutBtn.style.color = 'var(--texte, #3a4352)';
                });
            }
        })();
    </script>
</header>
