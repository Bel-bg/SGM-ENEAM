{{-- ═════════════ Départements ═════════════ --}}
@if ($departements->isNotEmpty())
    <section id="departements" class="py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <h2 class="reveal border-l-[6px] border-eneam-yellow pl-4 text-3xl font-extrabold text-eneam">Les départements de formation</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($departements as $k => $d)
                    <article class="reveal tilt rounded-2xl bg-white p-7 shadow-lg shadow-slate-300/40 ring-1 ring-slate-200" style="--d: {{ $k * 90 }}ms">
                        <div class="flex items-center gap-4">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-eneam text-eneam-yellow">@include('partials.ico', ['n' => 'cap', 'class' => 'h-6 w-6'])</span>
                            <h3 class="text-lg font-bold leading-snug text-eneam-night">{{ $d->nom }}</h3>
                        </div>
                        <ul class="mt-6 space-y-2.5">
                            @foreach ($d->filieres as $f)
                                <li><a href="{{ route('archives.index', ['filiere_id' => $f->id]) }}" class="group flex items-center justify-between rounded-lg bg-eneam-soft px-4 py-3 text-sm font-medium transition hover:bg-eneam hover:text-white">
                                    <span>{{ $f->nom }} <span class="ml-1 text-xs opacity-60">{{ $f->cycle }}</span></span>
                                    <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-bold text-eneam group-hover:bg-eneam-yellow group-hover:text-eneam-night">{{ $f->publies_count }}</span></a></li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
