<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Http;

use Noneo\Sdk\PocketID\Exception\BadRequestException;
use Noneo\Sdk\PocketID\Exception\ClientException;
use Noneo\Sdk\PocketID\Exception\ConflictException;
use Noneo\Sdk\PocketID\Exception\ConnectionException;
use Noneo\Sdk\PocketID\Exception\ForbiddenException;
use Noneo\Sdk\PocketID\Exception\NotFoundException;
use Noneo\Sdk\PocketID\Exception\PocketIDException;
use Noneo\Sdk\PocketID\Exception\RateLimitException;
use Noneo\Sdk\PocketID\Exception\RedirectException;
use Noneo\Sdk\PocketID\Exception\ServerException;
use Noneo\Sdk\PocketID\Exception\UnauthorizedException;
use Noneo\Sdk\PocketID\Exception\ValidationException;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Tests\Support\GetPing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

final class ErrorHandlingTest extends TestCase
{
    /**
     * @param class-string<PocketIDException> $expected
     */
    #[DataProvider('statuses')]
    public function testEachFailureStatusHasItsException(int $status, string $expected): void
    {
        try {
            $this->send(MockResponse::make(['title' => 'Erreur', 'status' => $status, 'detail' => 'boom'], $status));
            self::fail('Une exception était attendue.');
        } catch (PocketIDException $exception) {
            self::assertInstanceOf($expected, $exception);
            self::assertSame($status, $exception->status());
            self::assertSame('boom', $exception->getMessage());
        }
    }

    /**
     * @return iterable<string, array{int, class-string<PocketIDException>}>
     */
    public static function statuses(): iterable
    {
        yield '302' => [302, RedirectException::class];
        yield '400' => [400, BadRequestException::class];
        yield '401' => [401, UnauthorizedException::class];
        yield '403' => [403, ForbiddenException::class];
        yield '404' => [404, NotFoundException::class];
        yield '409' => [409, ConflictException::class];
        yield '418' => [418, ClientException::class];
        yield '422' => [422, ValidationException::class];
        yield '429' => [429, RateLimitException::class];
        yield '503' => [503, ServerException::class];
    }

    /**
     * Corps reçu de https://auth.example.com/api/admin/users sans clé d'API.
     */
    public function testAProblemDocumentExposesItsCodeTitleAndRequestId(): void
    {
        try {
            $this->send(MockResponse::make(
                '{"title":"Unauthorized","status":401,"detail":"You are not signed in","code":"not_signed_in","request_id":"0b9f3c2e-5d1a-4c7e-9a6b-2f8d4e1c7a30"}',
                401,
                ['Content-Type' => 'application/problem+json', 'X-Request-Id' => '0b9f3c2e-5d1a-4c7e-9a6b-2f8d4e1c7a30'],
            ));
            self::fail('Une exception était attendue.');
        } catch (UnauthorizedException $exception) {
            self::assertSame('You are not signed in', $exception->getMessage());
            self::assertSame('not_signed_in', $exception->errorCode());
            self::assertSame('Unauthorized', $exception->title());
            self::assertSame('0b9f3c2e-5d1a-4c7e-9a6b-2f8d4e1c7a30', $exception->requestId());
            self::assertSame(
                ['title' => 'Unauthorized', 'status' => 401, 'code' => 'not_signed_in', 'request_id' => '0b9f3c2e-5d1a-4c7e-9a6b-2f8d4e1c7a30'],
                $exception->details(),
            );
            self::assertSame([], $exception->errors());
        }
    }

    public function testTheRequestIdFallsBackOnTheResponseHeader(): void
    {
        try {
            $this->send(MockResponse::make('<html>Bad gateway</html>', 502, ['X-Request-Id' => 'req_1']));
            self::fail('Une exception était attendue.');
        } catch (ServerException $exception) {
            self::assertSame('req_1', $exception->requestId());
            self::assertNull($exception->errorCode());
        }
    }

    public function testAValidationErrorExposesTheFailedFields(): void
    {
        try {
            $this->send(MockResponse::make([
                'title' => 'Unprocessable Entity',
                'status' => 422,
                'detail' => 'validation failed',
                'code' => 'validation_error',
                'request_id' => 'req_1',
                'errors' => [
                    ['field' => 'body.username', 'message' => 'expected length >= 1', 'code' => 'min_length'],
                    ['field' => 'body.username', 'message' => 'expected string', 'code' => 'type'],
                    ['field' => 'body.email', 'message' => 'invalid email', 'code' => 'format'],
                    'intrus',
                ],
            ], 422));
            self::fail('Une exception était attendue.');
        } catch (ValidationException $exception) {
            self::assertSame('validation failed', $exception->getMessage());
            self::assertSame([
                'body.username' => ['expected length >= 1', 'expected string'],
                'body.email' => ['invalid email'],
            ], $exception->errors());
            self::assertSame('validation_error', $exception->errorCode());
        }
    }

