<?php

declare(strict_types=1);

namespace SchemaTransformer\IO\V2;

use PHPUnit\Framework\TestCase;
use SchemaTransformer\Interfaces\AbstractDataTransform;
use SchemaTransformer\Paginators\GetParamPaginator;
use SchemaTransformer\Paginators\SameOriginPaginator;
use SchemaTransformer\Paginators\WordpressPaginator;

final class HttpReaderTest extends TestCase
{
    public function testFormatHeadersSupportsNamedAndPreformattedHeaders(): void
    {
        $reader        = new HttpReader(
            '',
            $this->createMock(AbstractDataTransform::class),
        );
        $formatHeaders = new \ReflectionMethod($reader, 'formatHeaders');

        $headers = $formatHeaders->invoke($reader, [
            'Accept'        => 'text/plain',
            'ApiKey'        => 'secret',
            'Authorization' => 'Basic encoded-credentials',
            'Authorization: Bearer token',
        ]);

        $this->assertSame([
            'Accept: text/plain',
            'ApiKey: secret',
            'Authorization: Basic encoded-credentials',
            'Authorization: Bearer token',
        ], $headers);
    }

    public function testReadStopsPaginationWhenPreprocessedPageIsEmpty(): void
    {
        $transformer = $this->createMock(AbstractDataTransform::class);
        $transformer->expects($this->exactly(2))
            ->method('preprocessData')
            ->willReturnOnConsecutiveCalls([['id' => 1]], []);
        $transformer->expects($this->once())
            ->method('transform')
            ->with([['id' => 1]])
            ->willReturn([['id' => 1]]);
        $reader            = new class (
            'https://example.com/projects',
            $transformer,
            paginator: new GetParamPaginator('pageNumber'),
        ) extends HttpReader {
            /** @var array<int, array{array, array}> */
            public array $responses = [];

            /** @var array<int, string> */
            public array $requestedPaths = [];

            /**
             * Return queued HTTP responses without making network requests.
             *
             * @param string $path Requested path.
             *
             * @return array{array, array} Queued response and headers.
             */
            protected function curl(string $path): array
            {
                $this->requestedPaths[] = $path;

                return array_shift($this->responses) ?? [];
            }
        };
        $reader->responses = [
            [['records' => [['id' => 1]]], []],
            [['records' => [], 'pageNumber' => 2], []],
        ];

        $result = $reader->read();

        $this->assertSame([['id' => 1]], $result);
        $this->assertSame([
            'https://example.com/projects',
            'https://example.com/projects?pageNumber=1',
        ], $reader->requestedPaths);
    }

    /**
     * Verify same-origin pagination works and an untrusted link is not requested.
     */
    public function testReadRejectsCrossOriginPaginationBeforeRequest(): void
    {
        $transformer = $this->createMock(AbstractDataTransform::class);
        $transformer->method('preprocessData')->willReturn([['id' => 1]]);
        $transformer->method('transform')->willReturn([['id' => 1]]);
        $reader = new class (
            'https://example.test/events',
            $transformer,
            ['Authorization' => 'Basic secret'],
            new SameOriginPaginator('https://example.test/events', new WordpressPaginator()),
        ) extends HttpReader {
            /** @var array<int, string> */
            public array $requestedPaths = [];

            /**
             * Return a same-origin link followed by an untrusted link.
             *
             * @param string $path Requested URL.
             * @return array{array, array} Response and headers.
             */
            protected function curl(string $path): array
            {
                $this->requestedPaths[] = $path;

                $next = count($this->requestedPaths) === 1
                    ? 'https://example.test/events?page=2'
                    : 'https://attacker.test/events';

                return [[['id' => 1]], ['Link' => "<$next>; rel=\"next\""]];
            }
        };

        try {
            $reader->read();
            $this->fail('Cross-origin pagination must fail.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Pagination URL does not match the configured source origin.', $exception->getMessage());
        }

        $this->assertSame([
            'https://example.test/events',
            'https://example.test/events?page=2',
        ], $reader->requestedPaths);
    }
}
