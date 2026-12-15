<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `WebauthnCredentialDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class WebauthnCredentialDto
{
    /**
     * @param list<string>|null       $transport
     * @param array<array-key, mixed> $raw       corps d'origine, champs non documentés compris
     */
    public function __construct(
        public ?string $aaguid = null,
        public ?string $attestationType = null,
        public ?bool $attestationVerified = null,
        public ?bool $backupEligible = null,
        public ?bool $backupState = null,
        public ?\DateTimeImmutable $createdAt = null,
        #[\SensitiveParameter] public ?string $credentialID = null,
        public ?bool $hasIcon = null,
        public ?string $id = null,
        public ?string $name = null,
        public ?array $transport = null,
        public ?string $verifiedAuthenticatorName = null,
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
            aaguid: Cast::string($data['aaguid'] ?? null),
            attestationType: Cast::string($data['attestationType'] ?? null),
            attestationVerified: Cast::bool($data['attestationVerified'] ?? null),
            backupEligible: Cast::bool($data['backupEligible'] ?? null),
            backupState: Cast::bool($data['backupState'] ?? null),
            createdAt: Cast::dateTime($data['createdAt'] ?? null),
            credentialID: Cast::string($data['credentialID'] ?? null),
            hasIcon: Cast::bool($data['hasIcon'] ?? null),
            id: Cast::string($data['id'] ?? null),
            name: Cast::string($data['name'] ?? null),
            transport: Cast::strings($data['transport'] ?? null),
            verifiedAuthenticatorName: Cast::string($data['verifiedAuthenticatorName'] ?? null),
            raw: $data,
        );
    }
}
