{{-- ═════════════ L'ENEAM ═════════════ --}}
<section class="py-20">
    <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 lg:grid-cols-2 lg:px-8">
        <div>
            <h2 class="reveal border-l-[6px] border-eneam-yellow pl-4 text-3xl font-extrabold text-eneam">Les mémoires de l'ENEAM</h2>
            <p class="reveal mt-7 text-lg leading-8 text-slate-700" style="--d: 100ms">L'École Nationale d'Économie Appliquée et de Management est chargée de la formation professionnelle de ses étudiants dans les domaines de l'économie appliquée et du management des organisations. Cette bibliothèque numérique rassemble les mémoires de fin d'études déposés et validés à l'école.</p>
            <ul class="reveal mt-6 space-y-3 text-slate-700" style="--d: 180ms">
                @foreach (['Dépôt en ligne réservé aux étudiants de Licence 3 et de Master 2', 'Validation par la bibliothécaire après vérification de l’exemplaire papier', 'Extraits filigranés pour le public, texte complet pour les étudiants'] as $point)
                    <li class="flex gap-3"><span class="mt-0.5 text-eneam">@include('partials.ico', ['n' => 'check', 'class' => 'h-6 w-6 shrink-0'])</span>{{ $point }}</li>
                @endforeach
            </ul>
            <div class="reveal mt-9 grid gap-4 sm:grid-cols-2" style="--d: 260ms">
                <a href="{{ route('archives.index') }}" class="carte-lien flex items-center justify-between rounded-xl bg-eneam px-7 py-5 text-sm font-semibold uppercase tracking-wide text-white">Parcourir les archives <span class="fleche">@include('partials.ico', ['n' => 'arrow', 'class' => 'h-5 w-5'])</span></a>
                <a href="#parcours" class="carte-lien flex items-center justify-between rounded-xl bg-eneam px-7 py-5 text-sm font-bold uppercase tracking-wide text-white">Comment ça marche <span class="fleche">@include('partials.ico', ['n' => 'arrow', 'class' => 'h-5 w-5'])</span></a>
            </div>
        </div>

        {{-- collage de cadres : les images s'ajoutent dans public/images --}}
        <div class="relative mx-auto h-[28rem] w-full max-w-xl">
            <div class="reveal reveal-right absolute right-0 top-0 h-[22rem] w-[62%]" style="--d: 100ms">@include('partials.cadre-image', ['src' => 'images/eneam-1.jpg', 'alt' => 'Étudiants de l’ENEAM', 'class' => 'h-full w-full', 'variant' => 'arche'])</div>
            <div class="reveal reveal-left absolute bottom-0 left-0 h-[15rem] w-[58%]" style="--d: 250ms">@include('partials.cadre-image', ['src' => 'images/eneam-2.jpg', 'alt' => 'Bibliothèque', 'class' => 'h-full w-full', 'variant' => 'offset'])</div>
            <div class="anim-float-slow absolute bottom-6 right-2 rounded-2xl bg-eneam px-6 py-5 text-white shadow-2xl shadow-eneam/40">
                <p class="text-4xl font-extrabold leading-none text-eneam-yellow">{{ $stats['memoires'] }}</p>
                <p class="mt-1.5 text-xs font-semibold uppercase tracking-wider">mémoires<br>archivés</p>
            </div>
        </div>
    </div>
</section>
