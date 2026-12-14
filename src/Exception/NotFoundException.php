<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

/**
 * Ressource introuvable (404) — ou route inconnue de l'instance, quand son
 * Pocket ID est plus ancien que la spec du SDK.
 */
final class NotFoundException extends PocketIDException
{
}
