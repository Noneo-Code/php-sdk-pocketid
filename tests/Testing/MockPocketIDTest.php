<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Testing;

use Noneo\Sdk\PocketID\Exception\ConnectionException;
use Noneo\Sdk\PocketID\Exception\NotFoundException;
use Noneo\Sdk\PocketID\Exception\ServerException;
use Noneo\Sdk\PocketID\Testing\MockPocketID;
use Noneo\Sdk\PocketID\Testing\UnexpectedRequestException;
use PHPUnit\Framework\AssertionFailedError;
use PHPUnit\Framework\TestCase;

final class MockPocketIDTest extends TestCase
{
    public function testAResponseIsMatchedByMethodAndPath(): void
    {
        $mock = MockPocketID::create([
            'GET /api/users/me' => MockPocketID::json(['id' => 'usr_1', 'username' => 'ada']),
        ]);

        $me = $mock->pocketId()->me()->getCurrentUser();

        self::assertSame('ada', $me->username);
        $mock->assertSent('GET', '/api/users/me');
    }

    public function testAPathMayUseWildcards(): void
    {
        $mock = MockPocketID::create([
            'DELETE /api/admin/users/*/sessions/*' => MockPocketID::json([], 204),
        ]);

        $mock->pocketId()->sessions()->revokeUserSession('usr_1', 'ses_1');

        $mock->assertSent('DELETE', '/api/admin/users/usr_1/sessions/ses_1');
        $mock->assertSent('DELETE', '/api/admin/users/*/sessions/*');
    }

    public function testResponsesWithoutKeysAreServedInOrder(): void
    {
        $mock = MockPocketID::create([
            MockPocketID::json(['username' => 'première']),
            MockPocketID::json(['username' => 'seconde']),
        ]);
        $pocketId = $mock->pocketId();

        self::assertSame('première', $pocketId->users()->getUser('usr_1')->username);
        self::assertSame('seconde', $pocketId->users()->getUser('usr_2')->username);
    }

    public function testAnErrorResponseRaisesTheSdkException(): void
    {
        $mock = MockPocketID::create([
            'GET /api/admin/users/*' => MockPocketID::error(404, ['title' => 'Not Found', 'status' => 404, 'detail' => 'User not found', 'code' => 'not_found']),
        ]);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('User not found');

        $mock->pocketId()->users()->getUser('inconnu');
    }

    public function testAnErrorMayCarryAPlainTextBody(): void
    {
        $mock = MockPocketID::create(['GET /api/users/me' => MockPocketID::error(502, '<html>Bad gateway</html>')]);

        $this->expectException(ServerException::class);
        $this->expectExceptionMessage('Bad gateway');

        $mock->pocketId()->me()->getCurrentUser();
    }

    public function testANetworkFailureRaisesAConnectionException(): void
    {
        $mock = MockPocketID::create([
            MockPocketID::connectionFailure('cURL error 28: Operation timed out'),
            MockPocketID::json(['username' => 'ada']),
        ]);
        $pocketId = $mock->pocketId();

        try {
            $pocketId->users()->getUser('usr_1');
            self::fail('Une exception était attendue.');
        } catch (ConnectionException $exception) {
            self::assertSame('cURL error 28: Operation timed out', $exception->getMessage());
            self::assertSame(0, $exception->status());
        }

        self::assertSame('ada', $pocketId->users()->getUser('usr_1')->username);
        self::assertCount(2, $mock->requests());
    }

    public function testARequestWithoutAMatchingResponseIsRefused(): void
    {
        $mock = MockPocketID::create(['GET /api/users/me' => MockPocketID::json([])]);

        $this->expectException(UnexpectedRequestException::class);
        $this->expectExceptionMessage('GET /api/admin/user-groups');

        $mock->pocketId()->userGroups()->listUserGroups();
    }

    public function testAnExhaustedQueueRefusesTheNextRequest(): void
    {
        $mock = MockPocketID::create([MockPocketID::json([])]);
        $pocketId = $mock->pocketId();
        $pocketId->me()->getCurrentUser();

        $this->expectException(UnexpectedRequestException::class);

        $pocketId->me()->getCurrentUser();
    }

    public function testSequentialAndKeyedResponsesCannotBeMixed(): void
    {
        $this->expectException(\LogicException::class);

        MockPocketID::create([MockPocketID::json([]), 'GET /api/users/me' => MockPocketID::json([])]);
    }

    public function testAKeyMustNameAMethodAndAPath(): void
    {
        $this->expectException(\LogicException::class);

        MockPocketID::create(['/api/users/me' => MockPocketID::json([])]);
    }

    public function testAssertSentFailsWhenNothingMatches(): void
    {
        $mock = MockPocketID::create(['GET /api/users/me' => MockPocketID::json([])]);
        $mock->pocketId()->me()->getCurrentUser();

        $this->expectException(AssertionFailedError::class);

        $mock->assertSent('DELETE', '/api/users/me');
    }

    public function testAssertNotSentAndAssertNothingSent(): void
    {
        $mock = MockPocketID::create(['GET /api/users/me' => MockPocketID::json([])]);

        $mock->assertNothingSent();
        $mock->assertNotSent('GET', '/api/users/me');

        $mock->pocketId()->me()->getCurrentUser();

        $this->expectException(AssertionFailedError::class);

        $mock->assertNotSent('GET', '/api/users/me');
    }

    public function testAssertNothingElseSentRevealsUndescribedCalls(): void
    {
        $mock = MockPocketID::create([
            'GET /api/users/me' => MockPocketID::json([]),
            'GET /api/users/me/preferences' => MockPocketID::json([]),
        ]);
        $pocketId = $mock->pocketId();
        $pocketId->me()->getCurrentUser();
        $pocketId->me()->getPreferences();

        $mock->assertSent('GET', '/api/users/me');

        $this->expectException(AssertionFailedError::class);
        $this->expectExceptionMessage('GET /api/users/me/preferences');

        $mock->assertNothingElseSent();
    }

    public function testRecordedRequestsExposeQueryAndBody(): void
    {
        $mock = MockPocketID::create([
            'POST /api/admin/users' => MockPocketID::json(['id' => 'usr_1']),
        ]);

        $mock->pocketId()->users()->createUser(
            username: 'ada.lovelace',
            email: 'ada@example.com',
            emailVerified: true,
            firstName: 'Ada',
            lastName: 'Lovelace',
        );

        $requests = $mock->requests();
        self::assertCount(1, $requests);
        self::assertSame('POST', $requests[0]->method);
        self::assertSame('/api/admin/users', $requests[0]->path);
        self::assertSame([], $requests[0]->query);
        self::assertSame(
            ['username' => 'ada.lovelace', 'email' => 'ada@example.com', 'emailVerified' => true, 'firstName' => 'Ada', 'lastName' => 'Lovelace'],
            $requests[0]->body,
        );
    }

    public function testTheMockNeverRetries(): void
    {
        $mock = MockPocketID::create(['GET /api/users/me' => MockPocketID::error(429, ['title' => 'Too Many Requests', 'status' => 429])]);
        $pocketId = $mock->pocketId();
        $start = microtime(true);

        for ($i = 0; $i < 30; ++$i) {
            try {
                $pocketId->me()->getCurrentUser();
            } catch (\Throwable) {
            }
        }

        self::assertCount(30, $mock->requests());
        self::assertLessThan(1.0, microtime(true) - $start);
    }
}
