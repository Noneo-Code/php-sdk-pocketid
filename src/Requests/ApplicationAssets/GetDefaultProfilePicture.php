<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationAssets;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get default profile picture image — `GET /api/admin/application-assets/default-profile-picture`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetDefaultProfilePicture extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function __construct(private readonly ?bool $default = null)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/application-assets/default-profile-picture';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'default' => $this->default,
        ]);
    }
}
