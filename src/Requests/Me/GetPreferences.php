<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Me;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get current user preferences — `GET /api/users/me/preferences`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetPreferences extends Request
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
        return '/api/users/me/preferences';
    }
}
