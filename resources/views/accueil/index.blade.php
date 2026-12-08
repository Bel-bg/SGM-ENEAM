@extends('layouts.public')

@section('title', 'Bibliothèque numérique des mémoires')

@section('content')
@php
    $connecte = auth()->check();
    $urlDepot = route('etudiant.memoire.create');

    $diapositives = [
        ['image' => 'images/hero-1.jpg', 'etiquette' => 'Bibliothèque numérique', 'titre' => 'Les mémoires de l’ENEAM, archivés et protégés',
         'texte' => 'Parcourez les travaux de recherche des étudiants de l’école : thème, résumé et extraits protégés par un filigrane.',
         'bouton' => 'Parcourir les archives', 'url' => route('archives.index')],
        ['image' => 'images/hero-2.jpg', 'etiquette' => 'Licence 3 · Master 2', 'titre' => 'Déposez votre mémoire en ligne',
         'texte' => 'Connectez-vous avec votre matricule, déposez votre PDF puis remettez l’exemplaire papier à la bibliothécaire pour la validation.',
         'bouton' => 'Dépôt de mémoire', 'url' => $urlDepot],
        ['image' => 'images/hero-3.jpg', 'etiquette' => 'Droit d’auteur', 'titre' => 'Une lecture libre, un droit d’auteur respecté',
         'texte' => 'Le public voit un extrait filigrané. Pour obtenir un mémoire complet, contactez l’administration de l’école.',
         'bouton' => 'Comment ça marche', 'url' => '#parcours'],
    ];

    $liens = [
        ['Parcourir les archives', route('archives.index'), 'book'],
        ['Dépôt de mémoire licence & master', $urlDepot, 'upload'],
        ['Espace étudiant', route('etudiant.connexion'), 'user'],
        ['Obtenir un mémoire complet', 'mailto:'.config('ecole.contact_email'), 'mail'],
        ['Les départements de formation', '#departements', 'building'],
        ['Espace du personnel', route('login'), 'shield'],
    ];

    $stats = array_merge([
        'memoires'     => 0,
        'filieres'     => 0,
        'departements' => 0,
        'annees'       => 0,
    ], $stats ?? []);

    $chiffres = [
        ['Mémoires archivés', $stats['memoires'] ?? 0, 'doc'],
        ['Filières', $stats['filieres'] ?? 0, 'book'],
        ['Départements', $stats['departements'] ??  0, 'building'],
        ['Années académiques', $stats['annees'] ?? 0, 'calendar'],
    ];

    $etapes = [
        ['Dépôt en ligne', 'L’étudiant de Licence 3 ou de Master 2 se connecte avec son matricule, renseigne les informations de son mémoire et téléverse son PDF.', 'upload'],
        ['Validation à la bibliothèque', 'Il remet l’exemplaire papier à la bibliothécaire, qui le compare au PDF. Si tout est conforme, elle valide ; sinon elle indique le motif du rejet.', 'check'],
        ['Publication', 'Le mémoire reçoit sa cote et rejoint les archives : extrait protégé pour le public, texte complet pour les étudiants de l’école.', 'book'],
    ];

    $departements = collect($departements ?? []);
    $memoires = collect($memoires ?? []);
    $filieres = collect($filieres ?? []);
    $annees = collect($annees ?? []);  
    $bandeau = [];

    foreach ($departements as $d) { foreach ($d->filieres as $f) { $bandeau[] = $f->nom; } }
@endphp

@include('accueil.sections.hero')
@include('accueil.sections.recherche-rapide')
@include('accueil.sections.bandeau-filieres')
@include('accueil.sections.liens-rapides')
@include('accueil.sections.presentation')
@include('accueil.sections.statistiques')
@include('accueil.sections.parcours-memoire')
@include('accueil.sections.departements')
@include('accueil.sections.derniers-memoires')
@include('accueil.sections.appel-action')
@endsection
