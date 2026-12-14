<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Dto\SessionDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Requests\Sessions\ListUserSessions;
use Noneo\Sdk\PocketID\Requests\Sessions\RevokeUserSession;
use Noneo\Sdk\PocketID\Requests\Sessions\RevokeUserSessions;

/**
 * Section « Sessions » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Sessions
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List sessions of a user.
     *
     * `GET /api/admin/users/{id}/sessions`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User ID
     *
     * @return list<SessionDto>
     */
    public function listUserSessions(string $id): array
    {
        $response = $this->connector->send(new ListUserSessions(id: $id));

        return array_map(SessionDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Revoke all sessions of a user.
     *
     * `DELETE /api/admin/users/{id}/sessions`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User ID
     */
    public function revokeUserSessions(string $id): void
    {
        $this->connector->send(new RevokeUserSessions(id: $id));
    }

    /**
     * Revoke a session of a user.
     *
     * `DELETE /api/admin/users/{id}/sessions/{sessionId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id        User ID
     * @param string $sessionId Session ID
     */
    public function revokeUserSession(string $id, string $sessionId): void
    {
        $this->connector->send(new RevokeUserSession(id: $id, sessionId: $sessionId));
    }
}
