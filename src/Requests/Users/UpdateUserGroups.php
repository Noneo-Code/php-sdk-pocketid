<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Dto\Users\DtoUser;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateUserGroups extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param array<string> $userGroups
     */
    public function __construct(
        private readonly string $userId,
        private readonly array $userGroups,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/users/%s/user-groups', $this->userId);
    }

    public function createDtoFromResponse(Response $response): DtoUser
    {
        return DtoUser::fromArray($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'userGroupIds' => $this->userGroups,
        ];
    }
}
