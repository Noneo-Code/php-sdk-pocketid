<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Clients;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete client — `DELETE /api/admin/clients/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteClient extends Request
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
        return '/api/admin/clients/'.rawurlencode($this->id);
    }
}
