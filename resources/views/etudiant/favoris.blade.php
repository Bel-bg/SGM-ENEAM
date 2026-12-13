<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')
<body>
    @include('includes.header')

    @section('page-title', 'Mes mémoires favoris')
    @include('etudiant.includes.header')

    <main class="etudiant-dashboard-main">
        <div class="etudiant-dashboard-conteneur" style="max-width: 960px;">

            <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <a
                    href="{{ route('etudiant.dashboard') }}"
                    style="
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        text-decoration: none;
                        color: var(--bleu, #2342ae);
                        font-size: 14px;
                        font-weight: 600;
                    "
                >
                    <i class="bi bi-arrow-left"></i>
                    <span>Retour au tableau de bord</span>
                </a>

                <a
                    href="{{ route('catalogue-index') }}"
                    style="
                        background: var(--bleu-bouton, #2a52c0);
                        color: #ffffff;
                        text-decoration: none;
                        padding: 9px 16px;
                        border-radius: var(--rayon, 6px);
                        font-size: 13.5px;
                        font-weight: 600;
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                    "
                >
                    <i class="bi bi-book"></i>
                    <span>Parcourir le catalogue</span>
                </a>
            </div>

            @if (session('status'))
                <div style="background: #eff6ff; border-left: 4px solid var(--bleu, #2342ae); color: var(--texte-titre, #242d3a); padding: 12px 16px; border-radius: var(--rayon, 6px); margin-bottom: 20px; font-size: 13.5px; font-weight: 500;">
                    {{ session('status') }}
                </div>
            @endif

            @if($favoris->isEmpty())
                <section style="background: var(--fond-bandeau, #ffffff); border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 48px 24px; text-align: center;">
                    <i class="bi bi-bookmark" style="font-size: 32px; color: var(--texte-discret, #64738a); display: block; margin-bottom: 12px;"></i>
                    <h2 style="margin: 0 0 8px; font-size: 18px; font-weight: 700; color: var(--texte-titre, #242d3a);">
                        Aucun mémoire enregistré en favori
                    </h2>
                    <p style="margin: 0 0 20px; font-size: 14px; color: var(--texte-discret, #64738a);">
                        Explorez le catalogue et cliquez sur « Ajouter aux favoris » sur un mémoire pour le retrouver rapidement ici.
                    </p>
                    <a
                        href="{{ route('catalogue-index') }}"
                        style="display: inline-block; background: var(--bleu-bouton, #2a52c0); color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: var(--rayon, 6px); font-size: 14px; font-weight: 600;"
                    >
                        Explorer le catalogue
                    </a>
                </section>
            @else
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    @foreach($favoris as $memoire)
                        @php
                            $auteurNom = $memoire->nomAuteur();
                            $filiereNom = $memoire->nomFiliere();
                            $anneeLib = $memoire->libelleAnnee();
                            $encadreurNom = $memoire->nomEncadreur();
                        @endphp

                        <article style="background: var(--fond-bandeau, #ffffff); border: 1px solid var(--bordure-bandeau, #e9ecf7); border-radius: var(--rayon, 6px); padding: 20px;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 8px;">
                                <span style="background: #eff6ff; color: var(--bleu, #2342ae); font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 4px;">
                                    {{ $filiereNom }}
                                </span>
                                @if($anneeLib)
                                    <span style="background: var(--fond-page, #f9fafb); border: 1px solid var(--separateur, #cad4e0); color: var(--texte, #3a4352); font-size: 12px; font-weight: 600; padding: 2px 9px; border-radius: 4px;">
                                        Promotion {{ $anneeLib }}
                                    </span>
                                @endif
                            </div>

                            <h2 style="margin: 0 0 8px; font-size: 17px; font-weight: 700; color: var(--texte-titre, #242d3a); line-height: 1.4;">
                                <a href="{{ route('catalogue-details', $memoire->id) }}" style="color: inherit; text-decoration: none;">
                                    {{ $memoire->titre }}
                                </a>
                            </h2>

                            @if($memoire->resume)
                                <p style="margin: 0 0 10px; font-size: 13.5px; color: var(--texte, #3a4352); line-height: 1.55;">
                                    {{ \Illuminate\Support\Str::limit($memoire->resume, 220) }}
                                </p>
                            @endif

                            <p style="margin: 0 0 14px; font-size: 13px; color: var(--texte-discret, #64738a);">
                                Soutenu par <strong style="color: var(--texte-titre, #242d3a);">{{ $auteurNom }}</strong>
                                @if($encadreurNom)
                                    • Encadreur : {{ $encadreurNom }}
                                @endif
                            </p>

                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding-top: 12px; border-top: 1px solid var(--bordure-bandeau, #e9ecf7);">
                                <a
                                    href="{{ route('catalogue-details', $memoire->id) }}"
                                    style="background: var(--bleu-bouton, #2a52c0); color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600; padding: 8px 14px; border-radius: var(--rayon, 6px); display: inline-flex; align-items: center; gap: 6px;"
                                >
                                    <i class="bi bi-eye"></i>
                                    <span>Lire le mémoire</span>
                                </a>

                                @if($memoire->fichier_pdf || $memoire->fichier)
                                    <a
                                        href="{{ route('catalogue.fichier', $memoire->id) }}"
                                        target="_blank"
                                        style="background: #ffffff; color: var(--texte-titre, #242d3a); border: 1px solid var(--separateur, #cad4e0); text-decoration: none; font-size: 13px; font-weight: 600; padding: 7px 13px; border-radius: var(--rayon, 6px); display: inline-flex; align-items: center; gap: 6px;"
                                    >
                                        <i class="bi bi-file-earmark-pdf" style="color: #dc2626;"></i>
                                        <span>Ouvrir le PDF</span>
                                    </a>
                                @endif

                                <form method="POST" action="{{ route('etudiant.favoris.toggle', $memoire->id) }}" style="margin-left: auto;">
                                    @csrf
                                    <button
                                        type="submit"
                                        style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-size: 13px; font-weight: 600; padding: 7px 13px; border-radius: var(--rayon, 6px); cursor: pointer; display: inline-flex; align-items: center; gap: 6px;"
                                    >
                                        <i class="bi bi-bookmark-x"></i>
                                        <span>Retirer des favoris</span>
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

        </div>
    </main>

    @include('includes.footer')
</body>
</html>
