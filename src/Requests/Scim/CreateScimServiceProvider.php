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
 * Create SCIM service provider — `POST /api/admin/scim/service-provider`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateScimServiceProvider extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $clientId,
        private readonly string $endpoint,
        private readonly ?bool $disabled = null,
        private readonly ?bool $skipCertVerify = null,
        #[\SensitiveParameter] private readonly string|Clear|null $token = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/scim/service-provider';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'clientId' => $this->clientId,
            'endpoint' => $this->endpoint,
            'disabled' => $this->disabled,
            'skipCertVerify' => $this->skipCertVerify,
            'token' => $this->token,
        ]);
    }
}
