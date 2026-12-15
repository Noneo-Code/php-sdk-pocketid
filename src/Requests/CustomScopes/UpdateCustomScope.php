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
 * Update a custom scope — `PATCH /api/admin/custom-scopes/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateCustomScope extends Request implements HasBody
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

    /**
     * @param list<string>|Clear|null $policies
     */
    public function __construct(
        private readonly string $id,
        private readonly \DateTimeInterface|string|null $createdAt = null,
        private readonly ?string $description = null,
        private readonly ?string $icon = null,
        private readonly ?string $bodyId = null,
        private readonly ?string $key = null,
        private readonly ?string $name = null,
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
            'createdAt' => $this->createdAt,
            'description' => $this->description,
            'icon' => $this->icon,
            'id' => $this->bodyId,
            'key' => $this->key,
            'name' => $this->name,
            'policies' => $this->policies,
        ]);
    }
}
