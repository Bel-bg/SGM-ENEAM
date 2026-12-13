@extends('layouts.admin')

@section('title', 'Archives publiées | [SGM]-ENEAM')
@section('page-title', 'Archives publiées')
@section('page-subtitle', 'Consultez et gérez les mémoires rendus publics dans le catalogue numérique de l’ENEAM.')

@section('page-actions')
    @if(Auth::user()->hasAnyRole(['bibliothecaire', 'admin']))
        <a
            href="{{ route('admin.archives.create') }}"
            style="
                background: var(--bleu-bouton, #2a52c0);
                color: #ffffff;
                padding: 9px 15px;
                border-radius: var(--rayon, 6px);
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 7px;
            "
        >
            <i class="bi bi-cloud-arrow-up"></i>
            <span>+ Importer un ancien mémoire</span>
        </a>
    @endif
@endsection

@section('content')
    @php
        $totalPublies = $memoires->count();
        $filieresUniques = $memoires->map(fn ($m) => $m->nomFiliere())->filter()->unique()->count();
        $enAttentePub = \App\Models\Memoire::where('statut', 'valide_chef_dep')->count();
    @endphp

    <!-- Indicateurs clés -->
    <div class="admin-stats-grille" style="margin-bottom: 24px;">
        <div class="admin-stat-carte">
            <p class="admin-stat-label">Mémoires publics au catalogue</p>
            <p class="admin-stat-valeur" style="color: var(--bleu, #2342ae);">{{ $totalPublies }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Filières représentées</p>
            <p class="admin-stat-valeur">{{ $filieresUniques }}</p>
        </div>

        <div class="admin-stat-carte">
            <p class="admin-stat-label">Validés en attente de diffusion</p>
            <p class="admin-stat-valeur" style="color: #d97706;">{{ $enAttentePub }}</p>
        </div>
    </div>

    <!-- Barre de recherche et filtres -->
    <div class="admin-carte" style="margin-bottom: 24px;">
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px;" id="sgm-archive-filtres">
            <div>
                <label for="archive-search" style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--texte-discret, #64738a); margin-bottom: 6px;">
                    Rechercher dans les archives
                </label>
                <input
                    type="text"
                    id="archive-search"
                    placeholder="Titre, étudiant, encadreur ou mots-clés..."
                    style="width: 100%; padding: 10px 12px; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; background: #ffffff; color: var(--texte-titre, #242d3a); outline: none;"
                >
            </div>

            <div>
                <label for="archive-filiere" style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--texte-discret, #64738a); margin-bottom: 6px;">
                    Filière
                </label>
                <select
                    id="archive-filiere"
                    style="width: 100%; padding: 10px 12px; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; background: #ffffff; color: var(--texte-titre, #242d3a); outline: none;"
                >
                    <option value="">Toutes les filières</option>
                    @foreach($memoires->map(fn($m) => $m->nomFiliere())->filter()->unique() as $nomFiliere)
                        <option value="{{ strtolower($nomFiliere) }}">{{ $nomFiliere }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="archive-annee" style="display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--texte-discret, #64738a); margin-bottom: 6px;">
                    Année académique
                </label>
                <select
                    id="archive-annee"
                    style="width: 100%; padding: 10px 12px; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; background: #ffffff; color: var(--texte-titre, #242d3a); outline: none;"
                >
                    <option value="">Toutes les années</option>
                    @foreach($memoires->map(fn($m) => $m->libelleAnnee())->filter()->unique() as $libAnnee)
                        <option value="{{ strtolower($libAnnee) }}">{{ $libAnnee }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Liste des mémoires publiés avec miniature PDF identique au catalogue -->
    <div id="sgm-archives-liste" style="display: flex; flex-direction: column; gap: 16px;">
        @forelse($memoires as $memoire)
            @php
                $auteurNom = $memoire->nomAuteur();
                $filiereNom = $memoire->nomFiliere();
                $anneeLib = $memoire->libelleAnnee() ?? 'N/A';
                $encadreurNom = $memoire->nomEncadreur() ?? 'Non renseigné';
                $searchData = strtolower($memoire->titre . ' ' . $auteurNom . ' ' . $filiereNom . ' ' . ($memoire->mots_cles ?? '') . ' ' . $encadreurNom);
                $pdfUrl = ($memoire->fichier_pdf || $memoire->fichier)
                    ? route('admin.memoires.fichier', $memoire->id)
                    : asset('prototype/docs/main.pdf');
            @endphp

            <article
                class="sgm-archive-carte"
                data-search="{{ $searchData }}"
                data-filiere="{{ strtolower($filiereNom) }}"
                data-annee="{{ strtolower($anneeLib) }}"
                style="
                    background: var(--fond-bandeau, #ffffff);
                    border: 1px solid var(--bordure-bandeau, #e9ecf7);
                    border-radius: var(--rayon, 6px);
                    padding: 18px;
                    display: flex;
                    gap: 20px;
                    align-items: flex-start;
                    transition: border-color 0.2s ease, box-shadow 0.2s ease;
                "
            >
                <!-- Miniature PDF identique au catalogue public -->
                <a
                    href="{{ Route::has('catalogue-details') ? route('catalogue-details', $memoire->id) : $pdfUrl }}"
                    target="_blank"
                    title="Aperçu du document PDF"
                    style="
                        position: relative;
                        width: 132px;
                        min-width: 132px;
                        height: 182px;
                        border: 1px solid var(--separateur, #cad4e0);
                        border-radius: 4px;
                        overflow: hidden;
                        background: #faf9f5;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        flex-shrink: 0;
                        text-decoration: none;
                    "
                >
                    <span style="
                        position: absolute;
                        top: 8px;
                        left: 8px;
                        background: #181e2b;
                        color: #ffffff;
                        font-size: 10px;
                        font-weight: 700;
                        letter-spacing: 0.04em;
                        padding: 2px 6px;
                        border-radius: 3px;
                        z-index: 2;
                    ">PDF</span>
                    <canvas
                        class="admin-pdf-couverture"
                        data-pdf="{{ $pdfUrl }}"
                        style="width: 100%; height: 100%; object-fit: cover; display: block;"
                    ></canvas>
                </a>

                <!-- Contenu & Métadonnées -->
                <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; justify-content: space-between; min-height: 182px;">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 8px;">
                            <span style="background: #eff6ff; color: var(--bleu, #2342ae); font-size: 11.5px; font-weight: 700; padding: 3px 9px; border-radius: 4px;">
                                {{ $filiereNom }}
                            </span>
                            <span style="background: var(--fond-page, #f9fafb); border: 1px solid var(--separateur, #cad4e0); color: var(--texte, #3a4352); font-size: 11.5px; font-weight: 600; padding: 2px 8px; border-radius: 4px;">
                                Promotion {{ $anneeLib }}
                            </span>
                            @if($memoire->estArchiveImportee())
                                <span style="background: #fef3c7; color: #92400e; font-size: 11.5px; font-weight: 700; padding: 3px 9px; border-radius: 4px;">
                                    Archive importée
                                </span>
                            @endif
                            <span style="background: #166534; color: #fff; font-size: 11.5px; font-weight: 700; padding: 3px 9px; border-radius: 4px; margin-left: auto;">
                                Public au catalogue
                            </span>
                        </div>

                        <h2 style="margin: 0 0 8px; font-size: 16.5px; font-weight: 700; color: var(--texte-titre, #242d3a); line-height: 1.35;">
                            <a href="{{ Route::has('catalogue-details') ? route('catalogue-details', $memoire->id) : $pdfUrl }}" target="_blank" style="text-decoration: none; color: inherit;">
                                {{ $memoire->titre }}
                            </a>
                        </h2>

                        <p style="margin: 0 0 10px; font-size: 13.5px; color: var(--texte, #3a4352); line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            {{ $memoire->resume }}
                        </p>

                        <div style="font-size: 12.5px; color: var(--texte-discret, #64738a);">
                            Soutenu par <strong style="color: var(--texte-titre, #242d3a);">{{ $auteurNom }}</strong>
                            • Encadreur : <span>{{ $encadreurNom }}</span>
                            @if(!empty($memoire->mots_cles))
                                • Mots-clés : <em>{{ $memoire->mots_cles }}</em>
                            @endif
                        </div>
                    </div>

                    <!-- Actions en bas de carte -->
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--bordure-bandeau, #e9ecf7);">
                        <a
                            href="{{ Route::has('catalogue-details') ? route('catalogue-details', $memoire->id) : $pdfUrl }}"
                            target="_blank"
                            style="
                                background: var(--bleu-bouton, #2a52c0);
                                color: #ffffff;
                                text-decoration: none;
                                font-size: 12.5px;
                                font-weight: 600;
                                padding: 7px 14px;
                                border-radius: var(--rayon, 6px);
                                display: inline-flex;
                                align-items: center;
                                gap: 6px;
                            "
                        >
                            <i class="bi bi-eye"></i>
                            <span>Voir dans le catalogue</span>
                        </a>

                        <a
                            href="{{ $pdfUrl }}"
                            target="_blank"
                            style="
                                background: #ffffff;
                                color: var(--texte-titre, #242d3a);
                                border: 1px solid var(--separateur, #cad4e0);
                                text-decoration: none;
                                font-size: 12.5px;
                                font-weight: 600;
                                padding: 6px 12px;
                                border-radius: var(--rayon, 6px);
                                display: inline-flex;
                                align-items: center;
                                gap: 6px;
                            "
                        >
                            <i class="bi bi-file-earmark-pdf"></i>
                            <span>Ouvrir le PDF brut</span>
                        </a>

                        @if(Auth::user()->hasAnyRole(['admin', 'bibliothecaire']) && $memoire->estArchiveImportee() && Route::has('admin.archives.edit'))
                            <a
                                href="{{ route('admin.archives.edit', $memoire->id) }}"
                                style="
                                    background: #ffffff;
                                    color: var(--texte-titre, #242d3a);
                                    border: 1px solid var(--separateur, #cad4e0);
                                    text-decoration: none;
                                    font-size: 12.5px;
                                    font-weight: 600;
                                    padding: 6px 12px;
                                    border-radius: var(--rayon, 6px);
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 6px;
                                "
                            >
                                <i class="bi bi-pencil"></i>
                                <span>Modifier</span>
                            </a>
                        @endif

                        @if(Auth::user()->hasAnyRole(['admin', 'bibliothecaire']) && Route::has('admin.memoires.publier'))
                            <div style="margin-left: auto; display: inline-flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                <form method="POST" action="{{ route('admin.memoires.publier', $memoire->id) }}" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="visibilite" value="masque">
                                    <button
                                        type="submit"
                                        onclick="return confirm('Retirer ce mémoire du catalogue public ?')"
                                        style="
                                            background: #ffffff;
                                            color: #b91c1c;
                                            border: 1px solid #fecaca;
                                            font-size: 12.5px;
                                            font-weight: 600;
                                            padding: 6px 12px;
                                            border-radius: var(--rayon, 6px);
                                            cursor: pointer;
                                            display: inline-flex;
                                            align-items: center;
                                            gap: 6px;
                                        "
                                    >
                                        <span>Retirer du public</span>
                                    </button>
                                </form>

                                @if($memoire->estArchiveImportee() && Route::has('admin.archives.destroy'))
                                    <form method="POST" action="{{ route('admin.archives.destroy', $memoire->id) }}" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            onclick="return confirm('Supprimer définitivement cet ancien mémoire et son fichier PDF ?')"
                                            style="
                                                background: #dc2626;
                                                color: #fff;
                                                border: 1px solid #dc2626;
                                                font-size: 12.5px;
                                                font-weight: 600;
                                                padding: 6px 12px;
                                                border-radius: var(--rayon, 6px);
                                                cursor: pointer;
                                                display: inline-flex;
                                                align-items: center;
                                                gap: 6px;
                                            "
                                        >
                                            <span>Supprimer</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="admin-carte" style="text-align: center; padding: 40px 20px; color: var(--texte-discret, #64738a);">
                Aucun mémoire n'est encore publié dans les archives publiques.
            </div>
        @endforelse
    </div>

    <!-- PDF.js pour générer les couvertures identiques au catalogue -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        (function () {
            if (typeof pdfjsLib !== 'undefined') {
                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                async function dessinerCouvertureAdmin(sourcePdf, canvas) {
                    try {
                        const pdf = await pdfjsLib.getDocument(sourcePdf).promise;
                        const page = await pdf.getPage(1);

                        const largeur = 132 * 1.5;
                        const viewportInitial = page.getViewport({ scale: 1 });
                        const scale = largeur / viewportInitial.width;
                        const viewport = page.getViewport({ scale });

                        canvas.width = Math.floor(viewport.width);
                        canvas.height = Math.floor(viewport.height);

                        await page.render({
                            canvasContext: canvas.getContext('2d'),
                            viewport: viewport
                        }).promise;
                    } catch (err) {
                        const ctx = canvas.getContext('2d');
                        canvas.width = 132;
                        canvas.height = 182;

                        ctx.fillStyle = '#faf9f5';
                        ctx.fillRect(0, 0, 132, 182);

                        ctx.fillStyle = '#2342ae';
                        ctx.fillRect(0, 32, 132, 5);

                        ctx.fillStyle = '#242d3a';
                        ctx.font = 'bold 11px sans-serif';
                        ctx.fillText('MÉMOIRE ENEAM', 14, 68);

                        ctx.fillStyle = '#64738a';
                        ctx.font = '10px sans-serif';
                        ctx.fillText('Aperçu PDF', 14, 92);
                    }
                }

                document.querySelectorAll('.admin-pdf-couverture').forEach(function (canvas) {
                    dessinerCouvertureAdmin(canvas.dataset.pdf, canvas);
                });
            }

            // Filtrage dynamique côté client
            const searchInput = document.getElementById('archive-search');
            const filiereSelect = document.getElementById('archive-filiere');
            const anneeSelect = document.getElementById('archive-annee');
            const cartes = document.querySelectorAll('.sgm-archive-carte');
            const filtresGrid = document.getElementById('sgm-archive-filtres');

            function updateResponsive() {
                if (!filtresGrid) return;
                filtresGrid.style.gridTemplateColumns = window.innerWidth <= 850 ? '1fr' : '2fr 1fr 1fr';
            }
            updateResponsive();
            window.addEventListener('resize', updateResponsive);

            function filtrerArchives() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const f = (filiereSelect?.value || '').trim().toLowerCase();
                const a = (anneeSelect?.value || '').trim().toLowerCase();

                cartes.forEach(function (carte) {
                    const matchText = !q || carte.dataset.search.includes(q);
                    const matchFiliere = !f || carte.dataset.filiere === f;
                    const matchAnnee = !a || carte.dataset.annee === a;
                    carte.style.display = (matchText && matchFiliere && matchAnnee) ? 'flex' : 'none';
                });
            }

            if (searchInput) searchInput.addEventListener('input', filtrerArchives);
            if (filiereSelect) filiereSelect.addEventListener('change', filtrerArchives);
            if (anneeSelect) anneeSelect.addEventListener('change', filtrerArchives);
        })();
    </script>
@endsection
