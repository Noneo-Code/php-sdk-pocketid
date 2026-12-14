<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\AuditLogs;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List all audit logs — `GET /api/admin/audit-logs`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListAuditLogs extends Request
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
     * @param list<string>|null $filtersEvent
     * @param list<string>|null $filtersClientName
     * @param list<string>|null $filtersLocation
     */
    public function __construct(
        private readonly ?int $paginationPage = null,
        private readonly ?int $paginationLimit = null,
        private readonly ?string $sortColumn = null,
        private readonly ?string $sortDirection = null,
        private readonly ?array $filtersEvent = null,
        private readonly \DateTimeInterface|string|null $from = null,
        private readonly \DateTimeInterface|string|null $to = null,
        private readonly ?string $filtersUserID = null,
        private readonly ?array $filtersClientName = null,
        private readonly ?array $filtersLocation = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/audit-logs';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'pagination[page]' => $this->paginationPage,
            'pagination[limit]' => $this->paginationLimit,
            'sort[column]' => $this->sortColumn,
            'sort[direction]' => $this->sortDirection,
            'filters[event]' => $this->filtersEvent,
            'from' => $this->from,
            'to' => $this->to,
            'filters[userID]' => $this->filtersUserID,
            'filters[clientName]' => $this->filtersClientName,
            'filters[location]' => $this->filtersLocation,
        ]);
    }
}
