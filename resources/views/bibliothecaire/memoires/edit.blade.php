@extends('layouts.bibliothecaire')

@section('title', 'Compléter un mémoire')
@section('subtitle', 'Vérifiez les informations du PDF numérisé avant de le publier dans les archives.')

@section('content')
@php
    $input = 'mt-1.5 block w-full rounded-md border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30';
@endphp

<form method="POST" action="{{ route('bibliothecaire.memoires.brouillons.update', $memoire->id) }}"
      class="grid items-start gap-8 xl:grid-cols-[1.7fr_1fr]">
    @csrf
    @method('PATCH')

    <section class="space-y-6 rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
        <div>
            <label for="titre" class="text-sm font-medium text-[#0E1A4A]">Titre du mémoire</label>
            <input id="titre" name="titre" value="{{ old('titre', $memoire->titre) }}" required maxlength="300" class="{{ $input }}">
            @error('titre')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="auteur" class="text-sm font-medium text-[#0E1A4A]">Auteur(s)</label>
            <input id="auteur" name="auteur" value="{{ old('auteur', $memoire->auteur) }}" required maxlength="255" class="{{ $input }}">
            @error('auteur')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="filiere_id" class="text-sm font-medium text-[#0E1A4A]">Filière</label>
                <select id="filiere_id" name="filiere_id" required class="{{ $input }}">
                    @foreach ($filieres as $filiere)
                        <option value="{{ $filiere->id }}" @selected(old('filiere_id', $memoire->filiere_id) == $filiere->id)>{{ $filiere->nom }} · {{ $filiere->departement->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="annee_academique_id" class="text-sm font-medium text-[#0E1A4A]">Année académique <span class="font-normal text-[#475569]">(facultatif)</span></label>
                <select id="annee_academique_id" name="annee_academique_id" class="{{ $input }}">
                    <option value="">Année inconnue</option>
                    @foreach ($annees as $annee)
                        <option value="{{ $annee->id }}" @selected(old('annee_academique_id', $memoire->annee_academique_id) == $annee->id)>{{ $annee->libelle }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="resume" class="text-sm font-medium text-[#0E1A4A]">Résumé <span class="font-normal text-[#475569]">(facultatif)</span></label>
            <textarea id="resume" name="resume" rows="6" maxlength="4000" class="{{ $input }}">{{ old('resume', $memoire->resume) }}</textarea>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label for="mots_cles" class="text-sm font-medium text-[#0E1A4A]">Mots-clés <span class="font-normal text-[#475569]">(facultatif)</span></label>
                <input id="mots_cles" name="mots_cles" value="{{ old('mots_cles', $memoire->mots_cles) }}" maxlength="200" class="{{ $input }}">
            </div>
            <div>
                <label for="encadreur" class="text-sm font-medium text-[#0E1A4A]">Directeur du mémoire <span class="font-normal text-[#475569]">(facultatif)</span></label>
                <input id="encadreur" name="encadreur" value="{{ old('encadreur', $memoire->encadreur) }}" maxlength="150" class="{{ $input }}">
            </div>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-[#E2E8F0] pt-5">
            <button class="rounded-md bg-[#1F3FAE] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#172E7F] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F3FAE] focus-visible:ring-offset-2">Enregistrer les informations</button>
            <a href="{{ route('bibliothecaire.memoires.fichier', $memoire->id) }}" target="_blank" rel="noopener"
               class="rounded-md border border-[#E2E8F0] px-5 py-2.5 text-sm font-semibold text-[#0E1A4A] hover:bg-[#F6F8FC]">Ouvrir le PDF</a>
            <a href="{{ route('bibliothecaire.memoires.index', ['statut' => 'brouillon']) }}" class="px-3 py-2.5 text-sm font-semibold text-[#475569] hover:underline">Retour à la liste</a>
        </div>
    </section>

    <aside class="space-y-5 xl:sticky xl:top-6">
        <section class="rounded-xl border border-[#E2E8F0] bg-[#F6F8FC] p-6 text-sm leading-6 text-[#475569]">
            <h2 class="font-serif text-xl font-bold text-[#0E1A4A]">Avant la publication</h2>
            <p class="mt-2">Le titre et les auteurs sont obligatoires. La filière par défaut peut être corrigée ici pour ce mémoire.</p>
            <p class="mt-3">L’enregistrement ne publie pas le document. Vous pourrez le publier individuellement ou publier tous les brouillons depuis la liste.</p>
        </section>
    </aside>
</form>
@endsection
