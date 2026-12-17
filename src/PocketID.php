<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID;

use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Resource\ResourceAccessors;

/**
 * Client de l'API Pocket ID. Façade sans héritage Saloon : le transport est un
 * détail d'implémentation, remplaçable sans toucher au contrat public.
 *
 * La classe est `final` : on la compose (on l'injecte, on l'enveloppe dans
 * son propre service) plutôt que d'en hériter.
 */
final class PocketID
{
    use ResourceAccessors;

    /**
     * Version du paquet, telle qu'annoncée dans le `User-Agent`.
     */
    public const string VERSION = '3.0.1';

    public const int DEFAULT_MAX_RETRIES = PocketIDConnector::DEFAULT_MAX_RETRIES;

    public const float DEFAULT_REQUEST_TIMEOUT = PocketIDConnector::DEFAULT_REQUEST_TIMEOUT;

    public const float DEFAULT_CONNECT_TIMEOUT = PocketIDConnector::DEFAULT_CONNECT_TIMEOUT;

    private readonly PocketIDConnector $connector;

    /**
     * `$apiKey` est marquée sensible : une trace conservant les arguments
     * l'afficherait en clair.
     *
     * @param string $baseUrl        URL de l'instance, `https://auth.example.com`, sans `/api` ; HTTPS exigé, hors localhost
     * @param string $apiKey         clé d'API Pocket ID, envoyée dans l'en-tête `X-API-Key`
     * @param int    $maxRetries     nouvelles tentatives sur un 429 ou un 5xx ; `0` les désactive
     * @param float  $requestTimeout délai maximal d'un échange complet, en secondes ; `0` : aucune limite
     * @param float  $connectTimeout délai maximal d'établissement de la connexion, en secondes ; `0` : aucune limite
     *
     * @throws \InvalidArgumentException si `$baseUrl` n'est pas une URL HTTPS d'instance
     */
    public function __construct(
        string $baseUrl,
        #[\SensitiveParameter] string $apiKey,
        int $maxRetries = self::DEFAULT_MAX_RETRIES,
        float $requestTimeout = self::DEFAULT_REQUEST_TIMEOUT,
        float $connectTimeout = self::DEFAULT_CONNECT_TIMEOUT,
    ) {
        $this->connector = new PocketIDConnector(
            $baseUrl,
            $apiKey,
            $maxRetries,
            $requestTimeout,
            $connectTimeout,
        );
    }

    /**
     * Accès au transport Saloon sous-jacent, hors contrat de compatibilité.
     *
     * @internal réservé à `Testing\` et aux tests du SDK
     */
    public function connector(): PocketIDConnector
    {
        return $this->connector;
    }
}
