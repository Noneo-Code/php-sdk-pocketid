<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Me;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Verify email — `POST /api/users/me/verify-email`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class VerifyEmail extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::POST;

    public function __construct(#[\SensitiveParameter] private readonly string $token)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/users/me/verify-email';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'token' => $this->token,
        ]);
    }
}
