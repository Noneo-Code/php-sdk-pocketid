<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\CustomScopes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List the keys of all custom scopes — `GET /api/admin/custom-scopes/keys`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListCustomScopeKeys extends Request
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
        return '/api/admin/custom-scopes/keys';
    }
}
