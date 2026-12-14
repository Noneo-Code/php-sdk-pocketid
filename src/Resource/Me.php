<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Dto\AccessibleClientDto;
use Noneo\Sdk\PocketID\Dto\AuthorizedClientDto;
use Noneo\Sdk\PocketID\Dto\EmailChangeDto;
use Noneo\Sdk\PocketID\Dto\UserDto;
use Noneo\Sdk\PocketID\Dto\UserPreferencesDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\Me\CancelPendingEmailChange;
use Noneo\Sdk\PocketID\Requests\Me\GetCurrentUser;
use Noneo\Sdk\PocketID\Requests\Me\GetPendingEmailChange;
use Noneo\Sdk\PocketID\Requests\Me\GetPreferences;
use Noneo\Sdk\PocketID\Requests\Me\ListAccessibleClients;
use Noneo\Sdk\PocketID\Requests\Me\ListAuthorizedClients;
use Noneo\Sdk\PocketID\Requests\Me\ReplaceCurrentUser;
use Noneo\Sdk\PocketID\Requests\Me\ReplacePreferences;
use Noneo\Sdk\PocketID\Requests\Me\ResetProfilePicture;
use Noneo\Sdk\PocketID\Requests\Me\RevokeClientAuthorization;
use Noneo\Sdk\PocketID\Requests\Me\SendEmailVerification;
use Noneo\Sdk\PocketID\Requests\Me\UpdateCurrentUser;
use Noneo\Sdk\PocketID\Requests\Me\UpdatePreferences;
use Noneo\Sdk\PocketID\Requests\Me\UpdateProfilePicture;
use Noneo\Sdk\PocketID\Requests\Me\VerifyEmail;

