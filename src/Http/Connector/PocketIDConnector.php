<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Http\Connector;

use Noneo\Sdk\PocketID\Concerns\AppliesPocketIDTimeouts;
use Noneo\Sdk\PocketID\Concerns\AuthenticatesPocketIDRequests;
use Noneo\Sdk\PocketID\Concerns\EncodesPocketIDQueries;
use Noneo\Sdk\PocketID\Concerns\HandlesPocketIDErrors;
use Noneo\Sdk\PocketID\Concerns\RetriesPocketIDRequests;
use Noneo\Sdk\PocketID\Concerns\SecuresPocketIDTransport;
use Noneo\Sdk\PocketID\Exception\ConnectionException;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Http\Auth\HeaderAuthenticator;
use Saloon\Http\Connector;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Transport Saloon de l'API Pocket ID. Détail d'implémentation : rien ici
 * n'appartient au contrat public du SDK, qui s'arrête à la façade
 * {@see \Noneo\Sdk\PocketID\PocketID}.
 *
 * @internal
 */
final class PocketIDConnector extends Connector
{
    use AppliesPocketIDTimeouts;
    use AuthenticatesPocketIDRequests;
    use EncodesPocketIDQueries;
    use HandlesPocketIDErrors;
    use RetriesPocketIDRequests;
    use SecuresPocketIDTransport;

    /**
     * En-tête de la clé d'API, d'après le schéma de sécurité `apiKey` de la
     * spec.
     */
    public const string API_KEY_HEADER = 'X-API-Key';

    /**
     * Hôtes vers lesquels le HTTP en clair reste admis : la clé ne quitte
     * alors pas la machine.
     */
    private const array LOOPBACK_HOSTS = ['localhost', '127.0.0.1', '[::1]'];

    private readonly string $baseUrl;

    public function __construct(
        string $baseUrl,
        #[\SensitiveParameter] string $apiKey,
        int $maxRetries = self::DEFAULT_MAX_RETRIES,
        float $requestTimeout = self::DEFAULT_REQUEST_TIMEOUT,
        float $connectTimeout = self::DEFAULT_CONNECT_TIMEOUT,
    ) {
        $this->baseUrl = self::validateBaseUrl($baseUrl);
        $this->authenticate(new HeaderAuthenticator($apiKey, self::API_KEY_HEADER));
        $this->useMaxRetries($maxRetries);
        $this->useTimeouts($requestTimeout, $connectTimeout);
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Une panne réseau remonte de Saloon sous la forme d'une exception qui
     * retient la requête signée ; elle est traduite ici pour que le
     * consommateur ne reçoive que des `PocketIDException`.
     */
    public function send(Request $request, ?MockClient $mockClient = null, ?callable $handleRetry = null): Response
    {
        try {
            return parent::send($request, $mockClient, $handleRetry);
        } catch (FatalRequestException $exception) {
            throw ConnectionException::fromMessage($exception->getMessage());
        }
    }

    /**
     * La clé part dans l'en-tête `X-API-Key` de chaque requête authentifiée :
     * une URL en `http://` la ferait circuler en clair. Seul le HTTPS est
     * admis, hors boucle locale (une instance de développement).
     *
     * Les chemins de la spec commencent déjà par `/api` (ou `/.well-known`,
     * `/healthz`) : l'URL attendue est celle de l'instance, sans `/api`. Une
     * URL qui s'y termine ferait viser `/api/api/…` et répondre 404 à chaque
     * appel ; elle est refusée d'emblée.
     */
    private static function validateBaseUrl(string $baseUrl): string
    {
        $baseUrl = rtrim(trim($baseUrl), '/');
        $scheme = strtolower((string) parse_url($baseUrl, \PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($baseUrl, \PHP_URL_HOST));
        $path = (string) parse_url($baseUrl, \PHP_URL_PATH);

        $valid = '' !== $host && !str_ends_with(strtolower($path), '/api') && match ($scheme) {
            'https' => true,
            'http' => in_array($host, self::LOOPBACK_HOSTS, true),
            default => false,
        };

        if (!$valid) {
            throw new \InvalidArgumentException(sprintf('URL d\'instance Pocket ID refusée : « %s ». Attendu : l\'URL de l\'instance, https://… sans « /api » (HTTP en clair admis pour localhost seulement).', $baseUrl));
        }

        return $baseUrl;
    }
}
