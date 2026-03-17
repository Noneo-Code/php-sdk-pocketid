<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\OidcClients;

class DtoOidcClientPreview
{
    public function __construct(
        public array $idToken,
        public array $accessToken,
        public array $userInfo,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            idToken: $data['idToken'] ?? [],
            accessToken: $data['accessToken'] ?? [],
            userInfo: $data['userInfo'] ?? [],
        );
    }
}
