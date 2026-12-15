<?php

declare(strict_types=1);

namespace SchemaTransformer\Paginators;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

#[CoversClass(WordpressPaginator::class)]
class WordpressPaginatorTest extends TestCase
{
    private const PREVIOUS = 'https://example.test/wp-json/wp/v2/event?page=2';

    public static function linkHeaderNames(): array
    {
        return [
            'HTTP/2 (lowercase)'   => ['link'],
            'HTTP/1.1 (WordPress)' => ['Link'],
            'uppercase'            => ['LINK'],
        ];
    }

    #[TestDox('getNext returns the rel="next" link whatever the case of the header name')]
    #[DataProvider('linkHeaderNames')]
    public function testReturnsNextLink(string $headerName): void
    {
        $headers = [
            $headerName => '<https://example.test/wp-json/wp/v2/event?page=1>; rel="prev", '
                . '<https://example.test/wp-json/wp/v2/event?page=3>; rel="next"',
        ];

        $this->assertSame(
            'https://example.test/wp-json/wp/v2/event?page=3',
            (new WordpressPaginator())->getNext(self::PREVIOUS, $headers, [])
        );
    }

    #[TestDox('getNext returns false on the last page, where there is only a rel="prev" link')]
    public function testReturnsFalseOnLastPage(): void
    {
        $headers = ['Link' => '<https://example.test/wp-json/wp/v2/event?page=1>; rel="prev"'];

        $this->assertFalse((new WordpressPaginator())->getNext(self::PREVIOUS, $headers, []));
    }

    #[TestDox('getNext returns false when there is no Link header')]
    public function testReturnsFalseWithoutLinkHeader(): void
    {
        $this->assertFalse((new WordpressPaginator())->getNext(self::PREVIOUS, ['Content-Type' => 'application/json'], []));
    }

    /**
     * Verify equivalent HTTPS origins are allowed.
     *
     * @return void
     */
    public function testAuthenticatedPaginationAcceptsSameOriginWithExplicitDefaultPort(): void
    {
        $paginator = new WordpressPaginator('https://example.test/wp-json/wp/v2/event');
        $headers   = ['Link' => '<https://EXAMPLE.test:443/wp-json/wp/v2/event?page=3>; rel="next"'];

        $next = $paginator->getNext(self::PREVIOUS, $headers, []);

        $this->assertSame('https://EXAMPLE.test:443/wp-json/wp/v2/event?page=3', $next);
    }

    /**
     * Provide pagination links that must not receive credentials.
     *
     * @return array<string, array{string}>
     */
    public static function unsafePaginationUrls(): array
    {
        return [
            'different host'   => ['https://other.test/events?page=3'],
            'different port'   => ['https://example.test:8443/events?page=3'],
            'http downgrade'   => ['http://example.test/events?page=3'],
            'user information' => ['https://user@example.test/events?page=3'],
            'relative url'     => ['/events?page=3'],
        ];
    }

    /**
     * Reject links outside the authenticated API origin.
     *
     * @param string $url Unsafe pagination URL.
     *
     * @return void
     */
    #[DataProvider('unsafePaginationUrls')]
    public function testAuthenticatedPaginationRejectsUnsafeNextUrl(string $url): void
    {
        $paginator = new WordpressPaginator('https://example.test/wp-json/wp/v2/event');
        $headers   = ['Link' => '<' . $url . '>; rel="next"'];

        $this->expectException(\RuntimeException::class);

        $paginator->getNext(self::PREVIOUS, $headers, []);
    }

    /**
     * Reject unencrypted authenticated API URLs.
     *
     * @return void
     */
    public function testAuthenticatedPaginationRejectsHttpOrigin(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new WordpressPaginator('http://example.test/events');
    }
}
