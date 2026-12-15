<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `auditLogDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class AuditLogDto
{
    /**
     * @param array<array-key, mixed>|null $data
     * @param array<array-key, mixed>      $raw  corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $actorID = null,
        public ?string $actorName = null,
        public ?string $actorType = null,
        public ?string $city = null,
        public ?string $country = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?array $data = null,
        public ?string $device = null,
        public ?string $event = null,
        public ?string $id = null,
        public ?string $ipAddress = null,
        public ?string $userID = null,
        public ?string $username = null,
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
            actorID: Cast::string($data['actorID'] ?? null),
            actorName: Cast::string($data['actorName'] ?? null),
            actorType: Cast::string($data['actorType'] ?? null),
            city: Cast::string($data['city'] ?? null),
            country: Cast::string($data['country'] ?? null),
            createdAt: Cast::dateTime($data['createdAt'] ?? null),
            data: Cast::map($data['data'] ?? null),
            device: Cast::string($data['device'] ?? null),
            event: Cast::string($data['event'] ?? null),
            id: Cast::string($data['id'] ?? null),
            ipAddress: Cast::string($data['ipAddress'] ?? null),
            userID: Cast::string($data['userID'] ?? null),
            username: Cast::string($data['username'] ?? null),
            raw: $data,
        );
    }
}
