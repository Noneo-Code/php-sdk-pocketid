<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Concerns;

use Saloon\Http\Auth\NullAuthenticator;
use Saloon\Http\PendingRequest;

/**
 * La clé d'API ne part que là où elle sert.
 *
 * Chaque requête générée porte, dans sa constante `SECURITY`, les
 * authentifications que la spec lui reconnaît. Une liste vide désigne un
 * endpoint public — image de profil, logo, configuration publique,
 * documents `.well-known`, `/healthz` — : il est appelé sans l'en-tête
 * `X-API-Key`, qui n'a pas à circuler où il ne sert à rien.
 *
 * Le hook tourne avec les plugins, avant que Saloon n'applique
 * l'authentificateur du connecteur : le remplacer suffit.
 */
trait AuthenticatesPocketIDRequests
{
    public function bootAuthenticatesPocketIDRequests(PendingRequest $pendingRequest): void
    {
        $request = $pendingRequest->getRequest();
        $security = $request::class.'::SECURITY';

        if (defined($security) && [] === constant($security)) {
            $pendingRequest->authenticate(new NullAuthenticator());
        }
    }
}
