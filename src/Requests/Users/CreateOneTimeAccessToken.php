<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class CreateOneTimeAccessToken extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $userId,
        private readonly string $expiresAt,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/users/%s/one-time-access-token', $this->userId);
    }

    protected function defaultBody(): array
    {
        return [
            'expiresAt' => $this->expiresAt,
        ];
    }
}
