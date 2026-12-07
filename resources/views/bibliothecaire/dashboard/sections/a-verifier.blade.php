<section class="overflow-hidden rounded-xl border border-[#D3E2EE] bg-white shadow-sm">
    <div class="flex items-center justify-between gap-4 border-b border-[#D3E2EE] px-6 py-5">
        <h2 class="font-serif text-xl font-bold text-[#0C2B4A]">Mémoires à valider</h2>
        <a href="{{ route('bibliothecaire.memoires.index', ['statut' => 'depose']) }}" class="text-sm font-semibold text-[#1B75BC] hover:underline">Tout voir</a>
    </div>

    @if ($aVerifier->isEmpty())
        <div class="px-6 py-14 text-center">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#1E8A5A]/10 text-[#1E8A5A]" aria-hidden="true">
                <svg viewBox="0 0 12 12" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M2.5 6.5l2.2 2.2L9.5 3.8"/></svg>
            </span>
            <p class="mt-4 font-semibold text-[#0C2B4A]">Aucun dépôt à vérifier</p>
            <p class="mt-1 text-sm text-[#4F6478]">Les nouveaux dépôts des étudiants apparaîtront ici.</p>
        </div>
    @else
        <ul class="divide-y divide-[#D3E2EE]">
            @foreach ($aVerifier as $memoire)
                <li class="flex flex-wrap items-center gap-x-5 gap-y-3 px-6 py-4">
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-semibold text-[#0C2B4A]">{{ $memoire->titre }}</p>
                        <p class="mt-0.5 text-sm text-[#4F6478]">{{ $memoire->auteur }} · {{ $memoire->filiere->nom }} · déposé le {{ $memoire->created_at->format('d/m/Y') }}</p>
                    </div>
                    <a href="{{ route('bibliothecaire.memoires.show', $memoire->id) }}" class="shrink-0 rounded-md bg-[#1B75BC] px-4 py-2 text-sm font-semibold text-white hover:bg-[#155F99] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1B75BC] focus-visible:ring-offset-2">Examiner</a>
                </li>
            @endforeach
        </ul>
    @endif
</section>
