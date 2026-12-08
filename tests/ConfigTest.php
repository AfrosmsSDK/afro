<?php

declare(strict_types=1);

namespace AfroMessage\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use AfroMessage\Config;

final class ConfigTest extends TestCase
{
    public function test_it_accepts_valid_configuration(): void
    {
        $config = new Config(
            apiKey: 'test-api-key',
            baseUrl: 'https://example.com',
            timeout: 30
        );

        $this->assertSame('test-api-key', $config->getApiKey());
        $this->assertSame('https://example.com', $config->getBaseUrl());
        $this->assertSame(30, $config->getTimeout());
    }

    public function test_it_rejects_empty_api_key(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Config(
            apiKey: '',
            baseUrl: 'https://example.com'
        );
    }

    public function test_it_rejects_invalid_base_url(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Config(
            apiKey: 'test-api-key',
            baseUrl: 'not-a-valid-url'
        );
    }

    public function test_it_rejects_invalid_timeout(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Config(
            apiKey: 'test-api-key',
            baseUrl: 'https://example.com',
            timeout: 0
        );
    }

    public function test_it_removes_trailing_slash_from_base_url(): void
    {
        $config = new Config(
            apiKey: 'test-api-key',
            baseUrl: 'https://example.com/'
        );

        $this->assertSame(
            'https://example.com',
            $config->getBaseUrl()
        );
    }

    #[DataProvider('unsafeUrls')]
    public function testRejectsUnsafeBaseUrls(string $url): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Config('test-key', $url);
    }

    public static function unsafeUrls(): iterable
    {
        yield ['http://example.com/api'];
        yield ['https://username@example.com/api'];
        yield ['https://example.com/api?override=1'];
        yield ['https://example.com/api#fragment'];
    }

    public function testParsesEnvironmentConfiguration(): void
    {
        $values = Config::environmentValues(static fn (string $key) => [
            'AFROMESSAGE_API_KEY' => 'preferred-key',
            'API_KEY' => 'legacy-key',
            'AFROMESSAGE_TIMEOUT' => '15',
            'CACHE_ENABLED' => 'false',
        ][$key] ?? null);
        $config = Config::fromArray($values);

        self::assertSame('preferred-key', $config->getApiKey());
        self::assertSame(15, $config->getTimeout());
        self::assertFalse($config->getCacheEnabled());
    }

    public function testRejectsHeaderControlCharacters(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Config("test-key\r\n");
    }
}