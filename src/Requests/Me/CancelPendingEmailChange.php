<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Me;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Cancel pending email change — `DELETE /api/users/me/email-change`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CancelPendingEmailChange extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::DELETE;

    public function resolveEndpoint(): string
    {
        return '/api/users/me/email-change';
    }
}
