<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\UserGroups;

use Noneo\Sdk\PocketID\Dto\UserGroups\DtoUserGroup;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateUserGroup extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $friendlyName,
        private readonly string $name,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/user-groups';
    }

    public function createDtoFromResponse(Response $response): DtoUserGroup
    {
        return DtoUserGroup::fromArray($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'friendlyName' => $this->friendlyName,
            'name' => $this->name,
        ];
    }
}
