<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\CustomClaims;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update custom claims for a user group — `PUT /api/admin/custom-claims/user-group/{userGroupId}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class SetUserGroupCustomClaims extends Request implements HasBody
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
     * @param list<array<string, mixed>> $items
     */
    public function __construct(
        private readonly string $userGroupId,
        private readonly array $items,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/custom-claims/user-group/'.rawurlencode($this->userGroupId);
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function defaultBody(): array
    {
        return $this->items;
    }
}
