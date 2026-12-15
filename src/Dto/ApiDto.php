<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `apiResponseDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ApiDto
{
    /**
     * @param list<ApiPermissionDto>|null $permissions
     * @param array<array-key, mixed>     $raw         corps d'origine, champs non documentés compris
     */
    public function __construct(
        #[\SensitiveParameter] public ?string $accessTokenSigningAlg = null,
        public ?bool $allowCimdClients = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?array $permissions = null,
        public ?string $resource = null,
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
            accessTokenSigningAlg: Cast::string($data['accessTokenSigningAlg'] ?? null),
            allowCimdClients: Cast::bool($data['allowCimdClients'] ?? null),
            createdAt: Cast::dateTime($data['createdAt'] ?? null),
            id: Cast::string($data['id'] ?? null),
            name: Cast::string($data['name'] ?? null),
            permissions: Cast::objects($data['permissions'] ?? null, ApiPermissionDto::fromArray(...)),
            resource: Cast::string($data['resource'] ?? null),
            raw: $data,
        );
    }
}
