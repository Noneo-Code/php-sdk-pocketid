<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

/**
 * Requête refusée par Pocket ID (400) : paramètre invalide, règle métier
 * enfreinte… La cause se lit dans `errorCode()`, le détail champ par champ
 * dans `errors()`.
 */
final class BadRequestException extends PocketIDException
{
}
