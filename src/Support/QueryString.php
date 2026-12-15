<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Support;

/**
 * Chaîne de requête au format qu'attend Pocket ID.
 *
 * La spec déclare les filtres multiples (`filters[disabled]`,
 * `filters[event]`…) comme des tableaux au style OpenAPI par défaut
 * (`form`, `explode`) : une clé répétée par valeur,
 * `filters[disabled]=true&filters[disabled]=false`. `http_build_query()`, qu'emploie
 * Saloon, produirait `filters[disabled][0]=true&filters[disabled][1]=false`,
 * des clés que Pocket ID ne reconnaît pas.
 *
 * @internal
 */
final class QueryString
{
    /**
     * Une liste devient une clé répétée ; un tableau associatif, une notation
     * à crochets (`cle[sous-cle]=…`) ; un booléen, `true` ou `false`. Clés et
     * valeurs sont encodées selon la RFC 3986.
     *
     * @param array<array-key, mixed> $parameters
     */
    public static function build(array $parameters): string
    {
        $pairs = [];

        foreach ($parameters as $name => $value) {
            self::append($pairs, (string) $name, $value);
        }

        return implode('&', $pairs);
    }

    /**
     * @param list<string> $pairs
     */
    private static function append(array &$pairs, string $name, mixed $value): void
    {
        if (null === $value) {
            return;
        }

        if (is_array($value)) {
            $list = array_is_list($value);

            foreach ($value as $key => $item) {
                self::append($pairs, $list ? $name : $name.'['.$key.']', $item);
            }

            return;
        }

        $text = match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            is_scalar($value), $value instanceof \Stringable => (string) $value,
            default => null,
        };

        if (null !== $text) {
            $pairs[] = rawurlencode($name).'='.rawurlencode($text);
        }
    }
}
