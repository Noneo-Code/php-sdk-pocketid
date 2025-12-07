<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\CustomClaims;

class DtoCustomClaim
{
    public function __construct(
        public string $key,
        public string $value,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(key: $data['key'], value: $data['value']);
    }
}
