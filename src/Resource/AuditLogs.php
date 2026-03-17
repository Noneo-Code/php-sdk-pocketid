<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Resource;

use Noneo\Sdk\PocketID\PocketID;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListAllAuditLogs;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListAuditLogClientNames;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListAuditLogs;
use Noneo\Sdk\PocketID\Requests\AuditLogs\ListAuditLogUsers;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class AuditLogs extends BaseResource
{
    public function __construct(PocketID $pocketId)
    {
        parent::__construct($pocketId);
    }

    public function list(): Response
    {
        return $this->connector->send(new ListAuditLogs());
    }

    public function listAll(): Response
    {
        return $this->connector->send(new ListAllAuditLogs());
    }

    public function listClientNames(): Response
    {
        return $this->connector->send(new ListAuditLogClientNames());
    }

    public function listUsers(): Response
    {
        return $this->connector->send(new ListAuditLogUsers());
    }
}
