<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Requests\WellKnown\GetAuthorizationServerMetadata;
use Noneo\Sdk\PocketID\Requests\WellKnown\GetJwks;
use Noneo\Sdk\PocketID\Requests\WellKnown\GetOpenIdConfiguration;

/**
 * Section « WellKnown » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class WellKnown
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * Get JSON Web Key Set (JWKS).
     *
     * `GET /.well-known/jwks.json`
     *
     * Authentification : aucune.
     *
     * @return array<array-key, mixed>
     */
    public function getJwks(): array
    {
        $response = $this->connector->send(new GetJwks());

        return ResponseDecoder::object($response);
    }

    /**
     * Get OAuth 2.0 authorization server metadata.
     *
     * `GET /.well-known/oauth-authorization-server`
     *
     * Authentification : aucune.
     *
     * @return array<array-key, mixed>
     */
    public function getAuthorizationServerMetadata(): array
    {
        $response = $this->connector->send(new GetAuthorizationServerMetadata());

        return ResponseDecoder::object($response);
    }

    /**
     * Get OpenID Connect discovery configuration.
     *
     * `GET /.well-known/openid-configuration`
     *
     * Authentification : aucune.
     *
     * @return array<array-key, mixed>
     */
    public function getOpenIdConfiguration(): array
    {
        $response = $this->connector->send(new GetOpenIdConfiguration());

        return ResponseDecoder::object($response);
    }
}
