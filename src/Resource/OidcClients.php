<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\OidcClients\CreateOidcClient;
use Noneo\Sdk\PocketID\Requests\OidcClients\CreateOidcClientSecret;
use Noneo\Sdk\PocketID\Requests\OidcClients\DeleteOidcClient;
use Noneo\Sdk\PocketID\Requests\OidcClients\DeleteOidcClientLogo;
use Noneo\Sdk\PocketID\Requests\OidcClients\GetOidcClient;
use Noneo\Sdk\PocketID\Requests\OidcClients\GetOidcClientLogo;
use Noneo\Sdk\PocketID\Requests\OidcClients\GetOidcClientMeta;
use Noneo\Sdk\PocketID\Requests\OidcClients\GetOidcClientPreview;
use Noneo\Sdk\PocketID\Requests\OidcClients\GetOidcClientScimServiceProvider;
use Noneo\Sdk\PocketID\Requests\OidcClients\ListAuthorizedClients;
use Noneo\Sdk\PocketID\Requests\OidcClients\ListOidcClients;
use Noneo\Sdk\PocketID\Requests\OidcClients\ListOwnAccessibleClients;
use Noneo\Sdk\PocketID\Requests\OidcClients\ListOwnAuthorizedClients;
use Noneo\Sdk\PocketID\Requests\OidcClients\RevokeOwnClientAuthorization;
use Noneo\Sdk\PocketID\Requests\OidcClients\UpdateOidcClient;
use Noneo\Sdk\PocketID\Requests\OidcClients\UpdateOidcClientAllowedUserGroups;
use Noneo\Sdk\PocketID\Requests\OidcClients\UpdateOidcClientLogo;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class OidcClients extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function list(): Response
    {
        return $this->connector->send(new ListOidcClients());
    }

    public function get(string $clientId): Response
    {
        return $this->connector->send(new GetOidcClient($clientId));
    }

    public function getMeta(string $clientId): Response
    {
        return $this->connector->send(new GetOidcClientMeta($clientId));
    }

    public function create(
        string $name,
        array $callbackURLs,
        array $logoutCallbackURLs,
        bool $isPublic,
        bool $pkceEnabled,
        bool $requiresReauthentication,
        ?string $id = null,
        ?string $launchURL = null,
        bool $isGroupRestricted = false,
    ): Response {
        return $this->connector->send(
            new CreateOidcClient($id, $name, $callbackURLs, $logoutCallbackURLs, $isPublic, $pkceEnabled, $requiresReauthentication, $launchURL, $isGroupRestricted)
        );
    }

    public function update(
        string $clientId,
        string $name,
        array $callbackURLs,
        array $logoutCallbackURLs,
        bool $isPublic,
        bool $pkceEnabled,
        bool $requiresReauthentication,
        ?string $launchURL = null,
        bool $isGroupRestricted = false,
    ): Response {
        return $this->connector->send(
            new UpdateOidcClient($clientId, $name, $callbackURLs, $logoutCallbackURLs, $isPublic, $pkceEnabled, $requiresReauthentication, $launchURL, $isGroupRestricted)
        );
    }

    public function delete(string $clientId): Response
    {
        return $this->connector->send(new DeleteOidcClient($clientId));
    }

    public function updateAllowedUserGroups(string $clientId, array $userGroupIds): Response
    {
        return $this->connector->send(new UpdateOidcClientAllowedUserGroups($clientId, $userGroupIds));
    }

    public function createSecret(string $clientId): Response
    {
        return $this->connector->send(new CreateOidcClientSecret($clientId));
    }

    public function getLogo(string $clientId): Response
    {
        return $this->connector->send(new GetOidcClientLogo($clientId));
    }

    public function updateLogo(string $clientId, string $filePath): Response
    {
        return $this->connector->send(new UpdateOidcClientLogo($clientId, $filePath));
    }

    public function deleteLogo(string $clientId): Response
    {
        return $this->connector->send(new DeleteOidcClientLogo($clientId));
    }

    public function getPreview(string $clientId, string $userId): Response
    {
        return $this->connector->send(new GetOidcClientPreview($clientId, $userId));
    }

    public function getScimServiceProvider(string $clientId): Response
    {
        return $this->connector->send(new GetOidcClientScimServiceProvider($clientId));
    }

    public function listOwnAuthorizedClients(): Response
    {
        return $this->connector->send(new ListOwnAuthorizedClients());
    }

    public function listAuthorizedClients(string $userId): Response
    {
        return $this->connector->send(new ListAuthorizedClients($userId));
    }

    public function revokeOwnClientAuthorization(string $clientId): Response
    {
        return $this->connector->send(new RevokeOwnClientAuthorization($clientId));
    }

    public function listOwnAccessibleClients(): Response
    {
        return $this->connector->send(new ListOwnAccessibleClients());
    }
}
