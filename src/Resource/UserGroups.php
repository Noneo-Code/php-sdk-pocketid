<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Dto\UserGroupDto;
use Noneo\Sdk\PocketID\Dto\UserGroupMinimalDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\UserGroups\CreateUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\DeleteUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\GetUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\ListUserGroups;
use Noneo\Sdk\PocketID\Requests\UserGroups\ReplaceUserGroup;
use Noneo\Sdk\PocketID\Requests\UserGroups\SetUserGroupUsers;
use Noneo\Sdk\PocketID\Requests\UserGroups\UpdateUserGroup;

/**
 * Section « UserGroups » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class UserGroups
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List user groups.
     *
     * `GET /api/admin/user-groups`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $search          Search term to filter user groups by name
     * @param int|null    $paginationPage  Page number for pagination
     * @param int|null    $paginationLimit Number of items per page
     * @param string|null $sortColumn      Column to sort by (valeurs : createdAt, friendlyName, name, userCount)
     * @param string|null $sortDirection   Sort direction (valeurs : asc, desc)
     *
     * @return Page<UserGroupMinimalDto>
     */
    public function listUserGroups(
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
    ): Page {
        $response = $this->connector->send(new ListUserGroups(
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
        ));

        return ResponseDecoder::page($response, UserGroupMinimalDto::fromArray(...));
    }

    /**
     * Create user group.
     *
     * `POST /api/admin/user-groups`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function createUserGroup(
        string $friendlyName,
        string $name,
        ?string $notes = null,
    ): UserGroupDto {
        $response = $this->connector->send(new CreateUserGroup(
            friendlyName: $friendlyName,
            name: $name,
            notes: $notes,
        ));

        return UserGroupDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Get user group by ID.
     *
     * `GET /api/admin/user-groups/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User Group ID
     */
    public function getUserGroup(string $id): UserGroupDto
    {
        $response = $this->connector->send(new GetUserGroup(id: $id));

        return UserGroupDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update user group.
     *
     * `PUT /api/admin/user-groups/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User Group ID
     */
    public function replaceUserGroup(
        string $id,
        string $friendlyName,
        string $name,
        ?string $notes = null,
    ): UserGroupDto {
        $response = $this->connector->send(new ReplaceUserGroup(
            id: $id,
            friendlyName: $friendlyName,
            name: $name,
            notes: $notes,
        ));

        return UserGroupDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update user group.
     *
     * `PATCH /api/admin/user-groups/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User Group ID
     */
    public function updateUserGroup(
        string $id,
        ?string $friendlyName = null,
        ?string $name = null,
        ?string $notes = null,
    ): UserGroupDto {
        $response = $this->connector->send(new UpdateUserGroup(
            id: $id,
            friendlyName: $friendlyName,
            name: $name,
            notes: $notes,
        ));

        return UserGroupDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete user group.
     *
     * `DELETE /api/admin/user-groups/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User Group ID
     */
    public function deleteUserGroup(string $id): void
    {
        $this->connector->send(new DeleteUserGroup(id: $id));
    }

    /**
     * Update users in a group.
     *
     * `PUT /api/admin/user-groups/{id}/users`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string       $id      User Group ID
     * @param list<string> $userIds
     */
    public function setUserGroupUsers(string $id, array $userIds): UserGroupDto
    {
        $response = $this->connector->send(new SetUserGroupUsers(id: $id, userIds: $userIds));

        return UserGroupDto::fromArray(ResponseDecoder::object($response));
    }
}
