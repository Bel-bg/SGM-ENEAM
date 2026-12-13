@php
    $user = Auth::user();
    $estEtudiant = $user && $user->hasRole('etudiant');
    $estAdministration = $user && $user->hasAnyRole(['admin', 'chef_departement', 'bibliothecaire']);
    $filiereSelectionnee = ($filieres ?? collect())->firstWhere('id', (int) request('filiere'));
    $aDesFiltres = request()->filled('q') || request()->filled('filiere') || request()->filled('annee') || (request('tri', 'recent') !== 'recent');
@endphp

<main class="recherche-page">
    <div class="recherche-conteneur">
        <!-- Filtres (Sélecteurs & Recherche) -->
        <aside
            class="filtres-sidebar"
            style="background: #ffffff; border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: 8px; padding: 18px;"
        >
            <div class="filtres-entete" style="padding-bottom: 12px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7); margin-bottom: 16px;">
                <span class="filtres-titre" style="font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="bi bi-funnel" style="color: var(--bleu, #2342ae);"></i>
                    <span>Filtrer le catalogue</span>
                </span>
                @if($aDesFiltres)
                    <a href="{{ route('catalogue-index') }}" class="btn-effacer" style="text-decoration: none; color: #dc2626; font-weight: 600;">
                        Réinitialiser
                    </a>
                @endif
            </div>

            <form method="GET" action="{{ route('catalogue-index') }}" id="form-filtres-catalogue" style="display: flex; flex-direction: column; gap: 14px;">
                <div>
                    <label for="catalogue-q" class="filtres-sous-titre" style="margin-bottom: 6px;">
                        Recherche
                    </label>
                    <input
                        id="catalogue-q"
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Mot-clé, titre, auteur..."
                        style="width: 100%; padding: 9px 12px; border: 1px solid var(--separateur, #cad4e0); border-radius: 6px; font-size: 13.5px; background: #ffffff; color: #242d3a;"
                    >
                </div>

                <div>
                    <label for="catalogue-filiere" class="filtres-sous-titre" style="margin-bottom: 6px;">
                        Filière
                    </label>
                    <select id="catalogue-filiere" name="filiere" class="filtre-select" onchange="this.form.submit()">
                        <option value="">Toutes les filières</option>
                        @foreach($filieres ?? [] as $filiere)
                            <option value="{{ $filiere->id }}" {{ (string) request('filiere') === (string) $filiere->id ? 'selected' : '' }}>
                                {{ $filiere->nom }}@if($filiere->code) ({{ $filiere->code }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="catalogue-annee" class="filtres-sous-titre" style="margin-bottom: 6px;">
                        Année / Promotion
                    </label>
                    <select id="catalogue-annee" name="annee" class="filtre-select" onchange="this.form.submit()">
                        <option value="">Toutes les années</option>
                        @if(isset($anneesMemoires) && $anneesMemoires->isNotEmpty())
                            @foreach($anneesMemoires as $anneeLibelle)
                                <option value="{{ $anneeLibelle }}" {{ (string) request('annee') === (string) $anneeLibelle ? 'selected' : '' }}>
                                    Promotion {{ $anneeLibelle }}
                                </option>
                            @endforeach
                        @elseif(isset($annees))
                            @foreach($annees as $annee)
                                @php
                                    $libelle = $annee->libelle ?? $annee->annee ?? $annee->nom ?? null;
                                @endphp
                                @if($libelle)
                                    <option value="{{ $annee->id }}" {{ (string) request('annee') === (string) $annee->id ? 'selected' : '' }}>
                                        {{ $libelle }}
                                    </option>
                                @endif
                            @endforeach
                        @endif
                    </select>
                </div>

                <div>
                    <label for="catalogue-tri" class="filtres-sous-titre" style="margin-bottom: 6px;">
                        Trier par
                    </label>
                    <select id="catalogue-tri" name="tri" class="filtre-select" onchange="this.form.submit()">
                        <option value="recent" {{ request('tri', 'recent') === 'recent' ? 'selected' : '' }}>Ajouts les plus récents</option>
                        <option value="annee_desc" {{ request('tri') === 'annee_desc' ? 'selected' : '' }}>Promotion décroissante</option>
                        <option value="titre" {{ request('tri') === 'titre' ? 'selected' : '' }}>Titre (A → Z)</option>
                        <option value="ancien" {{ request('tri') === 'ancien' ? 'selected' : '' }}>Ajouts les plus anciens</option>
                    </select>
                </div>

                <button
                    type="submit"
                    style="
                        width: 100%;
                        background: var(--bleu-bouton, #2a52c0);
                        color: #ffffff;
                        border: none;
                        border-radius: 6px;
                        padding: 10px 14px;
                        font-size: 13.5px;
                        font-weight: 600;
                        cursor: pointer;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        gap: 6px;
                    "
                >
                    <i class="bi bi-search"></i>
                    <span>Appliquer les filtres</span>
                </button>
            </form>
        </aside>

        <!-- Résultats -->
        <section class="resultats-contenu">
            <div class="barre-test-local"></div>

            <!-- En-tête -->
            <div class="resultats-entete">
                <div>
                    <h1 class="resultats-compteur">
                        {{ $memoires->count() }} {{ $memoires->count() > 1 ? 'mémoires publiés trouvés' : 'mémoire publié trouvé' }} à l’ENEAM
                    </h1>

                    @if($aDesFiltres)
                        <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px;">
                            @if(request()->filled('q'))
                                <a href="{{ route('catalogue-index', request()->except('q')) }}"
                                   style="display: inline-flex; align-items: center; gap: 5px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 999px; padding: 3px 10px; font-size: 12px; font-weight: 600; text-decoration: none;">
                                    <span>Recherche : « {{ request('q') }} »</span>
                                    <span aria-hidden="true">&times;</span>
                                </a>
                            @endif
                            @if($filiereSelectionnee)
                                <a href="{{ route('catalogue-index', request()->except('filiere')) }}"
                                   style="display: inline-flex; align-items: center; gap: 5px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 999px; padding: 3px 10px; font-size: 12px; font-weight: 600; text-decoration: none;">
                                    <span>Filière : {{ $filiereSelectionnee->nom }}</span>
                                    <span aria-hidden="true">&times;</span>
                                </a>
                            @endif
                            @if(request()->filled('annee'))
                                <a href="{{ route('catalogue-index', request()->except('annee')) }}"
                                   style="display: inline-flex; align-items: center; gap: 5px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; border-radius: 999px; padding: 3px 10px; font-size: 12px; font-weight: 600; text-decoration: none;">
                                    <span>Année : {{ request('annee') }}</span>
                                    <span aria-hidden="true">&times;</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="affichage-modes" role="group" aria-label="Mode d'affichage">
                    <button type="button" class="mode-btn actif" id="btn-mode-liste" aria-label="Affichage en liste">
                        <i class="bi bi-list-ul"></i>
                    </button>
                    <button type="button" class="mode-btn" id="btn-mode-grille" aria-label="Affichage en grille">
                        <i class="bi bi-grid"></i>
                    </button>
                </div>
            </div>

            <!-- Liste des mémoires -->
            <div class="documents-liste" id="liste-documents-catalogue">
                @forelse ($memoires as $memoire)
                    @php
                        $pdfUrl = ($memoire->fichier_pdf || $memoire->fichier)
                            ? route('catalogue.fichier', $memoire->id)
                            : asset('prototype/docs/main.pdf');
                        $auteurNom = $memoire->nomAuteur();
                        $filiereNom = $memoire->nomFiliere();
                        $anneeNom = $memoire->libelleAnnee() ?? '';
                        $encadreurNom = $memoire->nomEncadreur();
                        $estFavori = $estEtudiant && $memoire->estFavoriPour($user);
                    @endphp

                    <article class="doc-carte">
                        <a
                            href="{{ route('catalogue-details', $memoire->id) }}"
                            class="doc-miniature"
                        >
                            <span class="doc-badge">PDF</span>
                            <canvas
                                class="pdf-couverture"
                                data-pdf="{{ $pdfUrl }}"
                            ></canvas>
                        </a>

                        <div class="doc-infos">
                            <div class="doc-stats">
                                {{ $filiereNom }} @if($anneeNom) • Promotion {{ $anneeNom }} @endif
                            </div>

                            <h2 class="doc-titre">
                                <a href="{{ route('catalogue-details', $memoire->id) }}">
                                    {{ $memoire->titre }}
                                </a>
                            </h2>

                            @if($memoire->resume)
                                <p class="doc-extrait">
                                    {{ \Illuminate\Support\Str::limit($memoire->resume, 210) }}
                                </p>
                            @endif

                            <p class="doc-auteur">
                                Soutenu par <strong>{{ $auteurNom }}</strong>
                                @if($encadreurNom)
                                    • Encadreur : {{ $encadreurNom }}
                                @endif
                            </p>
                        </div>

                        <div class="doc-actions">
                            <a
                                href="{{ route('catalogue-details', $memoire->id) }}"
                                class="doc-action-btn"
                                title="Consulter le mémoire"
                                aria-label="Consulter le mémoire"
                                style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none;"
                            >
                                <i class="bi bi-eye"></i>
                            </a>

                            @if($estEtudiant)
                                <form method="POST" action="{{ route('etudiant.favoris.toggle', $memoire->id) }}" class="sgm-favori-form" style="margin: 0;">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="doc-action-btn sgm-favori-btn {{ $estFavori ? 'est-favori' : '' }}"
                                        aria-label="{{ $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                        title="{{ $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' }}"
                                        aria-pressed="{{ $estFavori ? 'true' : 'false' }}"
                                        style="{{ $estFavori ? 'color: #2342ae; border-color: #2342ae; background: #eff6ff;' : '' }}"
                                    >
                                        <i class="bi {{ $estFavori ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
                                    </button>
                                </form>
                            @elseif(!$estAdministration)
                                <a
                                    href="{{ route('etudiant.login') }}"
                                    class="doc-action-btn"
                                    aria-label="Connectez-vous pour ajouter aux favoris"
                                    title="Connectez-vous en tant qu’étudiant pour ajouter aux favoris"
                                    style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none;"
                                >
                                    <i class="bi bi-bookmark"></i>
                                </a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div style="background: #ffffff; border: 1px solid #e9ecf7; border-radius: 8px; padding: 36px 24px; text-align: center; color: #64738a;">
                        <p style="margin: 0 0 8px; font-size: 16px; font-weight: 700; color: #242d3a;">
                            Aucun mémoire publié ne correspond à votre recherche
                        </p>
                        <p style="margin: 0 0 14px; font-size: 14px;">
                            Essayez d’élargir vos filtres ou réinitialisez la recherche pour parcourir toutes les archives.
                        </p>
                        @if($aDesFiltres)
                            <a href="{{ route('catalogue-index') }}" style="display: inline-block; background: var(--bleu-bouton, #2a52c0); color: #ffffff; text-decoration: none; font-size: 13.5px; font-weight: 600; padding: 8px 16px; border-radius: 6px;">
                                Voir tous les mémoires
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</main>

@if($estEtudiant)
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.sgm-favori-form').forEach((form) => {
                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const btn = form.querySelector('.sgm-favori-btn');
                    const icon = btn?.querySelector('i');
                    const csrf = form.querySelector('input[name="_token"]')?.value;
                    if (! btn || ! icon) return;

                    btn.disabled = true;
                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf || '',
                            },
                        });
                        if (! response.ok) {
                            form.submit();
                            return;
                        }
                        const data = await response.json();
                        const actif = Boolean(data.favori);
                        btn.setAttribute('aria-pressed', actif ? 'true' : 'false');
                        btn.setAttribute('aria-label', actif ? 'Retirer des favoris' : 'Ajouter aux favoris');
                        btn.setAttribute('title', actif ? 'Retirer des favoris' : 'Ajouter aux favoris');
                        icon.className = 'bi ' + (actif ? 'bi-bookmark-fill' : 'bi-bookmark');
                        btn.style.color = actif ? '#2342ae' : '';
                        btn.style.borderColor = actif ? '#2342ae' : '';
                        btn.style.background = actif ? '#eff6ff' : '';
                    } catch (e) {
                        form.submit();
                    } finally {
                        btn.disabled = false;
                    }
                });
            });
        });
    </script>
@endif
