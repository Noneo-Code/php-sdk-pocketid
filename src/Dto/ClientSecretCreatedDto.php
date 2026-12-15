<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ClientSecretCreatedDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ClientSecretCreatedDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?\DateTimeImmutable $createdAt = null,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?string $id = null,
        public ?bool $isActive = null,
        public ?string $prefix = null,
        #[\SensitiveParameter] public ?string $secret = null,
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
            isActive: Cast::bool($data['isActive'] ?? null),
            prefix: Cast::string($data['prefix'] ?? null),
            secret: Cast::string($data['secret'] ?? null),
            raw: $data,
        );
    }
}
