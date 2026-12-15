<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `AppConfigVariableDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class AppConfigVariableDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?bool $envOverride = null,
        public ?bool $isPublic = null,
        public ?string $key = null,
        public ?string $type = null,
        public ?string $value = null,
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
            envOverride: Cast::bool($data['envOverride'] ?? null),
            isPublic: Cast::bool($data['isPublic'] ?? null),
            key: Cast::string($data['key'] ?? null),
            type: Cast::string($data['type'] ?? null),
            value: Cast::string($data['value'] ?? null),
            raw: $data,
        );
    }
}
