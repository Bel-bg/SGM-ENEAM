<?php

use App\Services\Plagiarism\DocumentSanitizer;

function sanitizerMemoireText(): string
{
    return "RÉPUBLIQUE DU BÉNIN\n"
        ."MINISTÈRE DE L'ENSEIGNEMENT SUPÉRIEUR ET DE LA RECHERCHE SCIENTIFIQUE\n"
        ."UNIVERSITÉ D'ABOMEY-CALAVI\n"
        ."ÉCOLE NATIONALE D'ÉCONOMIE APPLIQUÉE ET DE MANAGEMENT\n\n"
        ."Mémoire de fin de cycle\n\n"
        ."DÉDICACE\n"
        ."Je dédie ce travail à ma famille et à tous mes proches qui m’ont soutenu pendant ces années d’études.\n\n"
        ."REMERCIEMENTS\n"
        ."Je remercie mon encadreur pour sa disponibilité et ses conseils avisés tout au long de ce travail.\n\n"
        ."SOMMAIRE\n"
        ."PARTIE I\n"
        ."PARTIE II\n\n"
        ."INTRODUCTION\n"
        .'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        ."La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation.\n\n"
        ."CONCLUSION\n"
        ."Un circuit de validation clair garantit la qualité scientifique des documents publiés et leur diffusion auprès du public.\n\n"
        ."BIBLIOGRAPHIE\n"
        ."Auteur, Ouvrage, Éditeur, 2020.\n";
}

test('the standard ENEAM front matter and bibliography are removed', function () {
    $body = (new DocumentSanitizer)->sanitize(sanitizerMemoireText());

    expect($body)
        ->not->toContain('RÉPUBLIQUE DU BÉNIN')
        ->not->toContain('MINISTÈRE')
        ->not->toContain('DÉDICACE')
        ->not->toContain('REMERCIEMENTS')
        ->not->toContain('SOMMAIRE')
        ->not->toContain('BIBLIOGRAPHIE')
        ->toContain('La gestion des mémoires universitaires')
        ->toContain('Un circuit de validation clair')
        ->toStartWith('INTRODUCTION');
});

test('a text without headings keeps its content', function () {
    $text = 'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        .'La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation.';

    expect((new DocumentSanitizer)->sanitize($text))->toBe($text);
});

test('a numbered table of contents is not mistaken for the body', function () {
    $text = "SOMMAIRE\n"
        ."INTRODUCTION 01.\n"
        ."DEROULEMENT DU STAGE 02.\n"
        ."CONCLUSION ET PERSPECTIVES 03.\n\n"
        ."INTRODUCTION\n"
        .'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        ."La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation.\n\n"
        ."BIBLIOGRAPHIE\n"
        ."Auteur, Ouvrage, Éditeur, 2020.\n";

    $body = (new DocumentSanitizer)->sanitize($text);

    expect($body)
        ->toContain('La gestion des mémoires universitaires')
        ->not->toContain('DEROULEMENT DU STAGE')
        ->not->toContain('CONCLUSION ET PERSPECTIVES 03');
});

test('a table of contents without page numbers does not truncate the body', function () {
    $text = "TABLE DES MATIÈRES\n"
        ."INTRODUCTION GENERALE\n"
        ."BIBLIOGRAPHIE\n"
        ."ANNEXES\n\n"
        ."INTRODUCTION GENERALE\n"
        .'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        ."La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation.\n\n"
        ."BIBLIOGRAPHIE\n"
        ."Auteur, Ouvrage, Éditeur, 2020.\n";

    $body = (new DocumentSanitizer)->sanitize($text);

    expect($body)
        ->toContain('La gestion des mémoires universitaires')
        ->not->toContain('ANNEXES')
        ->not->toContain('BIBLIOGRAPHIE');
});

test('a table of contents with long entries is not mistaken for the body', function () {
    $text = "TABLE DES MATIÈRES\n"
        ."INTRODUCTION GENERALE ET PRESENTATION DU CADRE JURIDIQUE ET INSTITUTIONNEL DE LA GESTION DES ARCHIVES UNIVERSITAIRES\n"
        ."CHAPITRE PREMIER CADRE THEORIQUE ET CONCEPTUEL DE LA GESTION DOCUMENTAIRE ET DES ARCHIVES ADMINISTRATIVES\n"
        ."CHAPITRE DEUXIEME PRESENTATION DE L ECOLE NATIONALE D ECONOMIE APPLIQUEE ET DE MANAGEMENT ET DE SON SERVICE DE DOCUMENTATION\n"
        ."CHAPITRE TROISIEME ANALYSE DES PRATIQUES DE CONSERVATION ET DE DIFFUSION DES MEMOIRES SOUTENUS DEVANT LE JURY\n"
        ."BIBLIOGRAPHIE\n"
        ."ANNEXES\n\n"
        ."INTRODUCTION GENERALE\n"
        .'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        ."La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation.\n\n"
        ."BIBLIOGRAPHIE\n"
        ."Auteur, Ouvrage, Éditeur, 2020.\n";

    $body = (new DocumentSanitizer)->sanitize($text);

    expect($body)
        ->toStartWith('INTRODUCTION GENERALE')
        ->toContain('La gestion des mémoires universitaires')
        ->toContain('La numérisation des archives permet de préserver')
        ->not->toContain('CHAPITRE PREMIER')
        ->not->toContain('CHAPITRE TROISIEME')
        ->not->toContain('BIBLIOGRAPHIE');
});

test('annexes are removed at the end of the document', function () {
    $text = "INTRODUCTION\n"
        .'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        ."La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation.\n\n"
        ."ANNEXES\n"
        ."Questionnaire adressé au personnel de la bibliothèque centrale.\n";

    $body = (new DocumentSanitizer)->sanitize($text);

    expect($body)
        ->toContain('La numérisation des archives')
        ->not->toContain('Questionnaire adressé');
});
