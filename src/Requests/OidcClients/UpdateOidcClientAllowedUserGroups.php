<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Noneo\Sdk\PocketID\Dto\OidcClients\DtoOidcClientWithAllowedUserGroups;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateOidcClientAllowedUserGroups extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $clientId,
        private readonly array $userGroupIds,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/oidc/clients/%s/allowed-user-groups', $this->clientId);
    }

    public function createDtoFromResponse(Response $response): DtoOidcClientWithAllowedUserGroups
    {
        return DtoOidcClientWithAllowedUserGroups::fromArray($response->json());
    }

    protected function defaultBody(): array
    {
        return [
            'userGroupIds' => $this->userGroupIds,
        ];
    }
}
