<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\UserGroups;

use Noneo\Sdk\PocketID\Dto\UserGroups\DtoUserGroup;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetUserGroup extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $userGroupId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/user-groups/%s', $this->userGroupId);
    }

    public function createDtoFromResponse(Response $response): DtoUserGroup
    {
        return DtoUserGroup::fromArray($response->json());
    }
}
