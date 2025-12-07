<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\Users\CreateUser;
use Noneo\Sdk\PocketID\Requests\Users\GetUser;
use Noneo\Sdk\PocketID\Requests\Users\ListUsers;
use Noneo\Sdk\PocketID\Requests\Users\UpdateCustomClaim;
use Noneo\Sdk\PocketID\Requests\Users\UpdateUserGroups;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Users extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function listUsers(?string $search = null): Response
    {
        return $this->connector->send(new ListUsers($search));
    }

    public function getUser(string $userId): Response
    {
        return $this->connector->send(new GetUser($userId));
    }

    public function createUser(
        string $email,
        string $username,
        string $firstName,
        string $lastName,
        string $displayName,
        bool $disabled,
        bool $isAdmin,
        ?string $locale = null,
    ): Response {
        return $this->connector->send(
            new CreateUser($email, $username, $firstName, $lastName, $displayName, $disabled, $isAdmin, $locale)
        );
    }

    public function updateCustomClaim(string $userId, array $customClaims): Response
    {
        return $this->connector->send(new UpdateCustomClaim($userId, $customClaims));
    }

    public function updateUserGroups(string $userId, array $userGroups): Response
    {
        return $this->connector->send(new UpdateUserGroups($userId, $userGroups));
    }
}
