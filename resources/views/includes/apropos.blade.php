<section
    id="presentation"
    aria-labelledby="apropos-titre"
    style="
        background-color: #ffffff;
        padding: clamp(2.75rem, 6vw, 5rem) clamp(1rem, 3vw, 1.5rem);
    "
>
    <div
        style="
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 340px), 1fr));
            gap: clamp(2rem, 5vw, 4rem);
            align-items: start;
        "
    >
        <!-- Texte -->
        <div>

            <h2
                id="apropos-titre"
                style="
                    margin: 0 0 1.25rem;
                    font-size: clamp(1.6rem, 3vw, 2.25rem);
                    line-height: 1.2;
                    font-weight: 700;
                    letter-spacing: -0.015em;
                    color: #242d3a;
                "
            >
                Tous les travaux de nos anciens Etudiant au même endroit.
            </h2>

            <p
                style="
                    margin: 0 0 1.5rem;
                    font-size: 1rem;
                    line-height: 1.7;
                    color: #3a4352;
                "
            >
                [SGM]-ENEAM est l'archive des mémoires de fin d'études de
                l'école. Chaque travail soutenu et validé y est conservé, classé
                par filière et par année, pour que le travail d'une promotion
                serve aux suivantes.
            </p>

          <a
    href="{{ route('catalogue-index') }}"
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
    Parcourir le catalogue
</a>
        </div>

        <!-- Liste numérotée -->
        <ol
            style="
                list-style: none;
                margin: 0;
                padding: 0;
                border-bottom: 1px solid #e9ecf7;
            "
        >
            <li
                style="
                    display: grid;
                    grid-template-columns: 2.5rem minmax(0, 1fr);
                    gap: 0.75rem;
                    padding: 1.4rem 0;
                    border-top: 1px solid #e9ecf7;
                "
            >
                <span aria-hidden="true" style="padding-top: 0.15rem; font-size: 0.95rem; font-weight: 700; color: #2342ae;">01</span>
                <div>
                    <h3 style="margin: 0 0 0.4rem; font-size: 1.05rem; font-weight: 700; color: #242d3a;">Conserver</h3>
                    <p style="margin: 0; font-size: 0.95rem; line-height: 1.65; color: #3a4352;">
                        Les mémoires validés sont archivés en PDF, avec leur
                        auteur, leur filière et leur année de soutenance. Plus
                        de travaux perdus dans un tiroir de bibliothèque.
                    </p>
                </div>
            </li>

            <li
                style="
                    display: grid;
                    grid-template-columns: 2.5rem minmax(0, 1fr);
                    gap: 0.75rem;
                    padding: 1.4rem 0;
                    border-top: 1px solid #e9ecf7;
                "
            >
                <span aria-hidden="true" style="padding-top: 0.15rem; font-size: 0.95rem; font-weight: 700; color: #2342ae;">02</span>
                <div>
                    <h3 style="margin: 0 0 0.4rem; font-size: 1.05rem; font-weight: 700; color: #242d3a;">Retrouver</h3>
                    <p style="margin: 0; font-size: 0.95rem; line-height: 1.65; color: #3a4352;">
                        Cherchez par titre, par filière ou par année et lisez
                        directement en ligne les travaux de ceux qui sont passés
                        avant vous.
                    </p>
                </div>
            </li>

            <li
                style="
                    display: grid;
                    grid-template-columns: 2.5rem minmax(0, 1fr);
                    gap: 0.75rem;
                    padding: 1.4rem 0;
                    border-top: 1px solid #e9ecf7;
                "
            >
                <span aria-hidden="true" style="padding-top: 0.15rem; font-size: 0.95rem; font-weight: 700; color: #2342ae;">03</span>
                <div>
                    <h3 style="margin: 0 0 0.4rem; font-size: 1.05rem; font-weight: 700; color: #242d3a;">Déposer</h3>
                    <p style="margin: 0; font-size: 0.95rem; line-height: 1.65; color: #3a4352;">
                        Les étudiants déposent leur mémoire depuis leur compte
                        matricule. L'administration le valide, puis il rejoint
                        l'archive.
                    </p>
                </div>
            </li>
        </ol>
    </div>
</section>
