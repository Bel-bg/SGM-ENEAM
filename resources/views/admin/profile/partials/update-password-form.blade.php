<section>
    <header style="margin-bottom: 20px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7); padding-bottom: 14px;">
        <h2 style="font-family: var(--police-titre, 'Montserrat', sans-serif); font-size: 16px; font-weight: 700; color: var(--texte-titre, #242d3a); margin: 0 0 6px;">
            Mettre à jour le mot de passe
        </h2>
        <p style="font-size: 13.5px; color: var(--texte-discret, #64738a); margin: 0;">
            Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" style="display: flex; flex-direction: column; gap: 18px;">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                Mot de passe actuel
            </label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="sgm-input"
                style="width: 100%; padding: 10px 14px; font-size: 14px; color: var(--texte, #3a4352); background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); outline: none; transition: border-color 0.2s, box-shadow 0.2s;"
            />
            @error('current_password', 'updatePassword')
                <p style="color: #dc2626; font-size: 12.5px; margin: 6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                Nouveau mot de passe
            </label>
            <input
                id="update_password_password"
                name="password"
                type="password"
                autocomplete="new-password"
                class="sgm-input"
                style="width: 100%; padding: 10px 14px; font-size: 14px; color: var(--texte, #3a4352); background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); outline: none; transition: border-color 0.2s, box-shadow 0.2s;"
            />
            @error('password', 'updatePassword')
                <p style="color: #dc2626; font-size: 12.5px; margin: 6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                Confirmer le nouveau mot de passe
            </label>
            <input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                autocomplete="new-password"
                class="sgm-input"
                style="width: 100%; padding: 10px 14px; font-size: 14px; color: var(--texte, #3a4352); background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); outline: none; transition: border-color 0.2s, box-shadow 0.2s;"
            />
            @error('password_confirmation', 'updatePassword')
                <p style="color: #dc2626; font-size: 12.5px; margin: 6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; align-items: center; gap: 14px; margin-top: 4px;">
            <button
                type="submit"
                class="sgm-btn-primary"
                style="background-color: var(--bleu-bouton, #2a52c0); color: #ffffff; border: none; padding: 10px 20px; font-size: 13.5px; font-weight: 600; border-radius: var(--rayon, 6px); cursor: pointer; transition: background-color 0.2s;"
            >
                Mettre à jour
            </button>

            @if (session('status') === 'password-updated')
                <span
                    id="sgm-password-saved-msg"
                    style="font-size: 13px; font-weight: 600; color: #166534; background: #dcfce7; padding: 5px 12px; border-radius: 99px;"
                >
                    <i class="bi bi-check-circle"></i> Mot de passe modifié.
                </span>
                <script>
                    setTimeout(function() {
                        var el = document.getElementById('sgm-password-saved-msg');
                        if (el) el.style.display = 'none';
                    }, 3000);
                </script>
            @endif
        </div>
    </form>
</section>
