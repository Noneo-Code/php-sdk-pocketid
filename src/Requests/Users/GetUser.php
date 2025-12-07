<?php
declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Dto\Users\DtoUser;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class GetUser extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $userId,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/users/%s', $this->userId);
    }

    public function createDtoFromResponse(Response $response): DtoUser
    {
        return DtoUser::fromArray($response->json());
    }
}