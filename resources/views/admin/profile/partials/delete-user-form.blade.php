<section>
    <header style="margin-bottom: 18px;">
        <h2 style="font-family: var(--police-titre, 'Montserrat', sans-serif); font-size: 16px; font-weight: 700; color: #b91c1c; margin: 0 0 6px;">
            Supprimer le compte
        </h2>
        <p style="font-size: 13.5px; color: var(--texte-discret, #64738a); margin: 0; line-height: 1.5;">
            Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées. Avant de supprimer votre compte, veuillez télécharger les données que vous souhaitez conserver.
        </p>
    </header>

    <button
        type="button"
        class="sgm-btn-danger"
        onclick="document.getElementById('sgm-delete-modal').style.display = 'flex'"
        style="background-color: #dc2626; color: #ffffff; border: none; padding: 10px 20px; font-size: 13.5px; font-weight: 600; border-radius: var(--rayon, 6px); cursor: pointer; transition: background-color 0.2s;"
    >
        Supprimer mon compte
    </button>

    <!-- Modale de confirmation sans Alpine.js ni Tailwind -->
    <div
        id="sgm-delete-modal"
        style="
            display: {{ $errors->userDeletion->isNotEmpty() ? 'flex' : 'none' }};
            position: fixed;
            inset: 0;
            background: rgba(24, 30, 43, 0.55);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 16px;
        "
    >
        <div
            style="
                background: #ffffff;
                border-radius: 8px;
                max-width: 460px;
                width: 100%;
                padding: 24px;
                box-shadow: 0 20px 35px rgba(24, 30, 43, 0.2);
                border: 1px solid var(--bordure-bandeau, #e9ecf7);
            "
        >
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <h3 style="font-family: var(--police-titre, 'Montserrat', sans-serif); font-size: 16px; font-weight: 700; color: var(--texte-titre, #242d3a); margin: 0 0 10px;">
                    Êtes-vous sûr de vouloir supprimer votre compte ?
                </h3>

                <p style="font-size: 13.5px; color: var(--texte-discret, #64738a); margin: 0 0 18px; line-height: 1.5;">
                    Cette action est irréversible. Veuillez saisir votre mot de passe actuel pour confirmer la suppression définitive de votre compte.
                </p>

                <div style="margin-bottom: 20px;">
                    <label for="delete_account_password" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                        Mot de passe
                    </label>
                    <input
                        id="delete_account_password"
                        name="password"
                        type="password"
                        placeholder="Votre mot de passe"
                        class="sgm-input"
                        style="width: 100%; padding: 10px 14px; font-size: 14px; color: var(--texte, #3a4352); background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); outline: none;"
                    />
                    @error('password', 'userDeletion')
                        <p style="color: #dc2626; font-size: 12.5px; margin: 6px 0 0;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button
                        type="button"
                        onclick="document.getElementById('sgm-delete-modal').style.display = 'none'"
                        style="background: #f1f5f9; color: var(--texte, #3a4352); border: 1px solid var(--separateur, #cad4e0); padding: 9px 16px; font-size: 13.5px; font-weight: 600; border-radius: var(--rayon, 6px); cursor: pointer;"
                    >
                        Annuler
                    </button>

                    <button
                        type="submit"
                        class="sgm-btn-danger"
                        style="background-color: #dc2626; color: #ffffff; border: none; padding: 9px 18px; font-size: 13.5px; font-weight: 600; border-radius: var(--rayon, 6px); cursor: pointer;"
                    >
                        Confirmer la suppression
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
