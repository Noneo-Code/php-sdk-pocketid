<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `UserGroupMinimalDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class UserGroupMinimalDto
{
    /**
     * @param list<CustomClaimDto>|null $customClaims
     * @param array<array-key, mixed>   $raw          corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?\DateTimeImmutable $createdAt = null,
        public ?array $customClaims = null,
        public ?string $friendlyName = null,
        public ?string $id = null,
        public ?string $ldapId = null,
        public ?string $name = null,
        public ?int $userCount = null,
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
            createdAt: Cast::dateTime($data['createdAt'] ?? null),
            customClaims: Cast::objects($data['customClaims'] ?? null, CustomClaimDto::fromArray(...)),
            friendlyName: Cast::string($data['friendlyName'] ?? null),
            id: Cast::string($data['id'] ?? null),
            ldapId: Cast::string($data['ldapId'] ?? null),
            name: Cast::string($data['name'] ?? null),
            userCount: Cast::int($data['userCount'] ?? null),
            raw: $data,
        );
    }
}
