<?php

declare(strict_types=1);

namespace SchemaTransformer\Run\Factories;

/**
 * Validate encoded WordPress application credentials for HTTP Basic authentication.
 */
final class WordpressBasicAuth
{
    /**
     * Create an authorization header value from encoded application credentials.
     *
     * @param string $credentials Base64-encoded username and application password.
     *
     * @return string The HTTP authorization header value.
     *
     * @throws \InvalidArgumentException If the credentials are malformed.
     */
    public static function headerValue(string $credentials): string
    {
        $decoded = base64_decode($credentials, true);

        if (
            !preg_match('/\A[A-Za-z0-9+\/]+={0,2}\z/', $credentials)
            || $decoded === false
            || !str_contains($decoded, ':')
            || str_starts_with($decoded, ':')
            || str_ends_with($decoded, ':')
        ) {
            throw new \InvalidArgumentException('WP_EVENTS_BASIC_AUTH must be a base64-encoded username:application password.');
        }

        return 'Basic ' . $credentials;
    }
}
