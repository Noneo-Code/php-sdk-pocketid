<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class SendOneTimeAccessEmail extends Request
{
    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $userId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/users/%s/one-time-access-email', $this->userId);
    }
}
