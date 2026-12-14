<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `UserGroupDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class UserGroupDto
{
    /**
     * @param list<ClientMetaDataDto>|null $allowedClients
     * @param list<CustomClaimDto>|null    $customClaims
     * @param list<UserDto>|null           $users
     * @param array<array-key, mixed>      $raw            corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?array $allowedClients = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?array $customClaims = null,
        public ?string $friendlyName = null,
        public ?string $id = null,
        public ?string $ldapId = null,
        public ?string $name = null,
        public ?string $notes = null,
        public ?array $users = null,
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
            allowedClients: Cast::objects($data['allowedClients'] ?? null, ClientMetaDataDto::fromArray(...)),
            createdAt: Cast::dateTime($data['createdAt'] ?? null),
            customClaims: Cast::objects($data['customClaims'] ?? null, CustomClaimDto::fromArray(...)),
            friendlyName: Cast::string($data['friendlyName'] ?? null),
            id: Cast::string($data['id'] ?? null),
            ldapId: Cast::string($data['ldapId'] ?? null),
            name: Cast::string($data['name'] ?? null),
            notes: Cast::string($data['notes'] ?? null),
            users: Cast::objects($data['users'] ?? null, UserDto::fromArray(...)),
            raw: $data,
        );
    }
}
