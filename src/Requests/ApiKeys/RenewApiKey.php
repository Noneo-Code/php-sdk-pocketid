<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApiKeys;

use Noneo\Sdk\PocketID\Dto\ApiKeys\DtoApiKey;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class RenewApiKey extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $apiKeyId,
        private readonly string $expiresAt,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/api-keys/%s/renew', $this->apiKeyId);
    }

    public function createDtoFromResponse(Response $response): DtoApiKey
    {
        return DtoApiKey::fromArray($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'expiresAt' => $this->expiresAt,
        ];
    }
}
