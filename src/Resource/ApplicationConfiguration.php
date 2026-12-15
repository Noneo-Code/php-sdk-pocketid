<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Dto\AppConfigVariableDto;
use Noneo\Sdk\PocketID\Dto\PublicAppConfigVariableDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Requests\ApplicationConfiguration\ListApplicationConfiguration;
use Noneo\Sdk\PocketID\Requests\ApplicationConfiguration\ListPublicApplicationConfiguration;
use Noneo\Sdk\PocketID\Requests\ApplicationConfiguration\ReplaceApplicationConfiguration;
use Noneo\Sdk\PocketID\Requests\ApplicationConfiguration\SendTestEmail;
use Noneo\Sdk\PocketID\Requests\ApplicationConfiguration\SyncLdap;
use Noneo\Sdk\PocketID\Requests\ApplicationConfiguration\UpdateApplicationConfiguration;

/**
 * Section « ApplicationConfiguration » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class ApplicationConfiguration
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List all application configurations.
     *
     * `GET /api/admin/application-configuration`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @return list<AppConfigVariableDto>
     */
    public function listApplicationConfiguration(): array
    {
        $response = $this->connector->send(new ListApplicationConfiguration());

        return array_map(AppConfigVariableDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Update application configurations.
     *
     * `PUT /api/admin/application-configuration`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string $allowUserSignups                valeurs : disabled, withToken, open
     * @param string $emailLoginCodes                 valeurs : disabled, enabled, optIn
     * @param string $emailVerification               valeurs : disabled, optional, required
     * @param string $smtpTls                         valeurs : none, starttls, tls
     * @param string $webauthnAttestation             valeurs : none, verified, l1, l2, l3
     * @param string $webauthnAuthenticatorAttachment valeurs : any, platform, cross-platform
     * @param string $webauthnUserVerification        valeurs : required, preferred
     *
     * @return list<AppConfigVariableDto>
     */
    public function replaceApplicationConfiguration(
        string $allowOwnAccountEdit,
        string $allowUserSignups,
        string $appName,
        #[\SensitiveParameter] string $autoCreateClientSecret,
        string $deviceLoginEnabled,
        string $emailLoginCodes,
        string $emailLoginCodesForAdmins,
        string $emailVerification,
        string $emailsVerified,
        string $homePageUrl,
        string $ldapAllowProfilePictureOverride,
        string $ldapEnabled,
        string $ldapSkipCertVerify,
        string $ldapSoftDeleteUsers,
        string $requireUserEmail,
        string $sessionDuration,
        string $smtpEnabled,
        string $smtpSkipCertVerify,
        string $smtpTls,
        string $webauthnAllowSyncedPasskeys,
        string $webauthnAttestation,
        string $webauthnAuthenticatorAttachment,
        string $webauthnUserVerification,
        ?string $appearance = null,
        ?string $cimdUrlAllowlist = null,
        ?string $enabledFeatures = null,
        ?string $ldapAdminGroupName = null,
        ?string $ldapAttributeGroupMember = null,
        ?string $ldapAttributeGroupName = null,
        ?string $ldapAttributeGroupUniqueIdentifier = null,
        ?string $ldapAttributeUserDisplayName = null,
        ?string $ldapAttributeUserEmail = null,
        ?string $ldapAttributeUserFirstName = null,
        ?string $ldapAttributeUserLanguage = null,
        ?string $ldapAttributeUserLastName = null,
        ?string $ldapAttributeUserProfilePicture = null,
        ?string $ldapAttributeUserUniqueIdentifier = null,
        ?string $ldapAttributeUserUsername = null,
        ?string $ldapBase = null,
        ?string $ldapBindDn = null,
        #[\SensitiveParameter] ?string $ldapBindPassword = null,
        ?string $ldapUrl = null,
        ?string $ldapUserGroupSearchFilter = null,
        ?string $ldapUserSearchFilter = null,
        ?string $signupDefaultCustomClaims = null,
        ?string $signupDefaultUserGroupIDs = null,
        ?string $smtpFrom = null,
        ?string $smtpHost = null,
        #[\SensitiveParameter] ?string $smtpPassword = null,
        ?string $smtpPort = null,
        ?string $smtpUser = null,
    ): array {
        $response = $this->connector->send(new ReplaceApplicationConfiguration(
            allowOwnAccountEdit: $allowOwnAccountEdit,
            allowUserSignups: $allowUserSignups,
            appName: $appName,
            autoCreateClientSecret: $autoCreateClientSecret,
            deviceLoginEnabled: $deviceLoginEnabled,
            emailLoginCodes: $emailLoginCodes,
            emailLoginCodesForAdmins: $emailLoginCodesForAdmins,
            emailVerification: $emailVerification,
            emailsVerified: $emailsVerified,
            homePageUrl: $homePageUrl,
            ldapAllowProfilePictureOverride: $ldapAllowProfilePictureOverride,
            ldapEnabled: $ldapEnabled,
            ldapSkipCertVerify: $ldapSkipCertVerify,
            ldapSoftDeleteUsers: $ldapSoftDeleteUsers,
            requireUserEmail: $requireUserEmail,
            sessionDuration: $sessionDuration,
            smtpEnabled: $smtpEnabled,
            smtpSkipCertVerify: $smtpSkipCertVerify,
            smtpTls: $smtpTls,
            webauthnAllowSyncedPasskeys: $webauthnAllowSyncedPasskeys,
            webauthnAttestation: $webauthnAttestation,
            webauthnAuthenticatorAttachment: $webauthnAuthenticatorAttachment,
            webauthnUserVerification: $webauthnUserVerification,
            appearance: $appearance,
            cimdUrlAllowlist: $cimdUrlAllowlist,
            enabledFeatures: $enabledFeatures,
            ldapAdminGroupName: $ldapAdminGroupName,
            ldapAttributeGroupMember: $ldapAttributeGroupMember,
            ldapAttributeGroupName: $ldapAttributeGroupName,
            ldapAttributeGroupUniqueIdentifier: $ldapAttributeGroupUniqueIdentifier,
            ldapAttributeUserDisplayName: $ldapAttributeUserDisplayName,
            ldapAttributeUserEmail: $ldapAttributeUserEmail,
            ldapAttributeUserFirstName: $ldapAttributeUserFirstName,
            ldapAttributeUserLanguage: $ldapAttributeUserLanguage,
            ldapAttributeUserLastName: $ldapAttributeUserLastName,
            ldapAttributeUserProfilePicture: $ldapAttributeUserProfilePicture,
            ldapAttributeUserUniqueIdentifier: $ldapAttributeUserUniqueIdentifier,
            ldapAttributeUserUsername: $ldapAttributeUserUsername,
            ldapBase: $ldapBase,
            ldapBindDn: $ldapBindDn,
            ldapBindPassword: $ldapBindPassword,
            ldapUrl: $ldapUrl,
            ldapUserGroupSearchFilter: $ldapUserGroupSearchFilter,
            ldapUserSearchFilter: $ldapUserSearchFilter,
            signupDefaultCustomClaims: $signupDefaultCustomClaims,
            signupDefaultUserGroupIDs: $signupDefaultUserGroupIDs,
            smtpFrom: $smtpFrom,
            smtpHost: $smtpHost,
            smtpPassword: $smtpPassword,
            smtpPort: $smtpPort,
            smtpUser: $smtpUser,
        ));

        return array_map(AppConfigVariableDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Update application configurations.
     *
     * `PATCH /api/admin/application-configuration`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param string|null $allowUserSignups                valeurs : disabled, withToken, open
     * @param string|null $emailLoginCodes                 valeurs : disabled, enabled, optIn
     * @param string|null $emailVerification               valeurs : disabled, optional, required
     * @param string|null $smtpTls                         valeurs : none, starttls, tls
     * @param string|null $webauthnAttestation             valeurs : none, verified, l1, l2, l3
     * @param string|null $webauthnAuthenticatorAttachment valeurs : any, platform, cross-platform
     * @param string|null $webauthnUserVerification        valeurs : required, preferred
     *
     * @return list<AppConfigVariableDto>
     */
    public function updateApplicationConfiguration(
        ?string $allowOwnAccountEdit = null,
        ?string $allowUserSignups = null,
        ?string $appName = null,
        ?string $appearance = null,
        #[\SensitiveParameter] ?string $autoCreateClientSecret = null,
        ?string $cimdUrlAllowlist = null,
        ?string $deviceLoginEnabled = null,
        ?string $emailLoginCodes = null,
        ?string $emailLoginCodesForAdmins = null,
        ?string $emailVerification = null,
        ?string $emailsVerified = null,
        ?string $enabledFeatures = null,
        ?string $homePageUrl = null,
        ?string $ldapAdminGroupName = null,
        ?string $ldapAllowProfilePictureOverride = null,
        ?string $ldapAttributeGroupMember = null,
        ?string $ldapAttributeGroupName = null,
        ?string $ldapAttributeGroupUniqueIdentifier = null,
        ?string $ldapAttributeUserDisplayName = null,
        ?string $ldapAttributeUserEmail = null,
        ?string $ldapAttributeUserFirstName = null,
        ?string $ldapAttributeUserLanguage = null,
        ?string $ldapAttributeUserLastName = null,
        ?string $ldapAttributeUserProfilePicture = null,
        ?string $ldapAttributeUserUniqueIdentifier = null,
        ?string $ldapAttributeUserUsername = null,
        ?string $ldapBase = null,
        ?string $ldapBindDn = null,
        #[\SensitiveParameter] ?string $ldapBindPassword = null,
        ?string $ldapEnabled = null,
        ?string $ldapSkipCertVerify = null,
        ?string $ldapSoftDeleteUsers = null,
        ?string $ldapUrl = null,
        ?string $ldapUserGroupSearchFilter = null,
        ?string $ldapUserSearchFilter = null,
        ?string $requireUserEmail = null,
        ?string $sessionDuration = null,
        ?string $signupDefaultCustomClaims = null,
        ?string $signupDefaultUserGroupIDs = null,
        ?string $smtpEnabled = null,
        ?string $smtpFrom = null,
        ?string $smtpHost = null,
        #[\SensitiveParameter] ?string $smtpPassword = null,
        ?string $smtpPort = null,
        ?string $smtpSkipCertVerify = null,
        ?string $smtpTls = null,
        ?string $smtpUser = null,
        ?string $webauthnAllowSyncedPasskeys = null,
        ?string $webauthnAttestation = null,
        ?string $webauthnAuthenticatorAttachment = null,
        ?string $webauthnUserVerification = null,
    ): array {
        $response = $this->connector->send(new UpdateApplicationConfiguration(
            allowOwnAccountEdit: $allowOwnAccountEdit,
            allowUserSignups: $allowUserSignups,
            appName: $appName,
            appearance: $appearance,
            autoCreateClientSecret: $autoCreateClientSecret,
            cimdUrlAllowlist: $cimdUrlAllowlist,
            deviceLoginEnabled: $deviceLoginEnabled,
            emailLoginCodes: $emailLoginCodes,
            emailLoginCodesForAdmins: $emailLoginCodesForAdmins,
            emailVerification: $emailVerification,
            emailsVerified: $emailsVerified,
            enabledFeatures: $enabledFeatures,
            homePageUrl: $homePageUrl,
            ldapAdminGroupName: $ldapAdminGroupName,
            ldapAllowProfilePictureOverride: $ldapAllowProfilePictureOverride,
            ldapAttributeGroupMember: $ldapAttributeGroupMember,
            ldapAttributeGroupName: $ldapAttributeGroupName,
            ldapAttributeGroupUniqueIdentifier: $ldapAttributeGroupUniqueIdentifier,
            ldapAttributeUserDisplayName: $ldapAttributeUserDisplayName,
            ldapAttributeUserEmail: $ldapAttributeUserEmail,
            ldapAttributeUserFirstName: $ldapAttributeUserFirstName,
            ldapAttributeUserLanguage: $ldapAttributeUserLanguage,
            ldapAttributeUserLastName: $ldapAttributeUserLastName,
            ldapAttributeUserProfilePicture: $ldapAttributeUserProfilePicture,
            ldapAttributeUserUniqueIdentifier: $ldapAttributeUserUniqueIdentifier,
            ldapAttributeUserUsername: $ldapAttributeUserUsername,
            ldapBase: $ldapBase,
            ldapBindDn: $ldapBindDn,
            ldapBindPassword: $ldapBindPassword,
            ldapEnabled: $ldapEnabled,
            ldapSkipCertVerify: $ldapSkipCertVerify,
            ldapSoftDeleteUsers: $ldapSoftDeleteUsers,
            ldapUrl: $ldapUrl,
            ldapUserGroupSearchFilter: $ldapUserGroupSearchFilter,
            ldapUserSearchFilter: $ldapUserSearchFilter,
            requireUserEmail: $requireUserEmail,
            sessionDuration: $sessionDuration,
            signupDefaultCustomClaims: $signupDefaultCustomClaims,
            signupDefaultUserGroupIDs: $signupDefaultUserGroupIDs,
            smtpEnabled: $smtpEnabled,
            smtpFrom: $smtpFrom,
            smtpHost: $smtpHost,
            smtpPassword: $smtpPassword,
            smtpPort: $smtpPort,
            smtpSkipCertVerify: $smtpSkipCertVerify,
            smtpTls: $smtpTls,
            smtpUser: $smtpUser,
            webauthnAllowSyncedPasskeys: $webauthnAllowSyncedPasskeys,
            webauthnAttestation: $webauthnAttestation,
            webauthnAuthenticatorAttachment: $webauthnAuthenticatorAttachment,
            webauthnUserVerification: $webauthnUserVerification,
        ));

        return array_map(AppConfigVariableDto::fromArray(...), ResponseDecoder::items($response));
    }

    /**
     * Synchronize LDAP.
     *
     * `POST /api/admin/application-configuration/sync-ldap`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function syncLdap(): void
    {
        $this->connector->send(new SyncLdap());
    }

    /**
     * Send test email.
     *
     * `POST /api/admin/application-configuration/test-email`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     */
    public function sendTestEmail(): void
    {
        $this->connector->send(new SendTestEmail());
    }

    /**
     * List public application configurations.
     *
     * `GET /api/application-configuration`
     *
     * Authentification : aucune.
     *
     * @return list<PublicAppConfigVariableDto>
     */
    public function listPublicApplicationConfiguration(): array
    {
        $response = $this->connector->send(new ListPublicApplicationConfiguration());

        return array_map(PublicAppConfigVariableDto::fromArray(...), ResponseDecoder::items($response));
    }
}
