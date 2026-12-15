<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Pagination;

/**
 * Parcours paresseux de toute une collection, page après page.
 *
 * On fournit une fonction qui va chercher une page ; les pages suivantes ne
 * sont demandées qu'au fil de l'itération.
 *
 * ```php
 * $users = Paginator::pages(
 *     fn (int $page) => $pocketId->users()->listUsers(
 *         paginationPage: $page,
 *         paginationLimit: 100,
 *     ),
 * );
 *
 * foreach ($users as $user) { … }
 * ```
 */
final class Paginator
{
    /**
     * S'arrête à la dernière page annoncée par `pagination`, ou à la première
     * page vide.
     *
     * @template T
     *
     * @param callable(int $page): Page<T> $fetch
     *
     * @return \Generator<int, T>
     */
    public static function pages(callable $fetch, int $firstPage = 1): \Generator
    {
        $page = $firstPage;

        do {
            $current = $fetch($page);

            foreach ($current->items as $item) {
                yield $item;
            }

            ++$page;
        } while ($current->hasMorePages() && [] !== $current->items);
    }
}
