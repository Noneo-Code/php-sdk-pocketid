<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `logoPresetDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class LogoPresetDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $darkLogoUrl = null,
        public ?string $logoUrl = null,
        public ?string $name = null,
        public ?string $reference = null,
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
            darkLogoUrl: Cast::string($data['darkLogoUrl'] ?? null),
            logoUrl: Cast::string($data['logoUrl'] ?? null),
            name: Cast::string($data['name'] ?? null),
            reference: Cast::string($data['reference'] ?? null),
            raw: $data,
        );
    }
}
