<?php

use App\Models\Memoire;
use App\Models\Role;
use App\Models\User;
use App\Services\Plagiarism\TextExtractor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function plagiatUserWithRole(string $role): User
{
    $roleModel = Role::firstOrCreate(['nom' => $role]);
    $user = User::factory()->create();
    $user->roles()->attach($roleModel);

    return $user;
}

function plagiatCorpusText(): string
{
    return 'La gestion des mémoires universitaires représente un enjeu majeur pour les établissements d’enseignement supérieur. '
        .'La numérisation des archives permet de préserver les travaux des étudiants et de faciliter leur consultation. '
        .'Un circuit de validation clair garantit la qualité scientifique des documents publiés.';
}

function plagiatMemoire(array $attributes = []): Memoire
{
    return Memoire::query()->create([
        'titre' => 'Gestion des mémoires',
        'auteur' => 'A. Koffi',
        'annee' => '2020',
        'filiere' => 'GLSI',
        'texte' => plagiatCorpusText(),
        ...$attributes,
    ]);
}

beforeEach(function () {
    Storage::fake('local');
});

test('staff members open the plagiarism page in the administration layout', function (string $role) {
    $user = plagiatUserWithRole($role);

    $this->actingAs($user)
        ->get(route('plagiat.index'))
        ->assertOk()
        ->assertSee('Détection de plagiat');
})->with(['admin', 'chef_departement', 'bibliothecaire']);

test('a student opens the plagiarism page in the student space', function () {
    $student = plagiatUserWithRole('etudiant');

    $this->actingAs($student)
        ->get(route('plagiat.index'))
        ->assertOk()
        ->assertSee('Vérifier mon mémoire')
        ->assertSee('Retour à mon espace')
        ->assertSee('Analyser le mémoire');
});

test('the student dashboard links to the plagiarism test', function () {
    $student = plagiatUserWithRole('etudiant');

    $this->actingAs($student)
        ->get(route('etudiant.dashboard'))
        ->assertOk()
        ->assertSee('Lancer le test de plagiat');
});

test('guests are redirected to the login page', function () {
    $this->get(route('plagiat.index'))
        ->assertRedirect(route('login'));
});

test('a chunk of the submitted thesis can be uploaded', function () {
    $admin = plagiatUserWithRole('admin');
    $uploadId = (string) Str::uuid();

    $response = $this->actingAs($admin)->post(route('plagiat.upload'), [
        'upload_id' => $uploadId,
        'slot' => 'submitted',
        'index' => 0,
        'total' => 1,
        'chunk' => UploadedFile::fake()->createWithContent('chunk.part', str_repeat('x', 1024)),
    ], ['Accept' => 'application/json']);

    $response->assertOk()->assertJson(['received' => 0, 'total' => 1]);

    Storage::disk('local')->assertExists(
        "plagiat-uploads/{$admin->id}/{$uploadId}/submitted/0000.part",
    );
});

test('a student thesis is compared with the whole corpus and flags the copied thesis', function () {
    $student = plagiatUserWithRole('etudiant');
    $memoire = plagiatMemoire();
    $uploadId = (string) Str::uuid();

    Storage::disk('local')->put(
        "plagiat-uploads/{$student->id}/{$uploadId}/submitted/0000.part",
        str_repeat('%PDF-1.4 ', 300),
    );

    $this->mock(TextExtractor::class, function ($mock) {
        $mock->shouldReceive('extract')->once()->andReturn(plagiatCorpusText());
    });

    $response = $this->actingAs($student)->postJson(route('plagiat.analyze'), [
        'submitted_upload_id' => $uploadId,
        'submitted_total' => 1,
    ]);

    $response->assertOk()
        ->assertJsonPath('is_plagiarism', true)
        ->assertJsonPath('reference_documents', 1)
        ->assertJsonPath('sources.0.id', $memoire->id)
        ->assertJsonPath('sources.0.titre', 'Gestion des mémoires')
        ->assertJsonPath('sources.0.is_flagged', true)
        ->assertJsonPath('passages.0.source_id', $memoire->id);

    expect((float) $response->json('threshold'))->toBe(20.0);

    expect(Storage::disk('local')->directoryExists("plagiat-uploads/{$student->id}/{$uploadId}"))->toBeFalse();
});

