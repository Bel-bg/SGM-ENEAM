<main class="recherche-page">
    <div class="recherche-conteneur">
        <!-- Filtres -->
        <aside class="filtres-sidebar">
            <div class="filtres-entete">
                <span class="filtres-titre">Filtrer par</span>
                <a href="{{ route('catalogue-index') }}" class="btn-effacer" style="text-decoration: none;">
                    Tout effacer
                </a>
            </div>

            <form method="GET" action="{{ route('catalogue-index') }}" id="form-filtres-catalogue">
                <div class="filtres-groupe" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 18px;">
                    <select name="annee" class="filtre-select" onchange="this.form.submit()" style="width: 100%; cursor: pointer;">
                        <option value="">Toutes les années</option>
                        @if(isset($anneesMemoires) && $anneesMemoires->isNotEmpty())
                            @foreach($anneesMemoires as $anneeLibelle)
                                <option value="{{ $anneeLibelle }}" {{ request('annee') == $anneeLibelle ? 'selected' : '' }}>
                                    {{ $anneeLibelle }}
                                </option>
                            @endforeach
                        @elseif(isset($annees))
                            @foreach($annees as $annee)
                                @php
                                    $libelle = $annee->libelle ?? $annee->annee ?? $annee->nom ?? null;
                                @endphp
                                @if($libelle)
                                    <option value="{{ $annee->id }}" {{ request('annee') == $annee->id ? 'selected' : '' }}>
                                        {{ $libelle }}
                                    </option>
                                @endif
                            @endforeach
                        @endif
                    </select>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Mot-clé, titre, auteur..."
                        style="width: 100%; padding: 9px 12px; border: 1px solid var(--separateur, #cad4e0); border-radius: 6px; font-size: 13.5px; background: #ffffff; color: #242d3a;"
                    >
                </div>

                <div class="filtres-categories">
                    <span class="filtres-sous-titre">Afficher par filière</span>

                    <div class="categories-liste">
                        <a href="{{ route('catalogue-index', request()->except('filiere')) }}"
                           class="categorie-btn {{ !request('filiere') ? 'actif' : '' }}"
                           style="display: block; text-decoration: none; {{ !request('filiere') ? 'font-weight: 700; color: var(--bleu, #2342ae);' : '' }}">
                            Toutes les filières
                        </a>

                        @if(isset($filieres))
                            @foreach($filieres as $filiere)
                                <a href="{{ route('catalogue-index', array_merge(request()->query(), ['filiere' => $filiere->id])) }}"
                                   class="categorie-btn {{ request('filiere') == $filiere->id ? 'actif' : '' }}"
                                   style="display: block; text-decoration: none; {{ request('filiere') == $filiere->id ? 'font-weight: 700; color: var(--bleu, #2342ae);' : '' }}">
                                    {{ $filiere->nom }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </form>
        </aside>

        <!-- Résultats -->
        <section class="resultats-contenu">
            <div class="barre-test-local"></div>

            <!-- En-tête -->
            <div class="resultats-entete">
                <h1 class="resultats-compteur">
                    {{ $memoires->count() }} {{ $memoires->count() > 1 ? 'mémoires publiés trouvés' : 'mémoire publié trouvé' }} à l’ENEAM
                </h1>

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

                            <button
                                type="button"
                                class="doc-action-btn"
                                aria-label="Enregistrer"
                                title="Ajouter aux favoris"
                            >
                                <i class="bi bi-bookmark"></i>
                            </button>
                        </div>
                    </article>
                @empty
                    <div style="background: #ffffff; border: 1px solid #e9ecf7; border-radius: 8px; padding: 36px 24px; text-align: center; color: #64738a;">
                        <p style="margin: 0 0 8px; font-size: 16px; font-weight: 700; color: #242d3a;">
                            Aucun mémoire publié disponible pour le moment
                        </p>
                        <p style="margin: 0; font-size: 14px;">
                            Les mémoires validés par les départements et publiés par la bibliothèque apparaîtront ici.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</main>
