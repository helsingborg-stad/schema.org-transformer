<?php

declare(strict_types=1);

namespace SchemaTransformer\Paginators;

use SchemaTransformer\Interfaces\AbstractPaginator;
use SchemaTransformer\Util\HttpUtils;

final class WordpressPaginator implements AbstractPaginator
{
    /**
     * Restrict pagination to an HTTPS origin when sending credentials.
     *
     * @param string|null $allowedOrigin Initial API URL, or null for unrestricted pagination.
     *
     * @throws \InvalidArgumentException If the allowed origin is not an HTTPS URL.
     */
    public function __construct(private ?string $allowedOrigin = null)
    {
        if ($allowedOrigin !== null && $this->httpsOrigin($allowedOrigin) === null) {
            throw new \InvalidArgumentException('Authenticated WordPress API URL must be a valid HTTPS URL.');
        }
    }

    /**
     * Find the next page from the response Link header.
     *
     * @param string $previous Previous page URL.
     * @param array $headers Response headers.
     * @param array $response Response body.
     *
     * @return string|false Next page URL, or false on the last page.
     *
     * @throws \RuntimeException If an authenticated pagination link leaves the allowed origin.
     */
    public function getNext(string $previous, array $headers, array $response): string | false
    {
        // Header names are case-insensitive: HTTP/2 sends "link", HTTP/1.1 usually "Link".
        $headers = array_change_key_case($headers, CASE_LOWER);
        if (array_key_exists("link", $headers)) {
            $components = explode(',', $headers["link"]);
            foreach ($components as $row) {
                [$rel, $url] = HttpUtils::getLink($row);
                // Find the link of the next page
                if ($rel == "next") {
                    if ($this->allowedOrigin !== null && $this->httpsOrigin($url) !== $this->httpsOrigin($this->allowedOrigin)) {
                        throw new \RuntimeException('Authenticated WordPress pagination link must remain on the API origin.');
                    }
                    return $url;
                }
            }
        }
        return false;
    }

    /**
     * Extract a normalized HTTPS origin without user information.
     *
     * @param string $url URL to inspect.
     *
     * @return string|null Normalized origin, or null for an invalid URL.
     */
    private function httpsOrigin(string $url): ?string
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $parts = parse_url($url);
        if (
            $parts === false || !isset($parts['scheme'], $parts['host'])
            || strtolower($parts['scheme']) !== 'https'
            || isset($parts['user']) || isset($parts['pass'])
        ) {
            return null;
        }

        return strtolower($parts['scheme']) . '://' . strtolower($parts['host']) . ':' . ($parts['port'] ?? 443);
    }
}
