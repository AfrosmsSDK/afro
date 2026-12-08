<?php

declare(strict_types=1);

namespace AfroMessage\Tests;

use InvalidArgumentException;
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
}