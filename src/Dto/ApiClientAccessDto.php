<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `apiClientAccessDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ApiClientAccessDto
{
    /**
     * @param list<string>|null       $cimdGrantedPermissionIds
     * @param list<string>|null       $clientPermissionIds
     * @param list<string>|null       $userDelegatedPermissionIds
     * @param array<array-key, mixed> $raw                        corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?bool $cimdGrantedAccess = null,
        public ?array $cimdGrantedPermissionIds = null,
        public ?ApiClientDto $client = null,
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
            cimdGrantedAccess: Cast::bool($data['cimdGrantedAccess'] ?? null),
            cimdGrantedPermissionIds: Cast::strings($data['cimdGrantedPermissionIds'] ?? null),
            client: Cast::object($data['client'] ?? null, ApiClientDto::fromArray(...)),
            clientAccess: Cast::bool($data['clientAccess'] ?? null),
            clientPermissionIds: Cast::strings($data['clientPermissionIds'] ?? null),
            userDelegatedAccess: Cast::bool($data['userDelegatedAccess'] ?? null),
            userDelegatedPermissionIds: Cast::strings($data['userDelegatedPermissionIds'] ?? null),
            raw: $data,
        );
    }
}
