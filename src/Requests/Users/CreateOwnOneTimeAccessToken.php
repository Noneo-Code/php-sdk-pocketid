<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateOwnOneTimeAccessToken extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $expiresAt,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/users/me/one-time-access-token';
    }

    protected function defaultBody(): array
    {
        return [
            'expiresAt' => $this->expiresAt,
        ];
    }
}
