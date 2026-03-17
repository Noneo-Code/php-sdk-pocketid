<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\OidcClients;

class DtoOidcClientFederatedIdentity
{
    public function __construct(
        public string $issuer,
        public ?string $subject,
        public ?string $audience,
        public ?string $jwks,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            issuer: $data['issuer'],
            subject: $data['subject'] ?? null,
            audience: $data['audience'] ?? null,
            jwks: $data['jwks'] ?? null,
        );
    }
}
