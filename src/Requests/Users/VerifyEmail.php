<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

class VerifyEmail extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $token,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/users/me/verify-email';
    }

    protected function defaultBody(): array
    {
        return [
            'token' => $this->token,
        ];
    }
}
