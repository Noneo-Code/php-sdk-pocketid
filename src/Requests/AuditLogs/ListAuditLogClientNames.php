<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\AuditLogs;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ListAuditLogClientNames extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/audit-logs/filters/client-names';
    }
}
