<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Concerns;

use Noneo\Sdk\PocketID\Support\RetryAfter;
use Saloon\Enums\Method;
use Saloon\Http\PendingRequest;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Rejeu d'un 429 ou d'un 5xx réellement reçu.
 *
 * Pocket ID ne publie pas de quota pour son API, et chaque instance est
 * auto-hébergée : le SDK ne bride donc pas son débit a priori. Il honore en
 * revanche le `Retry-After` joint à un 429, et retombe sur un backoff
 * exponentiel pour un 5xx.
 */
trait RetriesPocketIDRequests
{
    /**
     * Nombre de *nouvelles* tentatives après l'échec initial : `3` signifie
     * quatre appels HTTP au pire, `0` désactive tout rejeu.
     */
    public const int DEFAULT_MAX_RETRIES = 3;

    private const float BASE_RETRY_DELAY = 0.5;

    private const float MAX_RETRY_DELAY = 8.0;

    private const float RETRY_JITTER = 0.25;

    /**
     * Plafond appliqué à un `Retry-After` reçu du serveur : au-delà, mieux vaut
     * rendre la main à l'appelant que bloquer le process plusieurs minutes.
     */
    private const int MAX_RETRY_AFTER_DELAY = 60;

    /**
     * `PATCH` en est volontairement absent : la sémantique d'un patch partiel
     * n'est pas idempotente en général.
     */
    private const array IDEMPOTENT_METHODS = [Method::GET, Method::HEAD, Method::PUT, Method::DELETE];

    private int $maxRetries = self::DEFAULT_MAX_RETRIES;

    /**
     * @var (\Closure(float): void)|null
     */
    private ?\Closure $sleeper = null;

    /**
     * Nombre de tentatives déjà consommées, par requête. Une `WeakMap` plutôt
     * qu'un tableau indexé sur `spl_object_id` : PHP recycle ces identifiants
     * dès qu'un objet est libéré, si bien qu'une nouvelle requête pourrait
     * hériter du compteur d'une requête morte.
     *
     * @var \WeakMap<Request, int>|null
     */
    private ?\WeakMap $retryAttempts = null;

    public function useMaxRetries(int $maxRetries): static
    {
        $this->maxRetries = max(0, $maxRetries);

        return $this;
    }

    /**
     * Remplace l'attente réelle entre deux tentatives — pour les tests.
     *
     * @param \Closure(float): void $sleeper
     */
    public function useSleeper(\Closure $sleeper): static
    {
        $this->sleeper = $sleeper;

        return $this;
    }

    public function bootRetriesPocketIDRequests(PendingRequest $pendingRequest): void
    {
        $pendingRequest->middleware()->onResponse(function (Response $response): Response {
            if (!$this->isRetryableFailure($response)) {
                return $response;
            }

            $request = $response->getRequest();
            $attempts = $this->retryAttempts()[$request] ?? 0;

            if ($attempts >= $this->maxRetries) {
                unset($this->retryAttempts()[$request]);

                return $response;
            }

            $this->retryAttempts()[$request] = $attempts + 1;

            $this->wait($this->retryDelay($response, $attempts));

            $retried = $response->getConnector()->send($request);

            unset($this->retryAttempts()[$request]);

            return $retried;
        });
    }

    /**
     * Combien attendre avant la tentative n° `$attempts + 1`.
     *
     * Le serveur a le dernier mot : un `Retry-After` exploitable est honoré tel
     * quel, simplement plafonné pour qu'un en-tête aberrant ne fige pas le
     * process. Sans en-tête — le cas courant des 5xx — on retombe sur un
     * backoff exponentiel.
     */
    private function retryDelay(Response $response, int $attempts): float
    {
        $header = $response->header('Retry-After');
        $retryAfter = RetryAfter::parse(is_string($header) ? $header : null);

        if (null !== $retryAfter && $retryAfter > 0) {
            return (float) min($retryAfter, self::MAX_RETRY_AFTER_DELAY);
        }

        $delay = min(self::BASE_RETRY_DELAY * 2 ** $attempts, self::MAX_RETRY_DELAY);

        // Jitter soustractif : il désynchronise les rafales de plusieurs
        // process sans jamais franchir le plafond par le haut.
        return round($delay * (1.0 - self::RETRY_JITTER * random_int(0, 1000) / 1000), 3);
    }

    private function wait(float $seconds): void
    {
        if ($seconds <= 0) {
            return;
        }

        if ($this->sleeper instanceof \Closure) {
            ($this->sleeper)($seconds);

            return;
        }

        usleep((int) round($seconds * 1_000_000));
    }

    /**
     * @return \WeakMap<Request, int>
     */
    private function retryAttempts(): \WeakMap
    {
        return $this->retryAttempts ??= new \WeakMap();
    }

    /**
     * Un 429 dit que la requête n'a pas été traitée : la rejouer est sûr, quelle
     * que soit la méthode. Un 5xx, lui, ne dit rien — un 502 de proxy laisse
     * entière la question de savoir si Pocket ID a traité l'appel. On ne rejoue
     * alors que les méthodes qui supportent d'être répétées : rejouer un
     * `POST /api/admin/users` créerait un second utilisateur.
     */
    private function isRetryableFailure(Response $response): bool
    {
        if (429 === $response->status()) {
            return true;
        }

        return $response->serverError()
            && in_array($response->getPendingRequest()->getMethod(), self::IDEMPOTENT_METHODS, true);
    }
}
