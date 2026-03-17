<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Noneo\Sdk\PocketID\Dto\OidcClients\DtoAuthorizedOidcClient;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListAuthorizedClients extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $userId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/oidc/users/%s/authorized-clients', $this->userId);
    }

    /**
     * @return DtoAuthorizedOidcClient[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoAuthorizedOidcClient::fromArray($data), $response->json());
    }
}
