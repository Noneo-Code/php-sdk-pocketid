<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Http;

use GuzzleHttp\RequestOptions;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Tests\Support\GetPing;
use Noneo\Sdk\PocketID\Tests\Support\GetPublicPing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;

final class PocketIDConnectorTest extends TestCase
{
    private const string BASE_URL = 'https://auth.example.com';

    public function testItAuthenticatesWithAnApiKeyHeader(): void
    {
        $pending = $this->send(new PocketIDConnector(self::BASE_URL, 'secret-key'));

        self::assertSame('secret-key', $pending->headers()->get('X-API-Key'));
        self::assertNull($pending->headers()->get('Authorization'));
    }

    public function testAPublicEndpointIsCalledWithoutTheApiKey(): void
    {
        $pending = $this->send(new PocketIDConnector(self::BASE_URL, 'secret-key'), new GetPublicPing());

        self::assertNull($pending->headers()->get('X-API-Key'));
        self::assertStringNotContainsString('secret-key', (string) json_encode($pending->headers()->all()));
    }

    public function testItTargetsTheInstanceRoot(): void
    {
        $pending = $this->send(new PocketIDConnector('https://auth.example.com/', 'secret-key'));

        self::assertSame('https://auth.example.com/api/ping', $pending->getUrl());
    }

    #[DataProvider('rejectedBaseUrls')]
    public function testItRefusesAnUnusableBaseUrl(string $baseUrl): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new PocketIDConnector($baseUrl, 'secret-key');
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function rejectedBaseUrls(): iterable
    {
        yield 'plain http' => ['http://auth.example.com'];
        yield 'no scheme' => ['auth.example.com'];
        yield 'other scheme' => ['ftp://auth.example.com'];
        yield 'empty' => [''];
        yield 'api suffix' => ['https://auth.example.com/api'];
        yield 'api suffix with slash' => ['https://auth.example.com/api/'];
    }

    public function testPlainHttpIsAcceptedOnLoopbackOnly(): void
    {
        $pending = $this->send(new PocketIDConnector('http://localhost:1411', 'secret-key'));

        self::assertSame('http://localhost:1411/api/ping', $pending->getUrl());
    }

    public function testItPrefersJsonWithoutRefusingImages(): void
    {
        $pending = $this->send(new PocketIDConnector(self::BASE_URL, 'secret-key'));

        self::assertSame('application/json, */*;q=0.8', $pending->headers()->get('Accept'));
    }

    public function testItIdentifiesItself(): void
    {
        $pending = $this->send(new PocketIDConnector(self::BASE_URL, 'secret-key'));

        self::assertSame('noneo-sdk-pocketid/'.PocketID::VERSION, $pending->headers()->get('User-Agent'));
    }

    public function testItNeverFollowsRedirects(): void
    {
        $pending = $this->send(new PocketIDConnector(self::BASE_URL, 'secret-key'));

        self::assertFalse($pending->config()->get(RequestOptions::ALLOW_REDIRECTS));
    }

    public function testItAppliesDefaultTimeouts(): void
    {
        $pending = $this->send(new PocketIDConnector(self::BASE_URL, 'secret-key'));

        self::assertSame(60.0, $pending->config()->get(RequestOptions::TIMEOUT));
        self::assertSame(10.0, $pending->config()->get(RequestOptions::CONNECT_TIMEOUT));
    }

    public function testTimeoutsCanBeOverridden(): void
    {
        $pending = $this->send(new PocketIDConnector(self::BASE_URL, 'secret-key', requestTimeout: 10.0, connectTimeout: 5.0));

        self::assertSame(10.0, $pending->config()->get(RequestOptions::TIMEOUT));
        self::assertSame(5.0, $pending->config()->get(RequestOptions::CONNECT_TIMEOUT));
    }

    public function testTheFacadeForwardsItsSettings(): void
    {
        $pocketId = new PocketID(self::BASE_URL, 'secret-key', maxRetries: 0, requestTimeout: 10.0, connectTimeout: 5.0);
        $pending = $this->send($pocketId->connector());

        self::assertSame('secret-key', $pending->headers()->get('X-API-Key'));
        self::assertSame(10.0, $pending->config()->get(RequestOptions::TIMEOUT));
        self::assertSame(5.0, $pending->config()->get(RequestOptions::CONNECT_TIMEOUT));
    }

    /**
     * Pocket ID lit une liste comme une clé répétée, au style OpenAPI par
     * défaut — pas comme les indices qu'écrit `http_build_query()`.
     */
    public function testAListParameterIsSentAsARepeatedKey(): void
    {
        $mockClient = new MockClient([MockResponse::make(['data' => [], 'pagination' => []])]);
        $pocketId = new PocketID(self::BASE_URL, 'secret-key');
        $pocketId->connector()->withMockClient($mockClient);

        $pocketId->users()->listUsers(search: 'ada', filtersDisabled: [true, false]);

        $pending = $mockClient->getLastPendingRequest();
        self::assertInstanceOf(PendingRequest::class, $pending);
        self::assertSame(
            'search=ada&filters[disabled]=true&filters[disabled]=false',
            rawurldecode($pending->createPsrRequest()->getUri()->getQuery()),
        );
    }

    private function send(PocketIDConnector $connector, ?Request $request = null): PendingRequest
    {
        $mockClient = new MockClient([MockResponse::make(['ok' => true])]);
        $connector->withMockClient($mockClient);
        $connector->send($request ?? new GetPing());

        $pending = $mockClient->getLastPendingRequest();
        self::assertInstanceOf(PendingRequest::class, $pending);

        return $pending;
    }
}
