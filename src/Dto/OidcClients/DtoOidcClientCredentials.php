<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\OidcClients;

class DtoOidcClientCredentials
{
    public function __construct(
        public array $federatedIdentities,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            federatedIdentities: array_map(
                fn (array $data) => DtoOidcClientFederatedIdentity::fromArray($data),
                $data['federatedIdentities'] ?? [],
            ),
        );
    }
}
