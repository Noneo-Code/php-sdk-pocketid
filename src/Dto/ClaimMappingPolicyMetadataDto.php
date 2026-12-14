<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ClaimMappingPolicyMetadataDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ClaimMappingPolicyMetadataDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?int $claimCount = null,
        public ?int $clientCount = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?string $id = null,
        public ?bool $isDefault = null,
        public ?string $name = null,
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
            claimCount: Cast::int($data['claimCount'] ?? null),
            clientCount: Cast::int($data['clientCount'] ?? null),
            createdAt: Cast::dateTime($data['createdAt'] ?? null),
            id: Cast::string($data['id'] ?? null),
            isDefault: Cast::bool($data['isDefault'] ?? null),
            name: Cast::string($data['name'] ?? null),
            raw: $data,
        );
    }
}
