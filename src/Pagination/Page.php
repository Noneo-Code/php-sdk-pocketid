<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Pagination;

use Noneo\Sdk\PocketID\Support\Cast;

/**
 * Une page d'une collection Pocket ID : les éléments (`data`), et ce que
 * `pagination` dit de la pagination. Ce qui n'est pas fourni vaut `null`.
 *
 * | Propriété     | Champ de `pagination` |
 * |---------------|-----------------------|
 * | `total`       | `totalItems`          |
 * | `currentPage` | `currentPage`         |
 * | `lastPage`    | `totalPages`          |
 * | `perPage`     | `itemsPerPage`        |
 *
 * Une page se parcourt et se compte comme un tableau :
 *
 * ```php
 * foreach ($pocketId->users()->listUsers(search: 'ada') as $user) { … }
 * ```
 *
 * @template T
 *
 * @implements \IteratorAggregate<int, T>
 */
final readonly class Page implements \IteratorAggregate, \Countable
{
    /**
     * @param list<T>                 $items
     * @param int|null                $total nombre total d'éléments, toutes pages confondues
     * @param array<array-key, mixed> $raw   corps d'origine, `data` compris
     */
    public function __construct(
        public array $items = [],
        public ?int $total = null,
        public ?int $currentPage = null,
        public ?int $lastPage = null,
        public ?int $perPage = null,
        public array $raw = [],
    ) {
    }

    /**
     * Construit une page depuis le corps décodé d'une réponse : `data` pour
     * les éléments, `pagination` pour la pagination. Un `data` à `null` — ce
     * que rend Pocket ID pour une page vide — vaut une liste vide ; tout
     * élément qui n'est pas un objet est écarté.
     *
     * @template TItem
     *
     * @param array<array-key, mixed>                  $body
     * @param callable(array<array-key, mixed>): TItem $factory
     *
     * @return self<TItem>
     */
    public static function fromArray(array $body, callable $factory): self
    {
        $pagination = is_array($body['pagination'] ?? null) ? $body['pagination'] : [];

        return new self(
            items: Cast::objects($body['data'] ?? null, $factory) ?? [],
            total: Cast::int($pagination['totalItems'] ?? null),
            currentPage: Cast::int($pagination['currentPage'] ?? null),
            lastPage: Cast::int($pagination['totalPages'] ?? null),
            perPage: Cast::int($pagination['itemsPerPage'] ?? null),
            raw: $body,
        );
    }

    /**
     * Une page suivante existe, d'après `pagination`.
     */
    public function hasMorePages(): bool
    {
        return null !== $this->currentPage && null !== $this->lastPage && $this->currentPage < $this->lastPage;
    }

    /**
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }
}
