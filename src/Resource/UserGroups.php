<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\UserGroups\CreateUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\DeleteUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\GetUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\ListUserGroups;
use Noneo\Sdk\PocketID\Requests\UserGroups\UpdateUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\UpdateUserGroupAllowedOidcClients;
use Noneo\Sdk\PocketID\Requests\UserGroups\UpdateUserGroupUsers;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class UserGroups extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function listUserGroups(?string $search = null): Response
    {
        return $this->connector->send(new ListUserGroups($search));
    }

    public function getUserGroup(string $userGroupId): Response
    {
        return $this->connector->send(new GetUserGroup($userGroupId));
    }

    public function createUserGroup(string $friendlyName, string $name): Response
    {
        return $this->connector->send(new CreateUserGroup($friendlyName, $name));
    }

    public function updateUserGroup(string $userGroupId, string $friendlyName, string $name): Response
    {
        return $this->connector->send(new UpdateUserGroup($userGroupId, $friendlyName, $name));
    }

    public function deleteUserGroup(string $userGroupId): Response
    {
        return $this->connector->send(new DeleteUserGroup($userGroupId));
    }

    public function updateUserGroupUsers(string $userGroupId, array $userIds): Response
    {
        return $this->connector->send(new UpdateUserGroupUsers($userGroupId, $userIds));
    }

    public function updateUserGroupAllowedOidcClients(string $userGroupId, array $oidcClientIds): Response
    {
        return $this->connector->send(new UpdateUserGroupAllowedOidcClients($userGroupId, $oidcClientIds));
    }
}
