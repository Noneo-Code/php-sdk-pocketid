<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\CustomClaimDto;
use Noneo\Sdk\PocketID\Dto\UserDto;
use Noneo\Sdk\PocketID\Dto\UserGroupDto;
use Noneo\Sdk\PocketID\Pagination\Paginator;
use Noneo\Sdk\PocketID\Testing\MockPocketID;
use PHPUnit\Framework\TestCase;

/**
 * Comportements de bout en bout du code généré, sur quelques endpoints
 * représentatifs ; la couverture exhaustive est dans `SpecConformityTest`.
 */
final class ResourcesTest extends TestCase
{
    public function testAnObjectResponseBecomesADto(): void
    {
        $mock = MockPocketID::create([
            'GET /api/admin/users/usr_1' => MockPocketID::json(['id' => 'usr_1', 'username' => 'ada', 'email' => 'ada@example.com']),
        ]);

        $user = $mock->pocketId()->users()->getUser('usr_1');

        self::assertSame('usr_1', $user->id);
        self::assertSame('ada@example.com', $user->email);
    }

    public function testAPaginatedListBecomesAPageOfDtos(): void
    {
        $mock = MockPocketID::create([
            'GET /api/admin/users' => MockPocketID::json([
                'data' => [['id' => 'usr_1', 'username' => 'ada'], ['id' => 'usr_2', 'username' => 'grace']],
                'pagination' => ['currentPage' => 1, 'itemsPerPage' => 20, 'totalItems' => 2, 'totalPages' => 1],
            ]),
        ]);

        $page = $mock->pocketId()->users()->listUsers(search: 'example.com', sortColumn: 'username', sortDirection: 'desc');

        self::assertCount(2, $page);
        self::assertInstanceOf(UserDto::class, $page->items[0]);
        self::assertSame('grace', $page->items[1]->username);
        self::assertSame(2, $page->total);
        self::assertFalse($page->hasMorePages());
        self::assertSame(
            ['search' => 'example.com', 'sort[column]' => 'username', 'sort[direction]' => 'desc'],
            $mock->requests()[0]->query,
        );
    }

    public function testAnUnpaginatedCollectionBecomesAListOfDtos(): void
    {
        $mock = MockPocketID::create([
            'GET /api/admin/users/usr_1/groups' => MockPocketID::json([['id' => 'grp_1', 'name' => 'MON_GROUPE']]),
        ]);

        $groups = $mock->pocketId()->users()->listUserGroups('usr_1');

        self::assertCount(1, $groups);
        self::assertInstanceOf(UserGroupDto::class, $groups[0]);
        self::assertSame('MON_GROUPE', $groups[0]->name);
    }

    public function testEveryPageIsWalkedByThePaginator(): void
    {
        $mock = MockPocketID::create([
            MockPocketID::json(['data' => [['id' => 'usr_1'], ['id' => 'usr_2']], 'pagination' => ['currentPage' => 1, 'itemsPerPage' => 2, 'totalItems' => 3, 'totalPages' => 2]]),
            MockPocketID::json(['data' => [['id' => 'usr_3']], 'pagination' => ['currentPage' => 2, 'itemsPerPage' => 2, 'totalItems' => 3, 'totalPages' => 2]]),
        ]);
        $pocketId = $mock->pocketId();

        $all = Paginator::pages(static fn (int $page) => $pocketId->users()->listUsers(paginationPage: $page, paginationLimit: 2));
        $ids = array_map(static fn (UserDto $user): ?string => $user->id, iterator_to_array($all, false));

        self::assertSame(['usr_1', 'usr_2', 'usr_3'], $ids);
        self::assertSame(['pagination[page]' => 1, 'pagination[limit]' => 2], $mock->requests()[0]->query);
        self::assertSame(['pagination[page]' => 2, 'pagination[limit]' => 2], $mock->requests()[1]->query);
    }

    public function testListFiltersAndDatesAreSpelledOut(): void
    {
        $mock = MockPocketID::create(['GET /api/admin/audit-logs' => MockPocketID::json(['data' => null, 'pagination' => []])]);

        $page = $mock->pocketId()->auditLogs()->listAuditLogs(
            filtersEvent: ['SIGN_IN', 'TOKEN_SIGN_IN'],
            from: new \DateTimeImmutable('2026-10-01T00:00:00+02:00'),
            filtersUserID: 'usr_1',
        );

        self::assertSame([], $page->items);
        self::assertSame(
            ['filters[event]' => ['SIGN_IN', 'TOKEN_SIGN_IN'], 'from' => '2026-09-30T22:00:00Z', 'filters[userID]' => 'usr_1'],
            $mock->requests()[0]->query,
        );
    }

