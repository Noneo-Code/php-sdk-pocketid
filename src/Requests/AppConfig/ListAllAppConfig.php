<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\AppConfig;

use Noneo\Sdk\PocketID\Dto\AppConfig\DtoAppConfigVariable;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListAllAppConfig extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/application-configuration/all';
    }

    /**
     * @return DtoAppConfigVariable[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoAppConfigVariable::fromArray($data), $response->json());
    }
}
