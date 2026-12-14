<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\ApplicationAssets;

use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Delete default profile picture image — `DELETE /api/admin/application-assets/default-profile-picture`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class DeleteDefaultProfilePicture extends Request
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
        return '/api/admin/application-assets/default-profile-picture';
    }
}
