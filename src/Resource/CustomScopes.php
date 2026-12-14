<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\CustomScopeDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\CustomScopes\CreateCustomScope;
use Noneo\Sdk\PocketID\Requests\CustomScopes\DeleteCustomScope;
use Noneo\Sdk\PocketID\Requests\CustomScopes\ListCustomScopeKeys;
use Noneo\Sdk\PocketID\Requests\CustomScopes\ListCustomScopes;
use Noneo\Sdk\PocketID\Requests\CustomScopes\ReplaceCustomScope;
use Noneo\Sdk\PocketID\Requests\CustomScopes\UpdateCustomScope;

/**
 * Section « CustomScopes » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class CustomScopes
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List custom scopes.
     *
     * `GET /api/admin/custom-scopes`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $search          Search term to filter scopes by key or name
     * @param int|null    $paginationPage  Page number for pagination
     * @param int|null    $paginationLimit Number of items per page
     * @param string|null $sortColumn      Column to sort by (valeurs : createdAt, key, name)
     * @param string|null $sortDirection   Sort direction (valeurs : asc, desc)
     *
     * @return Page<CustomScopeDto>
     */
    public function listCustomScopes(
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
    ): Page {
        $response = $this->connector->send(new ListCustomScopes(
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
        ));

        return ResponseDecoder::page($response, CustomScopeDto::fromArray(...));
    }

    /**
     * Create a custom scope.
     *
     * `POST /api/admin/custom-scopes`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<string>|Clear|null $policies
     */
    public function createCustomScope(
        string $description,
        string $key,
        string $name,
        \DateTimeInterface|string|null $createdAt = null,
        ?string $icon = null,
        ?string $id = null,
        array|Clear|null $policies = null,
    ): CustomScopeDto {
        $response = $this->connector->send(new CreateCustomScope(
            description: $description,
            key: $key,
            name: $name,
            createdAt: $createdAt,
            icon: $icon,
            id: $id,
            policies: $policies,
        ));

        return CustomScopeDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * List the keys of all custom scopes.
     *
     * `GET /api/admin/custom-scopes/keys`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @return array<array-key, mixed>
     */
    public function listCustomScopeKeys(): array
    {
        $response = $this->connector->send(new ListCustomScopeKeys());

        return ResponseDecoder::object($response);
    }

    /**
     * Update a custom scope.
     *
     * `PUT /api/admin/custom-scopes/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                  $id       Custom scope ID
     * @param list<string>|Clear|null $policies
     */
    public function replaceCustomScope(
        string $id,
        string $description,
        string $key,
        string $name,
        \DateTimeInterface|string|null $createdAt = null,
        ?string $icon = null,
        ?string $bodyId = null,
        array|Clear|null $policies = null,
    ): CustomScopeDto {
        $response = $this->connector->send(new ReplaceCustomScope(
            id: $id,
            description: $description,
            key: $key,
            name: $name,
            createdAt: $createdAt,
            icon: $icon,
            bodyId: $bodyId,
            policies: $policies,
        ));

        return CustomScopeDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update a custom scope.
     *
     * `PATCH /api/admin/custom-scopes/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                  $id       Custom scope ID
     * @param list<string>|Clear|null $policies
     */
    public function updateCustomScope(
        string $id,
        \DateTimeInterface|string|null $createdAt = null,
        ?string $description = null,
        ?string $icon = null,
        ?string $bodyId = null,
        ?string $key = null,
        ?string $name = null,
        array|Clear|null $policies = null,
    ): CustomScopeDto {
        $response = $this->connector->send(new UpdateCustomScope(
            id: $id,
            createdAt: $createdAt,
            description: $description,
            icon: $icon,
            bodyId: $bodyId,
            key: $key,
            name: $name,
            policies: $policies,
        ));

        return CustomScopeDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete a custom scope.
     *
     * `DELETE /api/admin/custom-scopes/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Custom scope ID
     */
    public function deleteCustomScope(string $id): void
    {
        $this->connector->send(new DeleteCustomScope(id: $id));
    }
}
