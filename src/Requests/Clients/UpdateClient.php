<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Clients;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update client — `PATCH /api/admin/clients/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateClient extends Request implements HasBody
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

    /**
     * @param list<string>|Clear|null   $callbackURLs
     * @param array<string, mixed>|null $credentials
     * @param list<string>|Clear|null   $logoutCallbackURLs
     */
    public function __construct(
        private readonly string $id,
        #[\SensitiveParameter] private readonly ?int $accessTokenDurationMinutes = null,
        private readonly ?string $backchannelLogoutURL = null,
        private readonly array|Clear|null $callbackURLs = null,
        private readonly ?string $claimMappingPolicyId = null,
        #[\SensitiveParameter] private readonly ?array $credentials = null,
        private readonly string|Clear|null $darkLogoUrl = null,
        private readonly bool|Clear|null $deviceCodeEnabled = null,
        private readonly ?bool $disabled = null,
        private readonly ?bool $hasDarkLogo = null,
        private readonly ?bool $hasLogo = null,
        private readonly ?bool $isGroupRestricted = null,
        private readonly ?bool $isPublic = null,
        private readonly string|Clear|null $launchURL = null,
        private readonly string|Clear|null $logoUrl = null,
        private readonly array|Clear|null $logoutCallbackURLs = null,
        private readonly ?string $name = null,
        private readonly ?string $notes = null,
        private readonly ?bool $pkceEnabled = null,
        #[\SensitiveParameter] private readonly ?int $refreshTokenDurationMinutes = null,
        private readonly ?bool $requiresPushedAuthorizationRequests = null,
        private readonly ?bool $requiresReauthentication = null,
        private readonly ?bool $skipConsent = null,
        #[\SensitiveParameter] private readonly ?string $tokenSigningAlg = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/clients/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'accessTokenDurationMinutes' => $this->accessTokenDurationMinutes,
            'backchannelLogoutURL' => $this->backchannelLogoutURL,
            'callbackURLs' => $this->callbackURLs,
            'claimMappingPolicyId' => $this->claimMappingPolicyId,
            'credentials' => $this->credentials,
            'darkLogoUrl' => $this->darkLogoUrl,
            'deviceCodeEnabled' => $this->deviceCodeEnabled,
            'disabled' => $this->disabled,
            'hasDarkLogo' => $this->hasDarkLogo,
            'hasLogo' => $this->hasLogo,
            'isGroupRestricted' => $this->isGroupRestricted,
            'isPublic' => $this->isPublic,
            'launchURL' => $this->launchURL,
            'logoUrl' => $this->logoUrl,
            'logoutCallbackURLs' => $this->logoutCallbackURLs,
            'name' => $this->name,
            'notes' => $this->notes,
            'pkceEnabled' => $this->pkceEnabled,
            'refreshTokenDurationMinutes' => $this->refreshTokenDurationMinutes,
            'requiresPushedAuthorizationRequests' => $this->requiresPushedAuthorizationRequests,
            'requiresReauthentication' => $this->requiresReauthentication,
            'skipConsent' => $this->skipConsent,
            'tokenSigningAlg' => $this->tokenSigningAlg,
        ]);
    }
}
