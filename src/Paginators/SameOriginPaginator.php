<?php

declare(strict_types=1);

namespace SchemaTransformer\Paginators;

use SchemaTransformer\Interfaces\AbstractPaginator;

/**
 * Restricts pagination to the HTTPS origin of a configured source URL.
 */
final class SameOriginPaginator implements AbstractPaginator
{
    /** @var array{host: string, port: int} */
    private array $origin;

    /**
     * @param string $sourceUrl Configured HTTPS source URL.
     * @param AbstractPaginator $paginator Paginator providing next-page URLs.
     * @throws \InvalidArgumentException If the source URL is invalid or not HTTPS.
     */
    public function __construct(string $sourceUrl, private AbstractPaginator $paginator)
    {
        $this->origin = $this->getOrigin($sourceUrl);
    }

    /**
     * Return the next page only if it belongs to the configured origin.
     *
     * @param string $previous Previously requested URL.
     * @param array $headers Response headers.
     * @param array $response Response body.
     * @return string|false Next-page URL or false on the last page.
     * @throws \InvalidArgumentException If the next-page URL is invalid or not HTTPS.
     * @throws \RuntimeException If the next-page URL has a different origin.
     */
    public function getNext(string $previous, array $headers, array $response): string | false
    {
        $next = $this->paginator->getNext($previous, $headers, $response);

        if ($next !== false && $this->getOrigin($next) !== $this->origin) {
            throw new \RuntimeException('Pagination URL does not match the configured source origin.');
        }

        return $next;
    }

    /**
     * Extract the host and effective port from a valid HTTPS URL.
     *
     * @param string $url URL to validate.
     * @return array{host: string, port: int} Normalized HTTPS origin.
     * @throws \InvalidArgumentException If the URL is invalid, contains credentials, or is not HTTPS.
     */
    private function getOrigin(string $url): array
    {
        $parts = parse_url($url);

        if (
            filter_var($url, FILTER_VALIDATE_URL) === false
            || $parts === false
            || !isset($parts['scheme'], $parts['host'])
            || strtolower($parts['scheme']) !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])
        ) {
            throw new \InvalidArgumentException('Pagination source and next-page URLs must be valid HTTPS URLs without embedded credentials.');
        }

        return [
            'host' => strtolower($parts['host']),
            'port' => $parts['port'] ?? 443,
        ];
    }
}
