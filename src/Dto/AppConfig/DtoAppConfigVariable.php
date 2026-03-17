<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\AppConfig;

class DtoAppConfigVariable
{
    public function __construct(
        public string $key,
        public string $type,
        public string $value,
        public bool $isPublic,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            key: $data['key'],
            type: $data['type'],
            value: $data['value'],
            isPublic: $data['isPublic'] ?? false,
        );
    }
}
