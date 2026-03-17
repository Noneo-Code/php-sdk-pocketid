<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\AppConfig;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class SyncLdap extends Request
{
    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/api/application-configuration/sync-ldap';
    }
}
