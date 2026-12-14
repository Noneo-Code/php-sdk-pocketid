<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Support;

use Noneo\Sdk\PocketID\Support\QueryString;
use PHPUnit\Framework\TestCase;

final class QueryStringTest extends TestCase
{
    public function testAListBecomesARepeatedKey(): void
    {
        self::assertSame(
            'filters[disabled]=true&filters[disabled]=false',
            rawurldecode(QueryString::build(['filters[disabled]' => ['true', 'false']])),
        );
    }

    public function testScalarsAreSentOnceAndEncodedPerRfc3986(): void
    {
        self::assertSame(
            'search=Ada%20Lovelace&pagination%5Bpage%5D=2&flag=true',
            QueryString::build(['search' => 'Ada Lovelace', 'pagination[page]' => 2, 'flag' => true]),
        );
    }

    public function testAnAssociativeArrayUsesBracketNotation(): void
    {
        self::assertSame('sort[column]=email', rawurldecode(QueryString::build(['sort' => ['column' => 'email']])));
    }

    public function testNullsAndUnprintableValuesAreSkipped(): void
    {
        self::assertSame('a=1', QueryString::build(['a' => 1, 'b' => null, 'c' => new \stdClass()]));
    }
}
