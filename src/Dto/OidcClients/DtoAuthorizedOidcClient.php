<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\OidcClients;

class DtoAuthorizedOidcClient
{
    public function __construct(
        public string $scope,
        public DtoOidcClientMetaData $client,
        public string $lastUsedAt,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            scope: $data['scope'],
            client: DtoOidcClientMetaData::fromArray($data['client']),
            lastUsedAt: $data['lastUsedAt'],
        );
    }
}
