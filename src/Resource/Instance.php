<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Dto\CurrentVersionDto;
use Noneo\Sdk\PocketID\Dto\LatestVersionDto;
use Noneo\Sdk\PocketID\Dto\WarningsDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Requests\Instance\CheckHealth;
use Noneo\Sdk\PocketID\Requests\Instance\CheckLiveness;
use Noneo\Sdk\PocketID\Requests\Instance\GetCurrentVersion;
use Noneo\Sdk\PocketID\Requests\Instance\GetLatestVersion;
use Noneo\Sdk\PocketID\Requests\Instance\GetWarnings;
use Noneo\Sdk\PocketID\Requests\Instance\ListFeatures;

/**
 * Section « Instance » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Instance
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * Get the warnings for admins.
     *
     * `GET /api/admin/warnings`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function getWarnings(): WarningsDto
    {
        $response = $this->connector->send(new GetWarnings());

        return WarningsDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * List optional features.
     *
     * `GET /api/features`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @return array<array-key, mixed>
     */
    public function listFeatures(): array
    {
        $response = $this->connector->send(new ListFeatures());

        return ResponseDecoder::object($response);
    }

    /**
     * Get current deployed version of Pocket ID.
     *
     * `GET /api/version/current`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function getCurrentVersion(): CurrentVersionDto
    {
        $response = $this->connector->send(new GetCurrentVersion());

        return CurrentVersionDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Get latest available version of Pocket ID.
     *
     * `GET /api/version/latest`
     *
     * Authentification : aucune.
     */
    public function getLatestVersion(): LatestVersionDto
    {
        $response = $this->connector->send(new GetLatestVersion());

        return LatestVersionDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Responds to healthchecks.
     *
     * `GET /healthz`
     *
     * Authentification : aucune.
     */
    public function checkHealth(): void
    {
        $this->connector->send(new CheckHealth());
    }

    /**
     * Responds to liveness checks.
     *
     * `GET /livez`
     *
     * Authentification : aucune.
     */
    public function checkLiveness(): void
    {
        $this->connector->send(new CheckLiveness());
    }
}
