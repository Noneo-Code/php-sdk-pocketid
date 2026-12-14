<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Schéma `ClientCreatedDto` de la spec Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final readonly class ClientCreatedDto
{
    /**
     * @param list<UserGroupMinimalDto>|null $allowedUserGroups
     * @param list<string>|null              $callbackURLs
     * @param list<string>|null              $logoutCallbackURLs
     * @param array<array-key, mixed>        $raw                corps d'origine, champs non documentés compris
     */
    public function __construct(
        #[\SensitiveParameter] public ?int $accessTokenDurationMinutes = null,
        public ?array $allowedUserGroups = null,
        public ?string $backchannelLogoutURL = null,
        public ?array $callbackURLs = null,
        public ?string $claimMappingPolicyId = null,
        public ?string $clientType = null,
        #[\SensitiveParameter] public ?ClientSecretCreatedDto $createdSecret = null,
        #[\SensitiveParameter] public ?ClientCredentialsDto $credentials = null,
        public ?bool $deviceCodeEnabled = null,
        public ?bool $disabled = null,
        public ?bool $hasDarkLogo = null,
        public ?bool $hasLogo = null,
        public ?string $id = null,
        public ?bool $isGroupRestricted = null,
        public ?bool $isPublic = null,
        public ?string $launchURL = null,
        public ?array $logoutCallbackURLs = null,
        public ?string $name = null,
        public ?string $notes = null,
        public ?bool $pkceEnabled = null,
        public ?bool $pkceSupported = null,
        #[\SensitiveParameter] public ?int $refreshTokenDurationMinutes = null,
        public ?bool $requiresPushedAuthorizationRequests = null,
        public ?bool $requiresReauthentication = null,
        public ?bool $skipConsent = null,
        #[\SensitiveParameter] public ?string $tokenSigningAlg = null,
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
            accessTokenDurationMinutes: Cast::int($data['accessTokenDurationMinutes'] ?? null),
            allowedUserGroups: Cast::objects($data['allowedUserGroups'] ?? null, UserGroupMinimalDto::fromArray(...)),
            backchannelLogoutURL: Cast::string($data['backchannelLogoutURL'] ?? null),
            callbackURLs: Cast::strings($data['callbackURLs'] ?? null),
            claimMappingPolicyId: Cast::string($data['claimMappingPolicyId'] ?? null),
            clientType: Cast::string($data['clientType'] ?? null),
            createdSecret: Cast::object($data['createdSecret'] ?? null, ClientSecretCreatedDto::fromArray(...)),
            credentials: Cast::object($data['credentials'] ?? null, ClientCredentialsDto::fromArray(...)),
            deviceCodeEnabled: Cast::bool($data['deviceCodeEnabled'] ?? null),
            disabled: Cast::bool($data['disabled'] ?? null),
            hasDarkLogo: Cast::bool($data['hasDarkLogo'] ?? null),
            hasLogo: Cast::bool($data['hasLogo'] ?? null),
            id: Cast::string($data['id'] ?? null),
            isGroupRestricted: Cast::bool($data['isGroupRestricted'] ?? null),
            isPublic: Cast::bool($data['isPublic'] ?? null),
            launchURL: Cast::string($data['launchURL'] ?? null),
            logoutCallbackURLs: Cast::strings($data['logoutCallbackURLs'] ?? null),
            name: Cast::string($data['name'] ?? null),
            notes: Cast::string($data['notes'] ?? null),
            pkceEnabled: Cast::bool($data['pkceEnabled'] ?? null),
            pkceSupported: Cast::bool($data['pkceSupported'] ?? null),
            refreshTokenDurationMinutes: Cast::int($data['refreshTokenDurationMinutes'] ?? null),
            requiresPushedAuthorizationRequests: Cast::bool($data['requiresPushedAuthorizationRequests'] ?? null),
            requiresReauthentication: Cast::bool($data['requiresReauthentication'] ?? null),
            skipConsent: Cast::bool($data['skipConsent'] ?? null),
            tokenSigningAlg: Cast::string($data['tokenSigningAlg'] ?? null),
            raw: $data,
        );
    }
}
