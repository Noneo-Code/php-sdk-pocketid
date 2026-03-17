<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApiKeys;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class RevokeApiKey extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $apiKeyId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/api-keys/%s', $this->apiKeyId);
    }
}
