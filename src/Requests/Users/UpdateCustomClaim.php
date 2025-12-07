<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Dto\CustomClaims\DtoCustomClaim;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateCustomClaim extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param array<{key: string, value: string}> $customClaims
     */
    public function __construct(
        private readonly string $userId,
        private readonly array $customClaims,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/custom-claims/user/%s', $this->userId);
    }

    /**
     * @return DtoCustomClaim[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoCustomClaim::fromArray($data), $response->json());
    }

    protected function defaultBody(): array
    {
        return $this->customClaims;
    }
}
