<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Testing;

use Noneo\Sdk\PocketID\PocketID;
use PHPUnit\Framework\Assert;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Repositories\Body\JsonBodyRepository;

/**
 * Double de test du SDK pour les consommateurs : réponses simulées associées
 * par méthode HTTP et chemin (wildcards `*` au sens de `fnmatch()`), ou
 * servies en file séquentielle quand la liste n'a pas de clés. Aucun symbole
 * Saloon n'entre ni ne sort.
 *
 * Les chemins s'écrivent comme dans la spec Pocket ID, depuis la racine de
 * l'instance : `/api/admin/users/usr_1`.
 *
 * Le double ne rejoue rien : une erreur simulée remonte immédiatement, sans
 * attente.
 */
final class MockPocketID
{
    /**
     * Instance fictive : aucune requête ne la quitte.
     */
    private const string BASE_URL = 'https://pocket-id.test';

    /**
     * @var list<array{method: string, pattern: string, response: MockedResponse}>
     */
    private array $expectations = [];

    /**
     * @var list<MockedResponse>
     */
    private array $queue = [];

    private readonly bool $sequential;

    private readonly MockClient $mockClient;

    /**
     * @var list<RecordedRequest>
     */
    private array $recorded = [];

    /**
     * @var array<int, true>
     */
    private array $asserted = [];

    /**
     * @param array<int|string, MockedResponse> $responses
     */
    private function __construct(array $responses)
    {
        $this->sequential = array_is_list($responses);

        foreach ($responses as $key => $response) {
            if (is_int($key) !== $this->sequential) {
                throw new \LogicException('Impossible de mélanger réponses séquentielles et réponses par chemin.');
            }

            if (is_int($key)) {
                $this->queue[] = $response;

                continue;
            }

            [$method, $pattern] = $this->parseKey($key);
            $this->expectations[] = ['method' => $method, 'pattern' => $pattern, 'response' => $response];
        }

        $this->mockClient = new MockClient([
            '*' => fn (PendingRequest $pendingRequest): MockResponse => $this->respond($pendingRequest),
        ]);
    }

    /**
     * @param array<int|string, MockedResponse> $responses `'GET /api/admin/users/usr_1' => MockPocketID::json([...])`, ou une simple liste
     */
    public static function create(array $responses = []): self
    {
        return new self($responses);
    }

    /**
     * @param array<array-key, mixed> $body
     */
    public static function json(array $body, int $status = 200): MockedResponse
    {
        return new MockedResponse($status, $body);
    }

    /**
     * Corps brut, pour une réponse qui n'est pas du JSON.
     */
    public static function text(string $body, int $status = 200): MockedResponse
    {
        return new MockedResponse($status, $body);
    }

    /**
     * @param array<array-key, mixed>|string $body JSON, ou texte brut (la page HTML d'un proxy, par exemple)
     */
    public static function error(int $status, array|string $body = []): MockedResponse
    {
        return new MockedResponse($status, $body);
    }

    /**
     * Panne réseau : DNS, TLS, délai dépassé. Le code sous test reçoit une
     * `ConnectionException`, comme face à une instance injoignable.
     */
    public static function connectionFailure(string $message = 'cURL error 28: Operation timed out'): MockedResponse
    {
        return new MockedResponse(0, '', $message);
    }

    public function pocketId(): PocketID
    {
        $pocketId = new PocketID(self::BASE_URL, 'mock-api-key', maxRetries: 0);
        $pocketId->connector()->withMockClient($this->mockClient);

        return $pocketId;
    }

    /**
     * Requêtes envoyées jusqu'ici, dans l'ordre.
     *
     * @return list<RecordedRequest>
     */
    public function requests(): array
    {
        return $this->recorded;
    }

    public function assertSent(string $method, string $path): void
    {
        $found = false;

        foreach ($this->recorded as $index => $request) {
            if ($this->matches($method, $path, $request)) {
                $this->asserted[$index] = true;
                $found = true;
            }
        }

        Assert::assertTrue($found, sprintf(
            "Aucune requête %s %s envoyée. Requêtes vues :\n%s",
            strtoupper($method),
            $path,
            $this->summary($this->recorded),
        ));
    }

    public function assertNotSent(string $method, string $path): void
    {
        $matched = array_values(array_filter(
            $this->recorded,
            fn (RecordedRequest $request): bool => $this->matches($method, $path, $request),
        ));

        Assert::assertSame([], $matched, sprintf('Une requête %s %s a été envoyée.', strtoupper($method), $path));
    }

    public function assertNothingSent(): void
    {
        Assert::assertSame([], $this->recorded, sprintf(
            "Des requêtes ont été envoyées :\n%s",
            $this->summary($this->recorded),
        ));
    }

    /**
     * Chaque requête enregistrée doit avoir été couverte par un `assertSent()`
     * antérieur : le filet qui révèle les appels que le test ne décrit pas.
     */
    public function assertNothingElseSent(): void
    {
        $unasserted = array_values(array_diff_key($this->recorded, $this->asserted));

        Assert::assertSame([], $unasserted, sprintf(
            "Des requêtes n'ont fait l'objet d'aucun assertSent() :\n%s",
            $this->summary($unasserted),
        ));
    }

    private function respond(PendingRequest $pendingRequest): MockResponse
    {
        $body = $pendingRequest->body();
        $json = $body instanceof JsonBodyRepository ? $body->all() : null;

        $request = new RecordedRequest(
            $pendingRequest->getMethod()->value,
            $this->relativePath($pendingRequest->getUrl()),
            $pendingRequest->query()->all(),
            is_array($json) ? $json : null,
        );
        $this->recorded[] = $request;

        if ($this->sequential) {
            $next = array_shift($this->queue);

            if (!$next instanceof MockedResponse) {
                throw new UnexpectedRequestException($request->method, $request->path);
            }

            return $this->toMockResponse($next);
        }

        foreach ($this->expectations as $expectation) {
            if ($this->matches($expectation['method'], $expectation['pattern'], $request)) {
                return $this->toMockResponse($expectation['response']);
            }
        }

        throw new UnexpectedRequestException($request->method, $request->path);
    }

    private function toMockResponse(MockedResponse $response): MockResponse
    {
        $message = $response->connectionFailure;

        if (null === $message) {
            return MockResponse::make($response->body, $response->status);
        }

        return MockResponse::make()->throw(
            static fn (PendingRequest $pendingRequest): FatalRequestException => new FatalRequestException(new \RuntimeException($message), $pendingRequest),
        );
    }

    private function matches(string $method, string $pattern, RecordedRequest $request): bool
    {
        return strtoupper($method) === $request->method && fnmatch($pattern, $request->path);
    }

    private function relativePath(string $url): string
    {
        return (string) parse_url($url, \PHP_URL_PATH);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function parseKey(string $key): array
    {
        $parts = preg_split('/\s+/', trim($key), 2);

        if (!is_array($parts) || 2 !== count($parts) || !str_starts_with($parts[1], '/')) {
            throw new \LogicException(sprintf('Clé de réponse invalide : « %s » (attendu : « METHODE /chemin », ex. « GET /api/admin/users »).', $key));
        }

        return [strtoupper($parts[0]), $parts[1]];
    }

    /**
     * @param list<RecordedRequest> $requests
     */
    private function summary(array $requests): string
    {
        if ([] === $requests) {
            return '(aucune)';
        }

        return implode("\n", array_map(
            static fn (RecordedRequest $request): string => sprintf('- %s %s', $request->method, $request->path),
            $requests,
        ));
    }
}
