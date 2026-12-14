<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Instance;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get latest available version of Pocket ID — `GET /api/version/latest`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetLatestVersion extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : aucune.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = [];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/version/latest';
    }
}
