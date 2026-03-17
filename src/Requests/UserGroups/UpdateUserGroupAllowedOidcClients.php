<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\UserGroups;

use Noneo\Sdk\PocketID\Dto\UserGroups\DtoUserGroup;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateUserGroupAllowedOidcClients extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $userGroupId,
        private readonly array $oidcClientIds,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/user-groups/%s/allowed-oidc-clients', $this->userGroupId);
    }

    public function createDtoFromResponse(Response $response): DtoUserGroup
    {
        return DtoUserGroup::fromArray($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'oidcClientIds' => $this->oidcClientIds,
        ];
    }
}
