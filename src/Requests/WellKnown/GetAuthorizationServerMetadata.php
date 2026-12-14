<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\WellKnown;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get OAuth 2.0 authorization server metadata — `GET /.well-known/oauth-authorization-server`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetAuthorizationServerMetadata extends Request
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
        return '/.well-known/oauth-authorization-server';
    }
}
