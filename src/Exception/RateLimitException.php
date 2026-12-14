<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Exception;

use Noneo\Sdk\PocketID\Support\RetryAfter;

/**
 * Trop de requêtes (429), une fois les nouvelles tentatives épuisées.
 */
final class RateLimitException extends PocketIDException
{
    /**
     * Délai avant de réessayer, en secondes, quand Pocket ID l'annonce.
     */
    public function retryAfter(): ?int
    {
        return RetryAfter::parse($this->responseHeaders()['Retry-After'] ?? null);
    }
}
