<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Concerns;

use Saloon\Traits\Plugins\HasTimeout;

/**
 * Sans ces bornes, un connecteur hérite des défauts de Guzzle — soit aucune
 * limite de lecture : une instance Pocket ID qui ne répond plus bloque le
 * process indéfiniment, une connexion interactive comprise. Les valeurs par
 * défaut sont de 60 s au total et de 10 s pour établir la connexion.
 *
 * `HasTimeout` lit les propriétés `$connectTimeout` / `$requestTimeout` via
 * `property_exists()` ; le connecteur étant `final`, la surcharge passe par
 * `useTimeouts()` plutôt que par une redéfinition de propriété.
 */
trait AppliesPocketIDTimeouts
{
    use HasTimeout;

    /**
     * Délai maximal pour établir la connexion TCP/TLS, en secondes.
     */
    public const float DEFAULT_CONNECT_TIMEOUT = 10.0;

    /**
     * Délai maximal pour l'échange complet, en secondes.
     */
    public const float DEFAULT_REQUEST_TIMEOUT = 60.0;

    protected float $connectTimeout = self::DEFAULT_CONNECT_TIMEOUT;

    protected float $requestTimeout = self::DEFAULT_REQUEST_TIMEOUT;

    /**
     * `0` vaut « pas de limite » au sens de Guzzle ; une valeur négative — qui
     * n'a pas de sens — y est ramenée.
     */
    public function useTimeouts(float $requestTimeout, float $connectTimeout): static
    {
        $this->requestTimeout = max(0.0, $requestTimeout);
        $this->connectTimeout = max(0.0, $connectTimeout);

        return $this;
    }
}
