<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `warningsDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class WarningsDto
{
    /**
     * @param list<string>|null       $warnings
     * @param array<array-key, mixed> $raw      corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?array $warnings = null,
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
            warnings: Cast::strings($data['warnings'] ?? null),
            raw: $data,
        );
    }
}
