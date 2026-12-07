<?php

namespace App\Http\Controllers\Bibliothecaire;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Services\MemoirePdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class MemoireController extends Controller
{
    private const AUTEUR_A_COMPLETER = 'Auteur à compléter';

    private const ONGLETS = [
        'depose' => 'À valider',
        'brouillon' => 'À compléter',
        'publie' => 'Publiés',
        'rejete' => 'Rejetés',
        'tous' => 'Tous',
    ];

    public function index(Request $request): View
    {
        $statut = $request->query('statut', 'depose');
        $statut = is_string($statut) && array_key_exists($statut, self::ONGLETS) ? $statut : 'depose';
        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';
        $memoires = Memoire::with('filiere')
            ->when($statut !== 'tous', fn ($query) => $query->where('statut', $statut))
            ->when($q !== '', fn ($query) => $query->where(fn ($search) => $search
                ->where('titre', 'like', "%{$q}%")
                ->orWhere('auteur', 'like', "%{$q}%")
                ->orWhereHas('etudiant', fn ($e) => $e->where('matricule', 'like', "%{$q}%"))))
            ->latest()
            ->paginate($statut === 'brouillon' ? 50 : 12)
            ->withQueryString();

        $compteurs = Memoire::query()
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $brouillonsIncomplets = Memoire::query()
            ->where('statut', 'brouillon')
            ->where(function ($query) {
                $query->where('auteur', self::AUTEUR_A_COMPLETER)
                    ->orWhereNull('auteur')
                    ->orWhere('auteur', '');
            })
            ->count();

        return view('bibliothecaire.memoires.index', [
            'memoires' => $memoires,
            'onglets' => self::ONGLETS,
            'statut' => $statut,
            'q' => $q,
            'compteurs' => $compteurs,
            'brouillonsIncomplets' => $brouillonsIncomplets,
        ]);
    }

    public function create(): View
    {
        return view('bibliothecaire.memoires.create', [
            'filieres' => Filiere::with('departement')->orderBy('nom')->get(),
            'annees' => AnneeAcademique::orderByDesc('date_debut')->get(),
        ]);
    }

    public function createImport(): View
    {
        return view('bibliothecaire.memoires.import', [
            'filieres' => Filiere::with('departement')->orderBy('nom')->get(),
            'annees' => AnneeAcademique::orderByDesc('date_debut')->get(),
        ]);
    }

