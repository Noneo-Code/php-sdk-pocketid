<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Support;

/**
 * Lecture de l'en-tête `Retry-After`, qui s'écrit en secondes (`120`) ou en
 * date HTTP (`Wed, 21 Oct 2026 07:28:00 GMT`).
 *
 * @internal
 */
final class RetryAfter
{
    /**
     * Délai annoncé, en secondes ; `null` si l'en-tête est absent ou
     * illisible. Une date passée vaut `0`.
     */
    public static function parse(?string $header): ?int
    {
        if (null === $header) {
            return null;
        }

        $header = trim($header);

        if (1 === preg_match('/^\d+$/', $header)) {
            return (int) $header;
        }

        // Seule la forme IMF-fixdate de la RFC 9110 est lue : `strtotime()`
        // accepterait n'importe quoi, `-5` compris (un décalage horaire).
        $date = \DateTimeImmutable::createFromFormat('!D, d M Y H:i:s \G\M\T', $header, new \DateTimeZone('UTC'));

        return false === $date ? null : max(0, $date->getTimestamp() - time());
    }
}
