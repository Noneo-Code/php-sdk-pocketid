<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Noneo\Sdk\PocketID\Dto\OidcClients\DtoOidcClientWithAllowedUserGroups;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class CreateOidcClient extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly ?string $id,
        private readonly string $name,
        private readonly array $callbackURLs,
        private readonly array $logoutCallbackURLs,
        private readonly bool $isPublic,
        private readonly bool $pkceEnabled,
        private readonly bool $requiresReauthentication,
        private readonly ?string $launchURL = null,
        private readonly bool $isGroupRestricted = false,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/oidc/clients';
    }

    public function createDtoFromResponse(Response $response): DtoOidcClientWithAllowedUserGroups
    {
        return DtoOidcClientWithAllowedUserGroups::fromArray($response->json());
    }

    protected function defaultBody(): array
    {
        $body = [
            'name' => $this->name,
            'callbackURLs' => $this->callbackURLs,
            'logoutCallbackURLs' => $this->logoutCallbackURLs,
            'isPublic' => $this->isPublic,
            'pkceEnabled' => $this->pkceEnabled,
            'requiresReauthentication' => $this->requiresReauthentication,
            'launchURL' => $this->launchURL,
            'isGroupRestricted' => $this->isGroupRestricted,
        ];

        if ($this->id !== null) {
            $body['id'] = $this->id;
        }

        return $body;
    }
}
