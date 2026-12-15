<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Clients;

use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;

/**
 * Preview client data for user — `GET /api/admin/clients/{id}/preview/{userId}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class PreviewClientData extends Request
{
    /**
     * Authentifications acceptées, d'après la spec : `apiKey`.
     * Une liste vide : aucune n'est exigée.
     *
     * @var list<string>
     */
    public const array SECURITY = ['apiKey'];

    protected Method $method = Method::GET;

    public function __construct(
        private readonly string $id,
        private readonly string $userId,
        private readonly ?string $scopes = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/clients/'.rawurlencode($this->id).'/preview/'.rawurlencode($this->userId);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        return Payload::query([
            'scopes' => $this->scopes,
        ]);
    }
}
