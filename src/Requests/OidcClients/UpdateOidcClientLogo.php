<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\OidcClients;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

class UpdateOidcClientLogo extends Request implements HasBody
{
    use HasMultipartBody;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $clientId,
        private readonly string $filePath,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/oidc/clients/%s/logo', $this->clientId);
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue('file', file_get_contents($this->filePath), $this->filePath),
        ];
    }
}
