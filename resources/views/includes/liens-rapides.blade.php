@php
    $urlDepot = route('etudiant.memoire.create');
    $liens = $liens ?? [
        ['Parcourir les archives', route('archives.index'), 'book'],
        ['Dépôt de mémoire licence & master', $urlDepot, 'upload'],
        ['Espace étudiant', route('etudiant.connexion'), 'user'],
        ['Obtenir un mémoire complet', 'mailto:'.config('ecole.contact_email'), 'mail'],
        ['Les départements de formation', '#departements', 'building'],
        ['Espace du personnel', route('login'), 'shield'],
    ];
@endphp

{{-- ═════════════ Liens rapides ═════════════ --}}
<style>
    .lr-section {
        background-color: rgba(226, 232, 240, 0.7);
        padding: clamp(2.5rem, 6vw, 4rem) 0;
    }
    .lr-conteneur {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.25rem;
    }
    @media (min-width: 1024px) {
        .lr-conteneur { padding: 0 2rem; }
    }
    .lr-titre {
        margin: 0;
        border-left: 6px solid #1f3fae;
        padding-left: 1rem;
        font-size: clamp(1.5rem, 3vw, 1.875rem);
        font-weight: 800;
        line-height: 1.2;
        color: #242d3a;
    }
    .lr-grille {
        margin-top: 2.5rem;
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
    }
    @media (min-width: 768px) {
        .lr-grille { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 1024px) {
        .lr-grille { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    .lr-carte {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        border-radius: 0.75rem;
        background-color: #1f3fae;
        padding: 2rem 1.75rem;
        text-decoration: none;
        color: #ffffff;
        transition: transform 0.35s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.35s;
    }
    .lr-carte::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(110deg, transparent 30%, rgba(255, 255, 255, 0.18) 50%, transparent 70%);
        transform: translateX(-100%);
        transition: transform 0.7s;
    }
    .lr-carte:hover,
    .lr-carte:focus-visible {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px -12px rgba(31, 63, 174, 0.55);
    }
    .lr-carte:hover::before { transform: translateX(100%); }
    .lr-carte:hover .lr-fleche { transform: translateX(6px); }
    .lr-icone {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 3.5rem;
        height: 3.5rem;
        border-radius: 9999px;
        background-color: rgba(255, 255, 255, 0.1);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        color: #ffd11a;
    }
    .lr-icone svg {
        width: 1.75rem;
        height: 1.75rem;
    }
    .lr-libelle {
        flex: 1 1 0%;
        font-size: 17px;
        font-weight: 600;
        line-height: 1.35;
        color: #ffffff;
    }
    .lr-fleche {
        flex-shrink: 0;
        display: inline-flex;
        color: #ffd11a;
        transition: transform 0.3s;
    }
    .lr-fleche svg {
        width: 1.25rem;
        height: 1.25rem;
    }
</style>

<section class="lr-section">
    <div class="lr-conteneur">
        <h2 class="lr-titre">Liens rapides</h2>

        <div class="lr-grille">
            @foreach ($liens as [$libelle, $url, $icone])
                <a href="{{ $url }}" class="lr-carte">
                    <span class="lr-icone" aria-hidden="true">
                        @include('partials.ico', ['n' => $icone])
                    </span>
                    <span class="lr-libelle">{{ $libelle }}</span>
                    <span class="lr-fleche" aria-hidden="true">
                        @include('partials.ico', ['n' => 'arrow'])
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
