<section>
    <header style="margin-bottom: 20px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7); padding-bottom: 14px;">
        <h2 style="font-family: var(--police-titre, 'Montserrat', sans-serif); font-size: 16px; font-weight: 700; color: var(--texte-titre, #242d3a); margin: 0 0 6px;">
            Informations du profil
        </h2>
        <p style="font-size: 13.5px; color: var(--texte-discret, #64738a); margin: 0;">
            Mettez à jour les informations de votre compte et votre adresse e-mail.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" style="display: flex; flex-direction: column; gap: 18px;">
        @csrf
        @method('patch')

        @if(isset($user->prenom))
            <div>
                <label for="prenom" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                    Prénom
                </label>
                <input
                    id="prenom"
                    name="prenom"
                    type="text"
                    value="{{ old('prenom', $user->prenom) }}"
                    autocomplete="given-name"
                    class="sgm-input"
                    style="width: 100%; padding: 10px 14px; font-size: 14px; color: var(--texte, #3a4352); background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); outline: none; transition: border-color 0.2s, box-shadow 0.2s;"
                />
                @error('prenom')
                    <p style="color: #dc2626; font-size: 12.5px; margin: 6px 0 0;">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div>
            <label for="name" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                Nom
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="sgm-input"
                style="width: 100%; padding: 10px 14px; font-size: 14px; color: var(--texte, #3a4352); background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); outline: none; transition: border-color 0.2s, box-shadow 0.2s;"
            />
            @error('name')
                <p style="color: #dc2626; font-size: 12.5px; margin: 6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                Adresse e-mail
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="sgm-input"
                style="width: 100%; padding: 10px 14px; font-size: 14px; color: var(--texte, #3a4352); background: #ffffff; border: 1px solid var(--separateur, #cad4e0); border-radius: var(--rayon, 6px); outline: none; transition: border-color 0.2s, box-shadow 0.2s;"
            />
            @error('email')
                <p style="color: #dc2626; font-size: 12.5px; margin: 6px 0 0;">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div style="margin-top: 10px; padding: 10px 12px; background: #fefce8; border: 1px solid #fef08a; border-radius: var(--rayon, 6px);">
                    <p style="font-size: 13px; color: #854d0e; margin: 0;">
                        Votre adresse e-mail n'est pas encore vérifiée.
                        <button form="send-verification" style="background: none; border: none; padding: 0; color: var(--bleu, #2342ae); font-weight: 600; text-decoration: underline; cursor: pointer; font-size: 13px;">
                            Cliquez ici pour renvoyer l'e-mail de vérification.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p style="margin: 6px 0 0; font-size: 12.5px; font-weight: 600; color: #166534;">
                            Un nouveau lien de vérification a été envoyé à votre adresse e-mail.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div style="display: flex; align-items: center; gap: 14px; margin-top: 4px;">
            <button
                type="submit"
                class="sgm-btn-primary"
                style="background-color: var(--bleu-bouton, #2a52c0); color: #ffffff; border: none; padding: 10px 20px; font-size: 13.5px; font-weight: 600; border-radius: var(--rayon, 6px); cursor: pointer; transition: background-color 0.2s;"
            >
                Enregistrer
            </button>

            @if (session('status') === 'profile-updated')
                <span
                    id="sgm-profile-saved-msg"
                    style="font-size: 13px; font-weight: 600; color: #166534; background: #dcfce7; padding: 5px 12px; border-radius: 99px;"
                >
                    <i class="bi bi-check-circle"></i> Enregistré.
                </span>
                <script>
                    setTimeout(function() {
                        var el = document.getElementById('sgm-profile-saved-msg');
                        if (el) el.style.display = 'none';
                    }, 3000);
                </script>
            @endif
        </div>
    </form>
</section>
