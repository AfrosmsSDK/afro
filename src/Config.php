<?php

declare(strict_types=1);

namespace AfroMessage;

final class Config
{
    public const DEFAULT_BASE_URL = 'https://api.afromessage.com/api';

    public function __construct(
        #[\SensitiveParameter] private readonly string $apiKey,
        private readonly string $baseUrl = self::DEFAULT_BASE_URL,
        private readonly int $timeout = 30,
        private readonly string $identifierId = '',
        private readonly string $sender = '',
        private readonly bool $cacheEnabled = false,
        private readonly int $cacheTtl = 300,
    ) {
        if ($this->apiKey === '') {
            throw new \InvalidArgumentException('AfroMessage API key is missing. Set AFROMESSAGE_API_KEY or API_KEY.');
        }

        if (!preg_match('~\A[!-\x7e]+\z~', $this->apiKey)) {
            throw new \InvalidArgumentException('AfroMessage API key must contain printable ASCII without whitespace.');
        }

        $url = parse_url($this->baseUrl);
        if (
            filter_var($this->baseUrl, FILTER_VALIDATE_URL) === false ||
            strtolower($url['scheme'] ?? '') !== 'https' ||
            isset($url['user']) || isset($url['pass']) || isset($url['query']) || isset($url['fragment'])
        ) {
            throw new \InvalidArgumentException('AfroMessage API base URL must be HTTPS without credentials, a query, or a fragment.');
        }

        if ($this->timeout <= 0) {
            throw new \InvalidArgumentException('Timeout must be greater than zero.');
        }

        if ($this->cacheEnabled && $this->cacheTtl <= 0) {
            throw new \InvalidArgumentException('Cache TTL must be greater than zero when caching is enabled.');
        }
    }

    public static function fromEnvironment(): self
    {
        return self::fromArray(self::environmentValues());
    }

    public static function fromArray(#[\SensitiveParameter] array $values): self
    {
        $cache = $values['cache'] ?? [];

        return new self(
            apiKey: $values['api_key'] ?? '',
            baseUrl: $values['base_url'] ?? self::DEFAULT_BASE_URL,
            timeout: self::integer($values['timeout'] ?? 30, 'timeout'),
            identifierId: $values['identifier_id'] ?? '',
            sender: $values['sender'] ?? '',
            cacheEnabled: self::boolean($cache['enabled'] ?? false),
            cacheTtl: self::integer($cache['ttl'] ?? 300, 'cache.ttl'),
        );
    }

    public static function environmentValues(?callable $read = null): array
    {
        $read ??= static function (string $key): mixed {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

            return $value === false ? null : $value;
        };

        return [
            'api_key' => $read('AFROMESSAGE_API_KEY') ?? $read('API_KEY') ?? '',
            'base_url' => $read('AFROMESSAGE_BASE_URL') ?? $read('BASE_URL') ?? self::DEFAULT_BASE_URL,
            'timeout' => $read('AFROMESSAGE_TIMEOUT') ?? 30,
            'identifier_id' => $read('AFROMESSAGE_IDENTIFIER_ID') ?? $read('IDENTIFIER_ID') ?? '',
            'sender' => $read('AFROMESSAGE_SENDER_NAME') ?? $read('SENDER_NAME') ?? '',
            'cache' => [
                'enabled' => $read('AFROMESSAGE_CACHE_ENABLED') ?? $read('CACHE_ENABLED') ?? false,
                'ttl' => $read('AFROMESSAGE_CACHE_TTL') ?? $read('CACHE_TTL') ?? 300,
            ],
        ];
    }

    private static function integer(mixed $value, string $setting): int
    {
        if ((!is_int($value) && !is_string($value)) || filter_var($value, FILTER_VALIDATE_INT) === false) {
            throw new \InvalidArgumentException("AfroMessage configuration value {$setting} must be an integer.");
        }

        return (int) $value;
    }

    private static function boolean(mixed $value): bool
    {
        $parsed = is_scalar($value) ? filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) : null;
        if ($parsed === null) {
            throw new \InvalidArgumentException('AfroMessage configuration value cache.enabled must be a boolean.');
        }

        return $parsed;
    }

    public function __debugInfo(): array
    {
        return ['apiKey' => '[redacted]', 'baseUrl' => $this->baseUrl, 'timeout' => $this->timeout];
    }

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function getBaseUrl(): string
    {
        return rtrim($this->baseUrl, '/');
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function getIdentifierId(): string
    {
        return $this->identifierId;
    }

    public function getSender(): string
    {
        return $this->sender;
    }

    public function getCacheEnabled(): bool
    {
        return $this->cacheEnabled;
    }

    public function getCacheTtl(): int
    {
        return $this->cacheTtl;
    }
}
