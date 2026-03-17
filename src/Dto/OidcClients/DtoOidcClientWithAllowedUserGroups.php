<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\OidcClients;

use Noneo\Sdk\PocketID\Dto\UserGroups\DtoUserGroup;

class DtoOidcClientWithAllowedUserGroups
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $hasLogo,
        public bool $hasDarkLogo,
        public ?string $launchURL,
        public bool $requiresReauthentication,
        public array $callbackURLs,
        public array $logoutCallbackURLs,
        public bool $isPublic,
        public bool $pkceEnabled,
        public DtoOidcClientCredentials $credentials,
        public bool $isGroupRestricted,
        public array $allowedUserGroups,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            hasLogo: $data['hasLogo'],
            hasDarkLogo: $data['hasDarkLogo'],
            launchURL: $data['launchURL'] ?? null,
            requiresReauthentication: $data['requiresReauthentication'],
            callbackURLs: $data['callbackURLs'] ?? [],
            logoutCallbackURLs: $data['logoutCallbackURLs'] ?? [],
            isPublic: $data['isPublic'],
            pkceEnabled: $data['pkceEnabled'],
            credentials: DtoOidcClientCredentials::fromArray($data['credentials']),
            isGroupRestricted: $data['isGroupRestricted'],
            allowedUserGroups: array_map(
                fn (array $data) => DtoUserGroup::fromArray($data),
                $data['allowedUserGroups'] ?? [],
            ),
        );
    }
}
