<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Dto\Users\DtoUser;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

class UpdateUser extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $userId,
        private readonly ?string $email,
        private readonly bool $emailVerified,
        private readonly string $username,
        private readonly string $firstName,
        private readonly ?string $lastName,
        private readonly string $displayName,
        private readonly bool $disabled,
        private readonly bool $isAdmin,
        private readonly ?string $locale = null,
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

    protected function defaultBody(): array
    {
        $body = [
            'email' => $this->email,
            'emailVerified' => $this->emailVerified,
            'username' => $this->username,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'displayName' => $this->displayName,
            'disabled' => $this->disabled,
            'isAdmin' => $this->isAdmin,
        ];

        if ($this->locale !== null) {
            $body['locale'] = $this->locale;
        }

        return $body;
    }
}
