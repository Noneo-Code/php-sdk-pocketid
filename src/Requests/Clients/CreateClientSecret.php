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
 * Create client secret — `POST /api/admin/clients/{id}/secrets`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateClientSecret extends Request implements HasBody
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
        private readonly string $id,
        private readonly \DateTimeInterface|string|Clear|null $expiresAt = null,
        #[\SensitiveParameter] private readonly ?string $secret = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/clients/'.rawurlencode($this->id).'/secrets';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'expiresAt' => $this->expiresAt,
            'secret' => $this->secret,
        ]);
    }
}
