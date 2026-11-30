<!DOCTYPE html>
<html lang="fr">
    @include('includes.head')

    <body>
        @include('includes.header')

        <main>
            <section class="plagiat-page">
                <div class="plagiat-conteneur">
                    <div class="plagiat-page-entete">
                        <a href="{{ route('etudiant.dashboard') }}" class="plagiat-retour">
                            &larr; Retour à mon espace
                        </a>
                        <h1 class="plagiat-page-titre">Vérifier mon mémoire</h1>
                        <p class="plagiat-page-sous-titre">
                            Déposez votre mémoire pour connaître son taux de similitudes avec les
                            mémoires déjà enregistrés, avant votre dépôt officiel.
                        </p>
                    </div>

                    @include('plagiat._scanner', ['afficherIntro' => false])
                </div>
            </section>
        </main>

        @include('includes.footer')
    </body>
</html>
