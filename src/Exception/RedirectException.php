<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

/**
 * L'API de Pocket ID ne redirige pas. Un 3xx signale donc un intermédiaire —
 * bon ou mauvais — sur le trajet, ou une URL d'instance erronée : le SDK ne le
 * suit pas (`allow_redirects` est désactivé) et le remonte tel quel plutôt
 * que de rejouer l'en-tête `X-API-Key` vers l'hôte annoncé.
 */
final class RedirectException extends PocketIDException
{
    public function location(): ?string
    {
        return $this->responseHeaders()['Location'] ?? null;
    }
}
