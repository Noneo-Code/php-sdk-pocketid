<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Support;

use Noneo\Sdk\PocketID\Clear;
use Saloon\Data\MultipartValue;

/**
 * Mise en forme des paramètres avant envoi. Un argument laissé à `null` n'est
 * pas transmis : c'est ce qui distingue « ne pas toucher » de « vider », que
 * l'on demande par `Clear::value()`.
 *
 * @internal
 */
final class Payload
{
    /**
     * Horodatage RFC 3339 en UTC, à la seconde : ce que Pocket ID lit (`from`
     * et `to` des journaux d'audit, `expiresAt` d'un secret de client…).
     */
    private const string DATE_FORMAT = 'Y-m-d\TH:i:s\Z';

    /**
     * `http_build_query()` rendrait `true` en `1` et `false` en `0` ; les mots
     * sont plus sûrs. Une liste reste une liste : le connecteur l'envoie en
     * clés répétées (`filters[disabled]=true&filters[disabled]=false`), voir
     * {@see QueryString}.
     *
     * @param array<string, mixed> $parameters
     *
     * @return array<string, mixed>
     */
    public static function query(array $parameters): array
    {
        $query = [];

        foreach ($parameters as $name => $value) {
            if (null === $value || $value instanceof Clear) {
                continue;
            }

            $query[$name] = is_array($value) ? array_map(self::spell(...), $value) : self::spell($value);
        }

        return $query;
    }

    /**
     * Les champs nommés l'emportent sur `$additional` : un champ documenté
     * passé en argument ne peut pas être écrasé par mégarde.
     *
     * Dans un objet imbriqué construit à la main par l'appelant, un `null` est
     * en revanche envoyé tel quel.
     *
     * @param array<string, mixed> $fields
     * @param array<string, mixed> $additional
     *
     * @return array<string, mixed>
     */
    public static function body(array $fields, array $additional = []): array
    {
        $body = self::normalize($additional);

        foreach ($fields as $name => $value) {
            if (null === $value) {
                continue;
            }

            unset($body[$name]);
            $body[$name] = self::normalize($value);
        }

        return $body;
    }

    /**
     * Corps `multipart/form-data` : un champ ou un fichier à `null` est omis,
     * un scalaire part en texte (`true` → `'true'`, date au format RFC 3339).
     *
     * @param array<string, mixed>       $fields nom réseau => valeur
     * @param array<string, string|null> $files  nom réseau => chemin du fichier
     *
     * @return list<MultipartValue>
     */
    public static function multipart(array $fields, array $files = []): array
    {
        $parts = [];

        foreach ($fields as $name => $value) {
            if (null === $value || $value instanceof Clear) {
                continue;
            }

            $parts[] = new MultipartValue($name, self::text($value));
        }

        foreach ($files as $name => $path) {
            if (null !== $path) {
                $parts[] = new MultipartValue($name, self::file($path), basename($path));
            }
        }

        return $parts;
    }

    /**
     * Ouvre le fichier d'un envoi multipart. L'échec est levé ici, avant tout
     * appel réseau, plutôt que sous la forme d'un avertissement PHP.
     *
     * @return resource
     */
    public static function file(string $path)
    {
        $stream = is_file($path) && is_readable($path) ? fopen($path, 'r') : false;

        if (false === $stream) {
            throw new \InvalidArgumentException(sprintf('Fichier introuvable ou illisible : %s', $path));
        }

        return $stream;
    }

    /**
     * @return ($value is array<string, mixed> ? array<string, mixed> : mixed)
     */
    private static function normalize(mixed $value): mixed
    {
        return match (true) {
            $value instanceof Clear => null,
            $value instanceof \DateTimeInterface => self::formatDate($value),
            is_array($value) => array_map(self::normalize(...), $value),
            default => $value,
        };
    }

    private static function text(mixed $value): string
    {
        $spelled = self::spell($value);

        return match (true) {
            is_string($spelled) => $spelled,
            is_int($spelled), is_float($spelled) => (string) $spelled,
            default => json_encode($spelled, \JSON_THROW_ON_ERROR),
        };
    }

    private static function formatDate(\DateTimeInterface $date): string
    {
        return \DateTimeImmutable::createFromInterface($date)
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format(self::DATE_FORMAT);
    }

    private static function spell(mixed $value): mixed
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            $value instanceof \DateTimeInterface => self::formatDate($value),
            default => $value,
        };
    }
}
