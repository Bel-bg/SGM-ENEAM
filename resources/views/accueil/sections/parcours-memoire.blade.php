{{-- ═════════════ Parcours d'un mémoire ═════════════ --}}
<section id="parcours" class="relative overflow-hidden bg-eneam-night py-24 text-white">
    <div class="grille-points absolute inset-0 opacity-30" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
        <h2 class="reveal border-l-[6px] border-eneam-yellow pl-4 text-3xl font-extrabold">Du dépôt à l'archive</h2>
        <p class="reveal mt-4 max-w-2xl text-white/70" style="--d: 80ms">Trois étapes, un seul but : conserver et valoriser les travaux de recherche des étudiants de l'école.</p>

        <div class="frise relative mt-16">
            <div class="absolute left-[1.55rem] top-0 hidden h-full w-0.5 bg-white/10 max-lg:block" aria-hidden="true"><div class="frise-ligne h-full w-full bg-eneam-yellow"></div></div>
            <div class="absolute left-[16%] right-[16%] top-8 hidden h-0.5 bg-white/10 lg:block" aria-hidden="true"><div class="frise-ligne h-full w-full bg-eneam-yellow"></div></div>
            <ol class="relative grid gap-12 lg:grid-cols-3 lg:gap-8">
                @foreach ($etapes as $k => [$titre, $texte, $icone])
                    <li class="reveal flex gap-6 lg:flex-col lg:items-center lg:text-center" style="--d: {{ $k * 180 }}ms">
                        <span class="relative flex h-[3.2rem] w-[3.2rem] shrink-0 items-center justify-center rounded-full bg-eneam-yellow text-eneam-night shadow-lg shadow-eneam-yellow/30 ring-8 ring-eneam-night lg:h-16 lg:w-16">@include('partials.ico', ['n' => $icone, 'class' => 'h-7 w-7'])
                            <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-eneam text-xs font-bold text-white">{{ $k + 1 }}</span></span>
                        <div class="lg:mt-6"><h3 class="text-xl font-bold">{{ $titre }}</h3><p class="mt-3 max-w-sm leading-7 text-white/70">{{ $texte }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="reveal mt-16 flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-white/5 p-7 ring-1 ring-white/10">
            <p class="max-w-2xl text-white/80"><strong class="text-eneam-yellow">Qui peut déposer ?</strong> Les étudiants de Licence 3, de Master 2 et les étudiants ayant soutenu. Les autres niveaux ont accès à la bibliothèque pour s'inspirer des mémoires déjà validés.</p>
            <a href="{{ $urlDepot }}" class="rounded-full bg-eneam-yellow px-7 py-3.5 text-sm font-bold text-eneam-night transition hover:-translate-y-1 hover:shadow-xl">Accéder au dépôt</a>
        </div>
    </div>
</section>
