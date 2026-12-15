<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

use Saloon\Http\Response;

/**
 * Racine de toutes les erreurs du SDK : `catch (PocketIDException)` couvre les
 * réponses en échec, les pannes réseau et les corps inexploitables.
 *
 * Pocket ID répond à une erreur par un corps `application/problem+json` :
 * `{"title": "Unauthorized", "status": 401, "detail": "You are not signed in",
 * "code": "not_signed_in", "request_id": "…"}`, avec `errors` (champ par champ)
 * quand la validation échoue. Le message de l'exception est le `detail` ;
 * `errorCode()`, `requestId()` et `errors()` donnent le reste.
 *
 * L'exception ne retient **aucune** référence à l'objet `Response` de Saloon :
 * depuis lui on remonte à la requête, donc à ses en-têtes, donc au
 * `X-API-Key: …`. Un `Sentry::captureException()`, un `print_r()` ou une simple
 * trace suffiraient alors à journaliser la clé d'API. Seules les données de
 * diagnostic sont recopiées : statut, en-têtes de réponse filtrés, corps
 * tronqué et champs décodés.
 */
abstract class PocketIDException extends \RuntimeException
{
    /**
     * Un 502 rendu par un proxy en amont porte une page HTML qui peut peser
     * des centaines de kilooctets : conservée telle quelle, elle transiterait
     * dans chaque log et chaque événement Sentry.
     */
    protected const int MAX_BODY_LENGTH = 2_000;

    private const int MAX_MESSAGE_LENGTH = 500;

    /**
     * Champs du corps d'erreur qui peuvent porter le message, par ordre de
     * préférence : le `detail` du problem+json, l'`error` d'une route
     * inconnue (`{"error": "API endpoint not found"}`), puis le `title`.
     *
     * @var list<string>
     */
    private const array TEXT_KEYS = ['detail', 'error', 'title'];

    /**
     * Allowlist et non denylist : les en-têtes utiles au diagnostic sont
     * connus et peu nombreux, alors qu'un en-tête inattendu peut porter un
     * secret — `Set-Cookie` au premier chef. Comparaison insensible à la
     * casse ; la clé restituée est celle listée ici.
     *
     * @var list<string>
     */
    private const array DIAGNOSTIC_HEADERS = [
        'Retry-After',
        'Content-Type',
        'Date',
        'Location',
        'X-Request-Id',
        'X-RateLimit-Limit',
        'X-RateLimit-Remaining',
        'X-RateLimit-Reset',
    ];

    /**
     * @param array<string, mixed>  $details
     * @param array<string, string> $responseHeaders
     */
    final public function __construct(
        string $error,
        int $status,
        private readonly array $details = [],
        private readonly array $responseHeaders = [],
        private readonly string $responseBody = '',
    ) {
        parent::__construct($error, $status);
    }

