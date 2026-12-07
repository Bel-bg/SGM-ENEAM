<section class="hero">
    <div class="hero-mosaique">
        <div class="hero-visuel">
            <div class="hero-img-principale">
                <img src="{{ asset('assets/eneam.webp') }}" alt="Foule dans un escalier" />
                <span class="hero-logo">[SGM]-ENEAM</span>
            </div>
            <div class="hero-img-secondaire">
                <img src="{{ asset('assets/soutenance.jpeg') }}" alt="Soutenances" />
            </div>
            <div class="hero-img-secondaire">
                <img src="{{ asset('assets/biblio.webp') }}" alt="Formules mathématiques sur tableau" />
            </div>
            <div class="hero-bande-deco"></div>
        </div>
    </div>

    <!-- Texte sur fond sombre -->
    <div class="hero-texte tw:mt-12">
        <h1>Retrouver les travaux de nos anciens élèves</h1>
        <p>
            Accédez à des centaines de mémoires rédigés par des anciens
            élèves de l'ENEAM
        </p>
    </div>
</section>

{{-- ═════════════ Recherche rapide (chevauche le bas du hero) ═════════════ --}}
<div class="tw:bg-slate-200/70">
    <section class="tw:relative tw:z-20 tw:mx-auto tw:max-w-6xl tw:px-5 tw:lg:px-8">
        <form method="GET" action="{{ route('archives.index') }}" class="reveal tw:-translate-y-1/2 tw:grid tw:gap-3 tw:rounded-2xl tw:bg-white tw:p-5 tw:shadow-2xl tw:shadow-eneam-deep/15 tw:ring-1 tw:ring-slate-200 tw:md:grid-cols-[1fr_14rem_11rem_auto] tw:md:items-end">
            <div>
                <label for="rq" class="tw:block tw:text-xs tw:font-bold tw:uppercase tw:tracking-wider tw:text-eneam">Rechercher un mémoire</label>
                <div class="tw:relative tw:mt-1.5">
                    <span class="tw:pointer-events-none tw:absolute tw:left-3.5 tw:top-1/2 tw:-translate-y-1/2 tw:text-slate-400">
                        @include('partials.ico', ['n' => 'search', 'class' => 'tw:h-5 tw:w-5'])
                    </span>
                    <input id="rq" type="search" name="q" placeholder="Titre, auteur, mot-clé ou cote…" class="tw:h-11 tw:w-full tw:rounded-lg tw:border tw:border-slate-300 tw:bg-white tw:pl-11 tw:pr-4 tw:text-sm tw:text-slate-800 tw:outline-none tw:focus:border-eneam tw:focus:ring-2 tw:focus:ring-eneam/20">
                </div>
            </div>

            <select name="filiere_id" class="tw:h-11 tw:w-full tw:rounded-lg tw:border tw:border-slate-300 tw:bg-white tw:px-3 tw:text-sm tw:text-slate-800 tw:outline-none tw:focus:border-eneam tw:focus:ring-2 tw:focus:ring-eneam/20" aria-label="Filière">
                <option value="">Toutes les filières</option>
                @foreach ($filieres ?? [] as $f)<option value="{{ $f->id }}">{{ $f->nom }}</option>@endforeach
            </select>

            <select name="annee_id" class="tw:h-11 tw:w-full tw:rounded-lg tw:border tw:border-slate-300 tw:bg-white tw:px-3 tw:text-sm tw:text-slate-800 tw:outline-none tw:focus:border-eneam tw:focus:ring-2 tw:focus:ring-eneam/20" aria-label="Année">
                <option value="">Toutes les années</option>
                @foreach ($annees ?? [] as $a)<option value="{{ $a->id }}">{{ $a->libelle }}</option>@endforeach
            </select>

            <button type="submit" class="tw:h-11 tw:rounded-lg tw:bg-[#2a52c0] tw:px-7 tw:text-sm tw:font-bold tw:!text-white tw:transition tw:hover:bg-[#1c378f] tw:hover:-translate-y-0.5 tw:hover:shadow-lg">
                Rechercher
            </button>
        </form>
    </section>
</div>
