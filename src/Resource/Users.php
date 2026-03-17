<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\Users\CreateOneTimeAccessToken;
use Noneo\Sdk\PocketID\Requests\Users\CreateOwnOneTimeAccessToken;
use Noneo\Sdk\PocketID\Requests\Users\CreateUser;
use Noneo\Sdk\PocketID\Requests\Users\DeleteUser;
use Noneo\Sdk\PocketID\Requests\Users\ExchangeOneTimeAccessToken;
use Noneo\Sdk\PocketID\Requests\Users\GetCurrentUser;
use Noneo\Sdk\PocketID\Requests\Users\GetUser;
use Noneo\Sdk\PocketID\Requests\Users\GetUserGroups;
use Noneo\Sdk\PocketID\Requests\Users\GetUserProfilePicture;
use Noneo\Sdk\PocketID\Requests\Users\ListUsers;
use Noneo\Sdk\PocketID\Requests\Users\ResetCurrentUserProfilePicture;
use Noneo\Sdk\PocketID\Requests\Users\ResetUserProfilePicture;
use Noneo\Sdk\PocketID\Requests\Users\SendEmailVerification;
use Noneo\Sdk\PocketID\Requests\Users\SendOneTimeAccessEmail;
use Noneo\Sdk\PocketID\Requests\Users\UpdateCurrentUser;
use Noneo\Sdk\PocketID\Requests\Users\UpdateCurrentUserProfilePicture;
use Noneo\Sdk\PocketID\Requests\Users\UpdateCustomClaim;
use Noneo\Sdk\PocketID\Requests\Users\UpdateUser;
use Noneo\Sdk\PocketID\Requests\Users\UpdateUserGroups;
use Noneo\Sdk\PocketID\Requests\Users\UpdateUserProfilePicture;
use Noneo\Sdk\PocketID\Requests\Users\VerifyEmail;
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

    public function getCurrentUser(): Response
    {
        return $this->connector->send(new GetCurrentUser());
    }

    public function createUser(
        ?string $email,
        bool $emailVerified,
        string $username,
        string $firstName,
        ?string $lastName,
        string $displayName,
        bool $disabled,
        bool $isAdmin,
        ?string $locale = null,
    ): Response {
        return $this->connector->send(
            new CreateUser($email, $emailVerified, $username, $firstName, $lastName, $displayName, $disabled, $isAdmin, $locale)
        );
    }

    public function updateUser(
        string $userId,
        ?string $email,
        bool $emailVerified,
        string $username,
        string $firstName,
        ?string $lastName,
        string $displayName,
        bool $disabled,
        bool $isAdmin,
        ?string $locale = null,
    ): Response {
        return $this->connector->send(
            new UpdateUser($userId, $email, $emailVerified, $username, $firstName, $lastName, $displayName, $disabled, $isAdmin, $locale)
        );
    }

    public function updateCurrentUser(
        ?string $email,
        bool $emailVerified,
        string $username,
        string $firstName,
        ?string $lastName,
        string $displayName,
        bool $disabled,
        bool $isAdmin,
        ?string $locale = null,
    ): Response {
        return $this->connector->send(
            new UpdateCurrentUser($email, $emailVerified, $username, $firstName, $lastName, $displayName, $disabled, $isAdmin, $locale)
        );
    }

    public function deleteUser(string $userId): Response
    {
        return $this->connector->send(new DeleteUser($userId));
    }

    public function getUserGroups(string $userId): Response
    {
        return $this->connector->send(new GetUserGroups($userId));
    }

    public function updateCustomClaim(string $userId, array $customClaims): Response
    {
        return $this->connector->send(new UpdateCustomClaim($userId, $customClaims));
    }

    public function updateUserGroups(string $userId, array $userGroups): Response
    {
        return $this->connector->send(new UpdateUserGroups($userId, $userGroups));
    }

    public function getUserProfilePicture(string $userId): Response
    {
        return $this->connector->send(new GetUserProfilePicture($userId));
    }

    public function updateUserProfilePicture(string $userId, string $filePath): Response
    {
        return $this->connector->send(new UpdateUserProfilePicture($userId, $filePath));
    }

    public function updateCurrentUserProfilePicture(string $filePath): Response
    {
        return $this->connector->send(new UpdateCurrentUserProfilePicture($filePath));
    }

    public function resetUserProfilePicture(string $userId): Response
    {
        return $this->connector->send(new ResetUserProfilePicture($userId));
    }

    public function resetCurrentUserProfilePicture(): Response
    {
        return $this->connector->send(new ResetCurrentUserProfilePicture());
    }

    public function createOwnOneTimeAccessToken(string $expiresAt): Response
    {
        return $this->connector->send(new CreateOwnOneTimeAccessToken($expiresAt));
    }

    public function createOneTimeAccessToken(string $userId, string $expiresAt): Response
    {
        return $this->connector->send(new CreateOneTimeAccessToken($userId, $expiresAt));
    }

    public function sendOneTimeAccessEmail(string $userId): Response
    {
        return $this->connector->send(new SendOneTimeAccessEmail($userId));
    }

    public function exchangeOneTimeAccessToken(string $token): Response
    {
        return $this->connector->send(new ExchangeOneTimeAccessToken($token));
    }

    public function sendEmailVerification(): Response
    {
        return $this->connector->send(new SendEmailVerification());
    }

    public function verifyEmail(string $token): Response
    {
        return $this->connector->send(new VerifyEmail($token));
    }
}
