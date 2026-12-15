<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\AuthorizedClientDto;
use Noneo\Sdk\PocketID\Dto\ClientCreatedDto;
use Noneo\Sdk\PocketID\Dto\ClientPreviewDto;
use Noneo\Sdk\PocketID\Dto\ClientSecretCreatedDto;
use Noneo\Sdk\PocketID\Dto\ClientSecretDto;
use Noneo\Sdk\PocketID\Dto\ClientWithAllowedGroupsDto;
use Noneo\Sdk\PocketID\Dto\ClientWithAllowedUserGroupsDto;
use Noneo\Sdk\PocketID\Dto\LogoPresetDto;
use Noneo\Sdk\PocketID\Dto\UserGroupDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\Clients\CreateClient;
use Noneo\Sdk\PocketID\Requests\Clients\CreateClientSecret;
use Noneo\Sdk\PocketID\Requests\Clients\DeleteClient;
use Noneo\Sdk\PocketID\Requests\Clients\DeleteClientLogo;
use Noneo\Sdk\PocketID\Requests\Clients\DeleteClientSecret;
use Noneo\Sdk\PocketID\Requests\Clients\GetClient;
use Noneo\Sdk\PocketID\Requests\Clients\GetClientLogo;
use Noneo\Sdk\PocketID\Requests\Clients\ListClients;
use Noneo\Sdk\PocketID\Requests\Clients\ListClientSecrets;
use Noneo\Sdk\PocketID\Requests\Clients\ListUserAuthorizedClients;
use Noneo\Sdk\PocketID\Requests\Clients\PreviewClientData;
use Noneo\Sdk\PocketID\Requests\Clients\RefreshClientMetadataDocument;
use Noneo\Sdk\PocketID\Requests\Clients\ReplaceClient;
use Noneo\Sdk\PocketID\Requests\Clients\SearchLogoPresets;
use Noneo\Sdk\PocketID\Requests\Clients\SetClientAllowedUserGroups;
use Noneo\Sdk\PocketID\Requests\Clients\SetUserGroupAllowedClients;
use Noneo\Sdk\PocketID\Requests\Clients\UpdateClient;
use Noneo\Sdk\PocketID\Requests\Clients\UpdateClientLogo;

