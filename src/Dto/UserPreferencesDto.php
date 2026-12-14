<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `UserPreferencesDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class UserPreferencesDto
{
    /**
     * @param list<string>|null       $pinnedApps
     * @param array<array-key, mixed> $raw        corps d'origine, champs non documentés compris
     */
    public function __construct(
        #[\SensitiveParameter] public ?bool $apiKeyExpiryEmails = null,
        public ?\DateTimeImmutable $backupPasskeyReminderDismissedAt = null,
        public ?bool $emailLoginCodes = null,
        public ?array $pinnedApps = null,
        public ?string $signInNotifications = null,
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
            apiKeyExpiryEmails: Cast::bool($data['apiKeyExpiryEmails'] ?? null),
            backupPasskeyReminderDismissedAt: Cast::dateTime($data['backupPasskeyReminderDismissedAt'] ?? null),
            emailLoginCodes: Cast::bool($data['emailLoginCodes'] ?? null),
            pinnedApps: Cast::strings($data['pinnedApps'] ?? null),
            signInNotifications: Cast::string($data['signInNotifications'] ?? null),
            raw: $data,
        );
    }
}
