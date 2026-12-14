<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\ScimServiceProviderDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Requests\Scim\CreateScimServiceProvider;
use Noneo\Sdk\PocketID\Requests\Scim\DeleteScimServiceProvider;
use Noneo\Sdk\PocketID\Requests\Scim\GetClientScimServiceProvider;
use Noneo\Sdk\PocketID\Requests\Scim\ReplaceScimServiceProvider;
use Noneo\Sdk\PocketID\Requests\Scim\SyncScimServiceProvider;
use Noneo\Sdk\PocketID\Requests\Scim\UpdateScimServiceProvider;

/**
 * Section « Scim » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Scim
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * Get SCIM service provider.
     *
     * `GET /api/admin/clients/{id}/scim-service-provider`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Client ID
     */
    public function getClientScimServiceProvider(string $id): ScimServiceProviderDto
    {
        $response = $this->connector->send(new GetClientScimServiceProvider(id: $id));

        return ScimServiceProviderDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Create SCIM service provider.
     *
     * `POST /api/admin/scim/service-provider`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function createScimServiceProvider(
        string $clientId,
        string $endpoint,
        ?bool $disabled = null,
        ?bool $skipCertVerify = null,
        #[\SensitiveParameter] string|Clear|null $token = null,
    ): ScimServiceProviderDto {
        $response = $this->connector->send(new CreateScimServiceProvider(
            clientId: $clientId,
            endpoint: $endpoint,
            disabled: $disabled,
            skipCertVerify: $skipCertVerify,
            token: $token,
        ));

        return ScimServiceProviderDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update SCIM service provider.
     *
     * `PUT /api/admin/scim/service-provider/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Service Provider ID
     */
    public function replaceScimServiceProvider(
        string $id,
        string $clientId,
        string $endpoint,
        ?bool $disabled = null,
        ?bool $skipCertVerify = null,
        #[\SensitiveParameter] string|Clear|null $token = null,
    ): ScimServiceProviderDto {
        $response = $this->connector->send(new ReplaceScimServiceProvider(
            id: $id,
            clientId: $clientId,
            endpoint: $endpoint,
            disabled: $disabled,
            skipCertVerify: $skipCertVerify,
            token: $token,
        ));

        return ScimServiceProviderDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update SCIM service provider.
     *
     * `PATCH /api/admin/scim/service-provider/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Service Provider ID
     */
    public function updateScimServiceProvider(
        string $id,
        ?string $clientId = null,
        ?bool $disabled = null,
        ?string $endpoint = null,
        ?bool $skipCertVerify = null,
        #[\SensitiveParameter] string|Clear|null $token = null,
    ): ScimServiceProviderDto {
        $response = $this->connector->send(new UpdateScimServiceProvider(
            id: $id,
            clientId: $clientId,
            disabled: $disabled,
            endpoint: $endpoint,
            skipCertVerify: $skipCertVerify,
            token: $token,
        ));

        return ScimServiceProviderDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete SCIM service provider.
     *
     * `DELETE /api/admin/scim/service-provider/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Service Provider ID
     */
    public function deleteScimServiceProvider(string $id): void
    {
        $this->connector->send(new DeleteScimServiceProvider(id: $id));
    }

    /**
     * Sync SCIM service provider.
     *
     * `POST /api/admin/scim/service-provider/{id}/sync`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id Service Provider ID
     */
    public function syncScimServiceProvider(string $id): mixed
    {
        $response = $this->connector->send(new SyncScimServiceProvider(id: $id));

        return ResponseDecoder::value($response);
    }
}
