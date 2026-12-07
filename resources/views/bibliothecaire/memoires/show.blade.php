@extends('layouts.bibliothecaire')

@section('title', 'Fiche du mémoire')

@section('content')
@php
    $input = 'mt-1 block w-full rounded-md border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30';
@endphp

<a href="{{ route('bibliothecaire.memoires.index') }}" class="mb-6 inline-flex items-center gap-1 text-sm font-semibold text-[#475569] hover:text-[#0E1A4A]">
    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
    Retour au suivi
</a>

<div class="grid items-start gap-8 xl:grid-cols-[1.6fr_1fr]">
    <article class="rounded-xl border border-[#E2E8F0] bg-white shadow-sm">
        <div class="border-b border-[#E2E8F0] px-6 py-5">
            <div class="flex flex-wrap items-center gap-3">
                @include('bibliothecaire.memoires._statut', ['statut' => $memoire->statut])
                @if ($memoire->cote)<span class="text-sm text-[#475569]">Cote : {{ $memoire->cote }}</span>@endif
            </div>
            <h2 class="mt-3 font-serif text-2xl font-bold leading-snug text-[#0E1A4A]">{{ $memoire->titre }}</h2>
        </div>

        <div class="px-6 py-6">
            <dl class="grid grid-cols-[6.5rem_1fr] sm:grid-cols-[8rem_1fr] gap-y-3 text-sm">
                <dt class="text-[#475569]">Auteur(s)</dt><dd class="font-medium">{{ $memoire->auteur }}</dd>
                <dt class="text-[#475569]">Directeur</dt><dd>{{ $memoire->encadreur ?? '—' }}</dd>
                <dt class="text-[#475569]">Filière</dt><dd>{{ $memoire->filiere->nom }}</dd>
                <dt class="text-[#475569]">Année</dt><dd>{{ $memoire->anneeAcademique?->libelle ?? '—' }}</dd>
                <dt class="text-[#475569]">Mots-clés</dt><dd>{{ $memoire->mots_cles ?? '—' }}</dd>
                <dt class="text-[#475569]">Déposé le</dt><dd>{{ $memoire->created_at->format('d/m/Y à H:i') }}</dd>
            </dl>

            <h3 class="mt-8 font-semibold text-[#0E1A4A]">Résumé</h3>
            <p class="mt-2 whitespace-pre-line text-sm leading-7 text-[#111A2E]">{{ $memoire->resume ?: 'Aucun résumé fourni.' }}</p>

            <div class="mt-8 flex flex-wrap items-center gap-4 rounded-lg bg-[#F6F8FC] px-4 py-4">
                @if ($memoire->fichier)
                    <a href="{{ route('bibliothecaire.memoires.fichier', $memoire->id) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-md bg-[#0E1A4A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#081F36] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1F3FAE] focus-visible:ring-offset-2">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3h7l5 5v13H7zM14 3v5h5"/></svg>
                        Ouvrir le PDF
                    </a>
                @else
                    <p class="text-sm text-[#475569]">Aucun fichier PDF joint à ce mémoire.</p>
                @endif
            </div>
        </div>
    </article>

    <aside class="space-y-6 xl:sticky xl:top-6">
        @if ($memoire->statut === 'depose')
            <section class="rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-sm" x-data="{ pdf: false, papier: false, infos: false }">
                <h2 class="font-serif text-xl font-bold text-[#0E1A4A]">Valider le mémoire</h2>
                <p class="mt-1 text-sm text-[#475569]">L’étudiant doit vous avoir remis l’exemplaire papier. Comparez-le avec le PDF avant de valider.</p>
                <form method="POST" action="{{ route('bibliothecaire.memoires.valider', $memoire->id) }}" class="mt-5 space-y-3"
                      onsubmit="return confirm('Valider et publier ce mémoire dans les archives ?')">
                    @csrf @method('PATCH')
                    <label class="flex cursor-pointer items-start gap-3 text-sm"><input type="checkbox" x-model="pdf" class="mt-0.5 h-4 w-4 rounded border-[#E2E8F0] text-[#1F3FAE] focus:ring-[#1F3FAE]"> J’ai ouvert et lu le PDF déposé.</label>
                    <label class="flex cursor-pointer items-start gap-3 text-sm"><input type="checkbox" x-model="papier" class="mt-0.5 h-4 w-4 rounded border-[#E2E8F0] text-[#1F3FAE] focus:ring-[#1F3FAE]"> J’ai reçu l’exemplaire papier.</label>
                    <label class="flex cursor-pointer items-start gap-3 text-sm"><input type="checkbox" name="conforme" value="1" x-model="infos" class="mt-0.5 h-4 w-4 rounded border-[#E2E8F0] text-[#1F3FAE] focus:ring-[#1F3FAE]"> La version papier et la version numérique sont <strong>conformes</strong>.</label>
                    @error('conforme')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    <button class="w-full rounded-md bg-[#1E8A5A] px-5 py-3 text-sm font-semibold text-white hover:bg-[#176E48] disabled:cursor-not-allowed disabled:opacity-40" :disabled="!(pdf && papier && infos)">Valider et publier</button>
                </form>
            </section>

            <section class="rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
                <h2 class="font-serif text-xl font-bold text-[#0E1A4A]">Rejeter</h2>
                <p class="mt-1 text-sm text-[#475569]">Expliquez les corrections nécessaires pour l’étudiant.</p>
                <form method="POST" action="{{ route('bibliothecaire.memoires.rejeter', $memoire->id) }}" class="mt-5 space-y-4"
                      onsubmit="return confirm('Rejeter ce mémoire ?')">
                    @csrf @method('PATCH')
                    <div>
                        <label for="motif_rejet" class="text-sm font-medium text-[#0E1A4A]">Motif du rejet</label>
                        <textarea id="motif_rejet" name="motif_rejet" rows="4" required minlength="10" maxlength="1000" class="{{ $input }}">{{ old('motif_rejet') }}</textarea>
                    </div>
                    <button class="w-full rounded-md border border-red-300 px-5 py-3 text-sm font-semibold text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2">Rejeter le mémoire</button>
                </form>
            </section>
        @else
            <section class="rounded-xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
                <h2 class="font-serif text-xl font-bold text-[#0E1A4A]">Suivi de la décision</h2>
                @if ($memoire->statut === 'publie')
                    <p class="mt-3 text-sm leading-6 text-[#475569]">Mémoire validé par {{ $memoire->decideur?->name ?? 'la bibliothèque' }} le {{ $memoire->decide_le?->format('d/m/Y') ?? '—' }} et publié sous la cote {{ $memoire->cote ?? '—' }}.</p>
                @elseif ($memoire->statut === 'rejete')
                    <p class="mt-3 text-sm text-[#475569]">Rejeté par {{ $memoire->decideur?->name ?? '—' }} le {{ $memoire->decide_le?->format('d/m/Y') ?? '—' }}.</p>
                    <p class="mt-3 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">{{ $memoire->motif_rejet }}</p>
                @endif
            </section>
        @endif
    </aside>
</div>
@endsection
