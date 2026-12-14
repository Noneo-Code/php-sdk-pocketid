<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `UserDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class UserDto
{
    /**
     * @param list<CustomClaimDto>|null      $customClaims
     * @param list<UserGroupMinimalDto>|null $userGroups
     * @param array<array-key, mixed>        $raw          corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?array $customClaims = null,
        public ?bool $disabled = null,
        public ?string $displayName = null,
        public ?string $email = null,
        public ?\DateTimeImmutable $emailVerificationDeadline = null,
        public ?bool $emailVerified = null,
        public ?string $firstName = null,
        public ?string $id = null,
        public ?bool $isAdmin = null,
        public ?string $lastName = null,
        public ?string $ldapId = null,
        public ?string $locale = null,
        public ?array $userGroups = null,
        public ?string $username = null,
        public array $raw = [],
    ) {
    }

    /**
     * Toute valeur absente ou d'un type inattendu devient `null` ; elle reste
     * lisible dans `raw`.
     *
     * @param array<array-key, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            customClaims: Cast::objects($data['customClaims'] ?? null, CustomClaimDto::fromArray(...)),
            disabled: Cast::bool($data['disabled'] ?? null),
            displayName: Cast::string($data['displayName'] ?? null),
            email: Cast::string($data['email'] ?? null),
            emailVerificationDeadline: Cast::dateTime($data['emailVerificationDeadline'] ?? null),
            emailVerified: Cast::bool($data['emailVerified'] ?? null),
            firstName: Cast::string($data['firstName'] ?? null),
            id: Cast::string($data['id'] ?? null),
            isAdmin: Cast::bool($data['isAdmin'] ?? null),
            lastName: Cast::string($data['lastName'] ?? null),
            ldapId: Cast::string($data['ldapId'] ?? null),
            locale: Cast::string($data['locale'] ?? null),
            userGroups: Cast::objects($data['userGroups'] ?? null, UserGroupMinimalDto::fromArray(...)),
            username: Cast::string($data['username'] ?? null),
            raw: $data,
        );
    }
}
