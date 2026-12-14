<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\CustomScopes;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update a custom scope — `PUT /api/admin/custom-scopes/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ReplaceCustomScope extends Request implements HasBody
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
     * @param list<string>|Clear|null $policies
     */
    public function __construct(
        private readonly string $id,
        private readonly string $description,
        private readonly string $key,
        private readonly string $name,
        private readonly \DateTimeInterface|string|null $createdAt = null,
        private readonly ?string $icon = null,
        private readonly ?string $bodyId = null,
        private readonly array|Clear|null $policies = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/custom-scopes/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'description' => $this->description,
            'key' => $this->key,
            'name' => $this->name,
            'createdAt' => $this->createdAt,
            'icon' => $this->icon,
            'id' => $this->bodyId,
            'policies' => $this->policies,
        ]);
    }
}
