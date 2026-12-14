<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Http\Connector;

use Noneo\Sdk\PocketID\Exception\UnexpectedResponseException;
use Noneo\Sdk\PocketID\Pagination\Page;
use Saloon\Http\Response;

/**
 * Passage d'une réponse Saloon aux types PHP que rendent les ressources.
 *
 * Pocket ID est écrit en Go : une liste vide y est volontiers sérialisée
 * `null`. Ce décodeur la lit comme une liste vide, à tous les niveaux.
 *
 * @internal
 */
final class ResponseDecoder
{
    /**
     * Corps attendu sous forme d'objet ou de tableau JSON. Un corps vide — le
     * cas d'un 204 — ou un `null` JSON vaut un objet vide.
     *
     * @return array<array-key, mixed>
     */
    public static function object(Response $response): array
    {
        $decoded = self::decode($response);

        if (null === $decoded) {
            return [];
        }

        if (!is_array($decoded)) {
            throw UnexpectedResponseException::forBody('La réponse Pocket ID devait être un objet ou un tableau JSON.', $response->status(), $response->body());
        }

        return $decoded;
    }

    /**
     * Liste d'objets ; tout élément qui n'est pas un objet est écarté.
     *
     * @return list<array<array-key, mixed>>
     */
    public static function items(Response $response): array
    {
        $decoded = self::object($response);

        if (!array_is_list($decoded)) {
            throw UnexpectedResponseException::forBody('La réponse Pocket ID devait être une liste.', $response->status(), $response->body());
        }

        return array_values(array_filter($decoded, is_array(...)));
    }

    /**
     * Page d'une collection : `data` pour les éléments, `pagination` pour la
     * pagination. Un `data` absent ou qui n'est pas une liste n'est pas
     * deviné : il est refusé. Un `data` à `null` vaut une page vide.
     *
     * @template T
     *
     * @param callable(array<array-key, mixed>): T $factory
     *
     * @return Page<T>
     */
    public static function page(Response $response, callable $factory): Page
    {
        $decoded = self::object($response);
        $data = array_key_exists('data', $decoded) ? $decoded['data'] : false;

        if (null !== $data && !(is_array($data) && array_is_list($data))) {
            throw UnexpectedResponseException::forBody('La réponse Pocket ID devait contenir une liste « data ».', $response->status(), $response->body());
        }

        return Page::fromArray($decoded, $factory);
    }

    /**
     * Corps dont la spec ne décrit pas la forme : la valeur JSON telle quelle,
     * ou le texte brut si ce n'est pas du JSON.
     */
    public static function value(Response $response): mixed
    {
        try {
            return self::decode($response);
        } catch (UnexpectedResponseException) {
            return $response->body();
        }
    }

    /**
     * Corps binaire ou textuel (image, police…), tel quel.
     */
    public static function text(Response $response): string
    {
        return $response->body();
    }

    private static function decode(Response $response): mixed
    {
        $body = $response->body();

        if ('' === trim($body)) {
            return null;
        }

        try {
            return json_decode($body, true, flags: \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw UnexpectedResponseException::forBody('La réponse Pocket ID n\'est pas du JSON valide.', $response->status(), $body);
        }
    }
}
