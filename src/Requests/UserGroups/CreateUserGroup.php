<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\UserGroups;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create user group — `POST /api/admin/user-groups`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateUserGroup extends Request implements HasBody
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

    public function __construct(
        private readonly string $friendlyName,
        private readonly string $name,
        private readonly ?string $notes = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/user-groups';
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