test('an analysis without any corpus thesis is refused', function () {
    $student = plagiatUserWithRole('etudiant');
    $uploadId = (string) Str::uuid();

    Storage::disk('local')->put(
        "plagiat-uploads/{$student->id}/{$uploadId}/submitted/0000.part",
        str_repeat('%PDF-1.4 ', 300),
    );

    $this->mock(TextExtractor::class, function ($mock) {
        $mock->shouldReceive('extract')->once()->andReturn(plagiatCorpusText());
    });

    $this->actingAs($student)
        ->postJson(route('plagiat.analyze'), [
            'submitted_upload_id' => $uploadId,
            'submitted_total' => 1,
        ])
        ->assertStatus(422)
        ->assertJsonPath(
            'message',
            'Aucun mémoire de référence n’est enregistré : impossible de lancer la comparaison.',
        );
});

test('the analysis request requires the submitted upload', function () {
    $admin = plagiatUserWithRole('admin');

    $this->actingAs($admin)
        ->postJson(route('plagiat.analyze'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'submitted_upload_id',
            'submitted_total',
        ]);
});

test('a staff member adds a thesis to the comparison corpus', function (string $role) {
    $user = plagiatUserWithRole($role);
    $uploadId = (string) Str::uuid();

    Storage::disk('local')->put(
        "plagiat-uploads/{$user->id}/{$uploadId}/corpus/0000.part",
        str_repeat('%PDF-1.4 ', 300),
    );

    $this->mock(TextExtractor::class, function ($mock) {
        $mock->shouldReceive('extract')->once()->andReturn(plagiatCorpusText());
    });

    $response = $this->actingAs($user)->postJson(route('admin.memoires.store'), [
        'upload_id' => $uploadId,
        'total' => 1,
        'titre' => 'Gestion des mémoires',
        'auteur' => 'A. Koffi',
        'annee' => '2020',
        'filiere' => 'GLSI',
    ]);

    $response->assertCreated()
        ->assertJsonPath('memoire.titre', 'Gestion des mémoires');

    $this->assertDatabaseHas('memoires', [
        'titre' => 'Gestion des mémoires',
        'auteur' => 'A. Koffi',
        'texte' => plagiatCorpusText(),
    ]);

    Storage::disk('local')->assertExists("memoires/{$uploadId}.pdf");
})->with(['admin', 'chef_departement', 'bibliothecaire']);

test('a staff member opens the comparison corpus page', function (string $role) {
    $user = plagiatUserWithRole($role);
    plagiatMemoire();

    $this->actingAs($user)
        ->get(route('admin.memoires.index'))
        ->assertOk()
        ->assertSee('Base de comparaison')
        ->assertSee('Gestion des mémoires');
})->with(['admin', 'chef_departement', 'bibliothecaire']);

test('the sidebar links the librarian to the comparison corpus', function () {
    $librarian = plagiatUserWithRole('bibliothecaire');

    $this->actingAs($librarian)
        ->get(route('plagiat.index'))
        ->assertOk()
        ->assertSee(route('admin.memoires.index'));
});

test('a student cannot manage the comparison corpus', function () {
    $student = plagiatUserWithRole('etudiant');

    $this->actingAs($student)
        ->get(route('admin.memoires.index'))
        ->assertForbidden();

    $this->actingAs($student)
        ->postJson(route('admin.memoires.store'), [
            'upload_id' => (string) Str::uuid(),
            'total' => 1,
            'titre' => 'Tentative',
            'auteur' => 'Étudiant',
        ])
        ->assertForbidden();
});

test('an administrator removes a thesis from the comparison corpus', function () {
    $admin = plagiatUserWithRole('admin');
    $memoire = plagiatMemoire(['fichier' => 'memoires/ancien.pdf']);

    Storage::disk('local')->put('memoires/ancien.pdf', str_repeat('%PDF-1.4 ', 300));

    $this->actingAs($admin)
        ->deleteJson(route('admin.memoires.destroy', $memoire))
        ->assertOk();

    $this->assertDatabaseMissing('memoires', ['id' => $memoire->id]);
    Storage::disk('local')->assertMissing('memoires/ancien.pdf');
});
