@extends('layouts.bibliothecaire')

@section('title', 'Numériser un mémoire')
@section('subtitle', 'Enregistrez un mémoire des archives physiques et joignez le PDF numérisé.')

@section('content')
@php
    $input = 'mt-1.5 block w-full rounded-md border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30';
@endphp

<form method="POST" action="{{ route('bibliothecaire.memoires.store') }}" enctype="multipart/form-data" class="grid items-start gap-8 xl:grid-cols-[1.7fr_1fr]">
    @csrf

    <section class="space-y-6 rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
        <div>
            <label for="titre" class="text-sm font-medium text-[#0E1A4A]">Titre du mémoire</label>
            <input id="titre" name="titre" value="{{ old('titre') }}" required maxlength="300" class="{{ $input }}">
        </div>

        <div>
            <label for="auteur" class="text-sm font-medium text-[#0E1A4A]">Auteur(s)</label>
            <input id="auteur" name="auteur" value="{{ old('auteur') }}" required maxlength="255" class="{{ $input }}">
            <p class="mt-1 text-xs text-[#475569]">Pour un mémoire en binôme, saisissez les deux noms. Le rattachement individuel sera ajouté avec l’intégration des comptes étudiants.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="filiere_id" class="text-sm font-medium text-[#0E1A4A]">Filière</label>
                <select id="filiere_id" name="filiere_id" required class="{{ $input }}">
                    <option value="">Choisir une filière</option>
                    @foreach ($filieres as $filiere)
                        <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>{{ $filiere->nom }} · {{ $filiere->departement->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="annee_academique_id" class="text-sm font-medium text-[#0E1A4A]">Année académique <span class="font-normal text-[#475569]">(facultatif)</span></label>
                <select id="annee_academique_id" name="annee_academique_id" class="{{ $input }}">
                    <option value="">Année inconnue</option>
                    @foreach ($annees as $annee)
                        <option value="{{ $annee->id }}" @selected(old('annee_academique_id') == $annee->id)>{{ $annee->libelle }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="resume" class="text-sm font-medium text-[#0E1A4A]">Résumé <span class="font-normal text-[#475569]">(facultatif)</span></label>
            <textarea id="resume" name="resume" rows="6" maxlength="4000" class="{{ $input }}">{{ old('resume') }}</textarea>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="mots_cles" class="text-sm font-medium text-[#0E1A4A]">Mots-clés <span class="font-normal text-[#475569]">(facultatif)</span></label>
                <input id="mots_cles" name="mots_cles" value="{{ old('mots_cles') }}" maxlength="200" class="{{ $input }}">
            </div>
            <div>
                <label for="encadreur" class="text-sm font-medium text-[#0E1A4A]">Directeur du mémoire <span class="font-normal text-[#475569]">(facultatif)</span></label>
                <input id="encadreur" name="encadreur" value="{{ old('encadreur') }}" maxlength="150" class="{{ $input }}">
            </div>
        </div>

        <div>
            <label for="fichier" class="text-sm font-medium text-[#0E1A4A]">PDF numérisé</label>
            <input id="fichier" type="file" name="fichier" accept="application/pdf" required
                   class="mt-1.5 block w-full cursor-pointer rounded-md border border-[#E2E8F0] bg-white text-sm text-[#475569] file:mr-4 file:cursor-pointer file:border-0 file:bg-[#F6F8FC] file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-[#0E1A4A] hover:file:bg-[#FFD11A]/50">
            <p class="mt-1 text-xs text-[#475569]">Format PDF uniquement, 20 Mo maximum.</p>
        </div>
    </section>

    <aside class="space-y-6 xl:sticky xl:top-6">
        <section class="rounded-xl border border-[#E2E8F0] bg-[#F6F8FC] p-6 text-sm leading-6 text-[#475569]">
            <h2 class="font-serif text-xl font-bold text-[#0E1A4A]">Étape suivante</h2>
            <p class="mt-2">Ce mémoire d’archive est publié directement dans les archives de l’école, avec sa cote.</p>
        </section>

        <div class="flex items-center gap-4">
            <button class="rounded-md bg-[#1F3FAE] px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#172E7F] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F3FAE] focus-visible:ring-offset-2">Enregistrer le mémoire</button>
            <a href="{{ route('bibliothecaire.dashboard') }}" class="text-sm font-semibold text-[#475569] hover:underline">Annuler</a>
        </div>
    </aside>
</form>
@endsection
