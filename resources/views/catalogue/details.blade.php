<!doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ $memoire->titre ?? 'Détails du mémoire' }} | [SGM]-ENEAM</title>

        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        />
        <link rel="stylesheet" href="{{ asset('assets/style.css') }}" />
    </head>

    <body class="dt-page-detail">
        @include('includes.header')

        <p class="dt-message-impression">
            L'impression et l'export de ce mémoire ne sont pas autorisés.
        </p>

        @if(!$memoire)
            <main class="dt-layout" style="padding: 40px 20px; text-align: center;">
                <section class="dt-principal" style="width: 100%; background: #ffffff; padding: 40px; border-radius: 8px; border: 1px solid #e9ecf7;">
                    <h1 class="dt-titre">Aucun mémoire publié sélectionné</h1>
                    <p style="color: #64738a; margin-bottom: 20px;">
                        Ce document n'est pas encore disponible dans les archives publiques de l'ENEAM.
                    </p>
                    <a href="{{ route('catalogue-index') }}" class="dt-btn-vert" style="display: inline-flex; text-decoration: none;">
                        <span>Retour au catalogue</span>
                    </a>
                </section>
            </main>
        @else
            @php
                $pdfUrl = $memoire->fichier_pdf ? asset('storage/' . $memoire->fichier_pdf) : asset('prototype/docs/main.pdf');
                $auteurNom = trim(($memoire->etudiant->prenom ?? $memoire->etudiant->user->prenom ?? '') . ' ' . ($memoire->etudiant->nom ?? $memoire->etudiant->name ?? $memoire->etudiant->user->name ?? 'Étudiant ENEAM'));
                $filiereNom = $memoire->filiere->nom ?? 'Filière ENEAM';
                $anneeNom = $memoire->anneeAcademique->libelle ?? $memoire->anneeAcademique->annee ?? $memoire->anneeAcademique->nom ?? '';
            @endphp

            <main class="dt-layout">
                <section class="dt-principal">
                    <!-- En-tête du document -->
                    <div class="dt-entete">
                        <div>
                            <h1 class="dt-titre">{{ $memoire->titre }}</h1>
                            <div class="dt-meta">
                                <span><i class="bi bi-journal-bookmark"></i> {{ $filiereNom }}</span>
                                @if($anneeNom)
                                    <span class="dt-point">Promotion {{ $anneeNom }}</span>
                                @endif
                                <span class="dt-point" id="meta-pages">Chargement...</span>
                            </div>

                            @if($memoire->mots_cles)
                                <p style="margin: 8px 0; font-size: 13px; color: #64738a;">
                                    <strong>Mots-clés :</strong> {{ $memoire->mots_cles }}
                                </p>
                            @endif

                            <p class="dt-transfert">
                                Soutenu par <strong>{{ $auteurNom }}</strong>
                                @if($memoire->encadreur || $memoire->encadreur_nom)
                                    • Sous la direction de <strong>{{ $memoire->encadreur ? trim(($memoire->encadreur->prenom ?? '') . ' ' . $memoire->encadreur->name) : $memoire->encadreur_nom }}</strong>
                                @endif
                            </p>
                        </div>

                        <div class="dt-reactions">
                            <button type="button" class="dt-icone-btn" aria-label="J'aime">
                                <i class="bi bi-hand-thumbs-up"></i>
                            </button>
                            <button type="button" class="dt-icone-btn" aria-label="Je n'aime pas">
                                <i class="bi bi-hand-thumbs-down"></i>
                            </button>
                            <button type="button" class="dt-icone-btn" aria-label="Signaler">
                                <i class="bi bi-flag"></i>
                            </button>
                        </div>
                    </div>

                    @if($memoire->resume)
                        <div style="background: #f9fafb; border: 1px solid #e9ecf7; border-radius: 6px; padding: 14px 16px; margin-bottom: 18px; font-size: 14px; line-height: 1.55; color: #3a4352;">
                            <strong style="display: block; margin-bottom: 4px; color: #242d3a;">Résumé :</strong>
                            {{ $memoire->resume }}
                        </div>
                    @endif

                    <!-- Actions : aucun téléchargement possible -->
                    <div class="dt-actions">
                        @auth
                            <span class="dt-btn-vert est-lecture" id="btn-principal">
                                <i class="bi bi-eye"></i><span>Lecture complète autorisée</span>
                            </span>
                        @else
                            <a
                                href="{{ route('etudiant.login') }}"
                                class="dt-btn-vert"
                                id="btn-principal"
                            >
                                <span>Se connecter pour lire en entier</span>
                            </a>
                        @endauth

                        <button type="button" class="dt-outil-nu" aria-label="Enregistrer">
                            <i class="bi bi-bookmark"></i>
                        </button>
                        <button type="button" class="dt-outil-nu" aria-label="Partager" id="btn-partager">
                            <i class="bi bi-share"></i>
                        </button>
                        <button type="button" class="dt-outil-nu dt-plein-ecran" aria-label="Plein écran" id="btn-plein-ecran">
                            <i class="bi bi-fullscreen"></i>
                        </button>
                    </div>

                    <!-- Visionneuse -->
                    <div class="dt-visionneuse" id="visionneuse">
                        <div class="dt-outils">
                            <button type="button" class="dt-outil" id="btn-recherche" aria-label="Rechercher dans le document">
                                <i class="bi bi-search"></i>
                            </button>
                            <div class="dt-sep"></div>
                            <button type="button" class="dt-outil" id="btn-precedent" aria-label="Page précédente">
                                <i class="bi bi-chevron-up"></i>
                            </button>
                            <input
                                type="number"
                                class="dt-page-input"
                                id="page-courante"
                                value="1"
                                min="1"
                                aria-label="Numéro de page"
                            />
                            <span class="dt-total" id="page-total">-</span>
                            <button type="button" class="dt-outil" id="btn-suivant" aria-label="Page suivante">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <div class="dt-sep"></div>
                            <button type="button" class="dt-outil" id="btn-zoom-moins" aria-label="Zoom arrière">
                                <i class="bi bi-zoom-out"></i>
                            </button>
                            <button type="button" class="dt-outil" id="btn-zoom-plus" aria-label="Zoom avant">
                                <i class="bi bi-zoom-in"></i>
                            </button>
                        </div>

                        <div class="dt-defilement" id="defilement">
                            <div class="dt-pages" id="pages"></div>

                            <!-- Mur de connexion pour les visiteurs non connectés -->
                            <div id="mur" hidden style="padding: 28px 20px; text-align: center; background: rgba(255, 255, 255, 0.96); border-top: 1px solid #e9ecf7;">
                                <p style="font-weight: 700; font-size: 16px; color: #242d3a; margin: 0 0 8px;">
                                    Aperçu limité aux premières pages
                                </p>
                                <p style="font-size: 14px; color: #64738a; margin: 0 0 16px;">
                                    Connectez-vous avec votre compte étudiant ou personnel ENEAM pour consulter l'intégralité du mémoire.
                                </p>
                                <a href="{{ route('etudiant.login') }}" class="dt-btn-vert" style="display: inline-flex; text-decoration: none;">
                                    <span>Se connecter maintenant</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Suggestions -->
                <aside class="dt-suggestions">
                    <h2>Vous aimerez peut-être aussi</h2>

                    @forelse($suggestions ?? [] as $sug)
                        @php
                            $sugPdf = $sug->fichier_pdf ? asset('storage/' . $sug->fichier_pdf) : asset('prototype/docs/main.pdf');
                        @endphp
                        <a href="{{ route('catalogue-details', $sug->id) }}" class="dt-suggestion">
                            <div class="dt-vignette">
                                <span class="dt-badge">PDF</span>
                                <canvas data-pdf="{{ $sugPdf }}"></canvas>
                            </div>
                            <div class="dt-sug-infos">
                                <span>{{ $sug->filiere->nom ?? 'ENEAM' }}</span>
                                <p class="dt-sug-titre">{{ $sug->titre }}</p>
                                <span class="dt-sug-pages">Consulter</span>
                            </div>
                        </a>
                    @empty
                        <p style="font-size: 13px; color: #64738a;">
                            Aucune autre archive publiée pour le moment.
                        </p>
                    @endforelse
                </aside>
            </main>
        @endif

        @include('includes.footer')

        @if($memoire)
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
            <script>
                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";

                const SOURCE_PDF = "{{ $pdfUrl }}";
                const PAGES_LIBRES = 2;
                const PAGES_FLOUES = 1;
                const ESTCONNECTE = {{ Auth::check() ? 'true' : 'false' }};

                const $ = (id) => document.getElementById(id);
                const conteneur = $("pages");
                const defilement = $("defilement");
                const champPage = $("page-courante");

                let pdf = null;
                let totalPages = 1;
                let ratio = 1.414;
                let zoom = 1;
                const feuilles = [];

                async function dessinerPage(numero, canvas, largeurCible) {
                    if (!pdf) return dessinerSecours(numero, canvas, largeurCible);
                    const page = await pdf.getPage(numero);
                    const base = page.getViewport({ scale: 1 });
                    const scale = largeurCible / base.width;
                    const vp = page.getViewport({ scale });
                    canvas.width = Math.floor(vp.width);
                    canvas.height = Math.floor(vp.height);
                    await page.render({
                        canvasContext: canvas.getContext("2d"),
                        viewport: vp,
                    }).promise;
                }

                function dessinerSecours(numero, canvas, largeur) {
                    canvas.width = largeur;
                    canvas.height = Math.floor(largeur * ratio);
                    const c = canvas.getContext("2d");
                    c.fillStyle = "#fff";
                    c.fillRect(0, 0, canvas.width, canvas.height);
                    c.fillStyle = "#151515";
                    c.font = `bold ${largeur * 0.035}px sans-serif`;
                    c.textAlign = "center";
                    c.fillText(
                        numero === 1 ? "MÉMOIRE DE FIN DE CYCLE" : "Page " + numero,
                        largeur / 2,
                        largeur * 0.25
                    );
                }

                async function dessinerFloue(numero, canvas) {
                    await dessinerPage(numero, canvas, 40);
                }

                function creerFeuille(numero, floue) {
                    const div = document.createElement("div");
                    div.className = "dt-feuille" + (floue ? " est-floue" : "");
                    div.dataset.n = numero;
                    div.style.aspectRatio = `1 / ${ratio}`;
                    const canvas = document.createElement("canvas");
                    div.appendChild(canvas);
                    conteneur.appendChild(div);
                    feuilles.push(div);
                    return { div, canvas };
                }

                async function init() {
                    try {
                        pdf = await pdfjsLib.getDocument(SOURCE_PDF).promise;
                        totalPages = pdf.numPages;
                        const p1 = await pdf.getPage(1);
                        const v = p1.getViewport({ scale: 1 });
                        ratio = v.height / v.width;
                    } catch (e) {
                        console.warn("PDF indisponible :", e);
                    }

                    $("page-total").textContent = totalPages;
                    $("meta-pages").textContent = totalPages + (totalPages > 1 ? " pages" : " page");
                    champPage.max = totalPages;

                    const largeur = Math.min(900, conteneur.clientWidth || 780) * 1.5;

                    if (ESTCONNECTE) {
                        const obs = new IntersectionObserver(
                            (entrees) => {
                                entrees.forEach((en) => {
                                    if (!en.isIntersecting) return;
                                    obs.unobserve(en.target);
                                    dessinerPage(
                                        +en.target.dataset.n,
                                        en.target.querySelector("canvas"),
                                        largeur
                                    );
                                });
                            },
                            { root: defilement, rootMargin: "600px 0px" }
                        );
                        for (let n = 1; n <= totalPages; n++) {
                            obs.observe(creerFeuille(n, false).div);
                        }
                    } else {
                        const nettes = Math.min(PAGES_LIBRES, totalPages);
                        for (let n = 1; n <= nettes; n++) {
                            const f = creerFeuille(n, false);
                            dessinerPage(n, f.canvas, largeur);
                        }
                        const floues = Math.min(totalPages, nettes + PAGES_FLOUES);
                        for (let n = nettes + 1; n <= floues; n++) {
                            const f = creerFeuille(n, true);
                            dessinerFloue(n, f.canvas);
                        }
                        if (totalPages > nettes) {
                            const mur = $("mur");
                            if (mur) mur.hidden = false;
                        }
                    }
                    suivrePage();
                }

                function allerA(n) {
                    n = Math.max(1, Math.min(totalPages, n));
                    const cible = feuilles.find((f) => +f.dataset.n === n);
                    if (cible) {
                        defilement.scrollTo({ top: cible.offsetTop - 12 });
                    } else if (!ESTCONNECTE && $("mur")) {
                        $("mur").scrollIntoView({ behavior: "smooth", block: "center" });
                    }
                    champPage.value = n;
                }

                function suivrePage() {
                    const haut = defilement.scrollTop + defilement.clientHeight / 3;
                    let courante = 1;
                    for (const f of feuilles) {
                        if (f.offsetTop <= haut) courante = +f.dataset.n;
                    }
                    if (document.activeElement !== champPage) champPage.value = courante;
                }
                defilement.addEventListener("scroll", suivrePage, { passive: true });

                const pageActuelle = () => +champPage.value || 1;
                $("btn-precedent").onclick = () => allerA(pageActuelle() - 1);
                $("btn-suivant").onclick = () => allerA(pageActuelle() + 1);
                champPage.addEventListener("keydown", (e) => {
                    if (e.key === "Enter") allerA(+champPage.value);
                });

                function appliquerZoom() {
                    conteneur.style.width = zoom * 100 + "%";
                    conteneur.style.maxWidth = zoom <= 1 ? "100%" : "none";
                    conteneur.style.margin = zoom <= 1 ? "0 auto" : "0";
                }
                $("btn-zoom-plus").onclick = () => {
                    zoom = Math.min(2.5, zoom + 0.25);
                    appliquerZoom();
                };
                $("btn-zoom-moins").onclick = () => {
                    zoom = Math.max(0.5, zoom - 0.25);
                    appliquerZoom();
                };

                $("btn-plein-ecran").onclick = () => {
                    const v = $("visionneuse");
                    document.fullscreenElement ? document.exitFullscreen() : v.requestFullscreen?.();
                };

                $("btn-partager").onclick = async () => {
                    const lien = location.href;
                    try {
                        if (navigator.share) await navigator.share({ title: document.title, url: lien });
                        else {
                            await navigator.clipboard.writeText(lien);
                            alert("Lien copié dans le presse-papiers.");
                        }
                    } catch (_) {}
                };

                const zone = $("visionneuse");
                ["contextmenu", "dragstart", "copy", "cut"].forEach((ev) =>
                    zone.addEventListener(ev, (e) => e.preventDefault())
                );

                document.querySelectorAll(".dt-vignette canvas").forEach(async (c) => {
                    try {
                        const doc = await pdfjsLib.getDocument(c.dataset.pdf).promise;
                        const p = await doc.getPage(1);
                        const base = p.getViewport({ scale: 1 });
                        const vp = p.getViewport({ scale: 160 / base.width });
                        c.width = vp.width;
                        c.height = vp.height;
                        await p.render({ canvasContext: c.getContext("2d"), viewport: vp }).promise;
                    } catch (_) {
                        c.width = 80;
                        c.height = 110;
                        const x = c.getContext("2d");
                        x.fillStyle = "#faf9f5";
                        x.fillRect(0, 0, 80, 110);
                        x.fillStyle = "#2342ae";
                        x.fillRect(0, 22, 80, 3);
                    }
                });

                init();
            </script>
        @endif
    </body>
</html>
