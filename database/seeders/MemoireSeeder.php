<?php

namespace Database\Seeders;

use App\Models\Memoire;
use Illuminate\Database\Seeder;

class MemoireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $corpus = [
            [
                'titre' => 'Conception et mise en place d’une plateforme numérique de gestion des archives académiques',
                'auteur' => 'BIO KOUAGOU Brice',
                'annee' => '2023',
                'filiere' => 'Génie Logiciel & Systèmes d’Information',
                'texte' => "INTRODUCTION\n"
                    .'La gestion des archives universitaires représente un enjeu capital pour les établissements d’enseignement supérieur en Afrique de l’Ouest. '
                    .'Face à l’accroissement continu du volume de documents physiques générés par les promotions successives, les solutions traditionnelles de classement sur support papier montrent des limites critiques. '
                    ."La numérisation raisonnée et la mise en œuvre d’un système d’information dédié permettent de fiabiliser la traçabilité des travaux, de préserver le patrimoine intellectuel et de fluidifier le processus de validation académique.\n\n"
                    .'L’architecture logicielle retenue s’appuie sur les principes du modèle MVC et une séparation stricte des couches métiers. '
                    ."La sécurisation des échanges et l’intégrité des fichiers déposés sont assurées par des mécanismes cryptographiques éprouvés et un contrôle rigoureux des droits d’accès selon les profils utilisateurs.\n\n"
                    ."CONCLUSION\n"
                    .'Ce travail démontre que la modernisation du circuit de validation documentaire réduit significativement les délais administratifs tout en garantissant un niveau élevé de conformité et de transparence.',
            ],
            [
                'titre' => 'Impact de la digitalisation des services financiers sur la performance des institutions de microfinance au Bénin',
                'auteur' => 'MENSAH Ayaba Edwige',
                'annee' => '2024',
                'filiere' => 'Finance et Comptabilité',
                'texte' => "INTRODUCTION\n"
                    .'Le secteur de la microfinance joue un rôle déterminant dans l’inclusion financière des populations vulnérables et le financement des micros et petites entreprises au Bénin. '
                    .'Depuis quelques années, l’essor des technologies mobiles et des services financiers numériques transforme en profondeur les modes opératoires des institutions de microfinance. '
                    ."L’intégration des services de mobile money et des plateformes transactionnelles connectées permet d’étendre la couverture géographique et d’optimiser le recouvrement des créances.\n\n"
                    .'L’évaluation empirique menée auprès d’un échantillon représentatif met en évidence une corrélation positive entre le degré d’automatisation des opérations et la rentabilité d’exploitation des institutions étudiées. '
                    ."Néanmoins, les coûts de maintenance des infrastructures et les risques liés à la cybercriminalité constituent des défis majeurs pour les gestionnaires.\n\n"
                    ."CONCLUSION\n"
                    .'La transformation numérique constitue un levier incontournable de compétitivité, à condition d’être accompagnée par un renforcement des compétences locales et un cadre réglementaire adapté.',
            ],
            [
                'titre' => 'Optimisation de la chaîne logistique portuaire : cas du Port Autonome de Cotonou',
                'auteur' => 'TOSSOU Kévin',
                'annee' => '2022',
                'filiere' => 'Transport et Logistique',
                'texte' => "INTRODUCTION\n"
                    .'Véritable poumon économique de la République du Bénin, le Port Autonome de Cotonou dessert un vaste arrière-pays comprenant notamment les pays enclavés de l’hinterland. '
                    .'La fluidité des flux de marchandises et la réduction du temps de passage portuaire constituent des facteurs déterminants pour la compétitivité du corridor béninois. '
                    ."Cette étude analyse les goulots d’étranglement observés au niveau des opérations de déchargement, de dédouanement et d’évacuation des conteneurs.\n\n"
                    .'La modélisation des flux et l’analyse quantitative révèlent que l’interconnexion des systèmes d’information douaniers et des opérateurs de manutention réduit les congestions physiques aux accès portuaires. '
                    ."L’introduction d’un guichet unique dématérialisé a permis d’abaisser les délais moyens de transit de manière substantielle.\n\n"
                    ."CONCLUSION\n"
                    .'L’alignement technologique et la synchronisation opérationnelle des acteurs de la chaîne logistique s’avèrent indispensables pour pérenniser l’attractivité du port à l’échelle sous-régionale.',
            ],
            [
                'titre' => 'Analyse économétrique des déterminants de l’insertion professionnelle des diplômés de l’enseignement supérieur au Bénin',
                'auteur' => 'HOUENOU Sègbégnon Fabrice',
                'annee' => '2023',
                'filiere' => 'Statistiques Appliquées',
                'texte' => "INTRODUCTION\n"
                    .'L’adéquation entre l’offre de formation universitaire et les exigences réelles du marché du travail demeure une problématique centrale des politiques publiques en Afrique subsaharienne. '
                    .'Au Bénin, la transition des jeunes diplômés vers l’emploi formel se caractérise par des disparités notables selon les filières professionnalisantes et les filières généralistes. '
                    ."Cette recherche mobilise un modèle logit multinomial pour identifier les variables individuelles et institutionnelles influençant l’accès à un premier emploi stable.\n\n"
                    .'Les estimations économétriques mettent en relief l’impact prépondérant des stages pratiques obligatoires et de la maîtrise des compétences numériques sur la probabilité d’embauche rapide. '
                    ."À l’inverse, l’absence de réseaux professionnels constitue un frein majeur pour une proportion significative des lauréats.\n\n"
                    ."CONCLUSION\n"
                    .'Le renforcement des partenariats université-entreprise et l’actualisation continue des curricula apparaissent comme des leviers prioritaires pour améliorer le taux d’employabilité des étudiants.',
            ],
            [
                'titre' => 'Stratégies de marketing digital et fidélisation des consommateurs dans le secteur des télécommunications',
                'auteur' => 'ADANHOU Florence',
                'annee' => '2024',
                'filiere' => 'Marketing et Commerce International',
                'texte' => "INTRODUCTION\n"
                    .'Dans un environnement hautement concurrentiel marqué par la saturation progressive du marché de la voix et l’expansion rapide de la data, les opérateurs de télécommunications doivent renouveler leurs approches relationnelles. '
                    .'Le marketing de contenu personnalisé et l’exploitation des réseaux sociaux offrent de nouvelles perspectives pour susciter l’engagement et limiter le taux d’attrition des abonnés. '
                    ."La présente étude examine l’impact de l’écoute client multicanale sur la fidélité perçue.\n\n"
                    .'L’enquête conduite auprès de 600 abonnés montre que la rapidité de prise en charge des réclamations en ligne et la transparence tarifaire influencent positivement le sentiment de confiance envers la marque. '
                    ."Les programmes de fidélisation gamifiés suscitent un intérêt croissant parmi la tranche jeune de la clientèle.\n\n"
                    ."CONCLUSION\n"
                    .'La personnalisation de l’expérience client et la proximité digitale s’imposent comme des facteurs clés de différenciation concurrentielle à long terme.',
            ],
        ];

        foreach ($corpus as $item) {
            Memoire::query()->updateOrCreate(
                ['titre' => $item['titre']],
                [
                    'auteur' => $item['auteur'],
                    'annee' => $item['annee'],
                    'filiere' => $item['filiere'],
                    'texte' => $item['texte'],
                    'fichier' => null,
                ]
            );
        }
    }
}
