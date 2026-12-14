<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Apis;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * List APIs a client may access — `GET /api/admin/api-access/{clientId}/apis`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListClientApis extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function __construct(private readonly string $clientId)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/api-access/'.rawurlencode($this->clientId).'/apis';
    }
}
