<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\UserGroups;

use Saloon\Enums\Method;
use Saloon\Http\Request;

class DeleteUserGroup extends Request
{
    protected Method $method = Method::DELETE;

    public function __construct(
        private readonly string $userGroupId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/user-groups/%s', $this->userGroupId);
    }
}
