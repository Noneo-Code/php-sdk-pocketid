<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

class UpdateUserProfilePicture extends Request implements HasBody
{
    use HasMultipartBody;

    protected Method $method = Method::PUT;

    public function __construct(
        private readonly string $userId,
        private readonly string $filePath,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return sprintf('/api/users/%s/profile-picture', $this->userId);
    }

    protected function defaultBody(): array
    {
        return [
            new MultipartValue('file', file_get_contents($this->filePath), $this->filePath),
        ];
    }
}
