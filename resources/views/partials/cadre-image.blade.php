@php
    $src = $src ?? '';
    $alt = $alt ?? '';
    $class = $class ?? '';
    $variant = $variant ?? 'default';
@endphp

<div class="relative overflow-hidden rounded-2xl bg-slate-200 shadow-xl ring-1 ring-slate-900/10 {{ $class }}">
    @if ($src && file_exists(public_path($src)))
        <img src="{{ asset($src) }}" alt="{{ $alt }}" class="h-full w-full object-cover">
    @else
        <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-emerald-800 to-emerald-950 p-4 text-center text-white/80">
            <span class="text-xs font-semibold uppercase tracking-wider">{{ $alt ?: 'ENEAM' }}</span>
        </div>
    @endif
</div>
