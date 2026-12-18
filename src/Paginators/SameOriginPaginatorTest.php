<?php

declare(strict_types=1);

namespace SchemaTransformer\Paginators;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests origin restrictions on pagination links.
 */
final class SameOriginPaginatorTest extends TestCase
{
    /**
     * Verify same-origin links and the last page are passed through.
     */
    public function testAllowsSameOriginAndLastPage(): void
    {
        $paginator = new SameOriginPaginator('https://Example.test/events', new WordpressPaginator());

        $next = $paginator->getNext(
            'https://example.test/events',
            ['Link' => '<https://example.test:443/events?page=2>; rel="next"'],
            []
        );
        $last = $paginator->getNext($next, [], []);

        $this->assertSame('https://example.test:443/events?page=2', $next);
        $this->assertFalse($last);
    }

    /**
     * Provide next-page URLs that must not receive credentials.
     *
     * @return array<string, array{string, class-string<\Throwable>}>
     */
    public static function unsafeNextUrls(): array
    {
        return [
            'different host'    => ['https://attacker.test/events', \RuntimeException::class],
            'different port'    => ['https://example.test:8443/events', \RuntimeException::class],
            'HTTPS downgrade'   => ['http://example.test/events', \InvalidArgumentException::class],
            'embedded username' => ['https://user@example.test/events', \InvalidArgumentException::class],
            'relative URL'      => ['/events?page=2', \InvalidArgumentException::class],
            'malformed URL'     => ['https://example.test:99999/events', \InvalidArgumentException::class],
        ];
    }

    /**
     * Verify unsafe pagination URLs fail instead of being followed.
     *
     * @param string $url Unsafe next-page URL.
     * @param class-string<\Throwable> $exceptionClass Expected exception type.
     */
    #[DataProvider('unsafeNextUrls')]
    public function testRejectsUnsafeNextUrl(string $url, string $exceptionClass): void
    {
        $paginator = new SameOriginPaginator('https://example.test/events', new WordpressPaginator());

        $this->expectException($exceptionClass);
        $paginator->getNext('https://example.test/events', ['Link' => "<$url>; rel=\"next\""], []);
    }

    /**
     * Verify non-default ports remain part of the origin.
     */
    public function testAllowsMatchingNonDefaultPort(): void
    {
        $paginator = new SameOriginPaginator('https://example.test:8443/events', new WordpressPaginator());

        $next = $paginator->getNext(
            'https://example.test:8443/events',
            ['Link' => '<https://example.test:8443/events?page=2>; rel="next"'],
            []
        );

        $this->assertSame('https://example.test:8443/events?page=2', $next);
    }

    /**
     * Provide invalid source URLs.
     *
     * @return array<string, array{string}>
     */
    public static function invalidSourceUrls(): array
    {
        return [
            'HTTP'                 => ['http://example.test/events'],
            'embedded credentials' => ['https://user:password@example.test/events'],
            'malformed'            => ['https://example.test:99999/events'],
        ];
    }

    /**
     * Verify invalid source URLs are rejected before the first request.
     *
     * @param string $url Invalid source URL.
     */
    #[DataProvider('invalidSourceUrls')]
    public function testRejectsInvalidSource(string $url): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SameOriginPaginator($url, new WordpressPaginator());
    }
}
