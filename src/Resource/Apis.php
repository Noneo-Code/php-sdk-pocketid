<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\ApiClientAccessDto;
use Noneo\Sdk\PocketID\Dto\ApiClientDto;
use Noneo\Sdk\PocketID\Dto\ApiClientGrantDto;
use Noneo\Sdk\PocketID\Dto\ApiDto;
use Noneo\Sdk\PocketID\Dto\ClientApiGrantDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\Apis\CreateApi;
use Noneo\Sdk\PocketID\Requests\Apis\DeleteApi;
use Noneo\Sdk\PocketID\Requests\Apis\GetApi;
use Noneo\Sdk\PocketID\Requests\Apis\ListApiAssignableClients;
use Noneo\Sdk\PocketID\Requests\Apis\ListApiClients;
use Noneo\Sdk\PocketID\Requests\Apis\ListApis;
use Noneo\Sdk\PocketID\Requests\Apis\ListClientApis;
use Noneo\Sdk\PocketID\Requests\Apis\ListClientAssignableApis;
use Noneo\Sdk\PocketID\Requests\Apis\ReplaceApi;
use Noneo\Sdk\PocketID\Requests\Apis\RevokeApiClientAccess;
use Noneo\Sdk\PocketID\Requests\Apis\SetApiCimdAccess;
use Noneo\Sdk\PocketID\Requests\Apis\SetApiClientAccess;
use Noneo\Sdk\PocketID\Requests\Apis\SetApiPermissions;
use Noneo\Sdk\PocketID\Requests\Apis\UpdateApi;

