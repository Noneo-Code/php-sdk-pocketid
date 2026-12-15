<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID;

/**
 * Marqueur d'effacement pour les écritures.
 *
 * Un argument laissé à `null` n'est pas envoyé — Pocket ID conserve donc la
 * valeur courante. Passer `Clear::value()` envoie un `null` explicite, seule
 * façon de vider un champ que la spec déclare nullable : retirer l'adresse
 * e-mail d'un utilisateur, rendre sa langue à la valeur de l'instance…
 *
 * ```php
 * $pocketId->users()->updateUser(
 *     id: $userId,
 *     locale: Clear::value(), // "locale": null — la langue par défaut s'applique
 *     displayName: null,      // absent du corps — le nom affiché est conservé
 * );
 * ```
 *
 * (`Unset` aurait été le nom naturel, mais c'est un mot réservé du langage.)
 */
final class Clear
{
    private static ?self $instance = null;

    private function __construct()
    {
    }

    public static function value(): self
    {
        return self::$instance ??= new self();
    }
}
