<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\CustomScopes;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete a custom scope — `DELETE /api/admin/custom-scopes/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteCustomScope extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::DELETE;

    public function __construct(private readonly string $id)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/custom-scopes/'.rawurlencode($this->id);
    }
}
