<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\UserGroups;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update user group — `PATCH /api/admin/user-groups/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateUserGroup extends Request implements HasBody
{
    use HasJsonBody;

    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::PATCH;

    public function __construct(
        private readonly string $id,
        private readonly ?string $friendlyName = null,
        private readonly ?string $name = null,
        private readonly ?string $notes = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/user-groups/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'friendlyName' => $this->friendlyName,
            'name' => $this->name,
            'notes' => $this->notes,
        ]);
    }
}
