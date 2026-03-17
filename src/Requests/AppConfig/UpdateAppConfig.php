<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\AppConfig;

use Noneo\Sdk\PocketID\Dto\AppConfig\DtoAppConfigVariable;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateAppConfig extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly array $config,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/application-configuration';
    }

    /**
     * @return DtoAppConfigVariable[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoAppConfigVariable::fromArray($data), $response->json());
    }

    protected function defaultBody(): array
    {
        return $this->config;
    }
}
