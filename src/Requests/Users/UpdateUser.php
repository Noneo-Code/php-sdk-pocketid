<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Users;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update user — `PATCH /api/admin/users/{id}`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class UpdateUser extends Request implements HasBody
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
     * @param list<string>|Clear|null $userGroupIds
     */
    public function __construct(
        private readonly string $id,
        private readonly ?bool $disabled = null,
        private readonly ?string $displayName = null,
        private readonly string|Clear|null $email = null,
        private readonly ?bool $emailVerified = null,
        private readonly ?string $firstName = null,
        private readonly ?string $bodyId = null,
        private readonly ?bool $isAdmin = null,
        private readonly ?string $lastName = null,
        private readonly string|Clear|null $locale = null,
        private readonly array|Clear|null $userGroupIds = null,
        private readonly ?string $username = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/admin/users/'.rawurlencode($this->id);
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'disabled' => $this->disabled,
            'displayName' => $this->displayName,
            'email' => $this->email,
            'emailVerified' => $this->emailVerified,
            'firstName' => $this->firstName,
            'id' => $this->bodyId,
            'isAdmin' => $this->isAdmin,
            'lastName' => $this->lastName,
            'locale' => $this->locale,
            'userGroupIds' => $this->userGroupIds,
            'username' => $this->username,
        ]);
    }
}
