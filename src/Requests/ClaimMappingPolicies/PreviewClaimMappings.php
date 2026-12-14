<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Preview claim mappings — `POST /api/admin/claim-mapping-policies/preview`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class PreviewClaimMappings extends Request implements HasBody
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

    /**
     * @param list<array<string, mixed>>|Clear|null $claimMappings
     * @param list<string>|Clear|null               $scopes
     */
    public function __construct(
        private readonly string $userId,
        private readonly array|Clear|null $claimMappings = null,
        private readonly array|Clear|null $scopes = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/claim-mapping-policies/preview';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'userId' => $this->userId,
            'claimMappings' => $this->claimMappings,
            'scopes' => $this->scopes,
        ]);
    }
}
