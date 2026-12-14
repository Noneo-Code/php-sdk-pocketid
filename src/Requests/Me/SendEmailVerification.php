<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Me;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Send email verification — `POST /api/users/me/send-email-verification`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class SendEmailVerification extends Request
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
        return '/api/users/me/send-email-verification';
    }
}