    /**
     * `$response` est marquée sensible : elle donne accès à la requête signée.
     * L'attribut retire cette frame des arguments de trace quand l'hôte les
     * conserve.
     *
     * @internal factory du SDK — le consommateur reçoit l'exception, il ne la
     *     construit pas
     */
    public static function fromResponse(#[\SensitiveParameter] Response $response): ?self
    {
        $status = $response->status();
        $body = self::decodeBody($response);
        [$message, $textKey] = self::extractMessage($body, $response);
        $arguments = [
            self::truncate($message, self::MAX_MESSAGE_LENGTH),
            $status,
            self::extractDetails($body, $textKey),
            self::extractHeaders($response),
            self::truncate($response->body(), self::MAX_BODY_LENGTH),
        ];

        return match (true) {
            400 === $status => new BadRequestException(...$arguments),
            401 === $status => new UnauthorizedException(...$arguments),
            403 === $status => new ForbiddenException(...$arguments),
            404 === $status => new NotFoundException(...$arguments),
            409 === $status => new ConflictException(...$arguments),
            422 === $status => new ValidationException(...$arguments),
            429 === $status => new RateLimitException(...$arguments),
            $status >= 500 => new ServerException(...$arguments),
            $status >= 400 => new ClientException(...$arguments),
            $status >= 300 => new RedirectException(...$arguments),
            default => null,
        };
    }

    /**
     * Statut HTTP de la réponse en échec ; `0` quand aucune réponse n'a été
     * obtenue. Également porté par `getCode()`.
     */
    public function status(): int
    {
        return $this->getCode();
    }

    /**
     * Code de l'erreur, quand Pocket ID en fournit un : `not_signed_in`,
     * `setup_not_available`… Plus stable que le message, qui peut être
     * reformulé.
     */
    public function errorCode(): ?string
    {
        return $this->stringDetail('code');
    }

    /**
     * Identifiant de la requête côté Pocket ID (`request_id` du corps, à
     * défaut l'en-tête `X-Request-Id`) : à citer pour retrouver l'appel dans
     * les journaux de l'instance.
     */
    public function requestId(): ?string
    {
        return $this->stringDetail('request_id') ?? $this->responseHeaders['X-Request-Id'] ?? null;
    }

    /**
     * Intitulé court de l'erreur (`title` du problem+json), comme
     * `Unauthorized` ou `Not Found`.
     */
    public function title(): ?string
    {
        return $this->stringDetail('title');
    }

    /**
     * Erreurs de validation, champ par champ :
     * `['username' => ['must be at least 1 characters long']]`.
     *
     * @return array<string, list<string>>
     */
    public function errors(): array
    {
        $errors = $this->details['errors'] ?? null;

        if (!is_array($errors)) {
            return [];
        }

        $fields = [];

        foreach ($errors as $error) {
            if (!is_array($error) || !is_string($error['message'] ?? null)) {
                continue;
            }

            $field = is_string($error['field'] ?? null) ? $error['field'] : '';
            $fields[$field][] = $error['message'];
        }

        return $fields;
    }

    /**
     * Champs structurés du corps d'erreur, hors texte du message : `title`,
     * `status`, `code`, `request_id`, `errors`, `details`, selon ce que
     * Pocket ID renvoie.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        return $this->details;
    }

    /**
     * En-têtes de réponse retenus pour le diagnostic.
     *
     * @return array<string, string>
     */
    public function responseHeaders(): array
    {
        return $this->responseHeaders;
    }

    /**
     * Corps brut de la réponse, tronqué.
     */
    public function responseBody(): string
    {
        return $this->responseBody;
    }

    /**
     * `mb_strcut` plutôt que `substr` : la coupe tombe sur une frontière de
     * caractère, si bien qu'un corps UTF-8 tronqué reste encodable en JSON.
     */
    protected static function truncate(string $value, int $maxLength): string
    {
        if (strlen($value) <= $maxLength) {
            return $value;
        }

        return mb_strcut($value, 0, $maxLength, 'UTF-8');
    }

    private function stringDetail(string $key): ?string
    {
        $value = $this->details[$key] ?? null;

        return is_string($value) && '' !== $value ? $value : null;
    }

    /**
     * Pocket ID répond en JSON, mais un proxy en amont rend volontiers une
     * page HTML : un corps qui n'est pas un objet JSON n'est pas une erreur de
     * décodage, c'est un message.
     *
     * @return array<array-key, mixed>
     */
    private static function decodeBody(#[\SensitiveParameter] Response $response): array
    {
        try {
            $decoded = json_decode($response->body(), true, flags: \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<array-key, mixed> $body
     *
     * @return array{string, string|null} le message, et la clé du corps qui le portait
     */
    private static function extractMessage(array $body, #[\SensitiveParameter] Response $response): array
    {
        foreach (self::TEXT_KEYS as $key) {
            $message = $body[$key] ?? null;

            if (is_string($message) && '' !== $message) {
                // Le `title` reste aussi un détail : il garde son accesseur.
                return [$message, 'title' === $key ? null : $key];
            }
        }

        return [$response->body(), null];
    }

    /**
     * @param array<array-key, mixed> $body
     *
     * @return array<string, mixed>
     */
    private static function extractDetails(array $body, ?string $textKey): array
    {
        $details = [];

        foreach ($body as $key => $value) {
            if (is_string($key) && $textKey !== $key) {
                $details[$key] = $value;
            }
        }

        return $details;
    }

    /**
     * @return array<string, string>
     */
    private static function extractHeaders(#[\SensitiveParameter] Response $response): array
    {
        $received = [];

        foreach ($response->headers()->all() as $name => $value) {
            $received[strtolower((string) $name)] = self::stringifyHeader($value);
        }

        $headers = [];

        foreach (self::DIAGNOSTIC_HEADERS as $name) {
            $value = $received[strtolower($name)] ?? null;

            if (null !== $value) {
                $headers[$name] = self::truncate($value, self::MAX_MESSAGE_LENGTH);
            }
        }

        return $headers;
    }

    /**
     * PSR-7 autorise plusieurs valeurs pour un même en-tête ; tout ce qui
     * n'est pas représentable en texte est écarté.
     */
    private static function stringifyHeader(mixed $value): string
    {
        if (is_array($value)) {
            return implode(', ', array_map(self::stringifyHeader(...), $value));
        }

        return is_scalar($value) ? (string) $value : '';
    }
}
