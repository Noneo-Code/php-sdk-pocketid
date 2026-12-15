<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Support;

use Noneo\Sdk\PocketID\Support\RetryAfter;
use PHPUnit\Framework\TestCase;

final class RetryAfterTest extends TestCase
{
    public function testSecondsAreReadAsIs(): void
    {
        self::assertSame(30, RetryAfter::parse('30'));
        self::assertSame(30, RetryAfter::parse(' 30 '));
    }

    public function testAnHttpDateBecomesADelay(): void
    {
        $delay = RetryAfter::parse(gmdate('D, d M Y H:i:s', time() + 120).' GMT');

        self::assertNotNull($delay);
        self::assertGreaterThanOrEqual(118, $delay);
        self::assertLessThanOrEqual(120, $delay);
    }

    public function testAPastDateMeansNoWait(): void
    {
        self::assertSame(0, RetryAfter::parse('Wed, 21 Oct 2015 07:28:00 GMT'));
    }

    public function testGarbageIsIgnored(): void
    {
        self::assertNull(RetryAfter::parse(null));
        self::assertNull(RetryAfter::parse('bientôt'));
        self::assertNull(RetryAfter::parse('-5'));
    }
}
