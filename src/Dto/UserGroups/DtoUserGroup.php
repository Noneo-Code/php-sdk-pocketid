<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\UserGroups;

use Noneo\Sdk\PocketID\Dto\CustomClaims\DtoCustomClaim;
use Noneo\Sdk\PocketID\Dto\Users\DtoUser;

class DtoUserGroup
{
    public function __construct(
        public string $id,
        public string $name,
        public string $friendlyName,
        public string $createdAt,
        public array $customClaims,
        public ?array $users = null,
        public ?string $ldapId = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            friendlyName: $data['friendlyName'],
            createdAt: $data['createdAt'],
            customClaims: array_map(fn (array $data) => DtoCustomClaim::fromArray($data), $data['customClaims'] ?? []),
            users: array_map(fn (array $data) => DtoUser::fromArray($data), $data['users'] ?? []),
        );
    }
}
