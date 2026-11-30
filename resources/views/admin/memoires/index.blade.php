@extends('layouts.admin')

@section('title', 'Base de comparaison | [SGM]-ENEAM')
@section('page-title', 'Base de comparaison')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 16px; flex-wrap: wrap;">
        <p style="margin: 0; color: var(--texte-discret); font-size: 14px;">
            Ajoutez les mémoires qui serviront de référence lors des analyses de plagiat.
            {{ $corpusCount }} mémoire(s) exploitable(s) dans la base.
        </p>

        <button type="button"
                onclick="document.getElementById('bloc-memoire').style.display = 'block'"
                class="btn-principal"
                style="border: none; cursor: pointer;">
            + Nouveau mémoire
        </button>
    </div>

    <!-- Formulaire d'ajout -->
    <div id="bloc-memoire" class="admin-carte" style="margin-bottom: 28px; display: {{ $errors->any() ? 'block' : 'none' }};">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 16px; font-weight: 700; margin: 0;">Ajouter un mémoire à la base</h2>
            <button type="button"
                    onclick="document.getElementById('bloc-memoire').style.display = 'none'"
                    style="background: none; border: none; font-size: 18px; cursor: pointer; color: var(--texte-discret);">
                &times;
            </button>
        </div>

        <form id="memoire-form" novalidate>
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <div>
                    <label for="memoire-titre" class="connexion-label">Titre du mémoire</label>
                    <input type="text" id="memoire-titre" name="titre" maxlength="255"
                           class="connexion-input" placeholder="Gestion des archives universitaires" required>
                </div>

                <div>
                    <label for="memoire-auteur" class="connexion-label">Auteur</label>
                    <input type="text" id="memoire-auteur" name="auteur" maxlength="255"
                           class="connexion-input" placeholder="Nom et prénom(s)" required>
                </div>

                <div>
                    <label for="memoire-annee" class="connexion-label">Année de soutenance</label>
                    <input type="text" id="memoire-annee" name="annee" maxlength="20"
                           class="connexion-input" placeholder="2025">
                </div>

                <div>
                    <label for="memoire-filiere" class="connexion-label">Filière</label>
                    <input type="text" id="memoire-filiere" name="filiere" maxlength="255"
                           class="connexion-input" placeholder="Génie Logiciel">
                </div>

                <div>
                    <label for="memoire-fichier" class="connexion-label">Fichier PDF</label>
                    <input type="file" id="memoire-fichier" name="fichier"
                           class="connexion-input" accept="application/pdf,.pdf" required>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                <button type="submit" id="memoire-submit" class="connexion-bouton" style="max-width: 240px;">
                    <span class="plagiat-spinner" aria-hidden="true" hidden></span>
                    <span>Ajouter à la base</span>
                </button>
                <p id="memoire-statut" style="margin: 0; font-size: 13px; color: var(--texte-discret);" aria-live="polite"></p>
            </div>

            <p id="memoire-erreur" class="connexion-erreur" style="margin-top: 12px;" role="alert" hidden></p>
        </form>
    </div>

    <!-- Mémoires de la base -->
    <div class="admin-carte" style="overflow-x: auto;">
        <h2 style="font-size: 16px; font-weight: 700; margin: 0 0 16px;">
            Mémoires disponibles ({{ $memoires->total() }})
        </h2>

        @if ($memoires->isEmpty())
            <p style="margin: 0; font-size: 13.5px; color: var(--texte-discret);">
                Aucun mémoire dans la base de comparaison pour le moment.
            </p>
        @else
            <table style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--separateur); color: var(--texte-discret);">
                        <th style="padding: 12px;">Titre</th>
                        <th style="padding: 12px;">Auteur</th>
                        <th style="padding: 12px;">Année</th>
                        <th style="padding: 12px;">Filière</th>
                        <th style="padding: 12px;">Texte</th>
                        <th style="padding: 12px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($memoires as $memoire)
                        <tr style="border-bottom: 1px solid var(--separateur);">
                            <td style="padding: 12px; font-weight: 600;">{{ $memoire->titre }}</td>
                            <td style="padding: 12px;">{{ $memoire->auteur ?? '—' }}</td>
                            <td style="padding: 12px;">{{ $memoire->annee ?? '—' }}</td>
                            <td style="padding: 12px;">{{ $memoire->filiere ?? '—' }}</td>
                            <td style="padding: 12px;">
                                @if ($memoire->estExploitable())
                                    <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 99px; font-size: 12px; font-weight: 600;">
                                        Exploitable
                                    </span>
                                @else
                                    <span style="background: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 99px; font-size: 12px; font-weight: 600;">
                                        Indisponible
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px; text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    @if ($memoire->fichier)
                                        <a href="{{ route('plagiat.memoire', $memoire) }}"
                                           target="_blank" rel="noopener"
                                           style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;">
                                            <i class="bi bi-file-earmark-pdf"></i> Consulter
                                        </a>
                                    @endif

                                    <button type="button" data-supprimer="{{ $memoire->id }}"
                                            style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if ($memoires->hasPages())
            <div style="display: flex; align-items: center; justify-content: center; gap: 18px; margin-top: 18px; font-size: 13px;">
                @if ($memoires->onFirstPage())
                    <span style="color: #9ca3af;">&larr; Précédent</span>
                @else
                    <a href="{{ $memoires->previousPageUrl() }}" style="color: #1d4ed8; font-weight: 700; text-decoration: none;">&larr; Précédent</a>
                @endif

                <span style="color: var(--texte-discret);">Page {{ $memoires->currentPage() }} / {{ $memoires->lastPage() }}</span>

                @if ($memoires->hasMorePages())
                    <a href="{{ $memoires->nextPageUrl() }}" style="color: #1d4ed8; font-weight: 700; text-decoration: none;">Suivant &rarr;</a>
                @else
                    <span style="color: #9ca3af;">Suivant &rarr;</span>
                @endif
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const config = {
                uploadUrl: @json(route('admin.memoires.upload')),
                storeUrl: @json(route('admin.memoires.store')),
                deleteUrl: @json(route('admin.memoires.destroy', ['memoire' => 'MEMOIRE_ID'])),
                csrfToken: @json(csrf_token()),
            };

            const form = document.getElementById('memoire-form');
            const submitButton = document.getElementById('memoire-submit');
            const status = document.getElementById('memoire-statut');
            const errorBox = document.getElementById('memoire-erreur');
            const chunkSize = 1024 * 1024;
            const maxFileSize = 60 * 1024 * 1024;

            let busy = false;

            const showError = (message) => {
                errorBox.textContent = message;
                errorBox.hidden = false;
                errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            };

            const setStatus = (message) => {
                status.textContent = message;
            };

            const setBusy = (value) => {
                busy = value;
                submitButton.disabled = value;
                submitButton.querySelector('.plagiat-spinner').hidden = ! value;
                submitButton.classList.toggle('est-chargement', value);
            };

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
                    // Réponse non JSON.
                }

                return 'Une erreur est survenue. Merci de réessayer.';
            };

            const uploadFile = async (file) => {
                const uploadId = createUuid();
                const total = Math.max(1, Math.ceil(file.size / chunkSize));

                for (let index = 0; index < total; index++) {
                    const start = index * chunkSize;
                    const end = Math.min(start + chunkSize, file.size);
                    const data = new FormData();

                    data.append('upload_id', uploadId);
                    data.append('slot', 'corpus');
                    data.append('index', index);
                    data.append('total', total);
                    data.append('chunk', file.slice(start, end), `corpus-${index}.part`);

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

                    setStatus(`Envoi de « ${file.name} » : ${Math.round(((index + 1) / total) * 100)} %`);
                }

                return { uploadId, total };
            };

            form.addEventListener('submit', async (event) => {
                event.preventDefault();

                if (busy) {
                    return;
                }

                const titre = document.getElementById('memoire-titre').value.trim();
                const auteur = document.getElementById('memoire-auteur').value.trim();
                const annee = document.getElementById('memoire-annee').value.trim();
                const filiere = document.getElementById('memoire-filiere').value.trim();
                const file = document.getElementById('memoire-fichier').files[0] ?? null;

                if (titre === '' || auteur === '') {
                    showError('Le titre et l’auteur sont obligatoires.');

                    return;
                }

                if (! file) {
                    showError('Merci de sélectionner le fichier PDF du mémoire.');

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

                errorBox.hidden = true;
                setBusy(true);
                setStatus('Préparation de l’envoi…');

                try {
                    const upload = await uploadFile(file);

                    setStatus('Extraction du texte et enregistrement…');

                    const response = await fetch(config.storeUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrfToken,
                        },
                        body: JSON.stringify({
                            upload_id: upload.uploadId,
                            total: upload.total,
                            titre,
                            auteur,
                            annee: annee === '' ? null : annee,
                            filiere: filiere === '' ? null : filiere,
                        }),
                    });

                    if (! response.ok) {
                        throw new Error(await readErrorMessage(response));
                    }

                    setStatus('Mémoire ajouté à la base de comparaison.');
                    window.location.reload();
                } catch (error) {
                    showError(error.message || 'Impossible d’ajouter ce mémoire.');
                    setStatus('');
                } finally {
                    setBusy(false);
                }
            });

            document.querySelectorAll('[data-supprimer]').forEach((button) => {
                button.addEventListener('click', async () => {
                    if (! window.confirm('Retirer ce mémoire de la base de comparaison ?')) {
                        return;
                    }

                    button.disabled = true;

                    try {
                        const response = await fetch(
                            config.deleteUrl.replace('MEMOIRE_ID', String(button.dataset.supprimer)),
                            {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': config.csrfToken,
                                },
                            },
                        );

                        if (! response.ok) {
                            throw new Error(await readErrorMessage(response));
                        }

                        const row = button.closest('tr');

                        if (row) {
                            row.remove();
                        }
                    } catch (error) {
                        showError(error.message || 'Impossible de supprimer ce mémoire.');
                        button.disabled = false;
                    }
                });
            });
        });
    </script>
@endsection
