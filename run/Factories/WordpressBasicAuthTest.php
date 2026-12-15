<?php

declare(strict_types=1);

namespace SchemaTransformer\Run\Factories;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class WordpressBasicAuthTest extends TestCase
{
    /**
     * Verify the supplied encoded credential is used without encoding it again.
     *
     * @return void
     */
    public function testHeaderValueUsesEncodedCredentials(): void
    {
        $credentials = base64_encode('editor:application password');

        $header = WordpressBasicAuth::headerValue($credentials);

        $this->assertSame('Basic ' . $credentials, $header);
    }

    /**
     * Provide malformed credentials.
     *
     * @return array<string, array{string}>
     */
    public static function invalidCredentials(): array
    {
        return [
            'empty'             => [''],
            'not base64'        => ['not!base64'],
            'header injection'  => ["dXNlcjpwYXNz\r\nInjected: value"],
            'missing separator' => [base64_encode('editor')],
            'missing username'  => [base64_encode(':password')],
            'missing password'  => [base64_encode('editor:')],
        ];
    }

    /**
     * Reject malformed or incomplete credentials.
     *
     * @param string $credentials Invalid encoded credentials.
     *
     * @return void
     */
    #[DataProvider('invalidCredentials')]
    public function testRejectsInvalidCredentials(string $credentials): void
    {
        $this->expectException(\InvalidArgumentException::class);

        WordpressBasicAuth::headerValue($credentials);
    }
}
