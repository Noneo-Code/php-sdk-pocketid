<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `AuthorizedClientDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class AuthorizedClientDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?ClientMetaDataDto $client = null,
        public ?\DateTimeImmutable $lastUsedAt = null,
        public ?string $scope = null,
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
            client: Cast::object($data['client'] ?? null, ClientMetaDataDto::fromArray(...)),
            lastUsedAt: Cast::dateTime($data['lastUsedAt'] ?? null),
            scope: Cast::string($data['scope'] ?? null),
            raw: $data,
        );
    }
}
