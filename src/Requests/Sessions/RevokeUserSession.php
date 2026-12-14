<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Sessions;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Revoke a session of a user — `DELETE /api/admin/users/{id}/sessions/{sessionId}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class RevokeUserSession extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
        private readonly string $sessionId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/users/'.rawurlencode($this->id).'/sessions/'.rawurlencode($this->sessionId);
    }
}
