{{-- ═════════════ Bandeau défilant des filières ═════════════ --}}
@if (count($bandeau))
    <div class="marquee mt-14 overflow-hidden border-y border-slate-200 bg-white py-4" aria-hidden="true">
        <div class="marquee-track text-sm font-bold uppercase tracking-[0.2em] text-eneam/80">
            @for ($r = 0; $r < 2; $r++)@foreach ($bandeau as $nom)<span class="flex items-center">{{ $nom }}<span class="mx-8 h-2 w-2 rotate-45 bg-eneam-yellow"></span></span>@endforeach @endfor
        </div>
    </div>
@endif
