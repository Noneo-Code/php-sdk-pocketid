<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class GetUserProfilePicture extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $userId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/users/%s/profile-picture.png', $this->userId);
    }
}
