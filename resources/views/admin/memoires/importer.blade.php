@extends('layouts.admin')

@section('title', 'Importer un ancien mémoire | [SGM]-ENEAM')
@section('page-title', 'Importer un ancien mémoire')
@section('page-subtitle', 'Déposez le PDF : l’IA détecte automatiquement le résumé, le thème, les auteurs, les mots-clés et l’encadreur. Vérifiez, choisissez l’année scolaire puis publiez.')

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
        <i class="bi bi-archive"></i>
        <span>Archives publiées</span>
    </a>

    <a
        href="{{ route('catalogue-index') }}"
        target="_blank"
        style="
            background: var(--bleu-bouton, #2a52c0);
            color: #ffffff;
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
        <i class="bi bi-book"></i>
        <span>Voir le catalogue</span>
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

    <div id="archive-succes-box" hidden style="margin-bottom: 18px; padding: 14px 16px; background: #f0fdf4; border-left: 4px solid #16a34a; border-radius: var(--rayon, 6px); color: #14532d; font-size: 13.5px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i class="bi bi-check-circle-fill" style="color: #16a34a; font-size: 16px;"></i>
                <span id="archive-succes-msg" style="font-weight: 600;"></span>
            </div>
            <a id="archive-succes-lien" href="#" target="_blank" style="color: #166534; font-weight: 700; text-decoration: underline;">
                Voir dans le catalogue &rarr;
            </a>
        </div>
        <p id="archive-succes-resume" hidden style="margin: 8px 0 0; font-size: 12.5px; color: #166534; line-height: 1.45;"></p>
    </div>

    <div class="admin-carte" style="margin-bottom: 28px;">
        <div style="margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
            <h2 style="font-size: 17px; font-weight: 700; color: var(--texte-titre, #242d3a); margin: 0;">
                Nouvel ancien mémoire à publier
            </h2>
            <p style="font-size: 13px; color: var(--texte-discret, #64738a); margin: 4px 0 0;">
                1. Déposez le PDF • 2. L’IA détecte le résumé, le thème, les auteurs, les mots-clés et l’encadreur • 3. Choisissez l’année scolaire, vérifiez et publiez au catalogue.
            </p>
        </div>

        <form id="archive-import-form" method="POST" action="{{ route('admin.archives.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Étape 1 : Dropzone PDF -->
            <div style="margin-bottom: 22px;">
                <label class="connexion-label">
                    Document PDF du mémoire (max 60 Mo) <span style="color: #dc2626;">*</span>
                </label>

                <div
                    id="archive-dropzone"
                    tabindex="0"
                    role="button"
                    aria-label="Déposer ou sélectionner un fichier PDF"
                    style="
                        border: 2px dashed var(--separateur, #cad4e0);
                        background-color: #f9fafb;
                        border-radius: var(--rayon, 6px);
                        padding: 26px 18px;
                        text-align: center;
                        cursor: pointer;
                        transition: border-color 0.2s ease, background-color 0.2s ease;
                    "
                >
                    <input
                        type="file"
                        id="archive-fichier"
                        name="fichier_pdf"
                        accept="application/pdf,.pdf"
                        style="display: none;"
                    >

                    <div id="archive-dropzone-empty">
                        <i class="bi bi-cloud-arrow-up" style="font-size: 28px; color: var(--bleu, #2342ae); display: block; margin-bottom: 8px;"></i>
                        <p style="margin: 0 0 4px; font-size: 14px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                            Glissez-déposez le PDF ici ou <span style="color: var(--bleu, #2342ae); text-decoration: underline;">cliquez pour parcourir</span>
                        </p>
                        <p style="margin: 0; font-size: 12.5px; color: var(--texte-discret, #64738a);">
                            Dès l’envoi du fichier, les 10 premières pages sont analysées par l’IA pour détecter toutes les informations du mémoire.
                        </p>
                    </div>

                    <div id="archive-dropzone-file" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background-color: #ffffff; border: 1px solid var(--bordure-bandeau, #e9ecf7); padding: 12px 14px; border-radius: var(--rayon, 6px); text-align: left;">
                        <div style="display: flex; align-items: center; gap: 10px; overflow: hidden;">
                            <i class="bi bi-file-earmark-pdf-fill" style="font-size: 22px; color: #dc2626; flex-shrink: 0;"></i>
                            <div style="overflow: hidden;">
                                <div id="archive-file-name" style="font-size: 13.5px; font-weight: 700; color: var(--texte-titre, #242d3a); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    document.pdf
                                </div>
                                <div id="archive-file-size" style="font-size: 12px; color: var(--texte-discret, #64738a);">
                                    0 Mo
                                </div>
                            </div>
                        </div>
                        <button
                            type="button"
                            id="archive-remove-file"
                            style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: var(--rayon, 6px); padding: 6px 12px; font-size: 12.5px; font-weight: 600; cursor: pointer; flex-shrink: 0;"
                        >
                            Changer de fichier
                        </button>
                    </div>
                </div>
            </div>

            <!-- Étape 2 : Informations détectées par l'IA, à vérifier -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 20px;">
                <div style="grid-column: 1 / -1;">
                    <label for="archive-titre" class="connexion-label">Titre du mémoire <span style="color: #dc2626;">*</span></label>
                    <input
                        type="text"
                        id="archive-titre"
                        name="titre"
                        value="{{ old('titre') }}"
                        maxlength="255"
                        class="connexion-input"
                        placeholder="Détecté automatiquement après l’envoi du PDF"
                    >
                </div>

                <div>
                    <label for="archive-auteur" class="connexion-label">Auteur(s) / Ancien étudiant <span style="color: #dc2626;">*</span></label>
                    <input
                        type="text"
                        id="archive-auteur"
                        name="auteur"
                        value="{{ old('auteur') }}"
                        maxlength="255"
                        class="connexion-input"
                        placeholder="Détecté automatiquement après l’envoi du PDF"
                    >
                </div>

                <div>
                    <label for="archive-filiere" class="connexion-label">Filière <span style="color: #dc2626;">*</span></label>
                    <select id="archive-filiere" name="filiere_id" class="connexion-input">
                        <option value="">-- Sélectionner une filière --</option>
                        @foreach ($filieres as $filiere)
                            <option value="{{ $filiere->id }}" {{ (string) old('filiere_id') === (string) $filiere->id ? 'selected' : '' }}>
                                {{ $filiere->nom }}@if($filiere->code) ({{ $filiere->code }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="archive-annee-academique" class="connexion-label">Année scolaire <span style="color: #dc2626;">*</span></label>
                    <select id="archive-annee-academique" name="annee_academique_id" class="connexion-input">
                        <option value="">-- Choisir l’année scolaire --</option>
                        @foreach ($annees as $annee)
                            <option value="{{ $annee->id }}" {{ (string) old('annee_academique_id') === (string) $annee->id ? 'selected' : '' }}>
                                {{ $annee->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="archive-encadreur" class="connexion-label">Encadreur / Maître de mémoire</label>
                    <input
                        type="text"
                        id="archive-encadreur"
                        name="encadreur_nom"
                        value="{{ old('encadreur_nom') }}"
                        maxlength="255"
                        class="connexion-input"
                        placeholder="Détecté automatiquement après l’envoi du PDF"
                    >
                </div>

                <div style="grid-column: 1 / -1;">
                    <label for="archive-mots-cles" class="connexion-label">Mots-clés</label>
                    <input
                        type="text"
                        id="archive-mots-cles"
                        name="mots_cles"
                        value="{{ old('mots_cles') }}"
                        maxlength="255"
                        class="connexion-input"
                        placeholder="Détectés automatiquement après l’envoi du PDF"
                    >
                </div>
            </div>

            <!-- Étape 3 : Résumé détecté -->
            <div id="archive-resume-panel" hidden style="margin-bottom: 20px; background: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #16a34a; border-radius: var(--rayon, 6px); padding: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
                    <label for="archive-resume" style="font-size: 14px; font-weight: 700; color: #14532d; margin: 0; display: flex; align-items: center; gap: 6px;">
                        <i class="bi bi-check-circle-fill" style="color: #16a34a;"></i>
                        <span>Résumé détecté dans le mémoire — Vérifiez sa conformité</span>
                    </label>
                    <span style="font-size: 12px; font-weight: 600; background: #dcfce7; color: #166534; padding: 3px 9px; border-radius: 99px;">
                        Extrait mot pour mot (10 premières pages)
                    </span>
                </div>

                <textarea
                    id="archive-resume"
                    name="resume"
                    rows="6"
                    maxlength="10000"
                    class="connexion-input"
                    style="background: #ffffff; line-height: 1.55; resize: vertical;"
                >{{ old('resume') }}</textarea>
                <p style="margin: 6px 0 0; font-size: 12px; color: var(--texte-discret, #64738a);">
                    Vérifiez les informations détectées, choisissez l’année scolaire, puis cliquez sur « Publier au catalogue ».
                </p>
            </div>

            <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                <button type="submit" id="archive-submit" class="connexion-bouton" style="max-width: 280px;" disabled>
                    <span class="plagiat-spinner" aria-hidden="true" hidden></span>
                    <span>Publier au catalogue</span>
                </button>
                <p id="archive-statut" style="margin: 0; font-size: 13px; color: var(--texte-discret);" aria-live="polite"></p>
            </div>

            <p id="archive-erreur" class="connexion-erreur" style="margin-top: 12px;" role="alert" hidden></p>
        </form>
    </div>

    <div class="admin-carte" style="overflow-x: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
            <h2 style="font-size: 16px; font-weight: 700; margin: 0; color: var(--texte-titre, #242d3a);">
                Anciens mémoires importés dans le catalogue ({{ $memoiresImportes->total() }})
            </h2>
            <a href="{{ route('admin.memoires.archives') }}" style="font-size: 13px; font-weight: 600; color: var(--bleu, #2342ae); text-decoration: none;">
                Voir toutes les archives publiées &rarr;
            </a>
        </div>

        @if ($memoiresImportes->isEmpty())
            <p style="margin: 0; font-size: 13.5px; color: var(--texte-discret, #64738a); padding: 16px 0;">
                Aucun ancien mémoire importé pour le moment. Utilisez le formulaire ci-dessus pour ajouter votre premier document.
            </p>
        @else
            <table style="width: 100%; border-collapse: collapse; font-size: 13.5px; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--bordure-bandeau, #e9ecf7); color: var(--texte-discret, #64738a); font-size: 12px; text-transform: uppercase;">
                        <th style="padding: 12px 10px;">Titre &amp; Auteur</th>
                        <th style="padding: 12px 10px;">Filière</th>
                        <th style="padding: 12px 10px;">Année</th>
                        <th style="padding: 12px 10px;">Indexation</th>
                        <th style="padding: 12px 10px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($memoiresImportes as $memoire)
                        <tr style="border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
                            <td style="padding: 12px 10px; max-width: 340px;">
                                <div style="font-weight: 700; color: var(--texte-titre, #242d3a);">{{ $memoire->titre }}</div>
                                <div style="font-size: 12.5px; color: var(--texte-discret, #64738a); margin-top: 2px;">
                                    {{ $memoire->nomAuteur() }}
                                    @if ($memoire->nomEncadreur())
                                        • Encadreur : {{ $memoire->nomEncadreur() }}
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 12px 10px;">{{ $memoire->nomFiliere() }}</td>
                            <td style="padding: 12px 10px; white-space: nowrap;">{{ $memoire->libelleAnnee() ?? '—' }}</td>
                            <td style="padding: 12px 10px; white-space: nowrap;">
                                @if ($memoire->estExploitable())
                                    <span style="background: #dcfce7; color: #166534; padding: 3px 9px; border-radius: 99px; font-size: 11.5px; font-weight: 600;">
                                        Catalogue + Anti-plagiat
                                    </span>
                                @else
                                    <span style="background: #eff6ff; color: #1e40af; padding: 3px 9px; border-radius: 99px; font-size: 11.5px; font-weight: 600;">
                                        Catalogue (PDF scanné)
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px 10px; text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a
                                        href="{{ route('catalogue-details', $memoire->id) }}"
                                        target="_blank"
                                        style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;"
                                    >
                                        Catalogue
                                    </a>
                                    <a
                                        href="{{ route('admin.memoires.fichier', $memoire->id) }}"
                                        target="_blank"
                                        style="background: #ffffff; color: var(--texte-titre, #242d3a); border: 1px solid var(--separateur, #cad4e0); padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;"
                                    >
                                        PDF
                                    </a>
                                    <a
                                        href="{{ route('admin.archives.edit', $memoire->id) }}"
                                        style="background: #ffffff; color: var(--texte, #3a4352); border: 1px solid var(--separateur, #cad4e0); padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none;"
                                    >
                                        Modifier
                                    </a>
                                    <form method="POST" action="{{ route('admin.archives.destroy', $memoire->id) }}" style="margin: 0;" onsubmit="return confirm('Supprimer définitivement cet ancien mémoire et son fichier PDF ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;"
                                        >
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($memoiresImportes->hasPages())
                <div style="display: flex; align-items: center; justify-content: center; gap: 18px; margin-top: 18px; font-size: 13px;">
                    @if ($memoiresImportes->onFirstPage())
                        <span style="color: #9ca3af;">&larr; Précédent</span>
                    @else
                        <a href="{{ $memoiresImportes->previousPageUrl() }}" style="color: #1d4ed8; font-weight: 700; text-decoration: none;">&larr; Précédent</a>
                    @endif

                    <span style="color: var(--texte-discret);">Page {{ $memoiresImportes->currentPage() }} / {{ $memoiresImportes->lastPage() }}</span>

                    @if ($memoiresImportes->hasMorePages())
                        <a href="{{ $memoiresImportes->nextPageUrl() }}" style="color: #1d4ed8; font-weight: 700; text-decoration: none;">Suivant &rarr;</a>
                    @else
                        <span style="color: #9ca3af;">Suivant &rarr;</span>
                    @endif
                </div>
            @endif
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const config = {
                uploadUrl: @json(route('admin.archives.upload')),
                analyzeUrl: @json(route('admin.archives.analyze-resume')),
                storeUrl: @json(route('admin.archives.store')),
                csrfToken: @json(csrf_token()),
            };

            const form = document.getElementById('archive-import-form');
            const submitButton = document.getElementById('archive-submit');
            const status = document.getElementById('archive-statut');
            const errorBox = document.getElementById('archive-erreur');
            const successBox = document.getElementById('archive-succes-box');
            const successMsg = document.getElementById('archive-succes-msg');
            const successLink = document.getElementById('archive-succes-lien');
            const successResume = document.getElementById('archive-succes-resume');

            const dropzone = document.getElementById('archive-dropzone');
            const fileInput = document.getElementById('archive-fichier');
            const emptyState = document.getElementById('archive-dropzone-empty');
            const fileState = document.getElementById('archive-dropzone-file');
            const fileNameEl = document.getElementById('archive-file-name');
            const fileSizeEl = document.getElementById('archive-file-size');
            const removeBtn = document.getElementById('archive-remove-file');
            const resumePanel = document.getElementById('archive-resume-panel');
            const resumeField = document.getElementById('archive-resume');

            const champTitre = document.getElementById('archive-titre');
            const champAuteur = document.getElementById('archive-auteur');
            const champFiliere = document.getElementById('archive-filiere');
            const champAnnee = document.getElementById('archive-annee-academique');
            const champEncadreur = document.getElementById('archive-encadreur');
            const champMotsCles = document.getElementById('archive-mots-cles');

            const chunkSize = 1024 * 1024;
            const maxFileSize = 60 * 1024 * 1024;
            let busy = false;
            let analyzedUpload = null;

            const showError = (message) => {
                errorBox.textContent = message;
                errorBox.hidden = false;
                errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            };

            const setStatus = (message) => {
                status.textContent = message;
            };

            const updateSubmitState = () => {
                submitButton.disabled = busy || ! analyzedUpload;
            };

            const setBusy = (value) => {
                busy = value;
                submitButton.querySelector('.plagiat-spinner').hidden = ! value;
                submitButton.classList.toggle('est-chargement', value);
                updateSubmitState();
            };

            const formatBytes = (bytes) => {
                if (bytes === 0) return '0 Octet';
                const k = 1024;
                const sizes = ['Octets', 'Ko', 'Mo'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            };

            const resetFileSelection = () => {
                analyzedUpload = null;
                fileInput.value = '';
                fileState.style.display = 'none';
                emptyState.style.display = 'block';
                dropzone.style.borderColor = '#cad4e0';
                dropzone.style.backgroundColor = '#f9fafb';
                resumePanel.hidden = true;
                resumeField.value = '';
                updateSubmitState();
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
                    if (data.errors) {
                        return Object.values(data.errors).flat().join(' ');
                    }
                    if (data.message) {
                        return data.message;
                    }
                } catch (e) {}

                return 'Une erreur est survenue lors du traitement. Merci de réessayer.';
            };

            const uploadFile = async (file) => {
                const uploadId = createUuid();
                const total = Math.max(1, Math.ceil(file.size / chunkSize));

                for (let index = 0; index < total; index++) {
                    const start = index * chunkSize;
                    const end = Math.min(start + chunkSize, file.size);
                    const data = new FormData();

                    data.append('upload_id', uploadId);
                    data.append('slot', 'archive');
                    data.append('index', index);
                    data.append('total', total);
                    data.append('chunk', file.slice(start, end), `archive-${index}.part`);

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
                    setStatus(`Téléversement du PDF : ${percent}%`);
                }

                return { uploadId, total };
            };

            const remplirChamp = (champ, valeur) => {
                if (champ && typeof valeur === 'string' && valeur.trim() !== '') {
                    champ.value = valeur.trim();
                }
            };

            const processDroppedFile = async (file) => {
                if (busy || ! file) return;

                errorBox.hidden = true;
                successBox.hidden = true;
                successResume.hidden = true;
                analyzedUpload = null;
                resumePanel.hidden = true;
                resumeField.value = '';
                updateSubmitState();

                if (! file.name.toLowerCase().endsWith('.pdf') && file.type !== 'application/pdf') {
                    showError('Le document doit obligatoirement être au format PDF.');
                    fileInput.value = '';
                    return;
                }

                if (file.size > maxFileSize) {
                    showError('Le fichier PDF dépasse la taille maximale autorisée (60 Mo).');
                    fileInput.value = '';
                    return;
                }

                fileNameEl.textContent = file.name;
                fileSizeEl.textContent = formatBytes(file.size);
                emptyState.style.display = 'none';
                fileState.style.display = 'flex';
                dropzone.style.borderColor = '#2342ae';
                dropzone.style.backgroundColor = '#ffffff';

                setBusy(true);
                setStatus('Envoi du fichier...');

                try {
                    const upload = await uploadFile(file);
                    setStatus('Analyse des 10 premières pages par l’IA : résumé, thème, auteurs, mots-clés, encadreur...');

                    const analyzeResponse = await fetch(config.analyzeUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrfToken,
                        },
                        body: JSON.stringify({
                            upload_id: upload.uploadId,
                            total: upload.total,
                        }),
                    });

                    if (! analyzeResponse.ok) {
                        throw new Error(await readErrorMessage(analyzeResponse));
                    }

                    const analyzeData = await analyzeResponse.json();
                    analyzedUpload = {
                        uploadId: analyzeData.upload_id,
                        total: analyzeData.total,
                    };

                    remplirChamp(champTitre, analyzeData.titre);
                    remplirChamp(champAuteur, analyzeData.auteur);
                    remplirChamp(champEncadreur, analyzeData.encadreur_nom);
                    remplirChamp(champMotsCles, analyzeData.mots_cles);
                    if (analyzeData.filiere_id) {
                        champFiliere.value = String(analyzeData.filiere_id);
                    }
                    if (analyzeData.annee_academique_id) {
                        champAnnee.value = String(analyzeData.annee_academique_id);
                    }

                    resumeField.value = analyzeData.resume || '';
                    resumePanel.hidden = false;
                    setStatus('Informations détectées. Choisissez l’année scolaire, vérifiez tout puis cliquez sur « Publier au catalogue ».');
                    resumePanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } catch (error) {
                    resetFileSelection();
                    setStatus('');
                    showError(error.message || 'Impossible d’analyser ce PDF.');
                } finally {
                    setBusy(false);
                }
            };

            dropzone.addEventListener('click', (event) => {
                if (busy) return;
                if (event.target === removeBtn || removeBtn.contains(event.target)) return;
                fileInput.click();
            });

            dropzone.addEventListener('keydown', (event) => {
                if ((event.key === 'Enter' || event.key === ' ') && ! busy) {
                    event.preventDefault();
                    fileInput.click();
                }
            });

            fileInput.addEventListener('change', () => {
                if (fileInput.files.length > 0) {
                    processDroppedFile(fileInput.files[0]);
                }
            });

            dropzone.addEventListener('dragover', (event) => {
                event.preventDefault();
                if (! busy) {
                    dropzone.style.borderColor = '#2342ae';
                    dropzone.style.backgroundColor = '#eff6ff';
                }
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.style.borderColor = analyzedUpload ? '#2342ae' : '#cad4e0';
                dropzone.style.backgroundColor = analyzedUpload ? '#ffffff' : '#f9fafb';
            });

            dropzone.addEventListener('drop', (event) => {
                event.preventDefault();
                if (busy) return;
                if (event.dataTransfer.files.length > 0) {
                    processDroppedFile(event.dataTransfer.files[0]);
                }
            });

            removeBtn.addEventListener('click', (event) => {
                event.stopPropagation();
                if (busy) return;
                errorBox.hidden = true;
                setStatus('');
                resetFileSelection();
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (busy) return;

                errorBox.hidden = true;
                successBox.hidden = true;
                successResume.hidden = true;

                const titre = champTitre.value.trim();
                const auteur = champAuteur.value.trim();
                const filiereId = champFiliere.value;
                const anneeAcademiqueId = champAnnee.value;
                const encadreurNom = champEncadreur.value.trim();
                const motsCles = champMotsCles.value.trim();
                const resume = resumeField.value.trim();

                if (! titre || ! auteur || ! filiereId || ! anneeAcademiqueId) {
                    showError('Veuillez renseigner le titre, l’auteur, la filière et choisir l’année scolaire.');
                    return;
                }

                if (! analyzedUpload) {
                    showError('Veuillez d’abord déposer le PDF afin de détecter et vérifier les informations du mémoire.');
                    return;
                }

                if (! resume) {
                    showError('Le résumé détecté ne peut pas être vide avant publication.');
                    return;
                }

                setBusy(true);
                setStatus('Publication au catalogue et indexation anti-plagiat...');

                try {
                    const response = await fetch(config.storeUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrfToken,
                        },
                        body: JSON.stringify({
                            upload_id: analyzedUpload.uploadId,
                            total: analyzedUpload.total,
                            titre,
                            auteur,
                            filiere_id: Number(filiereId),
                            annee_academique_id: Number(anneeAcademiqueId),
                            encadreur_nom: encadreurNom || null,
                            mots_cles: motsCles || null,
                            resume,
                        }),
                    });

                    if (! response.ok) {
                        throw new Error(await readErrorMessage(response));
                    }

                    const result = await response.json();
                    form.reset();
                    resetFileSelection();
                    setStatus('');
                    successMsg.textContent = result.message || 'Mémoire publié dans le catalogue.';
                    successLink.href = result.memoire?.catalogue_url || '#';
                    if (result.memoire?.resume) {
                        successResume.textContent = 'Résumé publié : ' + result.memoire.resume;
                        successResume.hidden = false;
                    }
                    successBox.hidden = false;
                    window.setTimeout(() => window.location.reload(), 1500);
                } catch (error) {
                    setStatus('');
                    showError(error.message || 'Impossible de publier ce mémoire.');
                } finally {
                    setBusy(false);
                }
            });
        });
    </script>
@endsection
