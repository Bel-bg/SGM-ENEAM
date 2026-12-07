@php
    $urlDepot = route('etudiant.memoire.create');
    $liens = $liens ?? [
        ['Parcourir les archives', route('archives.index'), 'book'],
        ['Dépôt de mémoire licence & master', $urlDepot, 'upload'],
        ['Espace étudiant', route('etudiant.connexion'), 'user'],
        ['Obtenir un mémoire complet', 'mailto:'.config('ecole.contact_email'), 'mail'],
        ['Les départements de formation', '#departements', 'building'],
        ['Espace du personnel', route('login'), 'shield'],
    ];
@endphp

{{-- ═════════════ Liens rapides ═════════════ --}}
<section class="tw:bg-slate-200/70 tw:py-16">
    <div class="tw:mx-auto tw:max-w-7xl tw:px-5 tw:lg:px-8">
        <h2 class="reveal tw:border-l-[6px] tw:border-eneam tw:pl-4 tw:text-3xl tw:font-extrabold tw:text-slate-900">
            Liens rapides
        </h2>

        <div class="tw:mt-10 tw:grid tw:gap-5 tw:md:grid-cols-2 tw:lg:grid-cols-3">
            @foreach ($liens as $k => [$libelle, $url, $icone])
                <a href="{{ $url }}" class="carte-lien reveal group tw:flex tw:items-center tw:gap-5 tw:rounded-xl tw:bg-eneam tw:px-7 tw:py-8 tw:!text-white tw:!no-underline tw:hover:!no-underline" style="--d: {{ $k * 70 }}ms">
    <span class="tw:flex tw:h-14 tw:w-14 tw:shrink-0 tw:items-center tw:justify-center tw:rounded-full tw:bg-white/10 tw:text-eneam-yellow tw:ring-1 tw:ring-white/20">
        @include('partials.ico', ['n' => $icone, 'class' => 'tw:h-7 tw:w-7'])
    </span>
    <span class="tw:flex-1 tw:text-[17px] tw:font-semibold tw:leading-snug tw:!text-white">{{ $libelle }}</span>
    <span class="fleche tw:text-eneam-yellow">
        @include('partials.ico', ['n' => 'arrow', 'class' => 'tw:h-5 tw:w-5'])
    </span>
</a>


            @endforeach
        </div>
    </div>
</section>
