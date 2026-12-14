<?php

declare(strict_types=1);

namespace Noneo\Sdk\PocketID\Tests\Http;

use Noneo\Sdk\PocketID\Exception\UnexpectedResponseException;
use Noneo\Sdk\PocketID\Http\Connector\PocketIDConnector;
use Noneo\Sdk\PocketID\Http\Connector\ResponseDecoder;
use Noneo\Sdk\PocketID\Tests\Support\GetPing;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\Response;

final class ResponseDecoderTest extends TestCase
{
    public function testObjectReturnsTheDecodedBody(): void
    {
        self::assertSame(['latestVersion' => '3.1.0'], ResponseDecoder::object($this->response(['latestVersion' => '3.1.0'])));
    }

    public function testObjectTreatsAnEmptyBodyAndAJsonNullAsAnEmptyObject(): void
    {
        self::assertSame([], ResponseDecoder::object($this->response('')));
        self::assertSame([], ResponseDecoder::object($this->response('null')));
    }

    public function testObjectRejectsABodyThatIsNotJson(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        ResponseDecoder::object($this->response('<html>oops</html>'));
    }

    public function testObjectRejectsAJsonScalar(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        ResponseDecoder::object($this->response('"ok"'));
    }

    public function testItemsKeepsOnlyTheObjectsOfAList(): void
    {
        self::assertSame(
            [['id' => 'a'], ['id' => 'b']],
            ResponseDecoder::items($this->response([['id' => 'a'], 'intrus', ['id' => 'b']])),
        );
    }

    /**
     * Le sérialiseur Go rend `null` pour une liste vide.
     */
    public function testItemsReadsANullListAsEmpty(): void
    {
        self::assertSame([], ResponseDecoder::items($this->response('null')));
    }

    public function testItemsRefusesAnObject(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        ResponseDecoder::items($this->response(['id' => 'a']));
    }

    public function testPageReadsItemsAndPagination(): void
    {
        $page = ResponseDecoder::page($this->response([
            'data' => [['id' => 'a'], ['id' => 'b']],
            'pagination' => ['currentPage' => 2, 'itemsPerPage' => 2, 'totalItems' => 6, 'totalPages' => 3],
        ]), static fn (array $item): mixed => $item['id'] ?? null);

        self::assertSame(['a', 'b'], $page->items);
        self::assertSame(2, $page->currentPage);
        self::assertSame(3, $page->lastPage);
        self::assertSame(2, $page->perPage);
        self::assertSame(6, $page->total);
        self::assertTrue($page->hasMorePages());
    }

    public function testPageReadsANullDataAsAnEmptyPage(): void
    {
        $page = ResponseDecoder::page(
            $this->response(['data' => null, 'pagination' => ['currentPage' => 1, 'itemsPerPage' => 20, 'totalItems' => 0, 'totalPages' => 0]]),
            static fn (array $item): array => $item,
        );

        self::assertSame([], $page->items);
        self::assertSame(0, $page->total);
        self::assertFalse($page->hasMorePages());
    }

    public function testPageRefusesAResponseWithoutData(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        ResponseDecoder::page($this->response(['id' => 'a']), static fn (array $item): array => $item);
    }

    public function testValueReturnsWhateverJsonWasSent(): void
    {
        self::assertTrue(ResponseDecoder::value($this->response('true')));
        self::assertSame(['a' => 1], ResponseDecoder::value($this->response(['a' => 1])));
        self::assertNull(ResponseDecoder::value($this->response('')));
    }

    public function testValueFallsBackToTheRawTextWhenTheBodyIsNotJson(): void
    {
        self::assertSame('OK', ResponseDecoder::value($this->response('OK')));
    }

    public function testTextReturnsTheRawBody(): void
    {
        self::assertSame("\x89PNG\r\n", ResponseDecoder::text($this->response("\x89PNG\r\n")));
    }

    /**
     * @param array<array-key, mixed>|string $body
     */
    private function response(array|string $body): Response
    {
        $connector = new PocketIDConnector('https://auth.example.com', 'secret-key');
        $connector->withMockClient(new MockClient([MockResponse::make($body)]));

        return $connector->send(new GetPing());
    }
}
