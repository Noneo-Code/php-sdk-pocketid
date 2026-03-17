<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Noneo\Sdk\PocketID\Dto\OidcClients\DtoOidcClientPreview;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetOidcClientPreview extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $clientId,
        private readonly string $userId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/oidc/clients/%s/preview/%s', $this->clientId, $this->userId);
    }

    public function createDtoFromResponse(Response $response): DtoOidcClientPreview
    {
        return DtoOidcClientPreview::fromArray($response->json());
    }
}
