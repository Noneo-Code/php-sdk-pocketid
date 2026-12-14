<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

/**
 * Action refusée (403) : la clé d'API ne porte pas la portée nécessaire
 * (`users:write`, `groups:read`…), ou son propriétaire n'en a pas le droit.
 */
final class ForbiddenException extends PocketIDException
{
}
