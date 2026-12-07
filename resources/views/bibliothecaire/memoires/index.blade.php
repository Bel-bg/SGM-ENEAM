@extends('layouts.bibliothecaire')

@section('title', 'Suivi des mémoires')
@section('subtitle', 'Suivez les dépôts étudiants et préparez les mémoires d’archives numérisés.')

@section('content')
<section class="overflow-hidden rounded-xl border border-[#E2E8F0] bg-white shadow-sm">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E2E8F0] px-6 pt-4">
        <nav class="-mb-px flex flex-wrap gap-x-6" aria-label="Filtrer par statut">
            @foreach ($onglets as $cle => $libelle)
                @php
                    $actif = $statut === $cle;
                    $nombre = $cle === 'tous' ? $compteurs->sum() : ($compteurs[$cle] ?? 0);
                @endphp
                <a href="{{ route('bibliothecaire.memoires.index', array_filter(['statut' => $cle, 'q' => $q])) }}"
                   @if ($actif) aria-current="page" @endif
                   class="flex items-center gap-2 border-b-2 pb-3 text-sm font-semibold {{ $actif ? 'border-[#1F3FAE] text-[#0E1A4A]' : 'border-transparent text-[#475569] hover:text-[#0E1A4A]' }}">
                    {{ $libelle }}
                    <span class="rounded-full px-2 py-0.5 text-xs {{ $actif ? 'bg-[#1F3FAE] text-white' : 'bg-[#F6F8FC] text-[#475569]' }}">{{ $nombre }}</span>
                </a>
            @endforeach
        </nav>

        <div class="mb-3 flex w-full flex-wrap items-center justify-end gap-3 sm:w-auto">
            @if ($statut === 'brouillon' && ($compteurs['brouillon'] ?? 0) > 0)
                <div class="flex flex-wrap items-center gap-3">
                    @if ($brouillonsIncomplets > 0)
                        <p class="text-xs text-amber-800">{{ $brouillonsIncomplets }} auteur(s) à compléter avant la publication groupée.</p>
                    @endif
                    <form method="POST" action="{{ route('bibliothecaire.memoires.brouillons.publier') }}"
                          onsubmit="return confirm('Publier tous les brouillons préparés dans les archives ?')">
                        @csrf
                        <button @disabled($brouillonsIncomplets > 0)
                                class="rounded-md bg-[#1E8A5A] px-4 py-2 text-sm font-semibold text-white hover:bg-[#176E48] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1E8A5A] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">
                            Publier les {{ $compteurs['brouillon'] }} brouillons
                        </button>
                    </form>
                </div>
            @endif

            <form method="GET" action="{{ route('bibliothecaire.memoires.index') }}" class="flex w-full gap-2 sm:w-auto">
                <input type="hidden" name="statut" value="{{ $statut }}">
                <input type="search" name="q" value="{{ $q }}" placeholder="Titre ou auteur" aria-label="Rechercher"
                       class="min-w-0 flex-1 sm:w-56 sm:flex-none rounded-md border border-[#E2E8F0] px-3 py-2 text-sm focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30">
                <button class="shrink-0 rounded-md bg-[#1F3FAE] px-4 py-2 text-sm font-semibold text-white hover:bg-[#172E7F]">Rechercher</button>
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F6F8FC] text-[#475569]">
                <tr>
                    <th class="px-5 py-3 font-medium">Mémoire</th>
                    <th class="px-5 py-3 font-medium">Filière</th>
                    <th class="px-5 py-3 font-medium">Statut</th>
                    <th class="px-5 py-3 font-medium">Déposé le</th>
                    <th class="px-5 py-3 text-right font-medium">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse ($memoires as $memoire)
                    <tr>
                        <td class="max-w-md px-5 py-4">
                            @if ($memoire->statut === 'brouillon')
                                @php $formId = 'modifier-brouillon-'.$memoire->id; @endphp
                                <form id="{{ $formId }}" method="POST" action="{{ route('bibliothecaire.memoires.brouillons.update', $memoire->id) }}">
                                    @csrf
                                    @method('PATCH')
                                </form>
                                <label for="titre-{{ $memoire->id }}" class="sr-only">Titre du mémoire</label>
                                <input form="{{ $formId }}" id="titre-{{ $memoire->id }}" name="titre" value="{{ $memoire->titre }}" required maxlength="300"
                                       class="block w-full rounded-md border border-[#E2E8F0] px-2.5 py-1.5 font-semibold text-[#0E1A4A] focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30">
                                <label for="auteur-{{ $memoire->id }}" class="sr-only">Auteur(s)</label>
                                <input form="{{ $formId }}" id="auteur-{{ $memoire->id }}" name="auteur" value="{{ $memoire->auteur }}" required maxlength="255"
                                       class="mt-1.5 block w-full rounded-md border border-[#E2E8F0] px-2.5 py-1.5 text-xs text-[#475569] focus:border-[#1F3FAE] focus:outline-none focus:ring-2 focus:ring-[#1F3FAE]/30">
                                @if ($memoire->encadreur)
                                    <p class="mt-1 text-xs text-[#475569]">Encadreur : {{ $memoire->encadreur }}</p>
                                @endif
                            @else
                                <p class="font-semibold text-[#0E1A4A]">{{ $memoire->titre }}</p>
                                <p class="mt-0.5 text-xs text-[#475569]">{{ $memoire->auteur }}@if ($memoire->encadreur) · encadré par {{ $memoire->encadreur }}@endif</p>
                            @endif
                        </td>
                        <td class="px-5 py-4">{{ $memoire->filiere->nom }}</td>
                        <td class="px-5 py-4">@include('bibliothecaire.memoires._statut', ['statut' => $memoire->statut])</td>
                        <td class="px-5 py-4 text-[#475569]">{{ $memoire->created_at->format('d/m/Y') }}</td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                @if ($memoire->statut === 'brouillon')
                                    <button form="{{ $formId }}" class="rounded-md border border-[#E2E8F0] px-2.5 py-1.5 text-xs font-semibold text-[#0E1A4A] hover:bg-[#F6F8FC]">Enregistrer</button>
                                    <a href="{{ route('bibliothecaire.memoires.brouillons.edit', $memoire->id) }}" class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-[#1F3FAE] hover:underline">Autres infos</a>
                                    <form method="POST" action="{{ route('bibliothecaire.memoires.archives.publier', $memoire->id) }}"
                                          onsubmit="return confirm('Publier ce mémoire dans les archives ?')">
                                        @csrf
                                        <button class="rounded-md bg-[#1E8A5A] px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-[#176E48]">Publier</button>
                                    </form>
                                @else
                                    <a href="{{ route('bibliothecaire.memoires.show', $memoire->id) }}" class="font-semibold text-[#1F3FAE] hover:underline">{{ $memoire->statut === 'depose' ? 'Examiner' : 'Consulter' }}</a>
                                @endif

                                @if ($memoire->etudiant_id === null && $memoire->etudiant_binome_id === null && in_array($memoire->statut, ['brouillon', 'publie'], true))
                                    <form method="POST" action="{{ route('bibliothecaire.memoires.archives.destroy', $memoire->id) }}"
                                          onsubmit="return confirm('Supprimer ce mémoire et son fichier PDF ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-md px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">Supprimer</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-14 text-center text-[#475569]">Aucun mémoire dans cette liste.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($memoires->hasPages())
        <div class="border-t border-[#E2E8F0] px-6 py-4">{{ $memoires->links() }}</div>
    @endif
</section>
@endsection
