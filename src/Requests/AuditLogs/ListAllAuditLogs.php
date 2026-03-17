<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\AuditLogs;

use Noneo\Sdk\PocketID\Dto\AuditLogs\DtoAuditLog;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListAllAuditLogs extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/audit-logs/all';
    }

    /**
     * @return DtoAuditLog[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoAuditLog::fromArray($data), $response->json());
    }
}
