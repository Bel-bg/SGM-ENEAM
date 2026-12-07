@php
    $cartes = [
        ['À valider', 'depose', 'Déposés par les étudiants : comparez avec l’exemplaire papier puis validez.', true],
        ['Publiés', 'publie', 'Validés et visibles dans les archives.', false],
        ['Rejetés', 'rejete', 'Renvoyés avec un motif de correction.', false],
    ];
@endphp

<dl class="grid gap-4 sm:grid-cols-3 xl:grid-cols-3">
    @foreach ($cartes as [$libelle, $statut, $aide, $accent])
        <a href="{{ route('bibliothecaire.memoires.index', ['statut' => $statut]) }}"
           class="block rounded-xl border p-5 shadow-sm transition hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1B75BC] {{ $accent ? 'border-[#0C2B4A] bg-[#0C2B4A] text-white' : 'border-[#D3E2EE] bg-white' }}">
            <dt class="text-sm font-medium {{ $accent ? 'text-[#BFE3F8]' : 'text-[#4F6478]' }}">{{ $libelle }}</dt>
            <dd class="mt-3 text-4xl font-bold tabular-nums {{ $accent ? 'text-white' : 'text-[#0C2B4A]' }}">{{ number_format($compteurs[$statut] ?? 0, 0, ',', ' ') }}</dd>
            <p class="mt-3 text-sm {{ $accent ? 'text-[#BFE3F8]/80' : 'text-[#4F6478]' }}">{{ $aide }}</p>
        </a>
    @endforeach
</dl>
