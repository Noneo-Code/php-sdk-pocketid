<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `signupTokenDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class SignupTokenDto
{
    /**
     * @param list<UserGroupMinimalDto>|null $userGroups
     * @param array<array-key, mixed>        $raw        corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?string $id = null,
        public ?string $prefix = null,
        public ?string $sentTo = null,
        #[\SensitiveParameter] public ?string $token = null,
        public ?int $usageCount = null,
        public ?int $usageLimit = null,
        public ?array $userGroups = null,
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
            expiresAt: Cast::dateTime($data['expiresAt'] ?? null),
            id: Cast::string($data['id'] ?? null),
            prefix: Cast::string($data['prefix'] ?? null),
            sentTo: Cast::string($data['sentTo'] ?? null),
            token: Cast::string($data['token'] ?? null),
            usageCount: Cast::int($data['usageCount'] ?? null),
            usageLimit: Cast::int($data['usageLimit'] ?? null),
            userGroups: Cast::objects($data['userGroups'] ?? null, UserGroupMinimalDto::fromArray(...)),
            raw: $data,
        );
    }
}
