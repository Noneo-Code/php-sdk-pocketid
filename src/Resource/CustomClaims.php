<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Dto\CustomClaimDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Requests\CustomClaims\ListCustomClaimSuggestions;
use Noneo\Sdk\PocketID\Requests\CustomClaims\SetUserCustomClaims;
use Noneo\Sdk\PocketID\Requests\CustomClaims\SetUserGroupCustomClaims;

/**
 * Section « CustomClaims » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class CustomClaims
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * Get custom claim suggestions.
     *
     * `GET /api/admin/custom-claims/suggestions`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @return array<array-key, mixed>
     */
    public function listCustomClaimSuggestions(): array
    {
        $response = $this->connector->send(new ListCustomClaimSuggestions());

        return ResponseDecoder::object($response);
    }

    /**
     * Update custom claims for a user group.
     *
     * `PUT /api/admin/custom-claims/user-group/{userGroupId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                     $userGroupId User Group ID
     * @param list<array<string, mixed>> $items
     *
     * @return list<CustomClaimDto>
     */
    public function setUserGroupCustomClaims(string $userGroupId, array $items): array
    {
        $response = $this->connector->send(new SetUserGroupCustomClaims(userGroupId: $userGroupId, items: $items));

        return array_map(CustomClaimDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Update custom claims for a user.
     *
     * `PUT /api/admin/custom-claims/user/{userId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                     $userId User ID
     * @param list<array<string, mixed>> $items
     *
     * @return list<CustomClaimDto>
     */
    public function setUserCustomClaims(string $userId, array $items): array
    {
        $response = $this->connector->send(new SetUserCustomClaims(userId: $userId, items: $items));

        return array_map(CustomClaimDto::fromArray(...), ResponseDecoder::items($response));
    }
}
