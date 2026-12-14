<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationConfiguration;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List all application configurations — `GET /api/admin/application-configuration`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListApplicationConfiguration extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/admin/application-configuration';
    }
}
