<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

/**
 * Clé d'API absente, invalide, expirée ou révoquée (401).
 */
final class UnauthorizedException extends PocketIDException
{
}
