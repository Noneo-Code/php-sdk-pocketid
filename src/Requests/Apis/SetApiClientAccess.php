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
 * Update a client's access to an API — `PUT /api/admin/apis/{id}/clients/{clientId}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class SetApiClientAccess extends Request implements HasBody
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
     * @param list<string>|Clear|null $clientPermissionIds
     * @param list<string>|Clear|null $userDelegatedPermissionIds
     */
    public function __construct(
        private readonly string $id,
        private readonly string $clientId,
        private readonly ?bool $clientAccess = null,
        private readonly array|Clear|null $clientPermissionIds = null,
        private readonly ?bool $userDelegatedAccess = null,
        private readonly array|Clear|null $userDelegatedPermissionIds = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/apis/'.rawurlencode($this->id).'/clients/'.rawurlencode($this->clientId);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'clientAccess' => $this->clientAccess,
            'clientPermissionIds' => $this->clientPermissionIds,
            'userDelegatedAccess' => $this->userDelegatedAccess,
            'userDelegatedPermissionIds' => $this->userDelegatedPermissionIds,
        ]);
    }
}
