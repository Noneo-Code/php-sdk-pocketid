<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `AccessibleClientDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class AccessibleClientDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $clientType = null,
        public ?bool $hasDarkLogo = null,
        public ?bool $hasLogo = null,
        public ?string $id = null,
        public ?\DateTimeImmutable $lastUsedAt = null,
        public ?string $launchURL = null,
        public ?string $name = null,
        public ?bool $requiresReauthentication = null,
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
            clientType: Cast::string($data['clientType'] ?? null),
            hasDarkLogo: Cast::bool($data['hasDarkLogo'] ?? null),
            hasLogo: Cast::bool($data['hasLogo'] ?? null),
            id: Cast::string($data['id'] ?? null),
            lastUsedAt: Cast::dateTime($data['lastUsedAt'] ?? null),
            launchURL: Cast::string($data['launchURL'] ?? null),
            name: Cast::string($data['name'] ?? null),
            requiresReauthentication: Cast::bool($data['requiresReauthentication'] ?? null),
            raw: $data,
        );
    }
}
