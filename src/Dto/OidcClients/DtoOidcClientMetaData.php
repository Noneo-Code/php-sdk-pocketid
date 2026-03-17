<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\OidcClients;

class DtoOidcClientMetaData
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $hasLogo,
        public bool $hasDarkLogo,
        public ?string $launchURL,
        public bool $requiresReauthentication,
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
        );
    }
}
