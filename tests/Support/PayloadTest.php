<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Support;

use Noneo\Sdk\PocketID\Clear;
use Noneo\Sdk\PocketID\Support\Payload;
use PHPUnit\Framework\TestCase;
use Saloon\Data\MultipartValue;

final class PayloadTest extends TestCase
{
    public function testQueryDropsNullsAndSpellsBooleansOut(): void
    {
        self::assertSame(
            ['search' => 'ada', 'pagination[page]' => 2, 'filters[hasLaunchURL]' => 'false'],
            Payload::query(['search' => 'ada', 'sort[column]' => null, 'pagination[page]' => 2, 'filters[hasLaunchURL]' => false]),
        );
    }

    public function testQuerySpellsTheBooleansOfAList(): void
    {
        self::assertSame(
            ['filters[disabled]' => ['true', 'false']],
            Payload::query(['filters[disabled]' => [true, false]]),
        );
    }

    public function testQueryFormatsDatesAsRfc3339InUtc(): void
    {
        $date = new \DateTimeImmutable('2026-10-02T09:30:00.123+02:00');

        self::assertSame(['from' => '2026-10-02T07:30:00Z'], Payload::query(['from' => $date]));
    }

    public function testBodyDropsNullsButKeepsFalseAndEmptyValues(): void
    {
        self::assertSame(
            ['username' => 'ada', 'disabled' => false, 'userGroupIds' => []],
            Payload::body(['username' => 'ada', 'email' => null, 'disabled' => false, 'userGroupIds' => []]),
        );
    }

    public function testClearSendsAnExplicitNull(): void
    {
        self::assertSame(
            ['locale' => null],
            Payload::body(['locale' => Clear::value(), 'displayName' => null]),
        );
    }

    public function testBodyFormatsDatesAsRfc3339InUtc(): void
    {
        self::assertSame(
            ['expiresAt' => '2026-10-02T07:30:00Z'],
            Payload::body(['expiresAt' => new \DateTimeImmutable('2026-10-02T09:30:00+02:00')]),
        );
    }

    public function testNamedFieldsWinOverAdditionalOnes(): void
    {
        self::assertSame(
            ['custom' => 'x', 'name' => 'nommé'],
            Payload::body(['name' => 'nommé'], ['custom' => 'x', 'name' => 'additionnel']),
        );
    }

    public function testMultipartSpellsFieldsAndAttachesFiles(): void
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'pocketid');
        file_put_contents($path, 'image');

        try {
            $parts = Payload::multipart(['url' => null, 'light' => true, 'size' => 3], files: ['file' => $path, 'absent' => null]);

            self::assertSame(['light', 'size', 'file'], array_map(static fn (MultipartValue $part): string => $part->name, $parts));
            self::assertSame('true', $parts[0]->value);
            self::assertSame('3', $parts[1]->value);
            self::assertSame(basename($path), $parts[2]->filename);
            self::assertIsResource($parts[2]->value);
            self::assertSame('image', stream_get_contents($parts[2]->value));
        } finally {
            unlink($path);
        }
    }

    public function testAMissingFileIsRefusedBeforeAnyCall(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('/chemin/inexistant.png');

        Payload::file('/chemin/inexistant.png');
    }
}
