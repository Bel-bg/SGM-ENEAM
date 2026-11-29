<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Administration | SGM-ENEAM')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="{{ url('css/style.css') }}" />
</head>
<body style="margin: 0; background-color: var(--fond-page, #f9fafb); color: var(--texte, #3a4352); font-family: var(--police, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif);">

    {{-- Header principal Administration (Pleine largeur en haut) --}}
    @include('admin.includes.header')

    {{-- Conteneur principal : Sidebar à gauche + Zone de contenu à droite --}}
    <div id="sgm-admin-shell" style="display: flex; align-items: stretch; min-height: calc(100vh - 68px);">
        
        {{-- Sidebar réutilisable --}}
        @include('admin.includes.sidebar')

        {{-- Zone de contenu principal --}}
        <div style="flex: 1; min-width: 0; display: flex; flex-direction: column;">
            
            {{-- Sous-barre de titre de page & fil d'Ariane / actions rapides --}}
            <div style="
                padding: 1.25rem 2rem 0.75rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 1rem;
            ">
                <div>
                    <h1 style="
                        margin: 0;
                        font-family: var(--police-titre, 'Montserrat', sans-serif);
                        font-size: 1.35rem;
                        font-weight: 700;
                        color: var(--texte-titre, #242d3a);
                        letter-spacing: -0.01em;
                    ">
                        @yield('page-title', 'Tableau de bord')
                    </h1>
                    @hasSection('page-subtitle')
                        <p style="margin: 0.25rem 0 0; font-size: 0.85rem; color: var(--texte-discret, #64738a);">
                            @yield('page-subtitle')
                        </p>
                    @endif
                </div>

                @hasSection('page-actions')
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        @yield('page-actions')
                    </div>
                @endif
            </div>

            {{-- Contenu dynamique des vues --}}
            <main style="flex: 1; padding: 1rem 2rem 2.5rem;">
                @if (session('status'))
                    <div style="
                        margin-bottom: 1.25rem;
                        padding: 0.85rem 1.1rem;
                        background-color: #eff6ff;
                        border-radius: var(--rayon, 6px);
                        color: var(--texte-titre, #242d3a);
                        font-size: 0.875rem;
                        font-weight: 500;
                        display: flex;
                        align-items: center;
                        gap: 0.6rem;
                    ">
                        <i class="bi bi-info-circle-fill" style="color: var(--bleu, #2342ae);"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div style="
                        margin-bottom: 1.25rem;
                        padding: 0.85rem 1.1rem;
                        background-color: #f0fdf4;
                        border-left: 4px solid #16a34a;
                        border-radius: var(--rayon, 6px);
                        color: #14532d;
                        font-size: 0.875rem;
                        font-weight: 500;
                        display: flex;
                        align-items: center;
                        gap: 0.6rem;
                    ">
                        <i class="bi bi-check-circle-fill" style="color: #16a34a;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
