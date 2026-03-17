<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Noneo\Sdk\PocketID\Dto\OidcClients\DtoOidcClient;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListOidcClients extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/oidc/clients';
    }

    /**
     * @return DtoOidcClient[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoOidcClient::fromArray($data), $response->json());
    }
}
