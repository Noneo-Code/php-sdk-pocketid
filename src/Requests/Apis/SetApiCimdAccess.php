<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Apis;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update metadata document client access — `PUT /api/admin/apis/{id}/cimd-access`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class SetApiCimdAccess extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::PUT;

    /**
     * @param list<string>|Clear|null $permissionIds
     */
    public function __construct(
        private readonly string $id,
        private readonly ?bool $enabled = null,
        private readonly array|Clear|null $permissionIds = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/apis/'.rawurlencode($this->id).'/cimd-access';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'enabled' => $this->enabled,
            'permissionIds' => $this->permissionIds,
        ]);
    }
}
