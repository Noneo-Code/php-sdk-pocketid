<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ClaimMappingPolicies;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List clients that can still be assigned to a claim mapping policy — `GET /api/admin/claim-mapping-policies/{id}/assignable-clients`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListClaimMappingPolicyAssignableClients extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    /**
     * @param list<string>|null $filtersClientType
     * @param list<bool>|null   $filtersDisabled
     * @param list<bool>|null   $filtersIsGroupRestricted
     * @param list<bool>|null   $filtersPkceEnabled
     * @param list<bool>|null   $filtersPkceSupported
     * @param list<bool>|null   $filtersRequiresPushedAuthorizationRequests
     * @param list<bool>|null   $filtersRequiresReauthentication
     * @param list<bool>|null   $filtersSkipConsent
     */
    public function __construct(
        private readonly string $id,
        private readonly ?string $search = null,
        private readonly ?int $paginationPage = null,
        private readonly ?int $paginationLimit = null,
        private readonly ?string $sortColumn = null,
        private readonly ?string $sortDirection = null,
        private readonly ?array $filtersClientType = null,
        private readonly ?array $filtersDisabled = null,
        private readonly ?array $filtersIsGroupRestricted = null,
        private readonly ?array $filtersPkceEnabled = null,
        private readonly ?array $filtersPkceSupported = null,
        private readonly ?array $filtersRequiresPushedAuthorizationRequests = null,
        private readonly ?array $filtersRequiresReauthentication = null,
        private readonly ?array $filtersSkipConsent = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/claim-mapping-policies/'.rawurlencode($this->id).'/assignable-clients';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'search' => $this->search,
            'pagination[page]' => $this->paginationPage,
            'pagination[limit]' => $this->paginationLimit,
            'sort[column]' => $this->sortColumn,
            'sort[direction]' => $this->sortDirection,
            'filters[clientType]' => $this->filtersClientType,
            'filters[disabled]' => $this->filtersDisabled,
            'filters[isGroupRestricted]' => $this->filtersIsGroupRestricted,
            'filters[pkceEnabled]' => $this->filtersPkceEnabled,
            'filters[pkceSupported]' => $this->filtersPkceSupported,
            'filters[requiresPushedAuthorizationRequests]' => $this->filtersRequiresPushedAuthorizationRequests,
            'filters[requiresReauthentication]' => $this->filtersRequiresReauthentication,
            'filters[skipConsent]' => $this->filtersSkipConsent,
        ]);
    }
}
