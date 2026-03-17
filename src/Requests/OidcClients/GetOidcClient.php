<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Noneo\Sdk\PocketID\Dto\OidcClients\DtoOidcClientWithAllowedUserGroups;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetOidcClient extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $clientId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/oidc/clients/%s', $this->clientId);
    }

    public function createDtoFromResponse(Response $response): DtoOidcClientWithAllowedUserGroups
    {
        return DtoOidcClientWithAllowedUserGroups::fromArray($response->json());
    }
}
