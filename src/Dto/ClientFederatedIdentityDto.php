<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ClientFederatedIdentityDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ClientFederatedIdentityDto
{
    /**
     * @param array<array-key, mixed>|null $publicKeys
     * @param array<array-key, mixed>      $raw        corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $audience = null,
        public ?string $issuer = null,
        public ?string $jwks = null,
        public ?array $publicKeys = null,
        public ?bool $replayProtection = null,
        public ?string $subject = null,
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
            audience: Cast::string($data['audience'] ?? null),
            issuer: Cast::string($data['issuer'] ?? null),
            jwks: Cast::string($data['jwks'] ?? null),
            publicKeys: Cast::map($data['publicKeys'] ?? null),
            replayProtection: Cast::bool($data['replayProtection'] ?? null),
            subject: Cast::string($data['subject'] ?? null),
            raw: $data,
        );
    }
}
