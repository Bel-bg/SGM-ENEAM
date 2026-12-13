<section class="hero">
    <div class="hero-mosaique">
        <div class="hero-visuel">
            <div class="hero-img-principale">
                <img src="{{ asset('assets/eneam.webp') }}" alt="Foule dans un escalier" />
                <span class="hero-logo">[SGM]-ENEAM</span>
            </div>
            <div class="hero-img-secondaire">
                <img src="{{ asset('assets/soutenance.jpeg') }}" alt="Soutenances" />
            </div>
            <div class="hero-img-secondaire">
                <img src="{{ asset('assets/biblio.webp') }}" alt="Formules mathématiques sur tableau" />
            </div>
            <div class="hero-bande-deco"></div>
        </div>
    </div>

    <!-- Texte sur fond sombre -->
    <div class="hero-texte tw:mt-12">
        <h1>Retrouver les travaux de nos anciens élèves</h1>
        <p>
            Accédez à des centaines de mémoires rédigés par des anciens
            élèves de l'ENEAM
        </p>
    </div>
</section>

{{-- ═════════════ Recherche rapide (chevauche le bas du hero) ═════════════ --}}
@php
    $heroFilieres = $filieres ?? (class_exists(\App\Models\Filiere::class) ? \App\Models\Filiere::orderBy('nom')->get() : collect());
    $heroAnnees = $anneesMemoires ?? \App\Models\Memoire::query()
        ->where('statut', 'archive')
        ->whereNotNull('annee')
        ->where('annee', '!=', '')
        ->distinct()
        ->orderByDesc('annee')
        ->pluck('annee');
@endphp
<style>
    .sgm-hero-search-band {
        background-color: rgba(226, 232, 240, 0.7);
        padding: 0 20px 18px;
    }
    .sgm-hero-search-container {
        position: relative;
        z-index: 20;
        max-width: 1152px;
        margin: 0 auto;
    }
    .sgm-hero-search-form {
        margin-top: -38px;
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
        background: #ffffff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 20px 45px -12px rgba(14, 26, 74, 0.16);
        border: 1px solid #e2e8f0;
    }
    @media (min-width: 768px) {
        .sgm-hero-search-form {
            grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr) minmax(0, 0.8fr) auto;
            align-items: end;
        }
    }
    .sgm-hero-search-label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #1f3fae;
        margin-bottom: 6px;
    }
    .sgm-hero-search-input-wrap {
        position: relative;
    }
    .sgm-hero-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
        display: inline-flex;
        align-items: center;
    }
    .sgm-hero-search-control {
        width: 100%;
        height: 44px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 14px;
        padding: 0 12px;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .sgm-hero-search-control.has-icon {
        padding-left: 40px;
    }
    .sgm-hero-search-control:focus {
        border-color: #2342ae;
        box-shadow: 0 0 0 3px rgba(35, 66, 174, 0.14);
    }
    .sgm-hero-search-btn {
        height: 44px;
        padding: 0 24px;
        border: none;
        border-radius: 8px;
        background-color: #2a52c0;
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
        transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }
    .sgm-hero-search-btn:hover {
        background-color: #1c378f;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(28, 55, 143, 0.24);
    }
</style>
<div class="sgm-hero-search-band">
    <section class="sgm-hero-search-container">
        <form
            method="GET"
            action="{{ route('catalogue-index') }}"
            class="reveal sgm-hero-search-form"
        >
            <div>
                <label for="rq" class="sgm-hero-search-label">
                    Rechercher un mémoire
                </label>
                <div class="sgm-hero-search-input-wrap">
                    <span class="sgm-hero-search-icon" aria-hidden="true">
                        @include('partials.ico', ['n' => 'search', 'class' => 'tw:h-5 tw:w-5'])
                    </span>
                    <input
                        id="rq"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Titre, auteur, mot-clé ou encadreur…"
                        class="sgm-hero-search-control has-icon"
                    >
                </div>
            </div>

            <div>
                <label for="hero-filiere" class="sgm-hero-search-label" style="color: #475569;">
                    Filière
                </label>
                <select
                    id="hero-filiere"
                    name="filiere"
                    class="sgm-hero-search-control"
                >
                    <option value="">Toutes les filières</option>
                    @foreach ($heroFilieres as $f)
                        <option value="{{ $f->id }}" {{ (string) request('filiere') === (string) $f->id ? 'selected' : '' }}>
                            {{ $f->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="hero-annee" class="sgm-hero-search-label" style="color: #475569;">
                    Année
                </label>
                <select
                    id="hero-annee"
                    name="annee"
                    class="sgm-hero-search-control"
                >
                    <option value="">Toutes les années</option>
                    @foreach ($heroAnnees as $anneeVal)
                        <option value="{{ $anneeVal }}" {{ (string) request('annee') === (string) $anneeVal ? 'selected' : '' }}>
                            {{ $anneeVal }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="sgm-hero-search-btn">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Rechercher</span>
            </button>
        </form>
    </section>
</div>
