<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\CustomClaims;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Get custom claim suggestions — `GET /api/admin/custom-claims/suggestions`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ListCustomClaimSuggestions extends Request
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
        return '/api/admin/custom-claims/suggestions';
    }
}