    public function storeImportDraft(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'filiere_id' => ['required', 'integer', Rule::exists('filieres', 'id')],
            'annee_academique_id' => ['nullable', 'integer', Rule::exists('annees_academiques', 'id')],
            'fichier' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'fichier.mimes' => 'Le mémoire numérisé doit être au format PDF.',
            'fichier.max' => 'Le fichier ne doit pas dépasser 20 Mo.',
        ]);

        $fichier = $request->file('fichier');
        $chemin = $fichier->store('memoires', 'local');

        if ($chemin === false) {
            return response()->json([
                'message' => 'Le PDF n’a pas pu être enregistré. Vérifiez l’espace de stockage et réessayez.',
            ], 500);
        }

        $nom = pathinfo(str_replace('\\', '/', $fichier->getClientOriginalName()), PATHINFO_FILENAME);
        $titre = mb_substr(trim($nom) !== '' ? trim($nom) : 'Mémoire importé', 0, 300);

        try {
            $memoire = Memoire::create([
                'titre' => $titre,
                'auteur' => self::AUTEUR_A_COMPLETER,
                'etudiant_id' => null,
                'filiere_id' => $data['filiere_id'],
                'annee_academique_id' => $data['annee_academique_id'] ?? null,
                'fichier' => $chemin,
                'statut' => 'brouillon',
            ]);
        } catch (Throwable $exception) {
            if (! Storage::disk('local')->delete($chemin)) {
                Log::error('Le PDF importé n’a pas pu être nettoyé après un échec de création du mémoire.', [
                    'path' => $chemin,
                    'exception' => $exception,
                ]);
            }

            throw $exception;
        }

        return response()->json([
            'id' => $memoire->id,
            'titre' => $memoire->titre,
        ], 201);
    }

    public function editDraft(int $memoire): View
    {
        $memoire = $this->brouillonArchive($memoire);

        return view('bibliothecaire.memoires.edit', [
            'memoire' => $memoire->load('filiere'),
            'filieres' => Filiere::with('departement')->orderBy('nom')->get(),
            'annees' => AnneeAcademique::orderByDesc('date_debut')->get(),
        ]);
    }

    public function updateDraft(Request $request, int $memoire): RedirectResponse
    {
        $memoire = $this->brouillonArchive($memoire);
        $data = $request->validate([
            'titre' => ['sometimes', 'required', 'string', 'max:300'],
            'auteur' => ['sometimes', 'required', 'string', 'max:255'],
            'filiere_id' => ['sometimes', 'required', 'integer', Rule::exists('filieres', 'id')],
            'annee_academique_id' => ['sometimes', 'nullable', 'integer', Rule::exists('annees_academiques', 'id')],
            'resume' => ['sometimes', 'nullable', 'string', 'max:4000'],
            'mots_cles' => ['sometimes', 'nullable', 'string', 'max:200'],
            'encadreur' => ['sometimes', 'nullable', 'string', 'max:150'],
        ]);

        $memoire->fill($data)->save();

        return redirect()
            ->route('bibliothecaire.memoires.index', ['statut' => 'brouillon'])
            ->with('status', 'Les informations du mémoire ont été enregistrées.');
    }

    public function publierDraft(Request $request, int $memoire): RedirectResponse
    {
        $memoire = $this->brouillonArchive($memoire);

        if (! $this->metadonneesCompletes($memoire)) {
            return back()->with('erreur', 'Complétez le titre et l’auteur avant de publier ce mémoire.');
        }

        DB::transaction(fn () => $this->publierArchive($memoire, $request->user()->id));

        return redirect()
            ->route('bibliothecaire.memoires.index', ['statut' => 'publie'])
            ->with('status', 'Le mémoire a été publié dans les archives.');
    }

    public function publierTousLesDrafts(Request $request): RedirectResponse
    {
        $bibliothecaireId = $request->user()->id;
        $resultat = DB::transaction(function () use ($bibliothecaireId): array {
            $brouillons = Memoire::query()
                ->where('statut', 'brouillon')
                ->whereNull('etudiant_id')
                ->whereNull('etudiant_binome_id')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($brouillons->isEmpty()) {
                return ['erreur' => 'Aucun mémoire à publier.', 'nombre' => 0];
            }

            if ($brouillons->contains(fn (Memoire $memoire): bool => ! $this->metadonneesCompletes($memoire))) {
                return ['erreur' => 'Complétez le titre et l’auteur de chaque mémoire avant la publication groupée.', 'nombre' => 0];
            }

            foreach ($brouillons as $brouillon) {
                $this->publierArchive($brouillon, $bibliothecaireId);
            }

            return ['erreur' => null, 'nombre' => $brouillons->count()];
        });

        if ($resultat['erreur'] !== null) {
            return back()->with('erreur', $resultat['erreur']);
        }

        return redirect()
            ->route('bibliothecaire.memoires.index', ['statut' => 'publie'])
            ->with('status', $resultat['nombre'].' mémoires ont été publiés dans les archives.');
    }

    public function destroyArchive(int $memoire): RedirectResponse
    {
        $memoire = Memoire::findOrFail($memoire);
        abort_unless(
            $this->estArchive($memoire) && in_array($memoire->statut, ['brouillon', 'publie'], true),
            404
        );

        $statutRetour = $memoire->statut;
        if ($memoire->fichier && Storage::disk('local')->exists($memoire->fichier)
            && ! Storage::disk('local')->delete($memoire->fichier)) {
            return back()->with('erreur', 'Le fichier PDF n’a pas pu être supprimé; le mémoire est conservé.');
        }

        $memoire->delete();

        return redirect()
            ->route('bibliothecaire.memoires.index', ['statut' => $statutRetour])
            ->with('status', 'Le mémoire et son fichier ont été supprimés.');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:300'],
            'auteur' => ['required', 'string', 'max:255'],
            'filiere_id' => ['required', 'integer', Rule::exists('filieres', 'id')],
            'annee_academique_id' => ['nullable', 'integer', Rule::exists('annees_academiques', 'id')],
            'resume' => ['nullable', 'string', 'max:4000'],
            'mots_cles' => ['nullable', 'string', 'max:200'],
            'encadreur' => ['nullable', 'string', 'max:150'],
            'fichier' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ], [
            'fichier.mimes' => 'Le mémoire numérisé doit être au format PDF.',
            'fichier.max' => 'Le fichier ne doit pas dépasser 20 Mo.',
        ]);

        $memoire = Memoire::create([
            'titre' => $data['titre'],
            'auteur' => $data['auteur'],
            'etudiant_id' => null,
            'filiere_id' => $data['filiere_id'],
            'annee_academique_id' => $data['annee_academique_id'] ?? null,
            'resume' => $data['resume'] ?? null,
            'mots_cles' => $data['mots_cles'] ?? null,
            'encadreur' => $data['encadreur'] ?? null,
            'fichier' => $request->file('fichier')->store('memoires', 'local'),
            'statut' => 'publie',
            'conforme_physique' => true,
            'decide_par' => $request->user()->id,
            'decide_le' => now(),
        ]);
        $memoire->attribuerCote();
        $memoire->save();

        return redirect()
            ->route('bibliothecaire.memoires.show', $memoire->id)
            ->with('status', 'Mémoire numérisé et publié dans les archives sous la cote '.$memoire->cote.'.');
    }

    public function show(int $memoire): View
    {
        return view('bibliothecaire.memoires.show', [
            'memoire' => Memoire::with('filiere', 'anneeAcademique', 'decideur')->findOrFail($memoire),
        ]);
    }

    public function valider(Request $request, int $memoire): RedirectResponse
    {
        $m = Memoire::findOrFail($memoire);
        if ($m->statut !== 'depose') {
            return back()->with('erreur', 'Seul un mémoire déposé peut être validé.');
        }

        $request->validate(['conforme' => ['accepted']], [
            'conforme.accepted' => 'Confirmez que la version papier remise par l’étudiant est conforme à la version numérique.',
        ]);

        $m->fill([
            'statut' => 'publie',
            'conforme_physique' => true,
            'motif_rejet' => null,
            'decide_par' => $request->user()->id,
            'decide_le' => now(),
        ]);
        $m->attribuerCote();
        $m->save();

        return redirect()
            ->route('bibliothecaire.memoires.show', $m->id)
            ->with('status', 'Mémoire validé et publié dans les archives sous la cote '.$m->cote.'.');
    }

    public function rejeter(Request $request, int $memoire): RedirectResponse
    {
        $m = Memoire::findOrFail($memoire);
        if ($m->statut !== 'depose') {
            return back()->with('erreur', 'Seul un mémoire déposé peut être rejeté.');
        }

        $data = $request->validate([
            'motif_rejet' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'motif_rejet.required' => 'Indiquez le motif du rejet : l’étudiant le recevra.',
            'motif_rejet.min' => 'Le motif doit contenir au moins 10 caractères.',
        ]);

        $m->update($data + [
            'statut' => 'rejete',
            'decide_par' => $request->user()->id,
            'decide_le' => now(),
        ]);

        return redirect()
            ->route('bibliothecaire.memoires.show', $m->id)
            ->with('status', 'Mémoire rejeté. Le motif est enregistré.');
    }

    public function fichier(int $memoire, MemoirePdfService $pdf): Response
    {
        $m = Memoire::findOrFail($memoire);
        abort_unless($m->fichier && Storage::disk('local')->exists($m->fichier), 404, 'Aucun fichier joint à ce mémoire.');

        return $pdf->response($m->fichier, auteur: $m->nomAuteur());
    }

    private function brouillonArchive(int $memoire): Memoire
    {
        $memoire = Memoire::findOrFail($memoire);
        abort_unless($memoire->statut === 'brouillon' && $this->estArchive($memoire), 404);

        return $memoire;
    }

    private function estArchive(Memoire $memoire): bool
    {
        return $memoire->etudiant_id === null && $memoire->etudiant_binome_id === null;
    }

    private function metadonneesCompletes(Memoire $memoire): bool
    {
        return trim($memoire->titre) !== ''
            && trim($memoire->auteur) !== ''
            && trim($memoire->auteur) !== self::AUTEUR_A_COMPLETER;
    }

    private function publierArchive(Memoire $memoire, int $bibliothecaireId): void
    {
        $memoire->fill([
            'statut' => 'publie',
            'conforme_physique' => true,
            'motif_rejet' => null,
            'decide_par' => $bibliothecaireId,
            'decide_le' => now(),
        ]);
        $memoire->attribuerCote();
        $memoire->save();
    }
}