    public function testAPatchSendsOnlyTheGivenFieldsAndClearSendsNull(): void
    {
        $mock = MockPocketID::create(['PATCH /api/admin/users/usr_1' => MockPocketID::json(['id' => 'usr_1'])]);

        $mock->pocketId()->users()->updateUser(
            id: 'usr_1',
            displayName: 'Ada L.',
            locale: Clear::value(),
            email: null,
        );

        self::assertSame(['displayName' => 'Ada L.', 'locale' => null], $mock->requests()[0]->body);
    }

    public function testAPutReplacesTheUser(): void
    {
        $mock = MockPocketID::create(['PUT /api/admin/users/usr_1' => MockPocketID::json(['id' => 'usr_1'])]);

        $mock->pocketId()->users()->replaceUser(id: 'usr_1', username: 'ada', firstName: 'Ada', isAdmin: false);

        self::assertSame(['username' => 'ada', 'firstName' => 'Ada', 'isAdmin' => false], $mock->requests()[0]->body);
    }

    public function testAnAssociationListIsReplacedAsAWhole(): void
    {
        $mock = MockPocketID::create(['PUT /api/admin/users/usr_1/user-groups' => MockPocketID::json(['id' => 'usr_1'])]);

        $mock->pocketId()->users()->setUserGroups('usr_1', userGroupIds: ['grp_1', 'grp_2']);

        self::assertSame(['userGroupIds' => ['grp_1', 'grp_2']], $mock->requests()[0]->body);
    }

    public function testAnArrayBodyIsSentAsIs(): void
    {
        $mock = MockPocketID::create([
            'PUT /api/admin/custom-claims/user/usr_1' => MockPocketID::json([['key' => 'external-id', 'value' => '42']]),
        ]);

        $claims = $mock->pocketId()->customClaims()->setUserCustomClaims('usr_1', [['key' => 'external-id', 'value' => '42']]);

        self::assertSame([['key' => 'external-id', 'value' => '42']], $mock->requests()[0]->body);
        self::assertInstanceOf(CustomClaimDto::class, $claims[0]);
        self::assertSame('external-id', $claims[0]->key);
    }

    public function testABinaryResponseIsReturnedAsAString(): void
    {
        $mock = MockPocketID::create(['GET /api/users/usr_1/profile-picture.png' => MockPocketID::text("\x89PNG\r\n")]);

        self::assertSame("\x89PNG\r\n", $mock->pocketId()->users()->getUserProfilePicture('usr_1'));
    }

    public function testAFileIsUploadedFromItsPath(): void
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'pocketid');
        file_put_contents($path, 'image');
        $mock = MockPocketID::create(['PUT /api/admin/users/usr_1/profile-picture' => MockPocketID::json([], 204)]);

        try {
            $mock->pocketId()->users()->updateUserProfilePicture('usr_1', file: $path);
        } finally {
            unlink($path);
        }

        $mock->assertSent('PUT', '/api/admin/users/usr_1/profile-picture');
        self::assertNull($mock->requests()[0]->body);
    }

    public function testANoContentResponseReturnsNothing(): void
    {
        $mock = MockPocketID::create(['DELETE /api/admin/users/usr_1' => MockPocketID::json([], 204)]);

        $mock->pocketId()->users()->deleteUser('usr_1');

        $mock->assertSent('DELETE', '/api/admin/users/usr_1');
    }

    /**
     * La spec décrit deux succès : 200 avec le changement en attente, 204 sans.
     */
    public function testANoContentAlternativeGivesAnEmptyDto(): void
    {
        $mock = MockPocketID::create(['GET /api/users/me/email-change' => MockPocketID::json([], 204)]);

        $change = $mock->pocketId()->me()->getPendingEmailChange();

        self::assertNull($change->email);
        self::assertNull($change->expiresAt);
    }

    public function testInstanceEndpointsLiveOutsideApi(): void
    {
        $mock = MockPocketID::create(['GET /healthz' => MockPocketID::json([], 204)]);

        $mock->pocketId()->instance()->checkHealth();

        $mock->assertSent('GET', '/healthz');
    }

    public function testPathParametersAreUrlEncoded(): void
    {
        $mock = MockPocketID::create(['GET /api/admin/users/*' => MockPocketID::json([])]);

        $mock->pocketId()->users()->getUser('usr/1');

        self::assertSame('/api/admin/users/usr%2F1', $mock->requests()[0]->path);
    }
}
