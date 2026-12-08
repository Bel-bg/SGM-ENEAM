@extends('layouts.bibliothecaire')

@section('title', 'Importer un lot de mémoires')
@section('subtitle', 'Sélectionnez plusieurs PDF ou un dossier entier. Les fichiers sont envoyés séparément pour permettre les grands lots.')

@section('content')
<div x-data="memoireImport()" class="space-y-6">
    <form x-ref="form" method="POST" action="{{ route('bibliothecaire.memoires.importer-lot.store') }}"
          @submit.prevent="envoyer" class="grid items-start gap-8 xl:grid-cols-[1.7fr_1fr]">
        @csrf

        <section class="space-y-6 rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="fichiers" class="text-sm font-medium text-[#0E1A4A]">Sélectionner plusieurs PDF</label>
                    <input id="fichiers" x-ref="fichiers" type="file" multiple accept=".pdf,application/pdf"
                           @change="selectionner('fichiers')"
                           class="mt-1.5 block w-full cursor-pointer rounded-md border border-[#E2E8F0] bg-white text-sm text-[#475569] file:mr-4 file:cursor-pointer file:border-0 file:bg-[#F6F8FC] file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-[#0E1A4A] hover:file:bg-[#FFD11A]/50"
                           :disabled="enCours">
                    <p class="mt-1 text-xs text-[#475569]">Choisissez plusieurs PDF avec Ctrl+A ou Ctrl+clic.</p>
                </div>

                <div>
                    <label for="dossier" class="text-sm font-medium text-[#0E1A4A]">Ou sélectionner un dossier</label>
                    <input id="dossier" x-ref="dossier" type="file" webkitdirectory directory multiple accept=".pdf,application/pdf"
                           @change="selectionner('dossier')"
                           class="mt-1.5 block w-full cursor-pointer rounded-md border border-[#E2E8F0] bg-white text-sm text-[#475569] file:mr-4 file:cursor-pointer file:border-0 file:bg-[#F6F8FC] file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-[#0E1A4A] hover:file:bg-[#FFD11A]/50"
                           :disabled="enCours">
                    <p class="mt-1 text-xs text-[#475569]">Les fichiers non PDF seront ignorés.</p>
                </div>
            </div>

            <p class="rounded-lg bg-[#F6F8FC] px-4 py-3 text-sm text-[#475569]" aria-live="polite">
                <span x-text="nombreSelectionne"></span> PDF sélectionné(s). Taille maximale : 20 Mo par fichier.
            </p>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="filiere_id" class="text-sm font-medium text-[#0E1A4A]">Filière par défaut du lot</label>
                    <select id="filiere_id" x-model="filiere" required
                            class="mt-1.5 block w-full rounded-md border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30"
                            :disabled="enCours">
                        <option value="">Choisir une filière</option>
                        @foreach ($filieres as $filiere)
                            <option value="{{ $filiere->id }}">{{ $filiere->nom }} · {{ $filiere->departement->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="annee_academique_id" class="text-sm font-medium text-[#0E1A4A]">Année académique par défaut <span class="font-normal text-[#475569]">(facultatif)</span></label>
                    <select id="annee_academique_id" x-model="annee"
                            class="mt-1.5 block w-full rounded-md border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30"
                            :disabled="enCours">
                        <option value="">Année inconnue</option>
                        @foreach ($annees as $annee)
                            <option value="{{ $annee->id }}">{{ $annee->libelle }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <input x-ref="csrf" type="hidden" value="{{ csrf_token() }}">

            <button type="submit" :disabled="enCours || !selectionActive || !filiere"
                    class="rounded-md bg-[#1F3FAE] px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#172E7F] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F3FAE] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                <span x-show="!enCours">Importer les PDF dans la liste de préparation</span>
                <span x-show="enCours">Import en cours…</span>
            </button>
        </section>

        <aside class="space-y-6 xl:sticky xl:top-6">
            <section class="rounded-xl border border-[#E2E8F0] bg-[#F6F8FC] p-6 text-sm leading-6 text-[#475569]">
                <h2 class="font-serif text-xl font-bold text-[#0E1A4A]">Préparer avant publication</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5">
                    <li>Chaque nom de fichier devient le titre initial du mémoire.</li>
                    <li>La filière et l’année choisies sont appliquées à tout le lot; elles pourront être modifiées ensuite.</li>
                    <li>Les PDF sont enregistrés comme brouillons et ne sont pas visibles dans les archives publiques.</li>
                    <li>Vous pourrez compléter les auteurs, résumés et autres informations dans la liste avant de publier.</li>
                </ul>
            </section>

            <p class="rounded-lg border border-[#1F3FAE]/20 bg-white px-4 py-3 text-sm text-[#475569]">
                Chaque PDF est envoyé séparément; un échec n’interrompt pas l’import des autres fichiers.
            </p>
            <noscript>
                <p class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">JavaScript doit être activé pour importer plusieurs fichiers.</p>
            </noscript>
        </aside>
    </form>

    <section x-show="progressionVisible" x-cloak class="space-y-4 rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-[#0E1A4A]">Progression de l’import</h2>
            <p role="status" class="text-sm text-[#475569]" x-text="message"></p>
        </div>
        <progress class="h-2 w-full accent-[#1F3FAE]" :value="traites" :max="total || 1"></progress>

        <div x-show="nombreErreurs > 0" class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <p><span x-text="nombreErreurs"></span> fichier(s) non importé(s) :</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                <template x-for="(erreur, index) in erreurs" :key="index">
                    <li x-text="erreur"></li>
                </template>
            </ul>
            <p x-show="nombreErreurs > erreurs.length" class="mt-2">Seules les 20 premières erreurs sont affichées.</p>
        </div>

        <a x-show="ajoutes > 0" href="{{ route('bibliothecaire.memoires.index', ['statut' => 'brouillon']) }}"
           class="inline-flex rounded-md bg-[#0E1A4A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1F3FAE] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FFD11A]">
            Préparer les mémoires importés
        </a>
    </section>
</div>
@endsection
