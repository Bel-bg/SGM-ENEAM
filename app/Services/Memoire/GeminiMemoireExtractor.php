<?php

namespace App\Services\Memoire;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiMemoireExtractor
{
    /**
     * Détecte automatiquement les informations d'un mémoire (résumé exact, titre, auteurs,
     * mots-clés, encadreur, année, filière) à partir des 10 premières pages via Gemini.
     *
     * @return array{titre: ?string, auteur: ?string, mots_cles: ?string, encadreur_nom: ?string, annee: ?string, filiere: ?string, resume: string}
     *
     * @throws RuntimeException si la clé est absente, si Gemini échoue ou si aucun résumé n'est trouvé.
     */
    public function extract(string $firstPagesText): array
    {
        $apiKey = trim((string) config('services.gemini.key'));
        if ($apiKey === '') {
            throw new RuntimeException(
                'La clé API Gemini (GEMINI_API_KEY) n’est pas configurée. Veuillez la renseigner dans le fichier .env.'
            );
        }

        $text = trim($firstPagesText);
        if ($text === '') {
            throw new RuntimeException(
                'Aucun texte n’a pu être extrait des 10 premières pages du mémoire.'
            );
        }

        $model = trim((string) config('services.gemini.model', 'gemini-3.5-flash-lite'));
        $baseUrl = rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/');
        $timeout = max(5, (int) config('services.gemini.timeout', 30));

        $generationConfig = [
            'responseMimeType' => 'application/json',
            'responseSchema' => [
                'type' => 'OBJECT',
                'properties' => [
                    'found_resume' => ['type' => 'BOOLEAN'],
                    'resume' => ['type' => 'STRING', 'nullable' => true],
                    'titre' => ['type' => 'STRING', 'nullable' => true],
                    'auteur' => ['type' => 'STRING', 'nullable' => true],
                    'mots_cles' => ['type' => 'STRING', 'nullable' => true],
                    'encadreur_nom' => ['type' => 'STRING', 'nullable' => true],
                    'annee' => ['type' => 'STRING', 'nullable' => true],
                    'filiere' => ['type' => 'STRING', 'nullable' => true],
                    'reason' => ['type' => 'STRING', 'nullable' => true],
                ],
                'required' => ['found_resume'],
            ],
        ];

        if (str_starts_with($model, 'gemini-3')) {
            $generationConfig['thinkingConfig'] = [
                'thinkingLevel' => 'MINIMAL',
            ];
        } else {
            $generationConfig['temperature'] = 0.0;
        }

        try {
            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout($timeout)
                ->post("{$baseUrl}/models/{$model}:generateContent", [
                    'systemInstruction' => [
                        'parts' => [
                            [
                                'text' => $this->systemInstruction(),
                            ],
                        ],
                    ],
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                [
                                    'text' => "Voici le texte brut extrait des 10 premières pages du mémoire :\n\n".$text,
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => $generationConfig,
                ]);
        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Impossible de joindre le service Gemini pour analyser le mémoire. Réessayez dans quelques instants.',
                0,
                $exception
            );
        }

        if (! $response->successful()) {
            $status = $response->status();

            if (in_array($status, [401, 403], true)) {
                throw new RuntimeException(
                    'La clé API Gemini a été refusée ou n’est pas autorisée (HTTP '.$status.'). Vérifiez GEMINI_API_KEY.'
                );
            }

            if ($status === 429) {
                throw new RuntimeException(
                    'Le quota de l’API Gemini est temporairement atteint. Veuillez patienter avant de réessayer.'
                );
            }

            $detail = trim((string) $response->json('error.message', ''));
            $suffix = $detail !== '' ? ' : '.$detail : '';

            throw new RuntimeException(
                'Erreur lors de l’analyse du mémoire par Gemini (HTTP '.$status.')'.$suffix
            );
        }

        $rawContent = $response->json('candidates.0.content.parts.0.text');
        if (! is_string($rawContent) || trim($rawContent) === '') {
            throw new RuntimeException(
                'Gemini n’a renvoyé aucune réponse exploitable pour l’analyse du mémoire.'
            );
        }

        $payload = json_decode($rawContent, true);
        if (! is_array($payload)) {
            throw new RuntimeException(
                'La réponse renvoyée par Gemini n’est pas au format JSON attendu.'
            );
        }

        $found = (bool) ($payload['found_resume'] ?? false);
        $resume = $this->nettoyer($payload['resume'] ?? null) ?? '';

        if (! $found || $resume === '') {
            $reason = $this->nettoyer($payload['reason'] ?? null) ?? '';
            throw new RuntimeException(
                $reason !== ''
                    ? $reason
                    : 'Aucun résumé n’a été détecté dans les 10 premières pages du mémoire.'
            );
        }

        return [
            'titre' => $this->champ($payload, 'titre'),
            'auteur' => $this->champ($payload, 'auteur'),
            'mots_cles' => $this->champ($payload, 'mots_cles'),
            'encadreur_nom' => $this->champ($payload, 'encadreur_nom'),
            'annee' => $this->champ($payload, 'annee'),
            'filiere' => $this->champ($payload, 'filiere'),
            'resume' => $resume,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function champ(array $payload, string $cle): ?string
    {
        return $this->nettoyer($payload[$cle] ?? null);
    }

    private function nettoyer(mixed $valeur): ?string
    {
        if (! is_string($valeur) && ! is_numeric($valeur)) {
            return null;
        }

        $texte = trim((string) $valeur);
        if ($texte === '') {
            return null;
        }

        if (! mb_check_encoding($texte, 'UTF-8')) {
            $texte = mb_convert_encoding($texte, 'UTF-8', 'UTF-8');
        }

        $texte = trim($texte);

        return $texte !== '' ? $texte : null;
    }

    private function systemInstruction(): string
    {
        return <<<'PROMPT'
Tu es un extracteur strict de métadonnées de mémoire universitaire.
On te fournit le texte brut extrait des 10 premières pages d'un mémoire (page de garde, pages liminaires, résumé inclus).
Ta tâche comporte deux parties.

PARTIE 1 — RÉSUMÉ (TEXTE EXACT) :
Détecte la section « Résumé » (intitulée par exemple « Résumé », « RÉSUMÉ », « Résumé : », ou « Abstract » si le mémoire est en anglais) et retourne son contenu TEXTUEL EXACT, mot pour mot, tel qu'il figure dans le document.
RÈGLES ABSOLUES :
1. NE CRÉE JAMAIS un nouveau résumé et NE SYNTHÉTISE JAMAIS le mémoire.
2. NE REFORMULE PAS et n'ajoute aucun mot. Retourne uniquement le texte exact du résumé (sans inclure le titre « Résumé » ni les marqueurs « --- Page X --- »).
3. Tu peux uniquement recoller les mots coupés ou supprimer les sauts de ligne artificiels causés par l'extraction PDF, sans modifier les mots ni la ponctuation.
4. Si aucune section « Résumé » (ou équivalent explicite) n'existe dans ces 10 premières pages, mets obligatoirement "found_resume" à false, "resume" à null, et explique brièvement dans "reason" qu'aucun résumé n'a été trouvé dans les 10 premières pages du document.

PARTIE 2 — MÉTADONNÉES :
Extrais les informations présentes dans le document, sans jamais les inventer ni les compléter :
- "titre" : le titre exact du mémoire tel qu'il apparaît (page de garde ou en-tête).
- "auteur" : le ou les noms complets des étudiants/auteurs, séparés par des virgules s'ils sont plusieurs.
- "mots_cles" : les mots-clés du mémoire s'ils sont indiqués (section « Mots-clés », « Mots clés » ou équivalent), séparés par des virgules.
- "encadreur_nom" : le nom (et titre éventuel) du directeur/encadreur/maître de mémoire.
- "annee" : l'année de soutenance ou l'année académique telle qu'indiquée (ex. « 2021-2022 » ou « 2021 »).
- "filiere" : la filière, le département ou l'option indiqués dans le document.
Si une information est absente ou illisible, mets sa valeur à null. N'invente rien.
PROMPT;
    }
}
