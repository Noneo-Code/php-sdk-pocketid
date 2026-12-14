<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Clients;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Search logo presets — `GET /api/admin/logo-presets`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class SearchLogoPresets extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function __construct(private readonly ?string $search = null)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/logo-presets';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'search' => $this->search,
        ]);
    }
}
