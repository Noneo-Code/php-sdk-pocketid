<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Concerns;

use GuzzleHttp\RequestOptions;
use Noneo\Sdk\PocketID\PocketID;

/**
 * Invariants de transport du SDK :
 *
 * - **Pas de redirection suivie.** L'API ne redirige pas ; suivre un 301
 *   rejouerait l'en-tête `X-API-Key` vers l'hôte annoncé par la réponse.
 * - **JSON demandé en priorité**, sans refuser le reste : quelques endpoints
 *   rendent une image ou une police (`profile-picture.png`, logos…).
 * - **User-Agent identifiant**, pour repérer nos appels dans les journaux de
 *   l'instance.
 */
trait SecuresPocketIDTransport
{
    /**
     * @return array<string, mixed>
     */
    protected function defaultConfig(): array
    {
        return [RequestOptions::ALLOW_REDIRECTS => false];
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultHeaders(): array
    {
        return [
            'Accept' => 'application/json, */*;q=0.8',
            'User-Agent' => 'noneo-sdk-pocketid/'.PocketID::VERSION,
        ];
    }
}
