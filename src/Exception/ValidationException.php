<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

/**
 * Données refusées par la validation de Pocket ID (422). Le détail, champ par
 * champ, est dans `errors()`.
 */
final class ValidationException extends PocketIDException
{
}
