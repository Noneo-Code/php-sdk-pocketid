<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\ClaimMappingPolicyDto;
use Noneo\Sdk\PocketID\Dto\ClaimMappingPolicyMetadataDto;
use Noneo\Sdk\PocketID\Dto\ClaimMappingsPreviewDto;
use Noneo\Sdk\PocketID\Dto\ClientMetaDataDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\AssignClientToClaimMappingPolicy;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\CreateClaimMappingPolicy;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\DeleteClaimMappingPolicy;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\DetachClientFromClaimMappingPolicy;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\GetClaimMappingPolicy;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\ListClaimMappingPolicies;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\ListClaimMappingPolicyAssignableClients;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\ListClaimMappingPolicyClients;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\PreviewClaimMappings;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\ReplaceClaimMappingPolicy;
use Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies\UpdateClaimMappingPolicy;

/**
 * Section « ClaimMappingPolicies » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class ClaimMappingPolicies
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List claim mapping policies.
     *
     * `GET /api/admin/claim-mapping-policies`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $search          Search term to filter claim mapping policies by name
     * @param int|null    $paginationPage  Page number for pagination
     * @param int|null    $paginationLimit Number of items per page
     * @param string|null $sortColumn      Column to sort by (valeurs : createdAt, isDefault, name)
     * @param string|null $sortDirection   Sort direction (valeurs : asc, desc)
     *
     * @return Page<ClaimMappingPolicyMetadataDto>
     */
    public function listClaimMappingPolicies(
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
    ): Page {
        $response = $this->connector->send(new ListClaimMappingPolicies(
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
        ));

        return ResponseDecoder::page($response, ClaimMappingPolicyMetadataDto::fromArray(...));
    }

    /**
     * Create claim mapping policy.
     *
     * `POST /api/admin/claim-mapping-policies`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<array<string, mixed>>|Clear|null $claimMappings
     */
    public function createClaimMappingPolicy(
        string $name,
        ?int $claimCount = null,
        array|Clear|null $claimMappings = null,
        ?int $clientCount = null,
        \DateTimeInterface|string|null $createdAt = null,
        ?string $id = null,
        ?bool $isDefault = null,
    ): ClaimMappingPolicyDto {
        $response = $this->connector->send(new CreateClaimMappingPolicy(
            name: $name,
            claimCount: $claimCount,
            claimMappings: $claimMappings,
            clientCount: $clientCount,
            createdAt: $createdAt,
            id: $id,
            isDefault: $isDefault,
        ));

        return ClaimMappingPolicyDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Preview claim mappings.
     *
     * `POST /api/admin/claim-mapping-policies/preview`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<array<string, mixed>>|Clear|null $claimMappings
     * @param list<string>|Clear|null               $scopes
     */
    public function previewClaimMappings(
        string $userId,
        array|Clear|null $claimMappings = null,
        array|Clear|null $scopes = null,
    ): ClaimMappingsPreviewDto {
        $response = $this->connector->send(new PreviewClaimMappings(
            userId: $userId,
            claimMappings: $claimMappings,
            scopes: $scopes,
        ));

        return ClaimMappingsPreviewDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Get a claim mapping policy.
     *
     * `GET /api/admin/claim-mapping-policies/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Claim mapping policy ID
     */
    public function getClaimMappingPolicy(string $id): ClaimMappingPolicyDto
    {
        $response = $this->connector->send(new GetClaimMappingPolicy(id: $id));

        return ClaimMappingPolicyDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update a claim mapping policy.
     *
     * `PUT /api/admin/claim-mapping-policies/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                                $id            Claim mapping policy ID
     * @param list<array<string, mixed>>|Clear|null $claimMappings
     */
    public function replaceClaimMappingPolicy(
        string $id,
        string $name,
        ?int $claimCount = null,
        array|Clear|null $claimMappings = null,
        ?int $clientCount = null,
        \DateTimeInterface|string|null $createdAt = null,
        ?string $bodyId = null,
        ?bool $isDefault = null,
    ): ClaimMappingPolicyDto {
        $response = $this->connector->send(new ReplaceClaimMappingPolicy(
            id: $id,
            name: $name,
            claimCount: $claimCount,
            claimMappings: $claimMappings,
            clientCount: $clientCount,
            createdAt: $createdAt,
            bodyId: $bodyId,
            isDefault: $isDefault,
        ));

        return ClaimMappingPolicyDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update a claim mapping policy.
     *
     * `PATCH /api/admin/claim-mapping-policies/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                                $id            Claim mapping policy ID
     * @param list<array<string, mixed>>|Clear|null $claimMappings
     */
    public function updateClaimMappingPolicy(
        string $id,
        ?int $claimCount = null,
        array|Clear|null $claimMappings = null,
        ?int $clientCount = null,
        \DateTimeInterface|string|null $createdAt = null,
        ?string $bodyId = null,
        ?bool $isDefault = null,
        ?string $name = null,
    ): ClaimMappingPolicyDto {
        $response = $this->connector->send(new UpdateClaimMappingPolicy(
            id: $id,
            claimCount: $claimCount,
            claimMappings: $claimMappings,
            clientCount: $clientCount,
            createdAt: $createdAt,
            bodyId: $bodyId,
            isDefault: $isDefault,
            name: $name,
        ));

        return ClaimMappingPolicyDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete a claim mapping policy.
     *
     * `DELETE /api/admin/claim-mapping-policies/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Claim mapping policy ID
     */
    public function deleteClaimMappingPolicy(string $id): void
    {
        $this->connector->send(new DeleteClaimMappingPolicy(id: $id));
    }

    /**
     * List clients that can still be assigned to a claim mapping policy.
     *
     * `GET /api/admin/claim-mapping-policies/{id}/assignable-clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string            $id                                         Claim mapping policy ID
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
     * @return Page<ClientMetaDataDto>
     */
    public function listClaimMappingPolicyAssignableClients(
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
        $response = $this->connector->send(new ListClaimMappingPolicyAssignableClients(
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

        return ResponseDecoder::page($response, ClientMetaDataDto::fromArray(...));
    }

    /**
     * List clients using a claim mapping policy.
     *
     * `GET /api/admin/claim-mapping-policies/{id}/clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string            $id                                         Claim mapping policy ID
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
     * @return Page<ClientMetaDataDto>
     */
    public function listClaimMappingPolicyClients(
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
        $response = $this->connector->send(new ListClaimMappingPolicyClients(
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

        return ResponseDecoder::page($response, ClientMetaDataDto::fromArray(...));
    }

    /**
     * Assign a client to a claim mapping policy.
     *
     * `POST /api/admin/claim-mapping-policies/{id}/clients/{clientId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id       Claim mapping policy ID
     * @param string $clientId Client ID
     */
    public function assignClientToClaimMappingPolicy(string $id, string $clientId): void
    {
        $this->connector->send(new AssignClientToClaimMappingPolicy(id: $id, clientId: $clientId));
    }

    /**
     * Detach a client from a claim mapping policy.
     *
     * `DELETE /api/admin/claim-mapping-policies/{id}/clients/{clientId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id       Claim mapping policy ID
     * @param string $clientId Client ID
     */
    public function detachClientFromClaimMappingPolicy(string $id, string $clientId): void
    {
        $this->connector->send(new DetachClientFromClaimMappingPolicy(id: $id, clientId: $clientId));
    }
}
