<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Dto\Users\DtoUser;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListUsers extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        private ?string $search = null,
    ) {
        if ($search) {
            $this->query()
                ->add('search', $search);
        }
    }

    public function resolveEndpoint(): string
    {
        return '/api/users';
    }

    /**
     * @return DtoUser[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoUser::fromArray($data), $response->json()['data']);
    }

    protected function defaultQuery(): array
    {
        return [
            'pagination[limit]' => 9999,
        ];
    }
}
