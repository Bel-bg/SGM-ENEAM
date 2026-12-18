@extends('layouts.admin')

@section('title', 'Modifier un ancien mémoire | [SGM]-ENEAM')
@section('page-title', 'Modifier un ancien mémoire')
@section('page-subtitle', 'Mettez à jour les informations ou remplacez le fichier PDF d’une archive du catalogue.')

@section('page-actions')
    <a
        href="{{ route('admin.memoires.archives') }}"
        style="
            background: #ffffff;
            color: var(--texte-titre, #242d3a);
            border: 1px solid var(--separateur, #cad4e0);
            padding: 8px 14px;
            border-radius: var(--rayon, 6px);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        "
    >
        <i class="bi bi-arrow-left"></i>
        <span>Retour aux archives</span>
    </a>
@endsection

@section('content')
    @if ($errors->any())
        <div style="margin-bottom: 18px; padding: 12px 16px; background: #fef2f2; border-left: 4px solid #dc2626; border-radius: var(--rayon, 6px); color: #991b1b; font-size: 13.5px;">
            <strong style="display: block; margin-bottom: 4px;">Veuillez corriger les erreurs suivantes :</strong>
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-carte">
        <form id="archive-edit-form" method="POST" action="{{ route('admin.archives.update', $memoire->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 18px;">
                <div style="grid-column: 1 / -1;">
                    <label for="edit-titre" class="connexion-label">Titre du mémoire <span style="color: #dc2626;">*</span></label>
                    <input
                        type="text"
                        id="edit-titre"
                        name="titre"
                        value="{{ old('titre', $memoire->titre) }}"
                        maxlength="255"
                        class="connexion-input"
                        required
                    >
                </div>

                <div>
                    <label for="edit-auteur" class="connexion-label">Auteur(s) <span style="color: #dc2626;">*</span></label>
                    <input
                        type="text"
                        id="edit-auteur"
                        name="auteur"
                        value="{{ old('auteur', $memoire->auteur) }}"
                        maxlength="255"
                        class="connexion-input"
                        required
                    >
                </div>

                <div>
                    <label for="edit-filiere" class="connexion-label">Filière <span style="color: #dc2626;">*</span></label>
                    <select id="edit-filiere" name="filiere_id" class="connexion-input" required>
                        <option value="">-- Sélectionner une filière --</option>
                        @foreach ($filieres as $filiere)
                            <option value="{{ $filiere->id }}" {{ (string) old('filiere_id', $memoire->filiere_id) === (string) $filiere->id ? 'selected' : '' }}>
                                {{ $filiere->nom }}@if($filiere->code) ({{ $filiere->code }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit-annee" class="connexion-label">Année scolaire</label>
                    <select id="edit-annee" name="annee_academique_id" class="connexion-input">
                        <option value="">-- Conserver l’année actuelle ({{ $memoire->libelleAnnee() ?? 'non renseignée' }}) --</option>
                        @foreach ($annees as $annee)
                            <option value="{{ $annee->id }}" {{ (string) old('annee_academique_id', $memoire->annee_academique_id) === (string) $annee->id ? 'selected' : '' }}>
                                {{ $annee->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="edit-encadreur" class="connexion-label">Encadreur / Maître de mémoire</label>
                    <input
                        type="text"
                        id="edit-encadreur"
                        name="encadreur_nom"
                        value="{{ old('encadreur_nom', $memoire->encadreur_nom) }}"
                        maxlength="255"
                        class="connexion-input"
                    >
                </div>

                <div>
                    <label for="edit-mots-cles" class="connexion-label">Mots-clés</label>
                    <input
                        type="text"
                        id="edit-mots-cles"
                        name="mots_cles"
                        value="{{ old('mots_cles', $memoire->mots_cles) }}"
                        maxlength="255"
                        class="connexion-input"
                    >
                </div>

                <div>
                    <label for="edit-fichier" class="connexion-label">Remplacer le PDF (facultatif, max 60 Mo)</label>
                    <input
                        type="file"
                        id="edit-fichier"
                        name="fichier_pdf"
                        class="connexion-input"
                        accept="application/pdf,.pdf"
                    >
                    @if ($memoire->fichier_pdf)
                        <div style="margin-top: 6px; font-size: 12px; color: var(--texte-discret);">
                            Fichier actuel :
                            <a href="{{ route('admin.memoires.fichier', $memoire->id) }}" target="_blank" style="color: var(--bleu); font-weight: 600;">
                                Consulter le PDF actuel
                            </a>
                        </div>
                    @endif
                </div>

                <div style="grid-column: 1 / -1;">
                    <label for="edit-resume" class="connexion-label">Résumé</label>
                    <textarea
                        id="edit-resume"
                        name="resume"
                        rows="4"
                        maxlength="5000"
                        class="connexion-input"
                        style="resize: vertical;"
                    >{{ old('resume', $memoire->resume) }}</textarea>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                <button type="submit" id="edit-submit" class="connexion-bouton" style="max-width: 260px;">
                    <span class="plagiat-spinner" aria-hidden="true" hidden></span>
                    <span>Enregistrer les modifications</span>
                </button>
                <p id="edit-statut" style="margin: 0; font-size: 13px; color: var(--texte-discret);" aria-live="polite"></p>
            </div>

            <p id="edit-erreur" class="connexion-erreur" style="margin-top: 12px;" role="alert" hidden></p>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const config = {
                uploadUrl: @json(route('admin.archives.upload')),
                updateUrl: @json(route('admin.archives.update', $memoire->id)),
                csrfToken: @json(csrf_token()),
            };

            const form = document.getElementById('archive-edit-form');
            const submitButton = document.getElementById('edit-submit');
            const status = document.getElementById('edit-statut');
            const errorBox = document.getElementById('edit-erreur');
            const chunkSize = 1024 * 1024;
            const maxFileSize = 60 * 1024 * 1024;
            let busy = false;

            const showError = (message) => {
                errorBox.textContent = message;
                errorBox.hidden = false;
            };

            const setBusy = (value) => {
                busy = value;
                submitButton.disabled = value;
                submitButton.querySelector('.plagiat-spinner').hidden = ! value;
            };

            const createUuid = () => (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function')
                ? crypto.randomUUID()
                : 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
                    const r = Math.random() * 16 | 0;
                    return (c === 'x' ? r : (r & 0x3) | 0x8).toString(16);
                });

            const uploadFile = async (file) => {
                const uploadId = createUuid();
                const total = Math.max(1, Math.ceil(file.size / chunkSize));

                for (let index = 0; index < total; index++) {
                    const data = new FormData();
                    data.append('upload_id', uploadId);
                    data.append('slot', 'archive');
                    data.append('index', index);
                    data.append('total', total);
                    data.append('chunk', file.slice(index * chunkSize, Math.min((index + 1) * chunkSize, file.size)), `archive-${index}.part`);

                    const response = await fetch(config.uploadUrl, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': config.csrfToken },
                        body: data,
                    });

                    if (! response.ok) {
                        const err = await response.json().catch(() => ({}));
                        throw new Error(err.message || 'Échec du téléversement du PDF.');
                    }

                    status.textContent = `Téléversement du nouveau PDF : ${Math.round(((index + 1) / total) * 100)}%`;
                }

                return { uploadId, total };
            };

            form.addEventListener('submit', async (event) => {
                const file = document.getElementById('edit-fichier').files[0];
                if (! file) {
                    return; // Soumission standard si aucun nouveau PDF
                }

                event.preventDefault();
                if (busy) return;
                errorBox.hidden = true;

                if (file.size > maxFileSize) {
                    showError('Le fichier PDF dépasse la taille maximale autorisée (60 Mo).');
                    return;
                }

                setBusy(true);

                try {
                    const upload = await uploadFile(file);
                    status.textContent = 'Mise à jour en cours...';

                    const response = await fetch(config.updateUrl, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrfToken,
                        },
                        body: JSON.stringify({
                            upload_id: upload.uploadId,
                            total: upload.total,
                            titre: document.getElementById('edit-titre').value.trim(),
                            auteur: document.getElementById('edit-auteur').value.trim(),
                            filiere_id: Number(document.getElementById('edit-filiere').value),
                            annee_academique_id: document.getElementById('edit-annee').value ? Number(document.getElementById('edit-annee').value) : null,
                            encadreur_nom: document.getElementById('edit-encadreur').value.trim() || null,
                            mots_cles: document.getElementById('edit-mots-cles').value.trim() || null,
                            resume: document.getElementById('edit-resume').value.trim() || null,
                        }),
                    });

                    const result = await response.json().catch(() => ({}));
                    if (! response.ok) {
                        throw new Error(result.message || Object.values(result.errors || {}).flat().join(' ') || 'Erreur lors de la mise à jour.');
                    }

                    window.location.href = result.redirect_url || @json(route('admin.memoires.archives'));
                } catch (error) {
                    status.textContent = '';
                    showError(error.message);
                } finally {
                    setBusy(false);
                }
            });
        });
    </script>
@endsection
