<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Requests\Me;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Update current user preferences — `PUT /api/users/me/preferences`.
 *
 * Fichier généré par `composer generate` : toute modification manuelle sera écrasée.
 *
 * @internal
 */
final class ReplacePreferences extends Request implements HasBody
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
     * @param list<string> $pinnedApps
     */
    public function __construct(
        private readonly array $pinnedApps,
        private readonly string $signInNotifications,
        #[\SensitiveParameter] private readonly ?bool $apiKeyExpiryEmails = null,
        private readonly \DateTimeInterface|string|Clear|null $backupPasskeyReminderDismissedAt = null,
        private readonly bool|Clear|null $emailLoginCodes = null,
    ) {
    }

    public function resolveEndpoint(): string
    {
        return '/api/users/me/preferences';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return Payload::body([
            'pinnedApps' => $this->pinnedApps,
            'signInNotifications' => $this->signInNotifications,
            'apiKeyExpiryEmails' => $this->apiKeyExpiryEmails,
            'backupPasskeyReminderDismissedAt' => $this->backupPasskeyReminderDismissedAt,
            'emailLoginCodes' => $this->emailLoginCodes,
        ]);
    }
}
