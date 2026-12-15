<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ClaimMappingsPreview` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ClaimMappingsPreviewDto
{
    /**
     * @param array<array-key, mixed>|null $accessToken
     * @param array<array-key, mixed>|null $idToken
     * @param array<array-key, mixed>|null $userInfo
     * @param array<array-key, mixed>      $raw         corps d'origine, champs non documentés compris
     */
    public function __construct(
        #[\SensitiveParameter] public ?array $accessToken = null,
        #[\SensitiveParameter] public ?array $idToken = null,
        public ?array $userInfo = null,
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
            accessToken: Cast::map($data['accessToken'] ?? null),
            idToken: Cast::map($data['idToken'] ?? null),
            userInfo: Cast::map($data['userInfo'] ?? null),
            raw: $data,
        );
    }
}
