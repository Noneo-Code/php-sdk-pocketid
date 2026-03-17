<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApiKeys;

use Noneo\Sdk\PocketID\Dto\ApiKeys\DtoApiKeyResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateApiKey extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $name,
        private readonly ?string $description,
        private readonly string $expiresAt,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/api-keys';
    }

    public function createDtoFromResponse(Response $response): DtoApiKeyResponse
    {
        return DtoApiKeyResponse::fromArray($response->json());
    }

    protected function defaultBody(): array
    {
        $body = [
            'name' => $this->name,
            'expiresAt' => $this->expiresAt,
        ];

        if ($this->description !== null) {
            $body['description'] = $this->description;
        }

        return $body;
    }
}
