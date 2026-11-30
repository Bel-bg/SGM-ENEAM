<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')
<body>
    @include('includes.header')

    @section('page-title', 'Mon Profil')
    @include('etudiant.includes.header')

    <style>
        .profil {
            max-width: 560px;
        }

        .profil-retour {
            display: inline-block;
            margin-bottom: 28px;
            font-size: 14px;
            color: var(--texte-discret, #64738a);
            text-decoration: none;
        }

        .profil-retour:hover,
        .profil-retour:focus-visible {
            color: var(--texte-titre, #242d3a);
            text-decoration: underline;
        }

        .profil-titre {
            margin: 0 0 4px;
            font-size: 18px;
            font-weight: 600;
            color: var(--texte-titre, #242d3a);
        }

        .profil-intro {
            margin: 0 0 24px;
            font-size: 13.5px;
            color: var(--texte-discret, #64738a);
        }

        .profil-liste {
            margin: 0;
            border-top: 1px solid var(--separateur, #cad4e0);
        }

        .profil-ligne {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            padding: 14px 0;
            border-bottom: 1px solid var(--separateur, #cad4e0);
            font-size: 14px;
        }

        .profil-ligne dt {
            margin: 0;
            color: var(--texte-discret, #64738a);
        }

        .profil-ligne dd {
            margin: 0;
            text-align: right;
            font-weight: 500;
            color: var(--texte-titre, #242d3a);
        }

        .profil-note {
            margin: 20px 0 0;
            font-size: 13px;
            color: var(--texte-discret, #64738a);
        }

        @media (max-width: 480px) {
            .profil-ligne {
                flex-direction: column;
                gap: 2px;
            }

            .profil-ligne dd {
                text-align: left;
            }
        }
    </style>

    <main class="etudiant-dashboard-main">
        <div class="etudiant-dashboard-conteneur">
            <div class="profil">

                <a
                    class="profil-retour"
                    href="{{ Route::has('etudiant.dashboard') ? route('etudiant.dashboard') : (Route::has('dashboard') ? route('dashboard') : url('/')) }}"
                >
                    Retour au tableau de bord
                </a>

                <h2 class="profil-titre">Dossier académique</h2>
                <p class="profil-intro">Données issues du registre officiel de l'ENEAM.</p>

                <dl class="profil-liste">
                    <div class="profil-ligne">
                        <dt>Matricule</dt>
                        <dd>{{ Auth::user()->etudiant->matricule ?? Auth::user()->matricule ?? 'Non renseigné' }}</dd>
                    </div>

                    <div class="profil-ligne">
                        <dt>Nom</dt>
                        <dd>{{ strtoupper(Auth::user()->name) }}</dd>
                    </div>

                    <div class="profil-ligne">
                        <dt>Prénom(s)</dt>
                        <dd>{{ Auth::user()->prenom ?? 'Non renseigné' }}</dd>
                    </div>

                    <div class="profil-ligne">
                        <dt>Filière</dt>
                        <dd>{{ Auth::user()->etudiant->filiere->nom ?? Auth::user()->etudiant->filiere ?? 'Non assignée' }}</dd>
                    </div>

                    <div class="profil-ligne">
                        <dt>Année académique</dt>
                        <dd>{{ Auth::user()->etudiant->annee_academique ?? Auth::user()->annee_scolaire ?? 'En cours' }}</dd>
                    </div>
                </dl>

                <p class="profil-note">
                    En cas d'erreur sur votre nom, matricule ou filière, contactez la scolarité ou l'administration SGM.
                </p>

            </div>
        </div>
    </main>

    @include('includes.footer')
</body>
</html>
