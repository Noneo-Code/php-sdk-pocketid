<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ScimServiceProviderDTO` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ScimServiceProviderDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?\DateTimeImmutable $createdAt = null,
        public ?bool $disabled = null,
        public ?string $endpoint = null,
        #[\SensitiveParameter] public ?bool $hasToken = null,
        public ?string $id = null,
        public ?\DateTimeImmutable $lastSyncedAt = null,
        public ?bool $skipCertVerify = null,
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
            disabled: Cast::bool($data['disabled'] ?? null),
            endpoint: Cast::string($data['endpoint'] ?? null),
            hasToken: Cast::bool($data['hasToken'] ?? null),
            id: Cast::string($data['id'] ?? null),
            lastSyncedAt: Cast::dateTime($data['lastSyncedAt'] ?? null),
            skipCertVerify: Cast::bool($data['skipCertVerify'] ?? null),
            raw: $data,
        );
    }
}
