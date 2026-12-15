<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Scim;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update SCIM service provider — `PATCH /api/admin/scim/service-provider/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateScimServiceProvider extends Request implements HasBody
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
        private readonly string $id,
        private readonly ?string $clientId = null,
        private readonly ?bool $disabled = null,
        private readonly ?string $endpoint = null,
        private readonly ?bool $skipCertVerify = null,
        #[\SensitiveParameter] private readonly string|Clear|null $token = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/scim/service-provider/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'clientId' => $this->clientId,
            'disabled' => $this->disabled,
            'endpoint' => $this->endpoint,
            'skipCertVerify' => $this->skipCertVerify,
            'token' => $this->token,
        ]);
    }
}
