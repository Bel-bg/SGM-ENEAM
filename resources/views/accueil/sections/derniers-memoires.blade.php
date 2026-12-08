{{-- ═════════════ Derniers mémoires archivés ═════════════ --}}
@if ($memoires->isNotEmpty())
    <section class="bg-slate-200/70 py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h2 class="reveal border-l-[6px] border-eneam-yellow pl-4 text-3xl font-extrabold text-eneam">Derniers mémoires archivés</h2>
                <a href="{{ route('archives.index') }}" class="reveal inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-eneam hover:underline">Tout voir @include('partials.ico', ['n' => 'arrow', 'class' => 'h-4 w-4'])</a>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($memoires as $k => $m)
                    <a href="{{ route('archives.show', $m->id) }}" class="reveal tilt group relative flex flex-col overflow-hidden rounded-2xl bg-white shadow-lg shadow-slate-300/50 ring-1 ring-slate-200" style="--d: {{ $k * 90 }}ms">
                        <div class="relative overflow-hidden border-b border-slate-200">
                            @include('partials.vignette', ['memoire' => $m, 'class' => 'aspect-[4/5] w-full'])
                            <span class="absolute right-3 top-3 rounded-full bg-eneam-night/85 px-2.5 py-1 text-[0.65rem] font-bold uppercase tracking-wider text-eneam-yellow">Extrait protégé</span>
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <p class="text-xs font-medium text-slate-500">{{ $m->filiere->nom }}@if ($m->anneeAcademique) · {{ $m->anneeAcademique->libelle }}@endif</p>
                            <h3 class="mt-2 font-serif text-lg font-bold leading-snug text-eneam-night">{{ $m->titre }}</h3>
                            <p class="mt-1 text-sm font-semibold text-eneam-night">{{ $m->nomAuteur() }}</p>
                            @if ($m->resume)<p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600">{{ $m->resume }}</p>@endif
                            <span class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-bold text-eneam">Voir la fiche <span class="fleche">@include('partials.ico', ['n' => 'arrow', 'class' => 'h-4 w-4'])</span></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
