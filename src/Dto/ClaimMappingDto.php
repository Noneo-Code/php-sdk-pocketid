<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ClaimMappingDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ClaimMappingDto
{
    /**
     * @param list<string>|null       $scope
     * @param array<array-key, mixed> $raw   corps d'origine, champs non documentés compris
     */
    public function __construct(
        #[\SensitiveParameter] public ?bool $accessToken = null,
        public ?string $claimName = null,
        #[\SensitiveParameter] public ?bool $idToken = null,
        public ?array $scope = null,
        public ?string $sourceType = null,
        public ?string $sourceValue = null,
        public ?bool $userInfo = null,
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
            accessToken: Cast::bool($data['accessToken'] ?? null),
            claimName: Cast::string($data['claimName'] ?? null),
            idToken: Cast::bool($data['idToken'] ?? null),
            scope: Cast::strings($data['scope'] ?? null),
            sourceType: Cast::string($data['sourceType'] ?? null),
            sourceValue: Cast::string($data['sourceValue'] ?? null),
            userInfo: Cast::bool($data['userInfo'] ?? null),
            raw: $data,
        );
    }
}
