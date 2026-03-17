<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Dto\UserGroups\DtoUserGroup;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetUserGroups extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $userId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/users/%s/groups', $this->userId);
    }

    /**
     * @return DtoUserGroup[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoUserGroup::fromArray($data), $response->json());
    }
}
