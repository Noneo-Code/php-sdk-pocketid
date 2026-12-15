<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Me;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Data\MultipartValue;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasMultipartBody;

/**
 * Update current user's profile picture — `PUT /api/users/me/profile-picture`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateProfilePicture extends Request implements HasBody
{
    use HasMultipartBody;

    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::PUT;

    public function __construct(private readonly string $file)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/users/me/profile-picture';
    }

    /**
     * @return list<MultipartValue>
     */
    protected function defaultBody(): array
    {
        return [
            new MultipartValue('file', Payload::file($this->file), basename($this->file)),
        ];
    }
}
