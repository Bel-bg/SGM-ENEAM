{{-- ═════════════ Statistiques ═════════════ --}}
<section class="pb-20">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <h2 class="reveal border-l-[6px] border-eneam-yellow pl-4 text-3xl font-extrabold text-eneam">Statistiques</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($chiffres as $k => [$libelle, $valeur, $icone])
                <div class="reveal reveal-zoom tilt relative overflow-hidden rounded-xl bg-eneam p-7 text-white shadow-xl shadow-eneam/25" style="--d: {{ $k * 90 }}ms">
                    <div class="grille-points absolute inset-0 opacity-40" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="text-white">@include('partials.ico', ['n' => $icone, 'class' => 'h-11 w-11'])</span>
                        <p class="mt-5 text-4xl font-extrabold"><span data-count="{{ $valeur }}">0</span></p>
                        <p class="mt-1 text-lg">{{ $libelle }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
