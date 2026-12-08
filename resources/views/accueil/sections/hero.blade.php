{{-- ═════════════ HERO : diaporama ═════════════ --}}
<section class="relative overflow-hidden bg-eneam-deep text-white" x-data="heroSlider({{ count($diapositives) }})" @mouseenter="pause = true" @mouseleave="pause = false">
    <div class="relative min-h-[31rem] sm:min-h-[34rem] lg:min-h-[40rem]">
        @foreach ($diapositives as $n => $d)
            <div x-show="i === {{ $n }}" x-transition:enter="transition duration-1000" x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition duration-700 absolute inset-0" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @if ($n > 0) x-cloak @endif class="absolute inset-0">
                @if (file_exists(public_path($d['image'])))
                    <img src="{{ asset($d['image']) }}" alt="" class="h-full w-full object-cover object-center">
                @else
                    <div class="h-full w-full bg-gradient-to-br from-eneam-deep via-eneam-dark to-eneam"></div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-b from-eneam-deep/80 via-eneam-deep/70 to-eneam-deep/90 sm:bg-gradient-to-r sm:from-eneam-deep/95 sm:via-eneam-dark/75 sm:to-eneam/30"></div>
            </div>
        @endforeach

        {{-- décor animé --}}
        <div class="grille-points pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="anim-drift pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-eneam-yellow/20 blur-3xl" aria-hidden="true"></div>
        <div class="anim-drift pointer-events-none absolute -bottom-24 right-1/3 h-80 w-80 rounded-full bg-sky-400/20 blur-3xl" style="animation-delay:-6s" aria-hidden="true"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-8 px-4 pb-20 pt-10 sm:gap-12 sm:px-5 sm:pb-32 sm:pt-16 lg:grid-cols-[1.15fr_.85fr] lg:px-8 lg:pb-40 lg:pt-24">
            <div class="min-h-[16rem] sm:min-h-[20rem]">
                @foreach ($diapositives as $n => $d)
                    <div x-show="i === {{ $n }}" x-transition:enter="transition duration-700 delay-300" x-transition:enter-start="opacity-0 translate-y-6" x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition duration-200 absolute" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @if ($n > 0) x-cloak @endif>
                        <p class="inline-flex items-center gap-2.5 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] ring-1 ring-white/25 backdrop-blur">
                            <span class="pulse-ring h-2.5 w-2.5 rounded-full bg-eneam-yellow"></span>{{ $d['etiquette'] }}
                        </p>
                        <h1 class="mt-5 max-w-2xl text-3xl font-extrabold leading-[1.1] sm:mt-6 sm:text-5xl lg:text-[3.4rem]">{{ $d['titre'] }}</h1>
                        <p class="mt-4 max-w-xl text-base leading-7 text-white/85 sm:mt-6 sm:text-lg sm:leading-8">{{ $d['texte'] }}</p>
                        <div class="mt-6 flex flex-wrap items-center gap-3 sm:mt-9 sm:gap-4">
                            <a href="{{ $d['url'] }}" class="group inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-eneam-yellow to-amber-300 px-5 py-3.5 text-sm font-bold text-eneam-night shadow-xl shadow-black/20 transition hover:-translate-y-1 hover:shadow-2xl sm:gap-3 sm:px-7 sm:py-4 sm:text-base">
                                <span class="transition group-hover:translate-x-1">@include('partials.ico', ['n' => 'arrow', 'class' => 'h-5 w-5'])</span>{{ $d['bouton'] }}
                            </a>
                            @if ($n !== 0)<a href="{{ route('archives.index') }}" class="rounded-full px-5 py-3.5 text-sm font-semibold text-white ring-1 ring-white/40 transition hover:bg-white/10 sm:px-6 sm:py-4 sm:text-base">Archives</a>@endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- visuel signature : une page de mémoire protégée par un filigrane --}}
            <div class="relative mx-auto hidden h-[27rem] w-[21rem] lg:block" aria-hidden="true">
                <div class="absolute inset-0 -rotate-[9deg] rounded-xl bg-white/20 ring-1 ring-white/30 backdrop-blur" style="transform: rotate(-9deg) translate(-26px, 14px)"></div>
                <div class="absolute inset-0 rounded-xl bg-white/40 ring-1 ring-white/40 backdrop-blur" style="transform: rotate(-4deg) translate(-12px, 7px)"></div>
                <div class="anim-float relative h-full w-full overflow-hidden rounded-xl bg-white p-7 shadow-2xl shadow-black/40 shine" style="--r: 2deg; transform: rotate(2deg)">
                    <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-eneam">ENEAM · Mémoire de fin d'études</p>
                    <div class="mt-5 h-3 w-4/5 rounded bg-eneam-night"></div>
                    <div class="mt-2.5 h-3 w-3/5 rounded bg-eneam-night"></div>
                    <div class="mt-5 h-2 w-2/5 rounded bg-eneam/60"></div>
                    <div class="mt-8 space-y-2.5">
                        @for ($l = 0; $l < 9; $l++)<div class="h-2 rounded bg-slate-200" style="width: {{ [100, 96, 100, 88, 100, 94, 100, 72, 40][$l] }}%"></div>@endfor
                    </div>
                    <div class="pointer-events-none absolute inset-0 -rotate-[28deg] select-none overflow-hidden text-lg text-eneam/15" style="margin: -30% -30%; padding-top: 6%">
                        @for ($l = 0; $l < 11; $l++)
                            <div class="wm-ligne mb-7">@for ($r = 0; $r < 6; $r++)<span class="px-6">ENEAM · EXTRAIT PROTÉGÉ ·</span>@endfor</div>
                        @endfor
                    </div>
                </div>
                <div class="pop-in absolute -right-8 top-10 flex items-center gap-2.5 rounded-xl bg-white px-4 py-3 text-eneam-night shadow-xl" style="--d: 900ms">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">@include('partials.ico', ['n' => 'check', 'class' => 'h-5 w-5'])</span>
                    <span class="text-xs font-semibold leading-tight">Validé par<br>la bibliothèque</span>
                </div>
                <div class="pop-in absolute -left-10 bottom-14 rounded-xl bg-eneam-yellow px-4 py-3 text-eneam-night shadow-xl" style="--d: 1400ms">
                    <p class="text-[10px] font-bold uppercase tracking-widest">Cote</p>
                    <p class="font-mono text-sm font-bold">ENEAM-{{ date('Y') }}-0042</p>
                </div>
            </div>
        </div>

        {{-- indicateurs de progression du diaporama --}}
        <div class="absolute inset-x-0 bottom-3 z-10 mx-auto flex max-w-7xl gap-3 px-4 sm:bottom-24 sm:px-5 lg:bottom-28 lg:px-8">
            @foreach ($diapositives as $n => $d)
                <button type="button" @click="aller({{ $n }})" class="group h-6 w-16 sm:w-24" aria-label="Diapositive {{ $n + 1 }}">
                    <span class="block h-1 overflow-hidden rounded-full bg-white/30 transition group-hover:bg-white/50"><span class="block h-full bg-white" :style="'width:' + largeur({{ $n }}) + '%'"></span></span>
                </button>
            @endforeach
        </div>
    </div>
</section>
