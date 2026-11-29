<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')
<body>
    @include('includes.header')

    @section('page-title', 'Soumettre un mémoire')
    @include('etudiant.includes.header')

    <main class="etudiant-dashboard-main">
        <div class="etudiant-dashboard-conteneur" style="max-width: 760px; margin: 0 auto;">

            <div style="margin-bottom: 20px;">
                <a
                    href="{{ Route::has('etudiant.dashboard') ? route('etudiant.dashboard') : (Route::has('dashboard') ? route('dashboard') : url('/')) }}"
                    style="
                        text-decoration: none;
                        color: var(--bleu, #2342ae);
                        font-size: 13.5px;
                        font-weight: 600;
                    "
                >
                  Retour au tableau de bord
                </a>
            </div>

            @if ($errors->any())
                <div style="background: #991b1b; border: 1px solid #991b1b; border-left: 3px solid #991b1b; color: #fff; padding: 12px 16px; border-radius: var(--rayon, 6px); margin-bottom: 20px; font-size: 13.5px;">
                    <div style="font-weight: 700; margin-bottom: 4px;">Veuillez corriger les erreurs suivantes :</div>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status') || session('success'))
                <div style="background: #166534; border: 1px solid #166534; border-left: 3px solid #166534; color: #fff; padding: 12px 16px; border-radius: var(--rayon, 6px); margin-bottom: 20px; font-size: 13.5px;">
                    {{ session('success') ?? session('status') }}
                </div>
            @endif

            <section style="background: #ffffff; border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 28px;">
                <div style="margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
                    <h2 style="margin: 0 0 4px; font-size: 18px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                        Dépôt du mémoire
                    </h2>
                    <p style="margin: 0; font-size: 13.5px; color: var(--texte-discret, #64738a);">
                        Renseignez les informations du sujet et importez le document au format PDF.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ Route::has('etudiant.memoires.store') ? route('etudiant.memoires.store') : (Route::has('memoires.store') ? route('memoires.store') : '#') }}"
                    enctype="multipart/form-data"
                    id="sgm-upload-form"
                >
                    @csrf

                    <div style="margin-bottom: 18px;">
                        <label for="titre" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                            Titre du mémoire <span style="color: #dc2626;">*</span>
                        </label>
                        <input
                            type="text"
                            id="titre"
                            name="titre"
                            value="{{ old('titre') }}"
                            placeholder="Intitulé complet de votre mémoire"
                            required
                            class="sgm-minimal-input"
                            style="width: 100%; padding: 10px 12px; background-color: #ffffff; color: #242d3a; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; outline: none; color-scheme: light;"
                        >
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 18px;">
                        <div>
                            <label for="filiere_id" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                                Filière <span style="color: #dc2626;">*</span>
                            </label>
                            <select
                                id="filiere_id"
                                name="filiere_id"
                                required
                                class="sgm-minimal-input"
                                style="width: 100%; padding: 10px 12px; background-color: #ffffff; color: #242d3a; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; outline: none; color-scheme: light;"
                            >
                                <option value="">Sélectionner une filière</option>
                                @if(isset($filieres) && count($filieres) > 0)
                                    @foreach($filieres as $filiere)
                                        <option value="{{ $filiere->id }}" {{ old('filiere_id', Auth::user()->etudiant->filiere_id ?? '') == $filiere->id ? 'selected' : '' }}>
                                            {{ $filiere->nom }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="1" {{ old('filiere_id') == '1' ? 'selected' : '' }}>Analyse Informatique et Programmation (AIP)</option>
                                    <option value="2" {{ old('filiere_id') == '2' ? 'selected' : '' }}>Informatique de Gestion (IG)</option>
                                    <option value="3" {{ old('filiere_id') == '3' ? 'selected' : '' }}>Statistique</option>
                                    <option value="4" {{ old('filiere_id') == '4' ? 'selected' : '' }}>Planification et Gestion des Projets</option>
                                @endif
                            </select>
                        </div>

                        <div>
                            <label for="annee_academique_id" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                                Année académique <span style="color: #dc2626;">*</span>
                            </label>
                            <select
                                id="annee_academique_id"
                                name="annee_academique_id"
                                required
                                class="sgm-minimal-input"
                                style="width: 100%; padding: 10px 12px; background-color: #ffffff; color: #242d3a; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; outline: none; color-scheme: light;"
                            >
                                <option value="">Choisir l'année</option>
                                @if(isset($annees) && count($annees) > 0)
                                    @foreach($annees as $annee)
                                        <option value="{{ $annee->id }}" {{ old('annee_academique_id') == $annee->id ? 'selected' : '' }}>
                                            {{ $annee->libelle ?? $annee->annee ?? $annee->nom ?? $annee->id }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="1" {{ old('annee_academique_id') == '1' ? 'selected' : '' }}>2025 - 2026</option>
                                    <option value="2" {{ old('annee_academique_id') == '2' ? 'selected' : '' }}>2024 - 2025</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 18px;">
                        <div>
                            <label for="encadreur" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                                Encadreur
                            </label>
                            @if(isset($encadreurs) && count($encadreurs) > 0)
                                <select
                                    id="encadreur"
                                    name="encadreur_id"
                                    class="sgm-minimal-input"
                                    style="width: 100%; padding: 10px 12px; background-color: #ffffff; color: #242d3a; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; outline: none; color-scheme: light;"
                                >
                                    <option value="">À assigner ultérieurement</option>
                                    @foreach($encadreurs as $enc)
                                        <option value="{{ $enc->id }}" {{ old('encadreur_id') == $enc->id ? 'selected' : '' }}>
                                            {{ $enc->prenom }} {{ $enc->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input
                                    type="text"
                                    id="encadreur"
                                    name="encadreur_nom"
                                    value="{{ old('encadreur_nom') }}"
                                    placeholder="Nom de l'encadreur (optionnel)"
                                    class="sgm-minimal-input"
                                    style="width: 100%; padding: 10px 12px; background-color: #ffffff; color: #242d3a; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; outline: none; color-scheme: light;"
                                >
                            @endif
                        </div>

                        <div>
                            <label for="mots_cles" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                                Mots-clés <span style="color: #dc2626;">*</span>
                            </label>
                            <input
                                type="text"
                                id="mots_cles"
                                name="mots_cles"
                                value="{{ old('mots_cles') }}"
                                placeholder="Ex : Gestion, Archivage, Finance"
                                required
                                class="sgm-minimal-input"
                                style="width: 100%; padding: 10px 12px; background-color: #ffffff; color: #242d3a; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; outline: none; color-scheme: light;"
                            >
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                            <label for="resume" style="font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a);">
                                Résumé <span style="color: #dc2626;">*</span>
                            </label>
                            <span id="sgm-resume-count" style="font-size: 12px; color: var(--texte-discret, #64738a);">0 caractère</span>
                        </div>
                        <textarea
                            id="resume"
                            name="resume"
                            rows="4"
                            required
                            placeholder="Résumé du contexte, de la problématique et des résultats..."
                            class="sgm-minimal-input"
                            style="width: 100%; padding: 10px 12px; background-color: #ffffff; color: #242d3a; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); font-size: 14px; line-height: 1.5; resize: vertical; outline: none; color-scheme: light;"
                        >{{ old('resume') }}</textarea>
                    </div>

                    <div style="margin-bottom: 22px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                            Document PDF <span style="color: #dc2626;">*</span>
                        </label>

                        <div
                            id="sgm-dropzone"
                            style="
                                border: 1px dashed var(--separateur, #cad4e0);
                                background-color: #f9fafb;
                                border-radius: var(--rayon, 6px);
                                padding: 22px 16px;
                                text-align: center;
                                cursor: pointer;
                                transition: border-color 0.2s ease, background-color 0.2s ease;
                            "
                        >
                            <input
                                type="file"
                                id="fichier_pdf"
                                name="fichier_pdf"
                                accept="application/pdf,.pdf"
                                required
                                style="display: none;"
                            >

                            <div id="sgm-dropzone-empty">
                                <p style="margin: 0 0 4px; font-size: 14px; font-weight: 600; color: var(--texte-titre, #242d3a);">
                                    Déposez votre fichier PDF ici ou <span style="color: var(--bleu, #2342ae); text-decoration: underline;">sélectionnez-le</span>
                                </p>
                                <p style="margin: 0; font-size: 12px; color: var(--texte-discret, #64738a);">
                                    Format .PDF uniquement 20 Mo maximum
                                </p>
                            </div>

                            <div id="sgm-dropzone-file" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background-color: #ffffff; border: 1px solid var(--bordure-bandeau, #e9ecf7); padding: 10px 14px; border-radius: var(--rayon, 6px); text-align: left;">
                                <div style="overflow: hidden;">
                                    <div id="sgm-file-name" style="font-size: 13.5px; font-weight: 600; color: var(--texte-titre, #242d3a); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        document.pdf
                                    </div>
                                    <div id="sgm-file-size" style="font-size: 12px; color: var(--texte-discret, #64738a);">
                                        0 Mo
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    id="sgm-remove-file"
                                    style="background: transparent; color: #fff; border: 1px solid #dc2626; border-radius: var(--rayon, 6px); padding: 5px 10px; font-size: 12px; font-weight: 600; cursor: pointer; flex-shrink: 0;"
                                >
                                    Retirer
                                </button>
                            </div>
                        </div>
                        <p id="sgm-file-error" style="display: none; margin: 6px 0 0; font-size: 12.5px; color: #dc2626;"></p>
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 13px; color: var(--texte, #3a4352); line-height: 1.45;">
                            <input type="checkbox" name="certifie_original" required style="margin-top: 3px; accent-color: var(--bleu, #2342ae); color-scheme: light;">
                            <span>
                                Je certifie que ce mémoire est mon travail personnel et j'autorise sa vérification ainsi que son archivage par l'ENEAM.
                            </span>
                        </label>
                    </div>

                    <div style="display: flex; align-items: center; gap: 12px; padding-top: 16px; border-top: 1px solid var(--bordure-bandeau, #e9ecf7);">
                        <button
                            type="submit"
                            id="sgm-submit-btn"
                            style="
                                background-color: var(--bleu-bouton, #2a52c0);
                                color: #ffffff;
                                border: none;
                                padding: 10px 20px;
                                border-radius: var(--rayon, 6px);
                                font-size: 14px;
                                font-weight: 600;
                                cursor: pointer;
                                transition: background-color 0.2s ease;
                            "
                        >
                            Soumettre le mémoire
                        </button>

                        <a
                            href="{{ Route::has('etudiant.dashboard') ? route('etudiant.dashboard') : (Route::has('dashboard') ? route('dashboard') : url('/')) }}"
                            style="padding: 9px 16px; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); text-decoration: none; font-size: 13.5px; font-weight: 600; color: var(--texte, #3a4352); background-color: #ffffff;"
                        >
                            Annuler
                        </a>
                    </div>
                </form>
            </section>

        </div>
    </main>

    @include('includes.footer')

    <script>
        (function () {
            const dropzone = document.getElementById('sgm-dropzone');
            const fileInput = document.getElementById('fichier_pdf');
            const emptyState = document.getElementById('sgm-dropzone-empty');
            const fileState = document.getElementById('sgm-dropzone-file');
            const fileNameEl = document.getElementById('sgm-file-name');
            const fileSizeEl = document.getElementById('sgm-file-size');
            const removeBtn = document.getElementById('sgm-remove-file');
            const fileError = document.getElementById('sgm-file-error');
            const resumeInput = document.getElementById('resume');
            const resumeCount = document.getElementById('sgm-resume-count');
            const submitBtn = document.getElementById('sgm-submit-btn');

            document.querySelectorAll('.sgm-minimal-input').forEach(function (el) {
                el.addEventListener('focus', function () { el.style.borderColor = '#2342ae'; });
                el.addEventListener('blur', function () { el.style.borderColor = '#cad4e0'; });
            });

            if (submitBtn) {
                submitBtn.addEventListener('mouseenter', function () { submitBtn.style.backgroundColor = '#1c378f'; });
                submitBtn.addEventListener('mouseleave', function () { submitBtn.style.backgroundColor = '#2a52c0'; });
            }

            if (resumeInput && resumeCount) {
                function updateCount() {
                    const len = resumeInput.value.length;
                    resumeCount.textContent = len + (len > 1 ? ' caractères' : ' caractère');
                }
                resumeInput.addEventListener('input', updateCount);
                updateCount();
            }

            function formatBytes(bytes) {
                if (bytes === 0) return '0 Octet';
                const k = 1024;
                const sizes = ['Octets', 'Ko', 'Mo'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            function handleFile(file) {
                fileError.style.display = 'none';
                if (!file) return;

                if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                    fileError.textContent = 'Format invalide : uniquement les fichiers PDF sont acceptés.';
                    fileError.style.display = 'block';
                    fileInput.value = '';
                    return;
                }

                if (file.size > 20 * 1024 * 1024) {
                    fileError.textContent = 'Le fichier dépasse la limite de 20 Mo.';
                    fileError.style.display = 'block';
                    fileInput.value = '';
                    return;
                }

                fileNameEl.textContent = file.name;
                fileSizeEl.textContent = formatBytes(file.size);
                emptyState.style.display = 'none';
                fileState.style.display = 'flex';
                dropzone.style.borderColor = '#2342ae';
                dropzone.style.backgroundColor = '#ffffff';
            }

            if (dropzone && fileInput) {
                dropzone.addEventListener('click', function (e) {
                    if (e.target !== removeBtn) {
                        fileInput.click();
                    }
                });

                fileInput.addEventListener('change', function () {
                    if (fileInput.files.length > 0) {
                        handleFile(fileInput.files[0]);
                    }
                });

                dropzone.addEventListener('dragover', function (e) {
                    e.preventDefault();
                    dropzone.style.borderColor = '#2342ae';
                    dropzone.style.backgroundColor = '#ffffff';
                });

                dropzone.addEventListener('dragleave', function () {
                    if (!fileInput.files.length) {
                        dropzone.style.borderColor = '#cad4e0';
                        dropzone.style.backgroundColor = '#f9fafb';
                    }
                });

                dropzone.addEventListener('drop', function (e) {
                    e.preventDefault();
                    if (e.dataTransfer.files.length > 0) {
                        fileInput.files = e.dataTransfer.files;
                        handleFile(e.dataTransfer.files[0]);
                    }
                });
            }

            if (removeBtn) {
                removeBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    fileInput.value = '';
                    fileState.style.display = 'none';
                    emptyState.style.display = 'block';
                    dropzone.style.borderColor = '#cad4e0';
                    dropzone.style.backgroundColor = '#f9fafb';
                    fileError.style.display = 'none';
                });
            }
        })();
    </script>
</body>
</html>
<!-- retirer -->