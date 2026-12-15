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
}
