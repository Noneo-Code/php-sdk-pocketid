<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApiKeys;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Revoke API key — `DELETE /api/api-keys/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class RevokeApiKey extends Request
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
        return '/api/api-keys/'.rawurlencode($this->id);
    }
}
