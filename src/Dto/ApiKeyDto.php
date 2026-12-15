<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `apiKeyDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ApiKeyDto
{
    /**
     * @param list<string>|null       $scopes
     * @param array<array-key, mixed> $raw    corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?\DateTimeImmutable $createdAt = null,
        public ?string $description = null,
        public ?bool $expirationEmailSent = null,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?string $id = null,
        public ?\DateTimeImmutable $lastUsedAt = null,
        public ?string $name = null,
        public ?\DateTimeImmutable $previousKeyExpiresAt = null,
        public ?array $scopes = null,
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
            expirationEmailSent: Cast::bool($data['expirationEmailSent'] ?? null),
            expiresAt: Cast::dateTime($data['expiresAt'] ?? null),
            id: Cast::string($data['id'] ?? null),
            lastUsedAt: Cast::dateTime($data['lastUsedAt'] ?? null),
            name: Cast::string($data['name'] ?? null),
            previousKeyExpiresAt: Cast::dateTime($data['previousKeyExpiresAt'] ?? null),
            scopes: Cast::strings($data['scopes'] ?? null),
            raw: $data,
        );
    }
}
