<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Dto;

use Noneo\Sdk\PocketID\Dto\CustomClaimDto;
use Noneo\Sdk\PocketID\Dto\UserDto;
use Noneo\Sdk\PocketID\Dto\UserGroupMinimalDto;
use PHPUnit\Framework\TestCase;

final class DtoTest extends TestCase
{
    public function testADocumentedPayloadIsMappedToTypedProperties(): void
    {
        $user = UserDto::fromArray([
            'id' => '4b5e2a4c-0f3e-4f55-9d0b-5f1c3c1b8e21',
            'username' => 'ada.lovelace',
            'email' => 'ada@example.com',
            'emailVerified' => true,
            'emailVerificationDeadline' => '2026-02-26T17:17:17Z',
            'firstName' => 'Ada',
            'lastName' => null,
            'displayName' => 'Ada Lovelace',
            'isAdmin' => false,
            'disabled' => false,
            'ldapId' => null,
            'locale' => 'fr',
            'customClaims' => [['key' => 'external-id', 'value' => '42']],
            'userGroups' => [['id' => 'grp_1', 'name' => 'MON_GROUPE', 'friendlyName' => 'App users', 'userCount' => 3]],
        ]);

        self::assertSame('ada.lovelace', $user->username);
        self::assertSame('ada@example.com', $user->email);
        self::assertTrue($user->emailVerified);
        self::assertSame('2026-02-26T17:17:17+00:00', $user->emailVerificationDeadline?->format(\DATE_ATOM));
        self::assertNull($user->lastName);
        self::assertFalse($user->isAdmin);
        self::assertInstanceOf(CustomClaimDto::class, $user->customClaims[0] ?? null);
        self::assertSame('42', $user->customClaims[0]->value);
        self::assertInstanceOf(UserGroupMinimalDto::class, $user->userGroups[0] ?? null);
        self::assertSame('MON_GROUPE', $user->userGroups[0]->name);
        self::assertSame(3, $user->userGroups[0]->userCount);
    }

    /**
     * Pocket ID sérialise une liste vide en `null` : la propriété l'est aussi.
     */
    public function testANullListStaysNull(): void
    {
        $user = UserDto::fromArray(['customClaims' => null, 'userGroups' => null]);

        self::assertNull($user->customClaims);
        self::assertNull($user->userGroups);
    }

    public function testAnAbsentFieldIsNull(): void
    {
        $user = UserDto::fromArray([]);

        self::assertNull($user->id);
        self::assertNull($user->emailVerificationDeadline);
        self::assertNull($user->userGroups);
        self::assertSame([], $user->raw);
    }

    public function testAnUnexpectedTypeBecomesNullWithoutThrowing(): void
    {
        $payload = ['username' => ['pas', 'une', 'chaîne'], 'isAdmin' => 'oui', 'emailVerificationDeadline' => 'jamais'];

        $user = UserDto::fromArray($payload);

        self::assertNull($user->username);
        self::assertNull($user->isAdmin);
        self::assertNull($user->emailVerificationDeadline);
        self::assertSame($payload, $user->raw);
    }

    public function testUndocumentedFieldsStayReachableThroughRaw(): void
    {
        $user = UserDto::fromArray(['id' => 'usr_1', 'champInconnu' => 42]);

        self::assertSame(42, $user->raw['champInconnu']);
    }

    public function testADtoCanBeBuiltByNameForFixtures(): void
    {
        $user = new UserDto(email: 'ada@example.com', userGroups: [new UserGroupMinimalDto(name: 'MON_GROUPE')]);

        self::assertSame('ada@example.com', $user->email);
        self::assertSame('MON_GROUPE', $user->userGroups[0]->name ?? null);
        self::assertNull($user->id);
        self::assertSame([], $user->raw);
    }
}
