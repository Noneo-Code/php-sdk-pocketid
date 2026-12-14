<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `apiClientGrantDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ApiClientGrantDto
{
    /**
     * @param list<string>|null       $clientPermissionIds
     * @param list<string>|null       $userDelegatedPermissionIds
     * @param array<array-key, mixed> $raw                        corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?bool $clientAccess = null,
        public ?array $clientPermissionIds = null,
        public ?bool $userDelegatedAccess = null,
        public ?array $userDelegatedPermissionIds = null,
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
            clientAccess: Cast::bool($data['clientAccess'] ?? null),
            clientPermissionIds: Cast::strings($data['clientPermissionIds'] ?? null),
            userDelegatedAccess: Cast::bool($data['userDelegatedAccess'] ?? null),
            userDelegatedPermissionIds: Cast::strings($data['userDelegatedPermissionIds'] ?? null),
            raw: $data,
        );
    }
}
