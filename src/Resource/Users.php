<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\OneTimeAccessTokenDto;
use Noneo\Sdk\PocketID\Dto\UserDto;
use Noneo\Sdk\PocketID\Dto\UserGroupDto;
use Noneo\Sdk\PocketID\Dto\WebauthnCredentialDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\Users\CreateOneTimeAccessToken;
use Noneo\Sdk\PocketID\Requests\Users\CreateUser;
use Noneo\Sdk\PocketID\Requests\Users\DeleteUser;
use Noneo\Sdk\PocketID\Requests\Users\DeleteUserPasskey;
use Noneo\Sdk\PocketID\Requests\Users\GetUser;
use Noneo\Sdk\PocketID\Requests\Users\GetUserProfilePicture;
use Noneo\Sdk\PocketID\Requests\Users\ListUserGroups;
use Noneo\Sdk\PocketID\Requests\Users\ListUserPasskeys;
use Noneo\Sdk\PocketID\Requests\Users\ListUsers;
use Noneo\Sdk\PocketID\Requests\Users\ReplaceUser;
use Noneo\Sdk\PocketID\Requests\Users\ResetUserProfilePicture;
use Noneo\Sdk\PocketID\Requests\Users\SendOneTimeAccessEmail;
use Noneo\Sdk\PocketID\Requests\Users\SetUserGroups;
use Noneo\Sdk\PocketID\Requests\Users\UpdateUser;
use Noneo\Sdk\PocketID\Requests\Users\UpdateUserProfilePicture;

