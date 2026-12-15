<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationConfiguration;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update application configurations — `PATCH /api/admin/application-configuration`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateApplicationConfiguration extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::PATCH;

    public function __construct(
        private readonly ?string $allowOwnAccountEdit = null,
        private readonly ?string $allowUserSignups = null,
        private readonly ?string $appName = null,
        private readonly ?string $appearance = null,
        #[\SensitiveParameter] private readonly ?string $autoCreateClientSecret = null,
        private readonly ?string $cimdUrlAllowlist = null,
        private readonly ?string $deviceLoginEnabled = null,
        private readonly ?string $emailLoginCodes = null,
        private readonly ?string $emailLoginCodesForAdmins = null,
        private readonly ?string $emailVerification = null,
        private readonly ?string $emailsVerified = null,
        private readonly ?string $enabledFeatures = null,
        private readonly ?string $homePageUrl = null,
        private readonly ?string $ldapAdminGroupName = null,
        private readonly ?string $ldapAllowProfilePictureOverride = null,
        private readonly ?string $ldapAttributeGroupMember = null,
        private readonly ?string $ldapAttributeGroupName = null,
        private readonly ?string $ldapAttributeGroupUniqueIdentifier = null,
        private readonly ?string $ldapAttributeUserDisplayName = null,
        private readonly ?string $ldapAttributeUserEmail = null,
        private readonly ?string $ldapAttributeUserFirstName = null,
        private readonly ?string $ldapAttributeUserLanguage = null,
        private readonly ?string $ldapAttributeUserLastName = null,
        private readonly ?string $ldapAttributeUserProfilePicture = null,
        private readonly ?string $ldapAttributeUserUniqueIdentifier = null,
        private readonly ?string $ldapAttributeUserUsername = null,
        private readonly ?string $ldapBase = null,
        private readonly ?string $ldapBindDn = null,
        #[\SensitiveParameter] private readonly ?string $ldapBindPassword = null,
        private readonly ?string $ldapEnabled = null,
        private readonly ?string $ldapSkipCertVerify = null,
        private readonly ?string $ldapSoftDeleteUsers = null,
        private readonly ?string $ldapUrl = null,
        private readonly ?string $ldapUserGroupSearchFilter = null,
        private readonly ?string $ldapUserSearchFilter = null,
        private readonly ?string $requireUserEmail = null,
        private readonly ?string $sessionDuration = null,
        private readonly ?string $signupDefaultCustomClaims = null,
        private readonly ?string $signupDefaultUserGroupIDs = null,
        private readonly ?string $smtpEnabled = null,
        private readonly ?string $smtpFrom = null,
        private readonly ?string $smtpHost = null,
        #[\SensitiveParameter] private readonly ?string $smtpPassword = null,
        private readonly ?string $smtpPort = null,
        private readonly ?string $smtpSkipCertVerify = null,
        private readonly ?string $smtpTls = null,
        private readonly ?string $smtpUser = null,
        private readonly ?string $webauthnAllowSyncedPasskeys = null,
        private readonly ?string $webauthnAttestation = null,
        private readonly ?string $webauthnAuthenticatorAttachment = null,
        private readonly ?string $webauthnUserVerification = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/application-configuration';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'allowOwnAccountEdit' => $this->allowOwnAccountEdit,
            'allowUserSignups' => $this->allowUserSignups,
            'appName' => $this->appName,
            'appearance' => $this->appearance,
            'autoCreateClientSecret' => $this->autoCreateClientSecret,
            'cimdUrlAllowlist' => $this->cimdUrlAllowlist,
            'deviceLoginEnabled' => $this->deviceLoginEnabled,
            'emailLoginCodes' => $this->emailLoginCodes,
            'emailLoginCodesForAdmins' => $this->emailLoginCodesForAdmins,
            'emailVerification' => $this->emailVerification,
            'emailsVerified' => $this->emailsVerified,
            'enabledFeatures' => $this->enabledFeatures,
            'homePageUrl' => $this->homePageUrl,
            'ldapAdminGroupName' => $this->ldapAdminGroupName,
            'ldapAllowProfilePictureOverride' => $this->ldapAllowProfilePictureOverride,
            'ldapAttributeGroupMember' => $this->ldapAttributeGroupMember,
            'ldapAttributeGroupName' => $this->ldapAttributeGroupName,
            'ldapAttributeGroupUniqueIdentifier' => $this->ldapAttributeGroupUniqueIdentifier,
            'ldapAttributeUserDisplayName' => $this->ldapAttributeUserDisplayName,
            'ldapAttributeUserEmail' => $this->ldapAttributeUserEmail,
            'ldapAttributeUserFirstName' => $this->ldapAttributeUserFirstName,
            'ldapAttributeUserLanguage' => $this->ldapAttributeUserLanguage,
            'ldapAttributeUserLastName' => $this->ldapAttributeUserLastName,
            'ldapAttributeUserProfilePicture' => $this->ldapAttributeUserProfilePicture,
            'ldapAttributeUserUniqueIdentifier' => $this->ldapAttributeUserUniqueIdentifier,
            'ldapAttributeUserUsername' => $this->ldapAttributeUserUsername,
            'ldapBase' => $this->ldapBase,
            'ldapBindDn' => $this->ldapBindDn,
            'ldapBindPassword' => $this->ldapBindPassword,
            'ldapEnabled' => $this->ldapEnabled,
            'ldapSkipCertVerify' => $this->ldapSkipCertVerify,
            'ldapSoftDeleteUsers' => $this->ldapSoftDeleteUsers,
            'ldapUrl' => $this->ldapUrl,
            'ldapUserGroupSearchFilter' => $this->ldapUserGroupSearchFilter,
            'ldapUserSearchFilter' => $this->ldapUserSearchFilter,
            'requireUserEmail' => $this->requireUserEmail,
            'sessionDuration' => $this->sessionDuration,
            'signupDefaultCustomClaims' => $this->signupDefaultCustomClaims,
            'signupDefaultUserGroupIDs' => $this->signupDefaultUserGroupIDs,
            'smtpEnabled' => $this->smtpEnabled,
            'smtpFrom' => $this->smtpFrom,
            'smtpHost' => $this->smtpHost,
            'smtpPassword' => $this->smtpPassword,
            'smtpPort' => $this->smtpPort,
            'smtpSkipCertVerify' => $this->smtpSkipCertVerify,
            'smtpTls' => $this->smtpTls,
            'smtpUser' => $this->smtpUser,
            'webauthnAllowSyncedPasskeys' => $this->webauthnAllowSyncedPasskeys,
            'webauthnAttestation' => $this->webauthnAttestation,
            'webauthnAuthenticatorAttachment' => $this->webauthnAuthenticatorAttachment,
            'webauthnUserVerification' => $this->webauthnUserVerification,
        ]);
    }
}
