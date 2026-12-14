<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationConfiguration;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List public application configurations — `GET /api/application-configuration`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListPublicApplicationConfiguration extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : aucune.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = [];

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/api/application-configuration';
    }
}
