    <div class="plagiat-entete">
        <div>
            @if ($afficherIntro ?? true)
                <p class="plagiat-intro">
                    @if(isset($memoireCible) && $memoireCible)
                        Vérification automatique du mémoire sélectionné avant validation. Il est comparé
                        phrase par phrase à l’ensemble des mémoires disponibles dans la base de comparaison
                        ({{ $corpusCount }} mémoire(s) enregistré(s)).
                    @else
                        Déposez le nouveau mémoire à vérifier. Il sera comparé phrase par phrase à
                        l’ensemble des mémoires disponibles dans la base de comparaison
                        ({{ $corpusCount }} mémoire(s) enregistré(s)) afin de calculer un taux de
                        similitudes.
                    @endif
                </p>
            @endif
            <p class="plagiat-note">
                <strong>Règle de décision :</strong> au-delà de 20 % de similitudes,
                le mémoire est considéré comme plagié et les mémoires sources sont affichés.
            </p>
        </div>
        <span class="plagiat-seuil">
            <span class="plagiat-seuil-point" aria-hidden="true"></span>
            Seuil : 20 %
        </span>
    </div>

    @if(isset($memoireCible) && $memoireCible)
        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-left: 4px solid var(--bleu, #2342ae); border-radius: var(--rayon, 6px); padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div>
                <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--bleu, #2342ae);">
                    Mémoire en cours de vérification
                </div>
                <div style="font-size: 15px; font-weight: 700; color: var(--texte-titre, #242d3a); margin-top: 2px;">
                    {{ $memoireCible->titre }}
                </div>
                <div style="font-size: 12.5px; color: var(--texte-discret, #64738a); margin-top: 2px;">
                    Déposé par {{ strtoupper($memoireCible->etudiant->user->name ?? $memoireCible->etudiant->nom ?? 'Étudiant') }} {{ $memoireCible->etudiant->user->prenom ?? $memoireCible->etudiant->prenom ?? '' }}
                </div>
            </div>

            @if(Route::has('admin.memoires.index'))
                <a href="{{ route('admin.memoires.index') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); color: var(--texte-titre, #242d3a); text-decoration: none; font-size: 13px; font-weight: 600;">
                    <i class="bi bi-arrow-left"></i>
                    <span>Retour aux mémoires à valider</span>
                </a>
            @endif
        </div>
    @endif

    @if ($corpusCount === 0)
        <div class="plagiat-avertissement" role="status">
            Aucun mémoire n’est encore enregistré dans la base de comparaison. Publiez d’abord au moins un mémoire validé pour activer la détection.
        </div>
    @endif

    <form id="plagiat-form" class="plagiat-form" novalidate @if(isset($memoireCible) && $memoireCible) hidden @endif>
        @csrf

        <div class="plagiat-depots est-unique">
            <div class="plagiat-depot" data-slot="submitted" tabindex="0" role="button"
                 aria-label="Déposer le nouveau mémoire à vérifier">
                <input type="file" accept="application/pdf,.pdf" hidden data-input="submitted">
                <button type="button" class="plagiat-retirer" data-retirer="submitted" hidden
                        aria-label="Retirer le nouveau mémoire">&times;</button>

                <span class="plagiat-depot-icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6"/>
                        <path d="M9 15l2 2 4-4"/>
                    </svg>
                </span>
                <span class="plagiat-depot-titre">Nouveau mémoire</span>
                <span class="plagiat-depot-aide" data-aide="submitted">
                    Glissez le PDF ici ou cliquez pour parcourir
                </span>
                <span class="plagiat-depot-contrainte">PDF &middot; 60 Mo max</span>

                <span class="plagiat-fichier" data-fichier="submitted" hidden>
                    <span class="plagiat-fichier-nom" data-nom="submitted"></span>
                    <span class="plagiat-fichier-taille" data-taille="submitted"></span>
                </span>

                <span class="plagiat-progression" data-progression="submitted" hidden>
                    <span class="plagiat-progression-barre" data-barre="submitted"></span>
                </span>
            </div>
        </div>

        <div class="plagiat-actions">
            <button type="submit" id="plagiat-submit" class="plagiat-bouton" @disabled($corpusCount === 0)>
                <span class="plagiat-spinner" aria-hidden="true" hidden></span>
                <span>Analyser le mémoire</span>
            </button>
            <p class="plagiat-statut" id="plagiat-statut" aria-live="polite"></p>
        </div>
    </form>

    <div id="plagiat-attente" class="plagiat-attente" role="status" aria-live="polite" hidden>
        <span class="plagiat-attente-anneau" aria-hidden="true"></span>
        <p class="plagiat-attente-titre" id="plagiat-attente-titre">Analyse en cours…</p>
        <p class="plagiat-attente-texte" id="plagiat-attente-texte">
            Nous comparons le mémoire à l’ensemble des mémoires de la base de comparaison.
            Merci de patienter quelques instants.
        </p>
        <span class="plagiat-attente-barre" aria-hidden="true"><span></span></span>
    </div>

    <div id="plagiat-erreur" class="plagiat-erreur" role="alert" hidden></div>

    <section id="plagiat-resultats" class="plagiat-resultats" hidden>
        <div class="plagiat-score-carte">
            <div class="plagiat-jauge" id="plagiat-jauge">
                <span class="plagiat-jauge-valeur" id="plagiat-score">0 %</span>
            </div>

            <div class="plagiat-score-details">
                <p class="plagiat-verdict" id="plagiat-verdict"></p>
                <p class="plagiat-verdict-detail" id="plagiat-verdict-detail"></p>

                <div class="plagiat-stats">
                    <div class="plagiat-stat">
                        <span class="plagiat-stat-valeur" id="stat-documents">0</span>
                        <span class="plagiat-stat-label">mémoires comparés</span>
                    </div>
                    <div class="plagiat-stat">
                        <span class="plagiat-stat-valeur" id="stat-phrases">0</span>
                        <span class="plagiat-stat-label">phrases analysées</span>
                    </div>
                    <div class="plagiat-stat">
                        <span class="plagiat-stat-valeur" id="stat-similaires">0</span>
                        <span class="plagiat-stat-label">phrases similaires</span>
                    </div>
                    <div class="plagiat-stat">
                        <span class="plagiat-stat-valeur" id="stat-duree">0 s</span>
                        <span class="plagiat-stat-label">temps d’analyse</span>
                    </div>
                </div>

                <div class="plagiat-score-actions">
                    <button type="button" id="plagiat-reinitialiser" class="plagiat-bouton-secondaire">
                        {{ isset($memoireCible) && $memoireCible ? 'Relancer l’analyse' : 'Nouvelle analyse' }}
                    </button>
                    <button type="button" id="plagiat-voir-details" class="plagiat-bouton-secondaire est-principal" hidden>
                        Voir les mémoires concernés
                    </button>
                </div>
            </div>
        </div>

        <div id="plagiat-details" hidden>
            <div class="admin-carte plagiat-resultats-carte">
                <div class="plagiat-resultats-entete">
                    <div>
                        <h2 class="plagiat-resultats-titre">Mémoires sources</h2>
                        <p class="plagiat-resultats-sous-titre" id="plagiat-resume"></p>
                    </div>

                    <div class="plagiat-filtres" role="group" aria-label="Filtrer les mémoires sources">
                        <button type="button" class="plagiat-filtre est-actif" data-filtre="toutes">
                            Toutes les sources
                        </button>
                        <button type="button" class="plagiat-filtre" data-filtre="plagies">
                            Plagiés (&gt; 20 %)
                        </button>
                    </div>
                </div>

                <div class="plagiat-tableau-wrap">
                    <table class="plagiat-tableau">
                        <thead>
                            <tr>
                                <th class="plagiat-col-position">#</th>
                                <th>Mémoire de la base</th>
                                <th>Informations</th>
                                <th class="plagiat-col-score">Similarité</th>
                                <th>Fichier</th>
                            </tr>
                        </thead>
                        <tbody id="plagiat-corps"></tbody>
                    </table>
                </div>

                <p class="plagiat-vide" id="plagiat-aucune" hidden>
                    Aucun mémoire ne correspond à ce filtre.
                </p>
            </div>

            <div class="admin-carte plagiat-resultats-carte" id="plagiat-passages-carte" hidden>
                <div class="plagiat-resultats-entete">
                    <div>
                        <h2 class="plagiat-resultats-titre">Passages détectés</h2>
                        <p class="plagiat-resultats-sous-titre" id="plagiat-passages-resume"></p>
                    </div>
                </div>

                <ul class="plagiat-passages" id="plagiat-passages"></ul>
            </div>
        </div>
    </section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const config = {
            uploadUrl: @json(route('plagiat.upload')),
            analyzeUrl: @json(route('plagiat.analyze')),
            analyzeExistingUrl: @json(isset($memoireCible) && $memoireCible && Route::has('plagiat.analyze-existing') ? route('plagiat.analyze-existing', $memoireCible) : null),
            fileUrl: @json(route('plagiat.memoire', ['memoire' => 'MEMOIRE_ID'])),
            csrfToken: @json(csrf_token()),
            corpusCount: @json($corpusCount),
            hasTargetMemoire: @json(isset($memoireCible) && (bool) $memoireCible),
        };

        const form = document.getElementById('plagiat-form');
        const submitButton = document.getElementById('plagiat-submit');
        const status = document.getElementById('plagiat-statut');
        const errorBox = document.getElementById('plagiat-erreur');
        const results = document.getElementById('plagiat-resultats');
        const tbody = document.getElementById('plagiat-corps');
        const emptyState = document.getElementById('plagiat-aucune');
        const resetButton = document.getElementById('plagiat-reinitialiser');
        const summary = document.getElementById('plagiat-resume');
        const waiting = document.getElementById('plagiat-attente');
        const waitingTitle = document.getElementById('plagiat-attente-titre');
        const waitingText = document.getElementById('plagiat-attente-texte');
        const details = document.getElementById('plagiat-details');
        const detailsButton = document.getElementById('plagiat-voir-details');

        const files = { submitted: null };
        const slots = [...document.querySelectorAll('.plagiat-depot')];
        const chunkSize = 1024 * 1024;
        const maxFileSize = 60 * 1024 * 1024;

        let analysis = null;
        let currentFilter = 'toutes';
        let busy = false;

        const formatPercent = (value) => {
            const number = Number(value) || 0;

            return number.toLocaleString('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }) + ' %';
        };

        const formatSize = (bytes) => {
            if (bytes < 1024 * 1024) {
                return Math.max(1, Math.round(bytes / 1024)) + ' Ko';
            }

            return (bytes / (1024 * 1024)).toLocaleString('fr-FR', {
                maximumFractionDigits: 1,
            }) + ' Mo';
        };

        const scoreClass = (score) => {
            if (score > 20) {
                return 'est-eleve';
            }

            if (score >= 10) {
                return 'est-moyen';
            }

            return 'est-faible';
        };

        const showError = (message) => {
            errorBox.textContent = message;
            errorBox.hidden = false;
            errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        };

        const clearError = () => {
            errorBox.hidden = true;
            errorBox.textContent = '';
        };

        const setStatus = (message) => {
            status.textContent = message;
        };

        const showWaiting = (visible, titre, texte) => {
            waiting.hidden = ! visible;
            if (! config.hasTargetMemoire) {
                form.hidden = visible;
            } else {
                form.hidden = true;
            }

            if (titre) {
                waitingTitle.textContent = titre;
            }

            if (texte) {
                waitingText.textContent = texte;
            }
        };

        const attendre = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

        const refreshSubmitState = () => {
            submitButton.disabled = busy || ! files.submitted || config.corpusCount === 0;
        };

        const setBusy = (value) => {
            busy = value;
            submitButton.querySelector('.plagiat-spinner').hidden = ! value;
            submitButton.classList.toggle('est-chargement', value);
            refreshSubmitState();
        };

        const setProgress = (slot, percent) => {
            const container = document.querySelector(`[data-progression="${slot}"]`);
            const bar = document.querySelector(`[data-barre="${slot}"]`);

            if (! container || ! bar) {
                return;
            }

            container.hidden = percent === null;
            bar.style.width = percent === null ? '0%' : percent + '%';
        };

        const displayFile = (slot, file) => {
            const zone = document.querySelector(`[data-slot="${slot}"]`);
            const aid = document.querySelector(`[data-aide="${slot}"]`);
            const fileBox = document.querySelector(`[data-fichier="${slot}"]`);
            const name = document.querySelector(`[data-nom="${slot}"]`);
            const size = document.querySelector(`[data-taille="${slot}"]`);
            const remove = document.querySelector(`[data-retirer="${slot}"]`);

            if (! zone || ! aid || ! fileBox || ! name || ! size || ! remove) {
                return;
            }

            if (! file) {
                zone.classList.remove('a-un-fichier');
                aid.hidden = false;
                fileBox.hidden = true;
                remove.hidden = true;
                name.textContent = '';
                size.textContent = '';
                setProgress(slot, null);

                return;
            }

            zone.classList.add('a-un-fichier');
            aid.hidden = true;
            fileBox.hidden = false;
            remove.hidden = false;
            name.textContent = file.name;
            size.textContent = formatSize(file.size);
        };

        const acceptFile = (slot, file) => {
            if (! file) {
                return;
            }

            if (file.type !== 'application/pdf' && ! file.name.toLowerCase().endsWith('.pdf')) {
                showError('Seuls les fichiers PDF sont acceptés.');

                return;
            }

            if (file.size === 0) {
                showError('Ce fichier PDF est vide.');

                return;
            }

            if (file.size > maxFileSize) {
                showError('Ce fichier dépasse la taille maximale autorisée (60 Mo).');

                return;
            }

            clearError();
            files[slot] = file;
            displayFile(slot, file);
            refreshSubmitState();
        };

        const resetSlot = (slot) => {
            files[slot] = null;
            const input = document.querySelector(`[data-input="${slot}"]`);

            if (input) {
                input.value = '';
            }

            displayFile(slot, null);
            refreshSubmitState();
        };

        const resetAll = () => {
            if (config.hasTargetMemoire && config.analyzeExistingUrl) {
                runAutoAnalysis();
                return;
            }

            resetSlot('submitted');
            setStatus('');
            clearError();
            analysis = null;
            results.hidden = true;
            details.hidden = true;
            detailsButton.hidden = true;
            tbody.replaceChildren();
            emptyState.hidden = true;
        };

        slots.forEach((zone) => {
            const slot = zone.dataset.slot;
            const input = zone.querySelector(`[data-input="${slot}"]`);
            const remove = zone.querySelector(`[data-retirer="${slot}"]`);

            zone.addEventListener('click', (event) => {
                if (event.target.closest('.plagiat-retirer')) {
                    return;
                }

                input.click();
            });

            zone.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    input.click();
                }
            });

            input.addEventListener('change', () => {
                acceptFile(slot, input.files[0] ?? null);
            });

            remove.addEventListener('click', (event) => {
                event.stopPropagation();
                resetSlot(slot);
            });

            ['dragenter', 'dragover'].forEach((name) => {
                zone.addEventListener(name, (event) => {
                    event.preventDefault();
                    zone.classList.add('est-survol');
                });
            });

            ['dragleave', 'dragend'].forEach((name) => {
                zone.addEventListener(name, () => {
                    zone.classList.remove('est-survol');
                });
            });

            zone.addEventListener('drop', (event) => {
                event.preventDefault();
                zone.classList.remove('est-survol');
                acceptFile(slot, event.dataTransfer.files[0] ?? null);
            });
        });

        const createUuid = () => {
            if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
                return crypto.randomUUID();
            }

            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (character) => {
                const random = Math.random() * 16 | 0;
                const value = character === 'x' ? random : (random & 0x3) | 0x8;

                return value.toString(16);
            });
        };

        const readErrorMessage = async (response) => {
            try {
                const data = await response.json();

                if (data.message) {
                    return data.message;
                }

                if (data.errors) {
                    return Object.values(data.errors).flat().join(' ');
                }
            } catch (error) {
                // Réponse non JSON : on garde le message générique.
            }

            return 'Une erreur est survenue. Merci de réessayer.';
        };

        const uploadFile = async (slot, file) => {
            const uploadId = createUuid();
            const total = Math.max(1, Math.ceil(file.size / chunkSize));

            for (let index = 0; index < total; index++) {
                const start = index * chunkSize;
                const end = Math.min(start + chunkSize, file.size);
                const data = new FormData();

                data.append('upload_id', uploadId);
                data.append('slot', slot);
                data.append('index', index);
                data.append('total', total);
                data.append('chunk', file.slice(start, end), `${slot}-${index}.part`);

                const response = await fetch(config.uploadUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: data,
                });

                if (! response.ok) {
                    throw new Error(await readErrorMessage(response));
                }

                const percent = Math.round(((index + 1) / total) * 100);
                setProgress(slot, percent);
                setStatus(`Envoi de « ${file.name} » : ${percent} %`);
            }

            return { uploadId, total };
        };

        const sourceDetails = (source) => {
            const parts = [];

            if (source.auteur) {
                parts.push(source.auteur);
            }

            if (source.annee) {
                parts.push(source.annee);
            }

            if (source.filiere) {
                parts.push(source.filiere);
            }

            return parts.length > 0 ? parts.join(' · ') : '—';
        };

        const renderRows = () => {
            if (! analysis) {
                return;
            }

            const sources = currentFilter === 'plagies'
                ? analysis.sources.filter((source) => source.is_flagged)
                : analysis.sources;

            tbody.replaceChildren();

            sources.forEach((source, index) => {
                const row = document.createElement('tr');

                const position = document.createElement('td');
                position.className = 'plagiat-col-position';
                position.textContent = index + 1;
                row.appendChild(position);

                const titleCell = document.createElement('td');
                titleCell.className = 'plagiat-phrase';

                const title = document.createElement('strong');
                title.textContent = source.titre;
                titleCell.appendChild(title);

                if (source.is_flagged) {
                    const badge = document.createElement('span');
                    badge.className = 'plagiat-badge-source';
                    badge.textContent = 'Plagié';
                    titleCell.appendChild(badge);
                }

                row.appendChild(titleCell);

                const infoCell = document.createElement('td');
                infoCell.className = 'plagiat-phrase-source';
                infoCell.textContent = sourceDetails(source);
                row.appendChild(infoCell);

                const scoreCell = document.createElement('td');
                scoreCell.className = 'plagiat-col-score';

                const badge = document.createElement('span');
                badge.className = 'plagiat-score-badge ' + scoreClass(source.score);
                badge.textContent = formatPercent(source.score);
                scoreCell.appendChild(badge);

                const bar = document.createElement('span');
                bar.className = 'plagiat-barre';
                const fill = document.createElement('span');
                fill.className = scoreClass(source.score);
                fill.style.width = Math.min(100, Math.max(0, source.score)) + '%';
                bar.appendChild(fill);
                scoreCell.appendChild(bar);

                row.appendChild(scoreCell);

                const fileCell = document.createElement('td');

                if (source.id !== null && source.id !== undefined) {
                    const link = document.createElement('a');
                    link.className = 'plagiat-lien-fichier';
                    link.href = config.fileUrl.replace('MEMOIRE_ID', String(source.id));
                    link.target = '_blank';
                    link.rel = 'noopener';
                    link.textContent = 'Consulter';
                    fileCell.appendChild(link);
                } else {
                    fileCell.textContent = '—';
                }

                row.appendChild(fileCell);
                tbody.appendChild(row);
            });

            emptyState.hidden = sources.length > 0;
            summary.textContent = `${sources.length} mémoire(s) affiché(s) sur ${analysis.sources.length} source(s) détectée(s), parmi ${analysis.reference_documents} mémoire(s) comparé(s).`;
        };

        const renderPassages = (data) => {
            const carte = document.getElementById('plagiat-passages-carte');
            const liste = document.getElementById('plagiat-passages');
            const resume = document.getElementById('plagiat-passages-resume');
            const passages = Array.isArray(data.passages) ? data.passages : [];

            liste.replaceChildren();

            passages.forEach((passage) => {
                const item = document.createElement('li');
                item.className = 'plagiat-passage';

                const extrait = document.createElement('p');
                extrait.className = 'plagiat-passage-extrait';
                extrait.textContent = passage.extrait;
                item.appendChild(extrait);

                const meta = document.createElement('p');
                meta.className = 'plagiat-passage-meta';
                meta.textContent = (passage.source_titre || 'Mémoire de la base') + ' · ' + formatPercent(passage.score);
                item.appendChild(meta);

                liste.appendChild(item);
            });

            carte.hidden = passages.length === 0;
            resume.textContent = passages.length > 0
                ? `${passages.length} passage(s) repris d’un mémoire de la base (les citations entre guillemets sont exclues).`
                : '';
        };

        const renderResults = (data) => {
            analysis = data;
            currentFilter = 'toutes';

            document.querySelectorAll('.plagiat-filtre').forEach((button) => {
                button.classList.toggle('est-actif', button.dataset.filtre === 'toutes');
            });

            const score = Number(data.global_score) || 0;
            const color = data.is_plagiarism ? '#dc2626' : '#15803d';
            const gauge = document.getElementById('plagiat-jauge');
            const scoreLabel = document.getElementById('plagiat-score');
            const verdict = document.getElementById('plagiat-verdict');
            const detail = document.getElementById('plagiat-verdict-detail');
            const flagged = data.sources.filter((source) => source.is_flagged);

            scoreLabel.textContent = formatPercent(score);
            scoreLabel.style.color = color;
            gauge.style.background = `conic-gradient(${color} 0deg ${Math.min(100, score) * 3.6}deg, #eef0f4 ${Math.min(100, score) * 3.6}deg 360deg)`;

            verdict.textContent = data.is_plagiarism
                ? 'Plagiat détecté'
                : 'Aucun plagiat significatif';
            verdict.className = 'plagiat-verdict ' + (data.is_plagiarism ? 'est-plagiat' : 'est-ok');

            const names = flagged
                .map((source) => `« ${source.titre} » (${formatPercent(source.score)})`)
                .join(', ');

            if (data.is_plagiarism) {
                detail.textContent = `Le mémoire présente ${formatPercent(score)} de similitudes, au-delà du seuil de ${formatPercent(data.threshold)}. `
                    + `${flagged.length} mémoire(s) source(s) dépassent le seuil : ${names}.`;
            } else {
                const closest = data.sources.length > 0 ? data.sources[0] : null;
                detail.textContent = `Le mémoire présente ${formatPercent(score)} de similitudes, sous le seuil de ${formatPercent(data.threshold)}. `
                    + (closest
                        ? `La source la plus proche est « ${closest.titre} » (${formatPercent(closest.score)}).`
                        : 'Aucune source comparable n’a été trouvée.');
            }

            document.getElementById('stat-documents').textContent = data.reference_documents;
            document.getElementById('stat-phrases').textContent = data.submitted_phrases;
            document.getElementById('stat-similaires').textContent = data.flagged_phrases;

            document.getElementById('stat-duree').textContent = (data.duration_ms / 1000).toLocaleString('fr-FR', {
                minimumFractionDigits: 1,
                maximumFractionDigits: 1,
            }) + ' s';

            details.hidden = true;
            detailsButton.hidden = data.sources.length === 0;
            detailsButton.setAttribute('aria-expanded', 'false');
            detailsButton.dataset.label = data.is_plagiarism
                ? `Voir les mémoires concernés (${flagged.length})`
                : `Voir les similitudes détectées (${data.sources.length})`;
            detailsButton.textContent = detailsButton.dataset.label;
            detailsButton.classList.toggle('est-principal', data.is_plagiarism);

            results.hidden = false;
            renderRows();
            renderPassages(data);
            results.scrollIntoView({ behavior: 'smooth', block: 'start' });
        };

        const runAutoAnalysis = async () => {
            if (busy || ! config.analyzeExistingUrl) {
                return;
            }

            clearError();
            results.hidden = true;
            details.hidden = true;
            setBusy(true);
            showWaiting(
                true,
                'Analyse automatique en cours…',
                'Nous comparons ce mémoire à l’ensemble des mémoires publiés dans la base de référence.',
            );

            const startedAt = performance.now();

            try {
                const response = await fetch(config.analyzeExistingUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                });

                if (! response.ok) {
                    throw new Error(await readErrorMessage(response));
                }

                const data = await response.json();
                const restant = 1000 - (performance.now() - startedAt);

                if (restant > 0) {
                    await attendre(restant);
                }

                renderResults(data);
            } catch (error) {
                showError(error.message || 'Une erreur est survenue pendant l’analyse automatique.');
            } finally {
                showWaiting(false);
                setBusy(false);
            }
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (busy) {
                return;
            }

            if (! files.submitted) {
                showError('Merci de déposer le mémoire PDF à vérifier avant de lancer l’analyse.');

                return;
            }

            clearError();
            results.hidden = true;
            details.hidden = true;
            setBusy(true);
            setStatus('');
            showWaiting(
                true,
                'Envoi du mémoire…',
                'Le fichier est en cours de téléversement. Merci de patienter quelques instants.',
            );

            const startedAt = performance.now();

            try {
                const submitted = await uploadFile('submitted', files.submitted);

                showWaiting(
                    true,
                    'Analyse en cours…',
                    'Nous comparons votre mémoire à l’ensemble des mémoires de la base de comparaison. Cela peut prendre quelques instants.',
                );
                setStatus('Comparaison avec l’ensemble des mémoires de la base… Cela peut prendre quelques secondes.');

                const response = await fetch(config.analyzeUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': config.csrfToken,
                    },
                    body: JSON.stringify({
                        submitted_upload_id: submitted.uploadId,
                        submitted_total: submitted.total,
                    }),
                });

                if (! response.ok) {
                    throw new Error(await readErrorMessage(response));
                }

                const data = await response.json();

                const restant = 1600 - (performance.now() - startedAt);

                if (restant > 0) {
                    await attendre(restant);
                }

                renderResults(data);
                setStatus('Analyse terminée.');
            } catch (error) {
                showError(error.message || 'Une erreur est survenue pendant l’analyse.');
                setStatus('');
            } finally {
                showWaiting(false);
                setBusy(false);
                setProgress('submitted', null);
            }
        });

        document.querySelectorAll('.plagiat-filtre').forEach((button) => {
            button.addEventListener('click', () => {
                currentFilter = button.dataset.filtre;

                document.querySelectorAll('.plagiat-filtre').forEach((other) => {
                    other.classList.toggle('est-actif', other === button);
                });

                renderRows();
            });
        });

        detailsButton.addEventListener('click', () => {
            const ouvert = details.hidden;

            details.hidden = ! ouvert;
            detailsButton.setAttribute('aria-expanded', String(ouvert));
            detailsButton.textContent = ouvert
                ? 'Masquer le détail'
                : (detailsButton.dataset.label || 'Voir le détail');

            if (ouvert) {
                details.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });

        resetButton.addEventListener('click', resetAll);
        refreshSubmitState();

        if (config.hasTargetMemoire && config.analyzeExistingUrl) {
            runAutoAnalysis();
        }
    });
</script>
