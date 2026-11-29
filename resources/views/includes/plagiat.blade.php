<section
    id="plagiat"
    aria-labelledby="plagiat-titre"
    style="
        background-color: #f9fafb;
        border-top: 1px solid #e9ecf7;
        border-bottom: 1px solid #e9ecf7;
        padding: clamp(2.75rem, 6vw, 5rem) clamp(1rem, 3vw, 1.5rem);
    "
>
    <div style="max-width: 1200px; margin: 0 auto;">
        <!-- Entête -->
        <div style="max-width: 640px; margin-bottom: clamp(2.5rem, 5vw, 4rem);">
            <p
                style="
                    display: flex;
                    align-items: center;
                    gap: 0.6rem;
                    margin: 0 0 1rem;
                    font-size: 0.75rem;
                    font-weight: 700;
                    letter-spacing: 0.08em;
                    text-transform: uppercase;
                    color: #2342ae;
                "
            >
                <span style="display: inline-block; width: 1.5rem; height: 3px; background-color: #facf24;"></span>
                Il est conseillé de
            </p>

            <h2
                id="plagiat-titre"
                style="
                    margin: 0 0 1.25rem;
                    font-size: clamp(1.6rem, 3vw, 2.25rem);
                    line-height: 1.2;
                    font-weight: 700;
                    letter-spacing: -0.015em;
                    color: #242d3a;
                "
            >
                Vérifiez votre mémoire avant de le soumettre
            </h2>

            <p style="margin: 0; font-size: 1rem; line-height: 1.7; color: #3a4352;">
                Tout nouveau mémoire devrais passé par une analyse du taux de plagiat
                sur [SGM]-ENEAM avant d'être transmis aux autorités. Vous voyez
                le résultat en premier et vous pouvez corriger votre travail à
                temps.
            </p>
        </div>

        <ol
            style="
                list-style: none;
                margin: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                gap: clamp(2.5rem, 6vw, 4.5rem);
            "
        >
            <!-- Étape 1 : image à droite -->
            <li
                style="
                    display: flex;
                    flex-direction: row;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 1.5rem clamp(1.5rem, 5vw, 4rem);
                "
            >
                <div style="flex: 1 1 280px; min-width: 0;">
                    <span style="display: block; margin-bottom: 0.6rem; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64738a;">Étape 1</span>
                    <h3 style="margin: 0 0 0.6rem; font-size: clamp(1.15rem, 2vw, 1.4rem); font-weight: 700; color: #242d3a;">Dépôt du PDF</h3>
                    <p style="margin: 0; max-width: 440px; font-size: 1rem; line-height: 1.7; color: #3a4352;">
                        Vous envoyez la version de votre mémoire depuis votre
                        compte etudiant.
                    </p>
                </div>
                <div style="flex: 1 1 280px; min-width: 0;">
                    <img
                        src="{{ asset('assets/plagiat-etape-1.svg') }}"
                        alt="Dépôt du mémoire au format PDF"
                        loading="lazy"
                        style="display: block; width: 100%; height: clamp(150px, 20vw, 225px); object-fit: contain;"
                    />
                </div>
            </li>

            <!-- Étape 2 : image à gauche -->
            <li
                style="
                    display: flex;
                    flex-direction: row-reverse;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 1.5rem clamp(1.5rem, 5vw, 4rem);
                "
            >
                <div style="flex: 1 1 280px; min-width: 0;">
                    <span style="display: block; margin-bottom: 0.6rem; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64738a;">Étape 2</span>
                    <h3 style="margin: 0 0 0.6rem; font-size: clamp(1.15rem, 2vw, 1.4rem); font-weight: 700; color: #242d3a;">Analyse</h3>
                    <p style="margin: 0; max-width: 440px; font-size: 1rem; line-height: 1.7; color: #3a4352;">
                        Le texte est comparé aux mémoires déjà archivés sur la
                        plateforme.
                    </p>
                </div>
                <div style="flex: 1 1 280px; min-width: 0;">
                    <img
                        src="{{ asset('assets/plagiat-etape-2.svg') }}"
                        alt="Analyse du texte du mémoire"
                        loading="lazy"
                        style="display: block; width: 100%; height: clamp(150px, 20vw, 225px); object-fit: contain;"
                    />
                </div>
            </li>

            <!-- Étape 3 : image à droite -->
            <li
                style="
                    display: flex;
                    flex-direction: row;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 1.5rem clamp(1.5rem, 5vw, 4rem);
                "
            >
                <div style="flex: 1 1 280px; min-width: 0;">
                    <span style="display: block; margin-bottom: 0.6rem; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64738a;">Étape 3</span>
                    <h3 style="margin: 0 0 0.6rem; font-size: clamp(1.15rem, 2vw, 1.4rem); font-weight: 700; color: #242d3a;">Taux de similarité</h3>
                    <p style="margin: 0; max-width: 440px; font-size: 1rem; line-height: 1.7; color: #3a4352;">
                        Vous obtenez le taux et les mémoires qui ont été plagié
                    </p>
                </div>
                <div style="flex: 1 1 280px; min-width: 0;">
                    <img
                        src="{{ asset('assets/plagiat-etape-3.svg') }}"
                        alt="Rapport avec le taux de similarité"
                        loading="lazy"
                        style="display: block; width: 100%; height: clamp(150px, 20vw, 225px); object-fit: contain;"
                    />
                </div>
            </li>

            <!-- Étape 4 : image à gauche -->
            <li
                style="
                    display: flex;
                    flex-direction: row-reverse;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 1.5rem clamp(1.5rem, 5vw, 4rem);
                "
            >
                <div style="flex: 1 1 280px; min-width: 0;">
                    <span style="display: block; margin-bottom: 0.6rem; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #2342ae;">Étape 4</span>
                    <h3 style="margin: 0 0 0.6rem; font-size: clamp(1.15rem, 2vw, 1.4rem); font-weight: 700; color: #242d3a;">Soumission</h3>
                    <p style="margin: 0; max-width: 440px; font-size: 1rem; line-height: 1.7; color: #3a4352;">
                        Une fois le taux conforme, le mémoire peut être soumis
                        aux autorités.
                    </p>
                </div>
                <div style="flex: 1 1 280px; min-width: 0;">
                    <img
                        src="{{ asset('assets/plagiat-etape-4.svg') }}"
                        alt="Soumission du mémoire aux autorités"
                        loading="lazy"
                        style="display: block; width: 100%; height: clamp(150px, 20vw, 225px); object-fit: contain;"
                    />
                </div>
            </li>
        </ol>

        <!-- Pied : règle + bouton -->
        <div
            style="
                margin-top: clamp(2.5rem, 5vw, 4rem);
                padding-top: 1.75rem;
                border-top: 1px solid #e9ecf7;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 1.25rem 1.5rem;
            "
        >
            <p
                style="
                    margin: 0;
                    padding-left: 1rem;
                    border-left: 3px solid #facf24;
                    font-size: 0.95rem;
                    font-weight: 600;
                    line-height: 1.5;
                    color: #242d3a;
                "
            >
                Les mémoires doivent idéalement passé par cette étape pour éviter tout rejet de mémoire du au Plagiat.
            </p>

            <a
                href="{{ route('etudiant.login') }}"
                style="
                    display: inline-block;
                    padding: 0.65rem 1.25rem;
                    background-color: #2a52c0;
                    color: #ffffff;
                    font-size: 0.85rem;
                    font-weight: 600;
                    text-decoration: none;
                    white-space: nowrap;
                    border-radius: 6px;
                    transition: background-color 0.2s ease;
                "
                onmouseover="this.style.backgroundColor='#1c378f';"
                onmouseout="this.style.backgroundColor='#2a52c0';"
            >
                Vérifier mon mémoire
            </a>
        </div>
    </div>
</section>