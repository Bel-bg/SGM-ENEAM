<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')
<body>
    @include('includes.header')

    <div class="etudiant-ruban">
        <div class="etudiant-ruban-conteneur">

            <!-- Gauche : Titre souligné d'un trait bleu -->
            <div class="etudiant-ruban-gauche">
                <h1 class="etudiant-titre">Tableau de bord</h1>
                <span class="etudiant-titre-barre"></span>
            </div>

            <!-- Droite : Avatar + Infos + Bouton Se déconnecter -->
            <div class="etudiant-ruban-droite">
                <div class="etudiant-avatar" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                </div>

                <div class="etudiant-infos">
                    <span class="etudiant-statut">Connecté en tant que</span>
                    <strong class="etudiant-nom">
                        {{ strtoupper(Auth::user()->name) }} {{ Auth::user()->prenom }}
                    </strong>
                    <span class="etudiant-details">
                        Matricule : {{ Auth::user()->etudiant->matricule ?? 'N/A' }} - Filière :  {{ Auth::user()->etudiaant->filiere ?? 'N/A' }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="etudiant-form-logout">
                    @csrf
                    <button type="submit" class="etudiant-btn-deconnexion">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>  
                        Se déconnecter
                    </button>
                </form>
            </div>
        </div>
    </div>

    <main class="etudiant-dashboard-main">
        <div class="etudiant-dashboard-conteneur">
          

            <!-- Grille des modules SGM-ENEAM -->
            <div class="etudiant-grille">

                <!-- Carte 1 : Mon mémoire -->
                <section class="etudiant-carte">
                    <div class="etudiant-carte-haut">
                        <div class="etudiant-icone icone-bleu">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9H9V9h10v2zm-4 4H9v-2h6v2zm4-8H9V5h10v2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="etudiant-carte-titre">Mon mémoire</h2>
                            <p class="etudiant-carte-desc">Déposez votre thème, vos versions et suvez l'avancement de validation.</p>
                        </div>
                    </div>

                    <div class="etudiant-carte-liens">
                        <a href="#" class="etudiant-lien-item">
                            <div>
                                <strong>Soumettre un mémoire</strong>
                                <span>Déposez le document PDF et les informations du sujet</span>
                            </div>
                            <span class=""etudiant-fleche>›</span>
                        </a>
                        <a href="#" class="etudiant-lien-item">
                            <div>
                                <strong>Suivi & Commentaires</strong>
                                <span>Consultez les retours de votre encadreur et du jury</span>
                            </div>
                            <span class="etudiant-fleche">›</span>
                        </a>
                    </div>
                </section>

                <!-- Carte 2 : Soutenance -->
                <section class="etudiant-carte">
                    <div class="etudiant-carte-haut">
                        <div class="etudiant-icone icone-cyan">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="etudiant-carte-titre">Soutenance</h2>
                            <p class="etudiant-carte-desc">Consultez votre planning de passage, la salle et la composition du jury.</p>
                        </div>
                    </div>

                    <div clas="etudiant-carte-liens">
                        <a href="#" class="etudiant-lien-item">
                            <div>
                                <strong>Planning de soutenance</strong>
                                <span>Date, heure et salle attribuées par l'administration</span>
                            </div>
                            <span class="etudiant-fleche">›</span>
                        </a>
                        <a href="#" class="etudiant-lien-item">
                            <div>
                                <strong>Procès-verbal & Note</strong>
                                <span>Consultez le résultat et les recommandations après passage</span>
                            </div>
                            <span class="etudiant-fleche">›</span>
                        </a>
                    </div>
                </section>

                <!-- Carte 3 :: Catalogue & Favoris -->
                <section class="etudiant-carte">
                    <div class="etudiant-carte-haut">
                        <div class="etudiant-icone icone-violet">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17 3H7c-1.1 0-2 .9-2 2v16l7-3 7 3V5c0-1.1-.9-2-2-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="etudiant-carte-titre">Bibliothèque & Favoris</h2>
                            <p class="etudiant-carte-desc">Explorez les anciens mémoires de l'ENEAM et gérez vos favoris.</p>
                        </div>
                    </div>

                    <div class="etudiant-carte-liens">
                        <a href="{{ route('catalogue-index') }}" class="etudiant-lien-item">
                            <div>
                                <strong>Consulter le catalogue</strong>
                                <span>Recherchez par filière, année académique ou mot-clé</span>
                            </div>
                            <span class="etudiant-fleche">›</span>
                        </a>
                        <a href="#" class="etudiant-lien-item">
                            <div>
                                <strong>Mes mémoires favoris</strong>
                                <span>Accédez rapidement aux mémoires sauvegardés</span>
                            </div>
                            <span class="etudiant-fleche">›</span>
                        </a>
                    </div>
                </section>

                <!-- Carte 4 : Mon profil --> 
                <section class="etudiant-carte">
                    <div class="etudiant-carte-haut">
                        <div class="etudiant-icone icone-vert">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="etudiant-carte-titre">Mon profil</h2>
                            <p class="etudiant-carte-desc">Vérifiez vos informations académiques et votre adresse de contact.</p>
                        </div>
                    </div>

                    <div class="etudiant-carte-liens">
                        <a href="{{ route('profile.edit') }}" class="etudiant-lien-item">
                            <div>
                                <strong>Informations personnelles</strong>
                                <span>{{ Auth::user()->email }}</span>
                            </div>
                            <span class="etudiant-fleche">›</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </main>
    @include('includes.footer');
</body>
</html>