/**
 * Section « Me » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class Me
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * Get current user.
     *
     * `GET /api/users/me`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function getCurrentUser(): UserDto
    {
        $response = $this->connector->send(new GetCurrentUser());

        return UserDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update current user.
     *
     * `PUT /api/users/me`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<string>|Clear|null $userGroupIds
     */
    public function replaceCurrentUser(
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
        $response = $this->connector->send(new ReplaceCurrentUser(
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
     * Update current user.
     *
     * `PATCH /api/users/me`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<string>|Clear|null $userGroupIds
     */
    public function updateCurrentUser(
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
        ?string $username = null,
    ): UserDto {
        $response = $this->connector->send(new UpdateCurrentUser(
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
            username: $username,
        ));

        return UserDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * List authorized clients for current user.
     *
     * `GET /api/users/me/authorized-clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $search              Search term to filter clients by name
     * @param int|null    $paginationPage      Page number for pagination
     * @param int|null    $paginationLimit     Number of items per page
     * @param string|null $sortColumn          Column to sort by (valeurs : lastUsedAt, name)
     * @param string|null $sortDirection       Sort direction (valeurs : asc, desc)
     * @param bool|null   $filtersHasLaunchURL Filter clients by whether a launch URL is configured
     *
     * @return Page<AuthorizedClientDto>
     */
    public function listAuthorizedClients(
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?bool $filtersHasLaunchURL = null,
    ): Page {
        $response = $this->connector->send(new ListAuthorizedClients(
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersHasLaunchURL: $filtersHasLaunchURL,
        ));

        return ResponseDecoder::page($response, AuthorizedClientDto::fromArray(...));
    }

    /**
     * Revoke authorization for a client.
     *
     * `DELETE /api/users/me/authorized-clients/{clientId}`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $clientId Client ID to revoke authorization for
     */
    public function revokeClientAuthorization(string $clientId): void
    {
        $this->connector->send(new RevokeClientAuthorization(clientId: $clientId));
    }

    /**
     * List accessible clients for current user.
     *
     * `GET /api/users/me/clients`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null       $search                                     Search term to filter clients by name
     * @param int|null          $paginationPage                             Page number for pagination
     * @param int|null          $paginationLimit                            Number of items per page
     * @param string|null       $sortColumn                                 Column to sort by (valeurs : clientType, createdAt, disabled, isGroupRestricted, lastUsedAt, name, pkceEnabled, pkceSupported, requiresPushedAuthorizationRequests, requiresReauthentication, skipConsent)
     * @param string|null       $sortDirection                              Sort direction (valeurs : asc, desc)
     * @param list<string>|null $filtersClientType                          Only items whose clientType is one of these values
     * @param list<bool>|null   $filtersDisabled                            Only items whose disabled is one of these values
     * @param list<bool>|null   $filtersIsGroupRestricted                   Only items whose isGroupRestricted is one of these values
     * @param list<bool>|null   $filtersPkceEnabled                         Only items whose pkceEnabled is one of these values
     * @param list<bool>|null   $filtersPkceSupported                       Only items whose pkceSupported is one of these values
     * @param list<bool>|null   $filtersRequiresPushedAuthorizationRequests Only items whose requiresPushedAuthorizationRequests is one of these values
     * @param list<bool>|null   $filtersRequiresReauthentication            Only items whose requiresReauthentication is one of these values
     * @param list<bool>|null   $filtersSkipConsent                         Only items whose skipConsent is one of these values
     * @param bool|null         $filtersHasLaunchURL                        Filter clients by whether a launch URL is configured
     *
     * @return Page<AccessibleClientDto>
     */
    public function listAccessibleClients(
        ?string $search = null,
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?array $filtersClientType = null,
        ?array $filtersDisabled = null,
        ?array $filtersIsGroupRestricted = null,
        ?array $filtersPkceEnabled = null,
        ?array $filtersPkceSupported = null,
        ?array $filtersRequiresPushedAuthorizationRequests = null,
        ?array $filtersRequiresReauthentication = null,
        ?array $filtersSkipConsent = null,
        ?bool $filtersHasLaunchURL = null,
    ): Page {
        $response = $this->connector->send(new ListAccessibleClients(
            search: $search,
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersClientType: $filtersClientType,
            filtersDisabled: $filtersDisabled,
            filtersIsGroupRestricted: $filtersIsGroupRestricted,
            filtersPkceEnabled: $filtersPkceEnabled,
            filtersPkceSupported: $filtersPkceSupported,
            filtersRequiresPushedAuthorizationRequests: $filtersRequiresPushedAuthorizationRequests,
            filtersRequiresReauthentication: $filtersRequiresReauthentication,
            filtersSkipConsent: $filtersSkipConsent,
            filtersHasLaunchURL: $filtersHasLaunchURL,
        ));

        return ResponseDecoder::page($response, AccessibleClientDto::fromArray(...));
    }

    /**
     * Get pending email change.
     *
     * `GET /api/users/me/email-change`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function getPendingEmailChange(): EmailChangeDto
    {
        $response = $this->connector->send(new GetPendingEmailChange());

        return EmailChangeDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Cancel pending email change.
     *
     * `DELETE /api/users/me/email-change`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function cancelPendingEmailChange(): void
    {
        $this->connector->send(new CancelPendingEmailChange());
    }

    /**
     * Get current user preferences.
     *
     * `GET /api/users/me/preferences`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function getPreferences(): UserPreferencesDto
    {
        $response = $this->connector->send(new GetPreferences());

        return UserPreferencesDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update current user preferences.
     *
     * `PUT /api/users/me/preferences`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<string> $pinnedApps
     * @param string       $signInNotifications valeurs : disabled, always, unrecognizedBrowser
     */
    public function replacePreferences(
        array $pinnedApps,
        string $signInNotifications,
        #[\SensitiveParameter] ?bool $apiKeyExpiryEmails = null,
        \DateTimeInterface|string|Clear|null $backupPasskeyReminderDismissedAt = null,
        bool|Clear|null $emailLoginCodes = null,
    ): UserPreferencesDto {
        $response = $this->connector->send(new ReplacePreferences(
            pinnedApps: $pinnedApps,
            signInNotifications: $signInNotifications,
            apiKeyExpiryEmails: $apiKeyExpiryEmails,
            backupPasskeyReminderDismissedAt: $backupPasskeyReminderDismissedAt,
            emailLoginCodes: $emailLoginCodes,
        ));

        return UserPreferencesDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update current user preferences.
     *
     * `PATCH /api/users/me/preferences`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param list<string>|null $pinnedApps
     * @param string|null       $signInNotifications valeurs : disabled, always, unrecognizedBrowser
     */
    public function updatePreferences(
        #[\SensitiveParameter] ?bool $apiKeyExpiryEmails = null,
        \DateTimeInterface|string|Clear|null $backupPasskeyReminderDismissedAt = null,
        bool|Clear|null $emailLoginCodes = null,
        ?array $pinnedApps = null,
        ?string $signInNotifications = null,
    ): UserPreferencesDto {
        $response = $this->connector->send(new UpdatePreferences(
            apiKeyExpiryEmails: $apiKeyExpiryEmails,
            backupPasskeyReminderDismissedAt: $backupPasskeyReminderDismissedAt,
            emailLoginCodes: $emailLoginCodes,
            pinnedApps: $pinnedApps,
            signInNotifications: $signInNotifications,
        ));

        return UserPreferencesDto::fromArray(ResponseDecoder::object($response));
    }

    /**
     * Update current user's profile picture.
     *
     * `PUT /api/users/me/profile-picture`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $file chemin du fichier à envoyer
     */
    public function updateProfilePicture(string $file): void
    {
        $this->connector->send(new UpdateProfilePicture(file: $file));
    }

    /**
     * Reset current user's profile picture.
     *
     * `DELETE /api/users/me/profile-picture`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function resetProfilePicture(): void
    {
        $this->connector->send(new ResetProfilePicture());
    }

    /**
     * Send email verification.
     *
     * `POST /api/users/me/send-email-verification`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function sendEmailVerification(): void
    {
        $this->connector->send(new SendEmailVerification());
    }

    /**
     * Verify email.
     *
     * `POST /api/users/me/verify-email`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function verifyEmail(#[\SensitiveParameter] string $token): void
    {
        $this->connector->send(new VerifyEmail(token: $token));
    }
}
