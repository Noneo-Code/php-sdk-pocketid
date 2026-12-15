<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Scim;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Sync SCIM service provider — `POST /api/admin/scim/service-provider/{id}/sync`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class SyncScimServiceProvider extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::POST;

    public function __construct(private readonly string $id)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/scim/service-provider/'.rawurlencode($this->id).'/sync';
    }
}
