{{-- ═════════════ Appel à l'action ═════════════ --}}
<section class="px-5 py-20 lg:px-8">
    <div class="reveal reveal-zoom relative mx-auto max-w-7xl overflow-hidden rounded-3xl bg-gradient-to-br from-eneam to-eneam-deep px-8 py-14 text-white shadow-2xl shadow-eneam/30 lg:px-16">
        <div class="anim-drift absolute -right-10 -top-10 h-56 w-56 rounded-full bg-eneam-yellow/30 blur-2xl" aria-hidden="true"></div>
        <div class="grille-points absolute inset-0 opacity-40" aria-hidden="true"></div>
        <div class="relative grid items-center gap-8 lg:grid-cols-[1fr_auto]">
            <div>
                <h2 class="text-3xl font-extrabold sm:text-4xl">Étudiant en Licence 3 ou en Master 2 ?</h2>
                <p class="mt-4 max-w-2xl text-lg text-white/80">Connectez-vous avec votre matricule : un code vous est envoyé par e-mail, sans mot de passe à retenir.</p>
            </div>
            <a href="{{ $urlDepot }}" class="inline-flex items-center justify-center gap-3 rounded-full bg-eneam-yellow px-9 py-5 text-base font-bold text-eneam-night shadow-xl transition hover:-translate-y-1 hover:shadow-2xl">@include('partials.ico', ['n' => 'upload', 'class' => 'h-5 w-5'])Déposer mon mémoire</a>
        </div>
    </div>
</section>
