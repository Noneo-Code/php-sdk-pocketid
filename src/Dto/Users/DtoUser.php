<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Dto\Users;

use Noneo\Sdk\PocketID\Dto\CustomClaims\DtoCustomClaim;
use Noneo\Sdk\PocketID\Dto\UserGroups\DtoUserGroup;

class DtoUser
{
    public function __construct(
        public string $id,
        public ?string $email,
        public string $username,
        public string $firstName,
        public ?string $lastName,
        public string $displayName,
        public bool $emailVerified,
        public bool $disabled,
        public bool $isAdmin,
        public array $customClaims,
        public array $userGroups,
        public ?string $ldapId = null,
        public ?string $locale = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            email: $data['email'] ?? null,
            username: $data['username'],
            firstName: $data['firstName'],
            lastName: $data['lastName'] ?? null,
            displayName: $data['displayName'],
            emailVerified: $data['emailVerified'],
            ldapId: $data['ldapId'],
            locale: $data['locale'],
            disabled: $data['disabled'],
            isAdmin: $data['isAdmin'],
            customClaims: array_map(fn (array $data) => DtoCustomClaim::fromArray($data), $data['customClaims'] ?? []),
            userGroups: array_map(fn (array $data) => DtoUserGroup::fromArray($data), $data['userGroups'] ?? []),
        );
    }
}
