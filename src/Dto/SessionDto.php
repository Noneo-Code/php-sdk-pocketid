<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `sessionDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class SessionDto
{
    /**
     * @param array<array-key, mixed> $raw corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $authenticationMethod = null,
        public ?string $browser = null,
        public ?string $city = null,
        public ?string $country = null,
        public ?\DateTimeImmutable $createdAt = null,
        public ?bool $current = null,
        public ?bool $deviceBound = null,
        public ?string $deviceType = null,
        public ?\DateTimeImmutable $expiresAt = null,
        public ?string $id = null,
        public ?string $ipAddress = null,
        public ?\DateTimeImmutable $lastActiveAt = null,
        public ?string $os = null,
        public ?string $userAgent = null,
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
            authenticationMethod: Cast::string($data['authenticationMethod'] ?? null),
            browser: Cast::string($data['browser'] ?? null),
            city: Cast::string($data['city'] ?? null),
            country: Cast::string($data['country'] ?? null),
            createdAt: Cast::dateTime($data['createdAt'] ?? null),
            current: Cast::bool($data['current'] ?? null),
            deviceBound: Cast::bool($data['deviceBound'] ?? null),
            deviceType: Cast::string($data['deviceType'] ?? null),
            expiresAt: Cast::dateTime($data['expiresAt'] ?? null),
            id: Cast::string($data['id'] ?? null),
            ipAddress: Cast::string($data['ipAddress'] ?? null),
            lastActiveAt: Cast::dateTime($data['lastActiveAt'] ?? null),
            os: Cast::string($data['os'] ?? null),
            userAgent: Cast::string($data['userAgent'] ?? null),
            raw: $data,
        );
    }
}
