<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Concerns;

use Noneo\Sdk\PocketID\Support\QueryString;
use Psr\Http\Message\RequestInterface;
use Saloon\Http\PendingRequest;

/**
 * Saloon construit la chaîne de requête avec `http_build_query()`, qui écrit
 * une liste `filters[disabled][0]=true&filters[disabled][1]=false`. Pocket ID
 * attend une clé répétée par valeur — le style OpenAPI par défaut — : la
 * chaîne est donc réécrite juste avant l'envoi, depuis les paramètres de la
 * requête.
 */
trait EncodesPocketIDQueries
{
    public function handlePsrRequest(RequestInterface $request, PendingRequest $pendingRequest): RequestInterface
    {
        $query = $pendingRequest->query()->all();

        if ([] === $query) {
            return $request;
        }

        return $request->withUri($request->getUri()->withQuery(QueryString::build($query)));
    }
}
