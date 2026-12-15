<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\SignupTokens;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete signup token — `DELETE /api/admin/signup-tokens/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteSignupToken extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::DELETE;

    public function __construct(private readonly string $id)
    {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/signup-tokens/'.rawurlencode($this->id);
    }
}