    /**
     * Une route que l'instance ne connaît pas — un Pocket ID plus ancien que la
     * spec du SDK, par exemple — répond `{"error": "API endpoint not found"}`.
     */
    public function testAnUnknownRouteIsANotFoundWithItsMessage(): void
    {
        try {
            $this->send(MockResponse::make(['error' => 'API endpoint not found'], 404));
            self::fail('Une exception était attendue.');
        } catch (NotFoundException $exception) {
            self::assertSame('API endpoint not found', $exception->getMessage());
            self::assertSame([], $exception->details());
        }
    }

    public function testTheTitleIsTheMessageWhenThereIsNoDetail(): void
    {
        try {
            $this->send(MockResponse::make(['title' => 'Forbidden', 'status' => 403], 403));
            self::fail('Une exception était attendue.');
        } catch (ForbiddenException $exception) {
            self::assertSame('Forbidden', $exception->getMessage());
            self::assertSame('Forbidden', $exception->title());
        }
    }

    public function testANonJsonErrorBodyBecomesTheMessage(): void
    {
        try {
            $this->send(MockResponse::make('<html>Bad gateway</html>', 502));
            self::fail('Une exception était attendue.');
        } catch (ServerException $exception) {
            self::assertSame('<html>Bad gateway</html>', $exception->getMessage());
            self::assertSame('<html>Bad gateway</html>', $exception->responseBody());
            self::assertSame([], $exception->errors());
        }
    }

    public function testAHugeErrorBodyIsTruncated(): void
    {
        try {
            $this->send(MockResponse::make(str_repeat('é', 5_000), 502));
            self::fail('Une exception était attendue.');
        } catch (ServerException $exception) {
            self::assertLessThanOrEqual(2_000, strlen($exception->responseBody()));
            self::assertLessThanOrEqual(500, strlen($exception->getMessage()));
            self::assertNotFalse(json_encode($exception->responseBody()));
        }
    }

    public function testARateLimitExceptionExposesRetryAfterAndFiltersHeaders(): void
    {
        try {
            $this->send(MockResponse::make(['title' => 'Too Many Requests', 'status' => 429, 'detail' => 'rate limit exceeded'], 429, [
                'Retry-After' => '2',
                'X-RateLimit-Remaining' => '0',
                'Set-Cookie' => 'session=secret',
            ]));
            self::fail('Une exception était attendue.');
        } catch (RateLimitException $exception) {
            self::assertSame(2, $exception->retryAfter());
            self::assertSame(['Retry-After' => '2', 'X-RateLimit-Remaining' => '0'], $exception->responseHeaders());
        }
    }

    public function testARedirectExposesItsLocation(): void
    {
        try {
            $this->send(MockResponse::make('', 301, ['Location' => 'https://ailleurs.example.com/api/ping']));
            self::fail('Une exception était attendue.');
        } catch (RedirectException $exception) {
            self::assertSame('https://ailleurs.example.com/api/ping', $exception->location());
        }
    }

    public function testAnExceptionNeverCarriesTheApiKey(): void
    {
        try {
            $this->send(MockResponse::make(['title' => 'Unauthorized', 'status' => 401, 'detail' => 'You are not signed in'], 401));
            self::fail('Une exception était attendue.');
        } catch (PocketIDException $exception) {
            self::assertStringNotContainsString('secret-key', self::ownState($exception));
        }
    }

    public function testANetworkFailureBecomesAConnectionExceptionWithoutLeakingTheRequest(): void
    {
        $failure = MockResponse::make()->throw(
            static fn (PendingRequest $pendingRequest): FatalRequestException => new FatalRequestException(
                new \RuntimeException('cURL error 6: Could not resolve host'),
                $pendingRequest,
            ),
        );

        try {
            $this->send($failure);
            self::fail('Une exception était attendue.');
        } catch (ConnectionException $exception) {
            self::assertSame('cURL error 6: Could not resolve host', $exception->getMessage());
            self::assertSame(0, $exception->status());
            self::assertNull($exception->getPrevious());
            self::assertStringNotContainsString('secret-key', self::ownState($exception));
        }
    }

    public function testASuccessfulResponseDoesNotThrow(): void
    {
        $this->send(MockResponse::make(['ok' => true], 201));

        $this->expectNotToPerformAssertions();
    }

    /**
     * Ce que l'exception retient par elle-même, hors trace d'appel : les
     * arguments d'une trace dépendent de `zend.exception_ignore_args`, pas du
     * SDK. Toute propriété objet y apparaîtrait avec son contenu.
     */
    private static function ownState(PocketIDException $exception): string
    {
        $state = [];

        for ($class = new \ReflectionClass($exception); false !== $class && \Exception::class !== $class->getName(); $class = $class->getParentClass()) {
            foreach ($class->getProperties() as $property) {
                $state[$class->getName().'::'.$property->getName()] = $property->getValue($exception);
            }
        }

        return print_r($state, true).$exception->getMessage();
    }

    private function send(MockResponse $response): void
    {
        $connector = new PocketIDConnector('https://auth.example.com', 'secret-key', maxRetries: 0);
        $connector->withMockClient(new MockClient([$response]));
        $connector->send(new GetPing());
    }
}
