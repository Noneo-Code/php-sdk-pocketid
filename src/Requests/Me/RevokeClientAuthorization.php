<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Me;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Revoke authorization for a client — `DELETE /api/users/me/authorized-clients/{clientId}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class RevokeClientAuthorization extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::DELETE;

    public function __construct(private readonly string $clientId)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/users/me/authorized-clients/'.rawurlencode($this->clientId);
    }
}
