<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\AuditLogs;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List client names — `GET /api/admin/audit-logs/filters/client-names`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListAuditLogClientNames extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/admin/audit-logs/filters/client-names';
    }
}
