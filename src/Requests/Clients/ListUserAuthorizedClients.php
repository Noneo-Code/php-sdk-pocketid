<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Clients;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List authorized clients for a user — `GET /api/admin/users/{id}/authorized-clients`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListUserAuthorizedClients extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $id,
        private readonly ?string $search = null,
        private readonly ?int $paginationPage = null,
        private readonly ?int $paginationLimit = null,
        private readonly ?string $sortColumn = null,
        private readonly ?string $sortDirection = null,
        private readonly ?bool $filtersHasLaunchURL = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/users/'.rawurlencode($this->id).'/authorized-clients';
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
            'filters[hasLaunchURL]' => $this->filtersHasLaunchURL,
        ]);
    }
}
