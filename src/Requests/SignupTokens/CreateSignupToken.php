<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\SignupTokens;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create signup token — `POST /api/admin/signup-tokens`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class CreateSignupToken extends Request implements HasBody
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

    /**
     * @param list<string>|Clear|null $userGroupIds
     */
    public function __construct(
        private readonly string|float $ttl,
        private readonly int $usageLimit,
        private readonly ?string $email = null,
        private readonly array|Clear|null $userGroupIds = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/signup-tokens';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'ttl' => $this->ttl,
            'usageLimit' => $this->usageLimit,
            'email' => $this->email,
            'userGroupIds' => $this->userGroupIds,
        ]);
    }
}
