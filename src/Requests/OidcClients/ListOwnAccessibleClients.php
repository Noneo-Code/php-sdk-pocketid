<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Noneo\Sdk\PocketID\Dto\OidcClients\DtoAccessibleOidcClient;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListOwnAccessibleClients extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/oidc/users/me/clients';
    }

    /**
     * @return DtoAccessibleOidcClient[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoAccessibleOidcClient::fromArray($data), $response->json());
    }
}
