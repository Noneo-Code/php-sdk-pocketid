<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class ExchangeOneTimeAccessToken extends Request
{
    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $token,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/one-time-access-token/%s', $this->token);
    }
}
