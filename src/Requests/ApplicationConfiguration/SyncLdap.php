<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationConfiguration;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Synchronize LDAP — `POST /api/admin/application-configuration/sync-ldap`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class SyncLdap extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::POST;

    public function resolveEndpoint(): string
    {
        return '/api/admin/application-configuration/sync-ldap';
    }
}
