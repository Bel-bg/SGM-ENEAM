@php
    $memoire = $memoire ?? null;
    $class = $class ?? 'aspect-[4/5] w-full';
@endphp

<div class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-800 to-slate-900 p-5 text-white {{ $class }}">
    <div class="flex items-center justify-between text-[11px] font-semibold uppercase tracking-wider text-amber-300/90">
        <span>ENEAM · Archive</span>
        @if ($memoire && $memoire->anneeAcademique)
            <span>{{ $memoire->anneeAcademique->libelle ?? $memoire->annee ?? '' }}</span>
        @endif
    </div>

    <div class="my-auto py-3">
        <p class="line-clamp-4 text-sm font-bold leading-snug text-white">
            {{ $memoire->titre ?? 'Mémoire académique' }}
        </p>
    </div>

    <div class="border-t border-white/15 pt-2.5 text-xs text-white/75">
        <p class="truncate font-medium">{{ $memoire->auteur ?? 'Auteur' }}</p>
        @if ($memoire && $memoire->filiere)
            <p class="truncate text-[11px] text-amber-300/80">{{ $memoire->filiere->code ?? $memoire->filiere->nom }}</p>
        @endif
    </div>
</div>
