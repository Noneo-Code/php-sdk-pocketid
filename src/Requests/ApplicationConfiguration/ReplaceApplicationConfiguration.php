<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationConfiguration;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update application configurations — `PUT /api/admin/application-configuration`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ReplaceApplicationConfiguration extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $allowOwnAccountEdit,
        private readonly string $allowUserSignups,
        private readonly string $appName,
        #[\SensitiveParameter] private readonly string $autoCreateClientSecret,
        private readonly string $deviceLoginEnabled,
        private readonly string $emailLoginCodes,
        private readonly string $emailLoginCodesForAdmins,
        private readonly string $emailVerification,
        private readonly string $emailsVerified,
        private readonly string $homePageUrl,
        private readonly string $ldapAllowProfilePictureOverride,
        private readonly string $ldapEnabled,
        private readonly string $ldapSkipCertVerify,
        private readonly string $ldapSoftDeleteUsers,
        private readonly string $requireUserEmail,
        private readonly string $sessionDuration,
        private readonly string $smtpEnabled,
        private readonly string $smtpSkipCertVerify,
        private readonly string $smtpTls,
        private readonly string $webauthnAllowSyncedPasskeys,
        private readonly string $webauthnAttestation,
        private readonly string $webauthnAuthenticatorAttachment,
        private readonly string $webauthnUserVerification,
        private readonly ?string $appearance = null,
        private readonly ?string $cimdUrlAllowlist = null,
        private readonly ?string $enabledFeatures = null,
        private readonly ?string $ldapAdminGroupName = null,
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
        private readonly ?string $ldapUrl = null,
        private readonly ?string $ldapUserGroupSearchFilter = null,
        private readonly ?string $ldapUserSearchFilter = null,
        private readonly ?string $signupDefaultCustomClaims = null,
        private readonly ?string $signupDefaultUserGroupIDs = null,
        private readonly ?string $smtpFrom = null,
        private readonly ?string $smtpHost = null,
        #[\SensitiveParameter] private readonly ?string $smtpPassword = null,
        private readonly ?string $smtpPort = null,
        private readonly ?string $smtpUser = null,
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
            'autoCreateClientSecret' => $this->autoCreateClientSecret,
            'deviceLoginEnabled' => $this->deviceLoginEnabled,
            'emailLoginCodes' => $this->emailLoginCodes,
            'emailLoginCodesForAdmins' => $this->emailLoginCodesForAdmins,
            'emailVerification' => $this->emailVerification,
            'emailsVerified' => $this->emailsVerified,
            'homePageUrl' => $this->homePageUrl,
            'ldapAllowProfilePictureOverride' => $this->ldapAllowProfilePictureOverride,
            'ldapEnabled' => $this->ldapEnabled,
            'ldapSkipCertVerify' => $this->ldapSkipCertVerify,
            'ldapSoftDeleteUsers' => $this->ldapSoftDeleteUsers,
            'requireUserEmail' => $this->requireUserEmail,
            'sessionDuration' => $this->sessionDuration,
            'smtpEnabled' => $this->smtpEnabled,
            'smtpSkipCertVerify' => $this->smtpSkipCertVerify,
            'smtpTls' => $this->smtpTls,
            'webauthnAllowSyncedPasskeys' => $this->webauthnAllowSyncedPasskeys,
            'webauthnAttestation' => $this->webauthnAttestation,
            'webauthnAuthenticatorAttachment' => $this->webauthnAuthenticatorAttachment,
            'webauthnUserVerification' => $this->webauthnUserVerification,
            'appearance' => $this->appearance,
            'cimdUrlAllowlist' => $this->cimdUrlAllowlist,
            'enabledFeatures' => $this->enabledFeatures,
            'ldapAdminGroupName' => $this->ldapAdminGroupName,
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
            'ldapUrl' => $this->ldapUrl,
            'ldapUserGroupSearchFilter' => $this->ldapUserGroupSearchFilter,
            'ldapUserSearchFilter' => $this->ldapUserSearchFilter,
            'signupDefaultCustomClaims' => $this->signupDefaultCustomClaims,
            'signupDefaultUserGroupIDs' => $this->signupDefaultUserGroupIDs,
            'smtpFrom' => $this->smtpFrom,
            'smtpHost' => $this->smtpHost,
            'smtpPassword' => $this->smtpPassword,
            'smtpPort' => $this->smtpPort,
            'smtpUser' => $this->smtpUser,
        ]);
    }
}
