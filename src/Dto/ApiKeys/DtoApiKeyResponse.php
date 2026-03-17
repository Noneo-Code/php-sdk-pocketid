<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\ApiKeys;

class DtoApiKeyResponse
{
    public function __construct(
        public DtoApiKey $apiKey,
        public string $token,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            apiKey: DtoApiKey::fromArray($data['apiKey']),
            token: $data['token'],
        );
    }
}
