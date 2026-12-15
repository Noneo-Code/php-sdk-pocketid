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
 * Update a claim mapping policy — `PUT /api/admin/claim-mapping-policies/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ReplaceClaimMappingPolicy extends Request implements HasBody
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

    /**
     * @param list<array<string, mixed>>|Clear|null $claimMappings
     */
    public function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly ?int $claimCount = null,
        private readonly array|Clear|null $claimMappings = null,
        private readonly ?int $clientCount = null,
        private readonly \DateTimeInterface|string|null $createdAt = null,
        private readonly ?string $bodyId = null,
        private readonly ?bool $isDefault = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/claim-mapping-policies/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'name' => $this->name,
            'claimCount' => $this->claimCount,
            'claimMappings' => $this->claimMappings,
            'clientCount' => $this->clientCount,
            'createdAt' => $this->createdAt,
            'id' => $this->bodyId,
            'isDefault' => $this->isDefault,
        ]);
    }
}
