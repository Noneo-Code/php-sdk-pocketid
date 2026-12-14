<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Dto\ApiKeyDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\ApiKeys\ListApiKeys;
use Noneo\Sdk\PocketID\Requests\ApiKeys\RevokeApiKey;

/**
 * Section « ApiKeys » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class ApiKeys
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List API keys.
     *
     * `GET /api/api-keys`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param int|null    $paginationPage  Page number for pagination
     * @param int|null    $paginationLimit Number of items per page
     * @param string|null $sortColumn      Column to sort by (valeurs : createdAt, expiresAt, lastUsedAt, name)
     * @param string|null $sortDirection   Sort direction (valeurs : asc, desc)
     *
     * @return Page<ApiKeyDto>
     */
    public function listApiKeys(
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
    ): Page {
        $response = $this->connector->send(new ListApiKeys(
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
        ));

        return ResponseDecoder::page($response, ApiKeyDto::fromArray(...));
    }

    /**
     * Revoke API key.
     *
     * `DELETE /api/api-keys/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id API Key ID
     */
    public function revokeApiKey(string $id): void
    {
        $this->connector->send(new RevokeApiKey(id: $id));
    }
}