/**
 * Section « Users » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Users
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List users.
     *
     * `GET /api/admin/users`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null     $search               Search term to filter users
     * @param int|null        $paginationPage       Page number for pagination
     * @param int|null        $paginationLimit      Number of items per page
     * @param string|null     $sortColumn           Column to sort by (valeurs : createdAt, disabled, displayName, email, emailVerified, firstName, isAdmin, lastName, username)
     * @param string|null     $sortDirection        Sort direction (valeurs : asc, desc)
     * @param list<bool>|null $filtersDisabled      Only items whose disabled is one of these values
     * @param list<bool>|null $filtersEmailVerified Only items whose emailVerified is one of these values
     * @param list<bool>|null $filtersIsAdmin       Only items whose isAdmin is one of these values
     *
     * @return Page<UserDto>
     */
    public function listUsers(
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?array $filtersDisabled = null,
        ?array $filtersEmailVerified = null,
        ?array $filtersIsAdmin = null,
    ): Page {
        $response = $this->connector->send(new ListUsers(
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersDisabled: $filtersDisabled,
            filtersEmailVerified: $filtersEmailVerified,
            filtersIsAdmin: $filtersIsAdmin,
        ));

        return ResponseDecoder::page($response, UserDto::fromArray(...));
    }

    /**
     * Create user.
     *
     * `POST /api/admin/users`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<string>|Clear|null $userGroupIds
     */
    public function createUser(
        string $username,
        ?bool $disabled = null,
        ?string $displayName = null,
        string|Clear|null $email = null,
        ?bool $emailVerified = null,
        ?string $firstName = null,
        ?string $id = null,
        ?bool $isAdmin = null,
        ?string $lastName = null,
        string|Clear|null $locale = null,
        array|Clear|null $userGroupIds = null,
    ): UserDto {
        $response = $this->connector->send(new CreateUser(
            username: $username,
            disabled: $disabled,
            displayName: $displayName,
            email: $email,
            emailVerified: $emailVerified,
            firstName: $firstName,
            id: $id,
            isAdmin: $isAdmin,
            lastName: $lastName,
            locale: $locale,
            userGroupIds: $userGroupIds,
        ));

        return UserDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Get user by ID.
     *
     * `GET /api/admin/users/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User ID
     */
    public function getUser(string $id): UserDto
    {
        $response = $this->connector->send(new GetUser(id: $id));

        return UserDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update user.
     *
     * `PUT /api/admin/users/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                  $id           User ID
     * @param list<string>|Clear|null $userGroupIds
     */
    public function replaceUser(
        string $id,
        string $username,
        ?bool $disabled = null,
        ?string $displayName = null,
        string|Clear|null $email = null,
        ?bool $emailVerified = null,
        ?string $firstName = null,
        ?string $bodyId = null,
        ?bool $isAdmin = null,
        ?string $lastName = null,
        string|Clear|null $locale = null,
        array|Clear|null $userGroupIds = null,
    ): UserDto {
        $response = $this->connector->send(new ReplaceUser(
            id: $id,
            username: $username,
            disabled: $disabled,
            displayName: $displayName,
            email: $email,
            emailVerified: $emailVerified,
            firstName: $firstName,
            bodyId: $bodyId,
            isAdmin: $isAdmin,
            lastName: $lastName,
            locale: $locale,
            userGroupIds: $userGroupIds,
        ));

        return UserDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update user.
     *
     * `PATCH /api/admin/users/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string                  $id           User ID
     * @param list<string>|Clear|null $userGroupIds
     */
    public function updateUser(
        string $id,
        ?bool $disabled = null,
        ?string $displayName = null,
        string|Clear|null $email = null,
        ?bool $emailVerified = null,
        ?string $firstName = null,
        ?string $bodyId = null,
        ?bool $isAdmin = null,
        ?string $lastName = null,
        string|Clear|null $locale = null,
        array|Clear|null $userGroupIds = null,
        ?string $username = null,
    ): UserDto {
        $response = $this->connector->send(new UpdateUser(
            id: $id,
            disabled: $disabled,
            displayName: $displayName,
            email: $email,
            emailVerified: $emailVerified,
            firstName: $firstName,
            bodyId: $bodyId,
            isAdmin: $isAdmin,
            lastName: $lastName,
            locale: $locale,
            userGroupIds: $userGroupIds,
            username: $username,
        ));

        return UserDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Delete user.
     *
     * `DELETE /api/admin/users/{id}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User ID
     */
    public function deleteUser(string $id): void
    {
        $this->connector->send(new DeleteUser(id: $id));
    }

    /**
     * Get user groups.
     *
     * `GET /api/admin/users/{id}/groups`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User ID
     *
     * @return list<UserGroupDto>
     */
    public function listUserGroups(string $id): array
    {
        $response = $this->connector->send(new ListUserGroups(id: $id));

        return array_map(UserGroupDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Request one-time access email (admin).
     *
     * `POST /api/admin/users/{id}/one-time-access-email`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string            $id  User ID
     * @param string|float|null $ttl A duration such as 15m or 24h, or a number of seconds
     */
    public function sendOneTimeAccessEmail(string $id, string|float|null $ttl = null): void
    {
        $this->connector->send(new SendOneTimeAccessEmail(id: $id, ttl: $ttl));
    }

    /**
     * Create one-time access token for user (admin).
     *
     * `POST /api/admin/users/{id}/one-time-access-token`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string            $id  User ID
     * @param string|float|null $ttl A duration such as 15m or 24h, or a number of seconds
     */
    public function createOneTimeAccessToken(string $id, string|float|null $ttl = null): OneTimeAccessTokenDto
    {
        $response = $this->connector->send(new CreateOneTimeAccessToken(id: $id, ttl: $ttl));

        return OneTimeAccessTokenDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update user profile picture.
     *
     * `PUT /api/admin/users/{id}/profile-picture`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id   User ID
     * @param string $file chemin du fichier à envoyer
     */
    public function updateUserProfilePicture(string $id, string $file): void
    {
        $this->connector->send(new UpdateUserProfilePicture(id: $id, file: $file));
    }

    /**
     * Reset user profile picture.
     *
     * `DELETE /api/admin/users/{id}/profile-picture`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User ID
     */
    public function resetUserProfilePicture(string $id): void
    {
        $this->connector->send(new ResetUserProfilePicture(id: $id));
    }

    /**
     * Update user groups.
     *
     * `PUT /api/admin/users/{id}/user-groups`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string       $id           User ID
     * @param list<string> $userGroupIds
     */
    public function setUserGroups(string $id, array $userGroupIds): UserDto
    {
        $response = $this->connector->send(new SetUserGroups(id: $id, userGroupIds: $userGroupIds));

        return UserDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * List user passkeys.
     *
     * `GET /api/admin/users/{id}/webauthn-credentials`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id User ID
     *
     * @return list<WebauthnCredentialDto>
     */
    public function listUserPasskeys(string $id): array
    {
        $response = $this->connector->send(new ListUserPasskeys(id: $id));

        return array_map(WebauthnCredentialDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Delete user passkey.
     *
     * `DELETE /api/admin/users/{id}/webauthn-credentials/{credentialId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $id           User ID
     * @param string $credentialId Credential ID
     */
    public function deleteUserPasskey(string $id, #[\SensitiveParameter] string $credentialId): void
    {
        $this->connector->send(new DeleteUserPasskey(id: $id, credentialId: $credentialId));
    }

    /**
     * Get user profile picture.
     *
     * `GET /api/users/{id}/profile-picture.png`
     *
     * Authentification : aucune.
     *
     * @param string $id User ID
     */
    public function getUserProfilePicture(string $id): string
    {
        $response = $this->connector->send(new GetUserProfilePicture(id: $id));

        return ResponseDecoder::text($response);
    }
}
