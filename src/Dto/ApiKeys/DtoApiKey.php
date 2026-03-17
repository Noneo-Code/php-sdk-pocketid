<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\ApiKeys;

class DtoApiKey
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $description,
        public string $expiresAt,
        public ?string $lastUsedAt,
        public string $createdAt,
        public bool $expirationEmailSent,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            description: $data['description'] ?? null,
            expiresAt: $data['expiresAt'],
            lastUsedAt: $data['lastUsedAt'] ?? null,
            createdAt: $data['createdAt'],
            expirationEmailSent: $data['expirationEmailSent'],
        );
    }
}
