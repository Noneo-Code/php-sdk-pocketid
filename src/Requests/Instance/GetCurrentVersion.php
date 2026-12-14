<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Instance;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get current deployed version of Pocket ID — `GET /api/version/current`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetCurrentVersion extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/version/current';
    }
}