/**
 * Section « Clients » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Clients
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List clients.
     *
     * `GET /api/admin/clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null       $search                                     Search term to filter clients by name
     * @param int|null          $paginationPage                             Page number for pagination
     * @param int|null          $paginationLimit                            Number of items per page
     * @param string|null       $sortColumn                                 Column to sort by (valeurs : allowedUserGroups, clientType, createdAt, disabled, isGroupRestricted, name, pkceEnabled, pkceSupported, requiresPushedAuthorizationRequests, requiresReauthentication, skipConsent)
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
     * @return Page<ClientWithAllowedGroupsDto>
     */
    public function listClients(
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
        $response = $this->connector->send(new ListClients(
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

        return ResponseDecoder::page($response, ClientWithAllowedGroupsDto::fromArray(...));
    }

    /**
     * Create client.
     *
     * `POST /api/admin/clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<string>|Clear|null   $callbackURLs
     * @param array<string, mixed>|null $credentials
     * @param list<string>|Clear|null   $logoutCallbackURLs
     * @param string|null               $tokenSigningAlg    valeurs : RS256, PS256, ES256, ES384, ML-DSA-65, ML-DSA-87
     */
    public function createClient(
        string $name,
        #[\SensitiveParameter] ?int $accessTokenDurationMinutes = null,
        ?string $backchannelLogoutURL = null,
        array|Clear|null $callbackURLs = null,
        ?string $claimMappingPolicyId = null,
        #[\SensitiveParameter] ?array $credentials = null,
        string|Clear|null $darkLogoUrl = null,
        bool|Clear|null $deviceCodeEnabled = null,
        ?bool $disabled = null,
        ?bool $hasDarkLogo = null,
        ?bool $hasLogo = null,
        ?string $id = null,
        ?bool $isGroupRestricted = null,
        ?bool $isPublic = null,
        string|Clear|null $launchURL = null,
        string|Clear|null $logoUrl = null,
        array|Clear|null $logoutCallbackURLs = null,
        ?string $notes = null,
        ?bool $pkceEnabled = null,
        #[\SensitiveParameter] ?int $refreshTokenDurationMinutes = null,
        ?bool $requiresPushedAuthorizationRequests = null,
        ?bool $requiresReauthentication = null,
        ?bool $skipConsent = null,
        #[\SensitiveParameter] ?string $tokenSigningAlg = null,
    ): ClientCreatedDto {
        $response = $this->connector->send(new CreateClient(
            name: $name,
            accessTokenDurationMinutes: $accessTokenDurationMinutes,
            backchannelLogoutURL: $backchannelLogoutURL,
            callbackURLs: $callbackURLs,
            claimMappingPolicyId: $claimMappingPolicyId,
            credentials: $credentials,
            darkLogoUrl: $darkLogoUrl,
            deviceCodeEnabled: $deviceCodeEnabled,
            disabled: $disabled,
            hasDarkLogo: $hasDarkLogo,
            hasLogo: $hasLogo,
            id: $id,
            isGroupRestricted: $isGroupRestricted,
            isPublic: $isPublic,
            launchURL: $launchURL,
            logoUrl: $logoUrl,
            logoutCallbackURLs: $logoutCallbackURLs,
            notes: $notes,
            pkceEnabled: $pkceEnabled,
            refreshTokenDurationMinutes: $refreshTokenDurationMinutes,
            requiresPushedAuthorizationRequests: $requiresPushedAuthorizationRequests,
            requiresReauthentication: $requiresReauthentication,
            skipConsent: $skipConsent,
            tokenSigningAlg: $tokenSigningAlg,
        ));

        return ClientCreatedDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Get client.
     *
     * `GET /api/admin/clients/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Client ID
     */
    public function getClient(string $id): ClientWithAllowedUserGroupsDto
    {
        $response = $this->connector->send(new GetClient(id: $id));

        return ClientWithAllowedUserGroupsDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update client.
     *
     * `PUT /api/admin/clients/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                    $id                 Client ID
     * @param list<string>|Clear|null   $callbackURLs
     * @param array<string, mixed>|null $credentials
     * @param list<string>|Clear|null   $logoutCallbackURLs
     * @param string|null               $tokenSigningAlg    valeurs : RS256, PS256, ES256, ES384, ML-DSA-65, ML-DSA-87
     */
    public function replaceClient(
        string $id,
        string $name,
        #[\SensitiveParameter] ?int $accessTokenDurationMinutes = null,
        ?string $backchannelLogoutURL = null,
        array|Clear|null $callbackURLs = null,
        ?string $claimMappingPolicyId = null,
        #[\SensitiveParameter] ?array $credentials = null,
        string|Clear|null $darkLogoUrl = null,
        bool|Clear|null $deviceCodeEnabled = null,
        ?bool $disabled = null,
        ?bool $hasDarkLogo = null,
        ?bool $hasLogo = null,
        ?bool $isGroupRestricted = null,
        ?bool $isPublic = null,
        string|Clear|null $launchURL = null,
        string|Clear|null $logoUrl = null,
        array|Clear|null $logoutCallbackURLs = null,
        ?string $notes = null,
        ?bool $pkceEnabled = null,
        #[\SensitiveParameter] ?int $refreshTokenDurationMinutes = null,
        ?bool $requiresPushedAuthorizationRequests = null,
        ?bool $requiresReauthentication = null,
        ?bool $skipConsent = null,
        #[\SensitiveParameter] ?string $tokenSigningAlg = null,
    ): ClientWithAllowedUserGroupsDto {
        $response = $this->connector->send(new ReplaceClient(
            id: $id,
            name: $name,
            accessTokenDurationMinutes: $accessTokenDurationMinutes,
            backchannelLogoutURL: $backchannelLogoutURL,
            callbackURLs: $callbackURLs,
            claimMappingPolicyId: $claimMappingPolicyId,
            credentials: $credentials,
            darkLogoUrl: $darkLogoUrl,
            deviceCodeEnabled: $deviceCodeEnabled,
            disabled: $disabled,
            hasDarkLogo: $hasDarkLogo,
            hasLogo: $hasLogo,
            isGroupRestricted: $isGroupRestricted,
            isPublic: $isPublic,
            launchURL: $launchURL,
            logoUrl: $logoUrl,
            logoutCallbackURLs: $logoutCallbackURLs,
            notes: $notes,
            pkceEnabled: $pkceEnabled,
            refreshTokenDurationMinutes: $refreshTokenDurationMinutes,
            requiresPushedAuthorizationRequests: $requiresPushedAuthorizationRequests,
            requiresReauthentication: $requiresReauthentication,
            skipConsent: $skipConsent,
            tokenSigningAlg: $tokenSigningAlg,
        ));

        return ClientWithAllowedUserGroupsDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update client.
     *
     * `PATCH /api/admin/clients/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                    $id                 Client ID
     * @param list<string>|Clear|null   $callbackURLs
     * @param array<string, mixed>|null $credentials
     * @param list<string>|Clear|null   $logoutCallbackURLs
     * @param string|null               $tokenSigningAlg    valeurs : RS256, PS256, ES256, ES384, ML-DSA-65, ML-DSA-87
     */
    public function updateClient(
        string $id,
        #[\SensitiveParameter] ?int $accessTokenDurationMinutes = null,
        ?string $backchannelLogoutURL = null,
        array|Clear|null $callbackURLs = null,
        ?string $claimMappingPolicyId = null,
        #[\SensitiveParameter] ?array $credentials = null,
        string|Clear|null $darkLogoUrl = null,
        bool|Clear|null $deviceCodeEnabled = null,
        ?bool $disabled = null,
        ?bool $hasDarkLogo = null,
        ?bool $hasLogo = null,
        ?bool $isGroupRestricted = null,
        ?bool $isPublic = null,
        string|Clear|null $launchURL = null,
        string|Clear|null $logoUrl = null,
        array|Clear|null $logoutCallbackURLs = null,
        ?string $name = null,
        ?string $notes = null,
        ?bool $pkceEnabled = null,
        #[\SensitiveParameter] ?int $refreshTokenDurationMinutes = null,
        ?bool $requiresPushedAuthorizationRequests = null,
        ?bool $requiresReauthentication = null,
        ?bool $skipConsent = null,
        #[\SensitiveParameter] ?string $tokenSigningAlg = null,
    ): ClientWithAllowedUserGroupsDto {
        $response = $this->connector->send(new UpdateClient(
            id: $id,
            accessTokenDurationMinutes: $accessTokenDurationMinutes,
            backchannelLogoutURL: $backchannelLogoutURL,
            callbackURLs: $callbackURLs,
            claimMappingPolicyId: $claimMappingPolicyId,
            credentials: $credentials,
            darkLogoUrl: $darkLogoUrl,
            deviceCodeEnabled: $deviceCodeEnabled,
            disabled: $disabled,
            hasDarkLogo: $hasDarkLogo,
            hasLogo: $hasLogo,
            isGroupRestricted: $isGroupRestricted,
            isPublic: $isPublic,
            launchURL: $launchURL,
            logoUrl: $logoUrl,
            logoutCallbackURLs: $logoutCallbackURLs,
            name: $name,
            notes: $notes,
            pkceEnabled: $pkceEnabled,
            refreshTokenDurationMinutes: $refreshTokenDurationMinutes,
            requiresPushedAuthorizationRequests: $requiresPushedAuthorizationRequests,
            requiresReauthentication: $requiresReauthentication,
            skipConsent: $skipConsent,
            tokenSigningAlg: $tokenSigningAlg,
        ));

        return ClientWithAllowedUserGroupsDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete client.
     *
     * `DELETE /api/admin/clients/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Client ID
     */
    public function deleteClient(string $id): void
    {
        $this->connector->send(new DeleteClient(id: $id));
    }

    /**
     * Update allowed user groups.
     *
     * `PUT /api/admin/clients/{id}/allowed-user-groups`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string       $id           Client ID
     * @param list<string> $userGroupIds
     */
    public function setClientAllowedUserGroups(string $id, array $userGroupIds): ClientWithAllowedUserGroupsDto
    {
        $response = $this->connector->send(new SetClientAllowedUserGroups(id: $id, userGroupIds: $userGroupIds));

        return ClientWithAllowedUserGroupsDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update client logo.
     *
     * `POST /api/admin/clients/{id}/logo`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string    $id    Client ID
     * @param string    $file  chemin du fichier à envoyer
     * @param bool|null $light Light mode logo (true) or dark mode logo (false)
     */
    public function updateClientLogo(
        string $id,
        string $file,
        ?bool $light = null,
    ): void {
        $this->connector->send(new UpdateClientLogo(
            id: $id,
            file: $file,
            light: $light,
        ));
    }

    /**
     * Delete client logo.
     *
     * `DELETE /api/admin/clients/{id}/logo`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string    $id    Client ID
     * @param bool|null $light Light mode logo (true) or dark mode logo (false)
     */
    public function deleteClientLogo(string $id, ?bool $light = null): void
    {
        $this->connector->send(new DeleteClientLogo(id: $id, light: $light));
    }

    /**
     * Preview client data for user.
     *
     * `GET /api/admin/clients/{id}/preview/{userId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string      $id     Client ID
     * @param string      $userId User ID to preview data for
     * @param string|null $scopes Scopes to include in the preview (space-separated)
     */
    public function previewClientData(
        string $id,
        string $userId,
        ?string $scopes = null,
    ): ClientPreviewDto {
        $response = $this->connector->send(new PreviewClientData(
            id: $id,
            userId: $userId,
            scopes: $scopes,
        ));

        return ClientPreviewDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Refresh client metadata document.
     *
     * `POST /api/admin/clients/{id}/refresh`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Client ID
     */
    public function refreshClientMetadataDocument(string $id): ClientWithAllowedUserGroupsDto
    {
        $response = $this->connector->send(new RefreshClientMetadataDocument(id: $id));

        return ClientWithAllowedUserGroupsDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * List client secrets.
     *
     * `GET /api/admin/clients/{id}/secrets`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Client ID
     *
     * @return list<ClientSecretDto>
     */
    public function listClientSecrets(string $id): array
    {
        $response = $this->connector->send(new ListClientSecrets(id: $id));

        return array_map(ClientSecretDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Create client secret.
     *
     * `POST /api/admin/clients/{id}/secrets`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Client ID
     */
    public function createClientSecret(
        string $id,
        \DateTimeInterface|string|Clear|null $expiresAt = null,
        #[\SensitiveParameter] ?string $secret = null,
    ): ClientSecretCreatedDto {
        $response = $this->connector->send(new CreateClientSecret(
            id: $id,
            expiresAt: $expiresAt,
            secret: $secret,
        ));

        return ClientSecretCreatedDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete client secret.
     *
     * `DELETE /api/admin/clients/{id}/secrets/{secretId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id       Client ID
     * @param string $secretId Client secret ID
     */
    public function deleteClientSecret(string $id, #[\SensitiveParameter] string $secretId): void
    {
        $this->connector->send(new DeleteClientSecret(id: $id, secretId: $secretId));
    }

    /**
     * Search logo presets.
     *
     * `GET /api/admin/logo-presets`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $search Search term matched against the icon name
     *
     * @return list<LogoPresetDto>
     */
    public function searchLogoPresets(?string $search = null): array
    {
        $response = $this->connector->send(new SearchLogoPresets(search: $search));

        return array_map(LogoPresetDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Update allowed clients.
     *
     * `PUT /api/admin/user-groups/{id}/allowed-clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string       $id        User Group ID
     * @param list<string> $clientIds
     */
    public function setUserGroupAllowedClients(string $id, array $clientIds): UserGroupDto
    {
        $response = $this->connector->send(new SetUserGroupAllowedClients(id: $id, clientIds: $clientIds));

        return UserGroupDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * List authorized clients for a user.
     *
     * `GET /api/admin/users/{id}/authorized-clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string      $id                  User ID
     * @param string|null $search              Search term to filter clients by name
     * @param int|null    $paginationPage      Page number for pagination
     * @param int|null    $paginationLimit     Number of items per page
     * @param string|null $sortColumn          Column to sort by (valeurs : lastUsedAt, name)
     * @param string|null $sortDirection       Sort direction (valeurs : asc, desc)
     * @param bool|null   $filtersHasLaunchURL Filter clients by whether a launch URL is configured
     *
     * @return Page<AuthorizedClientDto>
     */
    public function listUserAuthorizedClients(
        string $id,
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?bool $filtersHasLaunchURL = null,
    ): Page {
        $response = $this->connector->send(new ListUserAuthorizedClients(
            id: $id,
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersHasLaunchURL: $filtersHasLaunchURL,
        ));

        return ResponseDecoder::page($response, AuthorizedClientDto::fromArray(...));
    }

    /**
     * Get client logo.
     *
     * `GET /api/clients/{id}/logo`
     *
     * Authentification : aucune.
     *
     * @param string    $id    Client ID
     * @param bool|null $light Light mode logo (true) or dark mode logo (false)
     */
    public function getClientLogo(string $id, ?bool $light = null): string
    {
        $response = $this->connector->send(new GetClientLogo(id: $id, light: $light));

        return ResponseDecoder::text($response);
    }
}
