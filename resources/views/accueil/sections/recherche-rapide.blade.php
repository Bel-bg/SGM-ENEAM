{{-- ═════════════ Recherche rapide (chevauche le hero) ═════════════ --}}
<section class="relative z-20 -mt-14 px-5 lg:px-8">
    <form method="GET" action="{{ route('archives.index') }}" class="reveal mx-auto grid max-w-6xl gap-3 rounded-2xl bg-white p-5 shadow-2xl shadow-eneam-deep/15 ring-1 ring-slate-200 md:grid-cols-[1fr_14rem_11rem_auto] md:items-end">
        <div>
            <label for="rq" class="text-xs font-bold uppercase tracking-wider text-eneam">Rechercher un mémoire</label>
            <div class="relative mt-2">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">@include('partials.ico', ['n' => 'search', 'class' => 'h-5 w-5'])</span>
                <input id="rq" type="search" name="q" placeholder="Titre, auteur, mot-clé ou cote…" class="w-full rounded-lg border-slate-300 py-3 pl-11 text-sm focus:border-eneam focus:ring-eneam">
            </div>
        </div>
        <select name="filiere_id" class="rounded-lg border-slate-300 py-3 text-sm focus:border-eneam focus:ring-eneam" aria-label="Filière">
            <option value="">Toutes les filières</option>
            @foreach ($filieres as $f)<option value="{{ $f->id }}">{{ $f->nom }}</option>@endforeach
        </select>
        <select name="annee_id" class="rounded-lg border-slate-300 py-3 text-sm focus:border-eneam focus:ring-eneam" aria-label="Année">
            <option value="">Toutes les années</option>
            @foreach ($annees as $a)<option value="{{ $a->id }}">{{ $a->libelle }}</option>@endforeach
        </select>
        <button class="rounded-lg bg-eneam-yellow px-7 py-3 text-sm font-bold text-eneam-night transition hover:-translate-y-0.5 hover:shadow-lg">Rechercher</button>
    </form>
</section>
