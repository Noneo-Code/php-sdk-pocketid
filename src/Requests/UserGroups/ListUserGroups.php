<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\UserGroups;

use Noneo\Sdk\PocketID\Dto\UserGroups\DtoUserGroup;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

class ListUserGroups extends Request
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
        return '/api/user-groups';
    }

    /**
     * @return DtoUserGroup[]
     */
    public function createDtoFromResponse(Response $response): array
    {
        return array_map(fn (array $data) => DtoUserGroup::fromArray($data), $response->json()['data']);
    }

    protected function defaultQuery(): array
    {
        return [
            'pagination[limit]' => 9999,
        ];
    }
}
