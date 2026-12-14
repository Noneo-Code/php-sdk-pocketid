<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List users — `GET /api/admin/users`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListUsers extends Request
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
     * @param list<bool>|null $filtersDisabled
     * @param list<bool>|null $filtersEmailVerified
     * @param list<bool>|null $filtersIsAdmin
     */
    public function __construct(
        private readonly ?string $search = null,
        private readonly ?int $paginationPage = null,
        private readonly ?int $paginationLimit = null,
        private readonly ?string $sortColumn = null,
        private readonly ?string $sortDirection = null,
        private readonly ?array $filtersDisabled = null,
        private readonly ?array $filtersEmailVerified = null,
        private readonly ?array $filtersIsAdmin = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/users';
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
            'filters[disabled]' => $this->filtersDisabled,
            'filters[emailVerified]' => $this->filtersEmailVerified,
            'filters[isAdmin]' => $this->filtersIsAdmin,
        ]);
    }
}
