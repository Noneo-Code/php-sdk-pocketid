<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `CustomScopeDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class CustomScopeDto
{
    /**
     * @param list<string>|null       $policies
     * @param array<array-key, mixed> $raw      corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?\DateTimeImmutable $createdAt = null,
        public ?string $description = null,
        public ?string $icon = null,
        public ?string $id = null,
        public ?string $key = null,
        public ?string $name = null,
        public ?array $policies = null,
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
            description: Cast::string($data['description'] ?? null),
            icon: Cast::string($data['icon'] ?? null),
            id: Cast::string($data['id'] ?? null),
            key: Cast::string($data['key'] ?? null),
            name: Cast::string($data['name'] ?? null),
            policies: Cast::strings($data['policies'] ?? null),
            raw: $data,
        );
    }
}
