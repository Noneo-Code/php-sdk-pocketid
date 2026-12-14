<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationAssets;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get logo image — `GET /api/application-assets/logo`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class GetLogo extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : aucune.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = [];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly ?bool $light = null,
        private readonly ?bool $default = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/application-assets/logo';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'light' => $this->light,
            'default' => $this->default,
        ]);
    }
}
