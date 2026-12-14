<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\Dto\AuditLogDto;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListAuditLogClientNames;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListAuditLogs;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListAuditLogUsers;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListOwnAuditLogs;

/**
 * Section « AuditLogs » de l'API Pocket ID.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 */
final class AuditLogs
{
    /**
     * @internal
     */
    public function __construct(private readonly PocketIDConnector $connector)
    {
    }

    /**
     * List all audit logs.
     *
     * `GET /api/admin/audit-logs`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param int|null                       $paginationPage    Page number for pagination
     * @param int|null                       $paginationLimit   Number of items per page
     * @param string|null                    $sortColumn        Column to sort by (valeurs : city, country, createdAt, event, ipAddress, userAgent)
     * @param string|null                    $sortDirection     Sort direction (valeurs : asc, desc)
     * @param list<string>|null              $filtersEvent      Only items whose event is one of these values
     * @param \DateTimeInterface|string|null $from              Only entries created at or after this RFC 3339 time
     * @param \DateTimeInterface|string|null $to                Only entries created before this RFC 3339 time
     * @param string|null                    $filtersUserID     Only entries of this user, including the actions they took
     * @param list<string>|null              $filtersClientName Only entries of the clients with these names
     * @param list<string>|null              $filtersLocation   Only entries from the internal or external network
     *
     * @return Page<AuditLogDto>
     */
    public function listAuditLogs(
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?array $filtersEvent = null,
        \DateTimeInterface|string|null $from = null,
        \DateTimeInterface|string|null $to = null,
        ?string $filtersUserID = null,
        ?array $filtersClientName = null,
        ?array $filtersLocation = null,
    ): Page {
        $response = $this->connector->send(new ListAuditLogs(
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersEvent: $filtersEvent,
            from: $from,
            to: $to,
            filtersUserID: $filtersUserID,
            filtersClientName: $filtersClientName,
            filtersLocation: $filtersLocation,
        ));

        return ResponseDecoder::page($response, AuditLogDto::fromArray(...));
    }

    /**
     * List client names.
     *
     * `GET /api/admin/audit-logs/filters/client-names`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @return array<array-key, mixed>
     */
    public function listAuditLogClientNames(): array
    {
        $response = $this->connector->send(new ListAuditLogClientNames());

        return ResponseDecoder::object($response);
    }

    /**
     * List users with IDs.
     *
     * `GET /api/admin/audit-logs/filters/users`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @return array<array-key, mixed>
     */
    public function listAuditLogUsers(): array
    {
        $response = $this->connector->send(new ListAuditLogUsers());

        return ResponseDecoder::object($response);
    }

    /**
     * List audit logs.
     *
     * `GET /api/audit-logs`
     *
     * Authentification : clé d'API (en-tête `X-API-Key`).
     *
     * @param int|null                       $paginationPage  Page number for pagination
     * @param int|null                       $paginationLimit Number of items per page
     * @param string|null                    $sortColumn      Column to sort by (valeurs : city, country, createdAt, event, ipAddress, userAgent)
     * @param string|null                    $sortDirection   Sort direction (valeurs : asc, desc)
     * @param list<string>|null              $filtersEvent    Only items whose event is one of these values
     * @param \DateTimeInterface|string|null $from            Only entries created at or after this RFC 3339 time
     * @param \DateTimeInterface|string|null $to              Only entries created before this RFC 3339 time
     *
     * @return Page<AuditLogDto>
     */
    public function listOwnAuditLogs(
        ?int $paginationPage = null,
        ?int $paginationLimit = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null,
        ?array $filtersEvent = null,
        \DateTimeInterface|string|null $from = null,
        \DateTimeInterface|string|null $to = null,
    ): Page {
        $response = $this->connector->send(new ListOwnAuditLogs(
            paginationPage: $paginationPage,
            paginationLimit: $paginationLimit,
            sortColumn: $sortColumn,
            sortDirection: $sortDirection,
            filtersEvent: $filtersEvent,
            from: $from,
            to: $to,
        ));

        return ResponseDecoder::page($response, AuditLogDto::fromArray(...));
    }
}
