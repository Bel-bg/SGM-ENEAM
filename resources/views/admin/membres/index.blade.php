@extends('layouts.admin')

@section('title', 'Membres & Invitations | [SGM]-ENEAM')
@section('page-title', 'Membres de l’administration & Invitations')
@section('page-subtitle', 'Gérez les accès des administrateurs, chefs de département, encadreurs et bibliothécaires.')

@section('page-actions')
    <button
        type="button"
        id="btn-ouvrir-invitation"
        onclick="sgmToggleInvitation(true)"
        style="
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: var(--bleu-bouton, #2a52c0);
            color: var(--texte-sur-fonce, #ffffff);
            border: none;
            border-radius: var(--rayon, 6px);
            padding: 10px 18px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        "
        onmouseover="this.style.backgroundColor='var(--bleu-survol, #1c378f)'"
        onmouseout="this.style.backgroundColor='var(--bleu-bouton, #2a52c0)'"
    >
        <span>Nouveau membre</span>
    </button>
@endsection

@section('content')
    <!-- 1. FORMULAIRE D'INVITATION -->
    <div
        id="bloc-invitation"
        style="
            background-color: var(--fond-bandeau, #ffffff);
            border-radius: var(--rayon, 6px);
            padding: 24px;
            margin-bottom: 28px;
            box-shadow: 0 4px 16px -4px rgba(24, 30, 43, 0.05);
            display: {{ $errors->any() ? 'block' : 'none' }};
        "
    >
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7);">
            <div style="display: flex; align-items: center; gap: 10px;">
                <h2 style="font-size: 16px; font-weight: 700; margin: 0; color: var(--texte-titre, #242d3a);">
                    Inviter un nouveau membre du personnel
                </h2>
            </div>

            <button
                type="button"
                onclick="sgmToggleInvitation(false)"
                title="Fermer"
                style="
                    background: transparent;
                    border: none;
                    font-size: 20px;
                    line-height: 1;
                    cursor: pointer;
                    color: var(--texte-discret, #64738a);
                    padding: 4px 8px;
                    border-radius: 4px;
                "
                onmouseover="this.style.backgroundColor='#f1f5f9'; this.style.color='#242d3a'"
                onmouseout="this.style.backgroundColor='transparent'; this.style.color='var(--texte-discret, #64738a)'"
            >
                &times;
            </button>
        </div>

        <form method="POST" action="{{ route('admin.membres.store') }}">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 22px;">
                <!-- Email -->
                <div>
                    <label for="email" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                        Adresse e-mail professionnelle <span style="color: #dc2626;">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="collegue@eneam.uac.bj"
                        required
                        class="sgm-form-field"
                        style="
                            width: 100%;
                            padding: 10px 12px;
                            font-size: 14px;
                            color: var(--texte, #3a4352);
                            background-color: #ffffff;
                            border: 1px solid {{ $errors->has('email') ? '#dc2626' : 'var(--separateur, #cad4e0)' }};
                            border-radius: var(--rayon, 6px);
                            outline: none;
                        "
                    />
                    @error('email')
                        <p style="margin: 5px 0 0; font-size: 12px; color: #dc2626; font-weight: 500;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rôle -->
                <div>
                    <label for="role" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                        Rôle attribué <span style="color: #dc2626;">*</span>
                    </label>
                    <select
                        id="role"
                        name="role"
                        onchange="toggleFiliereSelect(this.value)"
                        required
                        class="sgm-form-field"
                        style="
                            width: 100%;
                            padding: 10px 12px;
                            font-size: 14px;
                            color: var(--texte, #3a4352);
                            background-color: #ffffff;
                            border: 1px solid {{ $errors->has('role') ? '#dc2626' : 'var(--separateur, #cad4e0)' }};
                            border-radius: var(--rayon, 6px);
                            outline: none;
                        "
                    >
                        <option value="">-- Choisir un rôle --</option>
                        <option value="bibliothecaire" {{ old('role') === 'bibliothecaire' ? 'selected' : '' }}>Bibliothécaire</option>
                        <option value="chef_departement" {{ old('role') === 'chef_departement' ? 'selected' : '' }}>Chef de Département</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrateur (Tous les droits)</option>
                    </select>
                    @error('role')
                        <p style="margin: 5px 0 0; font-size: 12px; color: #dc2626; font-weight: 500;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Filière conditionnelle -->
                <div id="champ-filiere" style="display: {{ old('role') === 'chef_departement' ? 'block' : 'none' }};">
                    <label for="filiere_id" style="display: block; font-size: 13px; font-weight: 600; color: var(--texte-titre, #242d3a); margin-bottom: 6px;">
                        Filière rattachée <span style="color: #dc2626;">*</span>
                    </label>
                    <select
                        id="filiere_id"
                        name="filiere_id"
                        class="sgm-form-field"
                        style="
                            width: 100%;
                            padding: 10px 12px;
                            font-size: 14px;
                            color: var(--texte, #3a4352);
                            background-color: #ffffff;
                            border: 1px solid {{ $errors->has('filiere_id') ? '#dc2626' : 'var(--separateur, #cad4e0)' }};
                            border-radius: var(--rayon, 6px);
                            outline: none;
                        "
                    >
                        <option value="">-- Sélectionner une filière --</option>
                        @foreach($filieres as $filiere)
                            <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                {{ $filiere->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('filiere_id')
                        <p style="margin: 5px 0 0; font-size: 12px; color: #dc2626; font-weight: 500;">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">
                <button
                    type="submit"
                    style="
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        background-color: var(--bleu, #2342ae);
                        color: var(--texte-sur-fonce, #ffffff);
                        border: none;
                        border-radius: var(--rayon, 6px);
                        padding: 10px 20px;
                        font-size: 13.5px;
                        font-weight: 600;
                        cursor: pointer;
                        transition: background-color 0.2s ease;
                    "
                    onmouseover="this.style.backgroundColor='var(--bleu-survol, #1c378f)'"
                    onmouseout="this.style.backgroundColor='var(--bleu, #2342ae)'"
                >
                    <span>Envoyer l'invitation par mail</span>
                </button>

                <button
                    type="button"
                    onclick="sgmToggleInvitation(false)"
                    style="
                        background-color: var(--fond-page, #f9fafb);
                        color: var(--texte, #3a4352);
                        border: 1px solid var(--separateur, #cad4e0);
                        border-radius: var(--rayon, 6px);
                        padding: 10px 16px;
                        font-size: 13.5px;
                        font-weight: 500;
                        cursor: pointer;
                    "
                >
                    Annuler
                </button>
            </div>
        </form>
    </div>

    <!-- 2. INVITATIONS EN ATTENTE -->
    <div
        style="
            background-color: var(--fond-bandeau, #ffffff);
            border: 1px solid var(--bordure-bandeau, #e9ecf7);
            border-radius: var(--rayon, 6px);
            padding: 24px;
            margin-bottom: 28px;
            overflow-x: auto;
        "
    >
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
            <h2 style="font-size: 16px; font-weight: 700; margin: 0; color: var(--texte-titre, #242d3a);">
                Invitations en attente
            </h2>
        </div>

        @if($invitationsEnAttente->isEmpty())
            <div style="padding: 20px; text-align: center; background-color: var(--fond-page, #f9fafb); border-radius: var(--rayon, 6px); border: 1px dashed var(--separateur, #cad4e0);">
                <p style="margin: 0; font-size: 13.5px; color: var(--texte-discret, #64738a);">
                    Aucune invitation en attente pour le moment.
                </p>
            </div>
        @else
            <table style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
                <thead>
                    <tr style="background-color: var(--fond-page, #f9fafb); border-bottom: 1px solid var(--separateur, #cad4e0); color: var(--texte-discret, #64738a); font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em;">
                        <th style="padding: 12px;">Email invité</th>
                        <th style="padding: 12px;">Rôle</th>
                        <th style="padding: 12px;">Filière</th>
                        <th style="padding: 12px;">Envoyée le</th>
                        <th style="padding: 12px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invitationsEnAttente as $invitation)
                        <tr style="border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7); transition: background-color 0.15s ease;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 13px 12px; font-weight: 600; color: var(--texte-titre, #242d3a);">
                                {{ $invitation->email }}
                            </td>
                            <td style="padding: 13px 12px;">
                                <span style="padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                    {{ $invitation->roles->pluck('nom')->join(', ') }}
                                </span>
                            </td>
                            <td style="padding: 13px 12px; color: var(--texte, #3a4352);">
                                {{ $invitation->filiere->nom ?? '-' }}
                            </td>
                            <td style="padding: 13px 12px; color: var(--texte-discret, #64738a); font-size: 13px;">
                                {{ $invitation->created_at->format('d/m/Y à H:i') }}
                            </td>
                            <td style="padding: 13px 12px; text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <form method="POST" action="{{ route('admin.membres.resend', $invitation) }}" style="margin: 0;">
                                        @csrf
                                        <button
                                            type="submit"
                                            style="
                                                display: inline-flex;
                                                align-items: center;
                                                gap: 5px;
                                                background-color: #2342ae;
                                                color: #ffff;
                                                border: 1px solid #2342ae;
                                                padding: 6px 12px;
                                                border-radius: var(--rayon, 6px);
                                                font-size: 12px;
                                                font-weight: 600;
                                                cursor: pointer;
                                            "
                                            onmouseover="this.style.backgroundColor='#e0e7ff'"
                                            onmouseout="this.style.backgroundColor='#eef2ff'"
                                        >
                                            <span>Renvoyer</span>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.membres.destroy', $invitation) }}" onsubmit="return confirm('Annuler cette invitation ?');" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            style="
                                                display: inline-flex;
                                                align-items: center;
                                                gap: 5px;
                                                background-color: #dc2626;
                                                color: #ffff;
                                                border: 1px solid #dc2626;
                                                padding: 6px 12px;
                                                border-radius: var(--rayon, 6px);
                                                font-size: 12px;
                                                font-weight: 600;
                                                cursor: pointer;
                                            "
                                            onmouseover="this.style.backgroundColor='#fee2e2'"
                                            onmouseout="this.style.backgroundColor='#fef2f2'"
                                        >
                                            <span>Annuler</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <!-- 3. MEMBRES ACTIFS -->
    <div
        style="
            background-color: var(--fond-bandeau, #ffffff);
            border: 1px solid var(--bordure-bandeau, #e9ecf7);
            border-radius: var(--rayon, 6px);
            padding: 24px;
            overflow-x: auto;
        "
    >
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 18px;">
            <h2 style="font-size: 16px; font-weight: 700; margin: 0; color: var(--texte-titre, #242d3a);">
                Membres actifs de l'administration
            </h2>
            <span
                style="
                    background-color: #eef2ff;
                    color: var(--bleu, #2342ae);
                    padding: 2px 10px;
                    border-radius: 99px;
                    font-size: 12px;
                    font-weight: 700;
                "
            >
                {{ $membres->count() }}
            </span>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
            <thead>
                <tr style="background-color: var(--fond-page, #f9fafb); border-bottom: 1px solid var(--separateur, #cad4e0); color: var(--texte-discret, #64738a); font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em;">
                    <th style="padding: 12px;">Membre</th>
                    <th style="padding: 12px;">Email</th>
                    <th style="padding: 12px;">Rôle</th>
                    <th style="padding: 12px;">Filière</th>
                    <th style="padding: 12px;">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($membres as $membre)
                    @php
                        $initiales = strtoupper(substr($membre->prenom ?? $membre->name ?? 'M', 0, 1) . substr($membre->name ?? '', 0, 1));
                    @endphp
                    <tr style="border-bottom: 1px solid var(--bordure-bandeau, #e9ecf7); transition: background-color 0.15s ease;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 13px 12px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span style="font-weight: 600; color: var(--texte-titre, #242d3a);">
                                    {{ $membre->prenom }} {{ $membre->name }}
                                </span>
                            </div>
                        </td>
                        <td style="padding: 13px 12px; color: var(--texte, #3a4352);">
                            {{ $membre->email }}
                        </td>
                        <td style="padding: 13px 12px;">
                            <span style="background-color: #f1f5f9; color: var(--texte-titre, #242d3a); padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;">
                                {{ $membre->roles->pluck('nom')->join(', ') ?: 'Personnel' }}
                            </span>
                        </td>
                        <td style="padding: 13px 12px; color: var(--texte, #3a4352);">
                            {{ $membre->filiere->nom ?? '-' }}
                        </td>
                        <td style="padding: 13px 12px;">
                            <span style="display: inline-flex; align-items: center; gap: 5px; background-color: #166534; color: #ffffff; padding: 4px 10px; border-radius: 99px; font-size: 12px; font-weight: 600;">
                                Actif
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: var(--texte-discret, #64738a);">
                            Aucun membre actif enregistré pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function toggleFiliereSelect(role) {
            const champFiliere = document.getElementById('champ-filiere');
            const selectFiliere = document.getElementById('filiere_id');
            if (!champFiliere) return;

            const isChef = (role === 'chef_departement');
            champFiliere.style.display = isChef ? 'block' : 'none';
            if (selectFiliere) {
                selectFiliere.required = isChef;
                if (!isChef) selectFiliere.value = '';
            }
        }

        function sgmToggleInvitation(show) {
            const bloc = document.getElementById('bloc-invitation');
            if (!bloc) return;
            bloc.style.display = show ? 'block' : 'none';
            if (show) {
                const emailInput = document.getElementById('email');
                if (emailInput) emailInput.focus();
            }
        }

        (function () {
            document.querySelectorAll('.sgm-form-field').forEach(function (field) {
                field.addEventListener('focus', function () {
                    field.style.borderColor = 'var(--bleu, #2342ae)';
                    field.style.boxShadow = '0 0 0 3px rgba(35, 66, 174, 0.12)';
                });
                field.addEventListener('blur', function () {
                    field.style.borderColor = 'var(--separateur, #cad4e0)';
                    field.style.boxShadow = 'none';
                });
            });
        })();
    </script>
@endsection


<!-- mail -->