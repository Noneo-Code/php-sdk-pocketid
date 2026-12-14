<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get user groups — `GET /api/admin/users/{id}/groups`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListUserGroups extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function __construct(private readonly string $id)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/users/'.rawurlencode($this->id).'/groups';
    }
}
