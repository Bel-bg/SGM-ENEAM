{{-- ═════════════ Liens rapides ═════════════ --}}
<section class="bg-slate-200/70 py-16">
    <div class="mx-auto max-w-7xl px-5 lg:px-8">
        <h2 class="reveal border-l-[6px] border-eneam-yellow pl-4 text-3xl font-extrabold text-eneam">Liens rapides</h2>
        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($liens as $k => [$libelle, $url, $icone])
                <a href="{{ $url }}" class="carte-lien reveal group flex items-center gap-5 rounded-xl bg-eneam px-7 py-8 text-white" style="--d: {{ $k * 70 }}ms">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-white/10 text-eneam-yellow ring-1 ring-white/20">@include('partials.ico', ['n' => $icone, 'class' => 'h-7 w-7'])</span>
                    <span class="flex-1 text-[17px] font-semibold leading-snug">{{ $libelle }}</span>
                    <span class="fleche text-eneam-yellow">@include('partials.ico', ['n' => 'arrow', 'class' => 'h-5 w-5'])</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
