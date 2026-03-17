<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteOidcClient extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $clientId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/oidc/clients/%s', $this->clientId);
    }
}