/**
 * Section « Apis » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Apis
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List APIs a client may access.
     *
     * `GET /api/admin/api-access/{clientId}/apis`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $clientId Client ID
     *
     * @return list<ClientApiGrantDto>
     */
    public function listClientApis(string $clientId): array
    {
        $response = $this->connector->send(new ListClientApis(clientId: $clientId));

        return array_map(ClientApiGrantDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * List APIs a client can still be granted access to.
     *
     * `GET /api/admin/api-access/{clientId}/assignable-apis`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string      $clientId        Client ID
     * @param string|null $search          Search term to filter APIs by name or resource
     * @param int|null    $paginationPage  Page number for pagination
     * @param int|null    $paginationLimit Number of items per page
     * @param string|null $sortColumn      Column to sort by (valeurs : audience, createdAt, name, resource)
     * @param string|null $sortDirection   Sort direction (valeurs : asc, desc)
     *
     * @return Page<ApiDto>
     */
    public function listClientAssignableApis(
        string $clientId,
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
    ): Page {
        $response = $this->connector->send(new ListClientAssignableApis(
            clientId: $clientId,
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
        ));

        return ResponseDecoder::page($response, ApiDto::fromArray(...));
    }

    /**
     * List APIs.
     *
     * `GET /api/admin/apis`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $search          Search term to filter APIs by name or resource
     * @param int|null    $paginationPage  Page number for pagination
     * @param int|null    $paginationLimit Number of items per page
     * @param string|null $sortColumn      Column to sort by (valeurs : audience, createdAt, name, resource)
     * @param string|null $sortDirection   Sort direction (valeurs : asc, desc)
     *
     * @return Page<ApiDto>
     */
    public function listApis(
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
    ): Page {
        $response = $this->connector->send(new ListApis(
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
        ));

        return ResponseDecoder::page($response, ApiDto::fromArray(...));
    }

    /**
     * Create API.
     *
     * `POST /api/admin/apis`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function createApi(string $name, string $resource): ApiDto
    {
        $response = $this->connector->send(new CreateApi(name: $name, resource: $resource));

        return ApiDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Get API by ID.
     *
     * `GET /api/admin/apis/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id API ID
     */
    public function getApi(string $id): ApiDto
    {
        $response = $this->connector->send(new GetApi(id: $id));

        return ApiDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update API.
     *
     * `PUT /api/admin/apis/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string      $id                    API ID
     * @param string|null $accessTokenSigningAlg valeurs : RS256, PS256, ES256, ES384, ML-DSA-65, ML-DSA-87
     */
    public function replaceApi(
        string $id,
        string $name,
        #[\SensitiveParameter] ?string $accessTokenSigningAlg = null,
    ): ApiDto {
        $response = $this->connector->send(new ReplaceApi(
            id: $id,
            name: $name,
            accessTokenSigningAlg: $accessTokenSigningAlg,
        ));

        return ApiDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update API.
     *
     * `PATCH /api/admin/apis/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string      $id                    API ID
     * @param string|null $accessTokenSigningAlg valeurs : RS256, PS256, ES256, ES384, ML-DSA-65, ML-DSA-87
     */
    public function updateApi(
        string $id,
        #[\SensitiveParameter] ?string $accessTokenSigningAlg = null,
        ?string $name = null,
    ): ApiDto {
        $response = $this->connector->send(new UpdateApi(
            id: $id,
            accessTokenSigningAlg: $accessTokenSigningAlg,
            name: $name,
        ));

        return ApiDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete API.
     *
     * `DELETE /api/admin/apis/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id API ID
     */
    public function deleteApi(string $id): void
    {
        $this->connector->send(new DeleteApi(id: $id));
    }

    /**
     * List clients that can still be granted access to an API.
     *
     * `GET /api/admin/apis/{id}/assignable-clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string            $id                                         API ID
     * @param string|null       $search                                     Search term to filter clients by name
     * @param int|null          $paginationPage                             Page number for pagination
     * @param int|null          $paginationLimit                            Number of items per page
     * @param string|null       $sortColumn                                 Column to sort by (valeurs : clientType, createdAt, disabled, isGroupRestricted, name, pkceEnabled, pkceSupported, requiresPushedAuthorizationRequests, requiresReauthentication, skipConsent)
     * @param string|null       $sortDirection                              Sort direction (valeurs : asc, desc)
     * @param list<string>|null $filtersClientType                          Only items whose clientType is one of these values
     * @param list<bool>|null   $filtersDisabled                            Only items whose disabled is one of these values
     * @param list<bool>|null   $filtersIsGroupRestricted                   Only items whose isGroupRestricted is one of these values
     * @param list<bool>|null   $filtersPkceEnabled                         Only items whose pkceEnabled is one of these values
     * @param list<bool>|null   $filtersPkceSupported                       Only items whose pkceSupported is one of these values
     * @param list<bool>|null   $filtersRequiresPushedAuthorizationRequests Only items whose requiresPushedAuthorizationRequests is one of these values
     * @param list<bool>|null   $filtersRequiresReauthentication            Only items whose requiresReauthentication is one of these values
     * @param list<bool>|null   $filtersSkipConsent                         Only items whose skipConsent is one of these values
     *
     * @return Page<ApiClientDto>
     */
    public function listApiAssignableClients(
        string $id,
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?array $filtersClientType = null,
        ?array $filtersDisabled = null,
        ?array $filtersIsGroupRestricted = null,
        ?array $filtersPkceEnabled = null,
        ?array $filtersPkceSupported = null,
        ?array $filtersRequiresPushedAuthorizationRequests = null,
        ?array $filtersRequiresReauthentication = null,
        ?array $filtersSkipConsent = null,
    ): Page {
        $response = $this->connector->send(new ListApiAssignableClients(
            id: $id,
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersClientType: $filtersClientType,
            filtersDisabled: $filtersDisabled,
            filtersIsGroupRestricted: $filtersIsGroupRestricted,
            filtersPkceEnabled: $filtersPkceEnabled,
            filtersPkceSupported: $filtersPkceSupported,
            filtersRequiresPushedAuthorizationRequests: $filtersRequiresPushedAuthorizationRequests,
            filtersRequiresReauthentication: $filtersRequiresReauthentication,
            filtersSkipConsent: $filtersSkipConsent,
        ));

        return ResponseDecoder::page($response, ApiClientDto::fromArray(...));
    }

    /**
     * Update metadata document client access.
     *
     * `PUT /api/admin/apis/{id}/cimd-access`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                  $id            API ID
     * @param list<string>|Clear|null $permissionIds
     */
    public function setApiCimdAccess(
        string $id,
        ?bool $enabled = null,
        array|Clear|null $permissionIds = null,
    ): ApiDto {
        $response = $this->connector->send(new SetApiCimdAccess(
            id: $id,
            enabled: $enabled,
            permissionIds: $permissionIds,
        ));

        return ApiDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * List clients with access to an API.
     *
     * `GET /api/admin/apis/{id}/clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string            $id                                         API ID
     * @param string|null       $search                                     Search term to filter clients by name
     * @param int|null          $paginationPage                             Page number for pagination
     * @param int|null          $paginationLimit                            Number of items per page
     * @param string|null       $sortColumn                                 Column to sort by (valeurs : clientType, createdAt, disabled, isGroupRestricted, name, pkceEnabled, pkceSupported, requiresPushedAuthorizationRequests, requiresReauthentication, skipConsent)
     * @param string|null       $sortDirection                              Sort direction (valeurs : asc, desc)
     * @param list<string>|null $filtersClientType                          Only items whose clientType is one of these values
     * @param list<bool>|null   $filtersDisabled                            Only items whose disabled is one of these values
     * @param list<bool>|null   $filtersIsGroupRestricted                   Only items whose isGroupRestricted is one of these values
     * @param list<bool>|null   $filtersPkceEnabled                         Only items whose pkceEnabled is one of these values
     * @param list<bool>|null   $filtersPkceSupported                       Only items whose pkceSupported is one of these values
     * @param list<bool>|null   $filtersRequiresPushedAuthorizationRequests Only items whose requiresPushedAuthorizationRequests is one of these values
     * @param list<bool>|null   $filtersRequiresReauthentication            Only items whose requiresReauthentication is one of these values
     * @param list<bool>|null   $filtersSkipConsent                         Only items whose skipConsent is one of these values
     *
     * @return Page<ApiClientAccessDto>
     */
    public function listApiClients(
        string $id,
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?array $filtersClientType = null,
        ?array $filtersDisabled = null,
        ?array $filtersIsGroupRestricted = null,
        ?array $filtersPkceEnabled = null,
        ?array $filtersPkceSupported = null,
        ?array $filtersRequiresPushedAuthorizationRequests = null,
        ?array $filtersRequiresReauthentication = null,
        ?array $filtersSkipConsent = null,
    ): Page {
        $response = $this->connector->send(new ListApiClients(
            id: $id,
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersClientType: $filtersClientType,
            filtersDisabled: $filtersDisabled,
            filtersIsGroupRestricted: $filtersIsGroupRestricted,
            filtersPkceEnabled: $filtersPkceEnabled,
            filtersPkceSupported: $filtersPkceSupported,
            filtersRequiresPushedAuthorizationRequests: $filtersRequiresPushedAuthorizationRequests,
            filtersRequiresReauthentication: $filtersRequiresReauthentication,
            filtersSkipConsent: $filtersSkipConsent,
        ));

        return ResponseDecoder::page($response, ApiClientAccessDto::fromArray(...));
    }

    /**
     * Update a client's access to an API.
     *
     * `PUT /api/admin/apis/{id}/clients/{clientId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                  $id                         API ID
     * @param string                  $clientId                   Client ID
     * @param list<string>|Clear|null $clientPermissionIds
     * @param list<string>|Clear|null $userDelegatedPermissionIds
     */
    public function setApiClientAccess(
        string $id,
        string $clientId,
        ?bool $clientAccess = null,
        array|Clear|null $clientPermissionIds = null,
        ?bool $userDelegatedAccess = null,
        array|Clear|null $userDelegatedPermissionIds = null,
    ): ApiClientGrantDto {
        $response = $this->connector->send(new SetApiClientAccess(
            id: $id,
            clientId: $clientId,
            clientAccess: $clientAccess,
            clientPermissionIds: $clientPermissionIds,
            userDelegatedAccess: $userDelegatedAccess,
            userDelegatedPermissionIds: $userDelegatedPermissionIds,
        ));

        return ApiClientGrantDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Revoke a client's access to an API.
     *
     * `DELETE /api/admin/apis/{id}/clients/{clientId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id       API ID
     * @param string $clientId Client ID
     */
    public function revokeApiClientAccess(string $id, string $clientId): void
    {
        $this->connector->send(new RevokeApiClientAccess(id: $id, clientId: $clientId));
    }

    /**
     * Update API permissions.
     *
     * `PUT /api/admin/apis/{id}/permissions`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                                $id          API ID
     * @param list<array<string, mixed>>|Clear|null $permissions
     */
    public function setApiPermissions(string $id, array|Clear|null $permissions = null): ApiDto
    {
        $response = $this->connector->send(new SetApiPermissions(id: $id, permissions: $permissions));

        return ApiDto::fromArray(ResponseDecoder::object($response));
    }
}
