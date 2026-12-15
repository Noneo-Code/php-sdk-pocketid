<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Detach a client from a claim mapping policy — `DELETE /api/admin/claim-mapping-policies/{id}/clients/{clientId}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DetachClientFromClaimMappingPolicy extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $id,
        private readonly string $clientId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/claim-mapping-policies/'.rawurlencode($this->id).'/clients/'.rawurlencode($this->clientId);
    }
}
