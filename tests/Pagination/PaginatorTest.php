<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Pagination;

use Noneo\Sdk\PocketID\Pagination\Page;
use Noneo\Sdk\PocketID\Pagination\Paginator;
use PHPUnit\Framework\TestCase;

final class PaginatorTest extends TestCase
{
    public function testPagesWalksUntilTheLastPage(): void
    {
        $pages = [1 => ['a', 'b'], 2 => ['c', 'd'], 3 => ['e']];
        $seen = [];

        $items = Paginator::pages(function (int $page) use ($pages, &$seen): Page {
            $seen[] = $page;

            return new Page($pages[$page] ?? [], total: 5, currentPage: $page, lastPage: 3, perPage: 2);
        });

        self::assertSame(['a', 'b', 'c', 'd', 'e'], iterator_to_array($items, false));
        self::assertSame([1, 2, 3], $seen);
    }

    public function testPagesYieldsSequentialKeys(): void
    {
        $items = Paginator::pages(static fn (int $page): Page => new Page(1 === $page ? ['a'] : ['b'], currentPage: $page, lastPage: 2));

        self::assertSame(['a', 'b'], iterator_to_array($items));
    }

    public function testPagesCanStartFurther(): void
    {
        $seen = [];
        $items = Paginator::pages(function (int $page) use (&$seen): Page {
            $seen[] = $page;

            return new Page(['x'], currentPage: $page, lastPage: 3);
        }, firstPage: 3);

        self::assertSame(['x'], iterator_to_array($items, false));
        self::assertSame([3], $seen);
    }

    public function testPagesStopsOnAnEmptyPage(): void
    {
        $calls = 0;
        $items = Paginator::pages(function (int $page) use (&$calls): Page {
            ++$calls;

            return new Page([], currentPage: $page, lastPage: 10);
        });

        self::assertSame([], iterator_to_array($items, false));
        self::assertSame(1, $calls);
    }

    public function testPagesStopsWhenThePaginationIsUnknown(): void
    {
        $calls = 0;
        $items = Paginator::pages(function () use (&$calls): Page {
            ++$calls;

            return new Page(['a']);
        });

        self::assertSame(['a'], iterator_to_array($items, false));
        self::assertSame(1, $calls);
    }

    public function testNothingIsFetchedBeforeIteration(): void
    {
        $calls = 0;
        Paginator::pages(function () use (&$calls): Page {
            ++$calls;

            return new Page();
        });

        self::assertSame(0, $calls);
    }

    public function testAPageIsIterableAndCountable(): void
    {
        $page = new Page(['a', 'b']);

        self::assertCount(2, $page);
        self::assertSame(['a', 'b'], iterator_to_array($page));
        self::assertFalse($page->hasMorePages());
    }

    public function testAPageIsBuiltFromAResponseBody(): void
    {
        $body = [
            'data' => [['id' => 'a'], 'intrus'],
            'pagination' => ['currentPage' => 1, 'itemsPerPage' => 20, 'totalItems' => 1, 'totalPages' => 1],
        ];

        $page = Page::fromArray($body, static fn (array $item): mixed => $item['id'] ?? null);

        self::assertSame(['a'], $page->items);
        self::assertSame(1, $page->total);
        self::assertSame(1, $page->currentPage);
        self::assertSame(1, $page->lastPage);
        self::assertSame(20, $page->perPage);
        self::assertSame($body, $page->raw);
    }
}
