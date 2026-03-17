<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApiKeys;

use Noneo\Sdk\PocketID\Dto\ApiKeys\DtoApiKey;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListApiKeys extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/api-keys';
    }

    /**
     * @return DtoApiKey[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoApiKey::fromArray($data), $response->json());
    }
}
