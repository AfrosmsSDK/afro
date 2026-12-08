<?php

declare(strict_types=1);

namespace AfroMessage;

use AfroMessage\Exceptions\AfroMessageException;
use AfroMessage\Exceptions\ApiException;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\HandlerStack;

final class Client
{
    private const CACHEABLE_ENDPOINTS = ['balance', 'status'];
    private const MAX_CACHE_ENTRIES = 128;

    private HttpClient $http;

    /** @var array<string, array{expires: int, data: array}> */
    private array $cache = [];

    public function __construct(
        private readonly Config $config,
        ?HandlerStack $handler = null,
    ) {
        $this->http = new HttpClient([
            'base_uri' => $config->getBaseUrl() . '/',
            'timeout' => $config->getTimeout(),
            'connect_timeout' => min(10, $config->getTimeout()),
            'allow_redirects' => false,
            'http_errors' => false,
            'headers' => ['Accept' => 'application/json'],
            'handler' => $handler ?? HandlerStack::create(),
        ]);
    }

    public function getConfig(): Config
    {
        return $this->config;
    }

    public function request(
        string $method,
        string $endpoint,
        #[\SensitiveParameter] array $data = [],
    ): array {
        $method = strtoupper($method);
        $endpoint = str_starts_with($endpoint, '/') ? substr($endpoint, 1) : $endpoint;
        if (!preg_match('~\A[A-Za-z0-9_-]+(?:/[A-Za-z0-9_-]+)*\z~', $endpoint)) {
            throw new \InvalidArgumentException('The endpoint must be a relative API path. Pass query parameters separately.');
        }

        $cacheKey = null;
        if ($method === 'GET' && $this->config->getCacheEnabled() && in_array($endpoint, self::CACHEABLE_ENDPOINTS, true)) {
            $cacheKey = hash('sha256', $endpoint . '?' . http_build_query($data, '', '&', PHP_QUERY_RFC3986));
            if (isset($this->cache[$cacheKey]) && $this->cache[$cacheKey]['expires'] > hrtime(true)) {
                return $this->cache[$cacheKey]['data'];
            }
            unset($this->cache[$cacheKey]);
        }

        $options = [
            'headers' => ['Authorization' => 'Bearer ' . $this->config->getApiKey()],
        ];

        if ($method === 'GET') {
            $options['query'] = $data;
        } elseif ($data !== []) {
            $options['json'] = $data;
        }

        try {
            $response = $this->http->request($method, $endpoint, $options);
        } catch (\RuntimeException | \InvalidArgumentException) {
            // Transport exceptions may include the authenticated request or its payload.
            throw new AfroMessageException('Could not communicate with AfroMessage API.');
        }

        $status = $response->getStatusCode();
        if ($status < 200 || $status >= 300) {
            throw new ApiException('AfroMessage API request failed.', $status);
        }

        try {
            $decoded = json_decode((string) $response->getBody(), true);
        } catch (\RuntimeException) {
            throw new AfroMessageException('Could not read the AfroMessage API response.', $status);
        }

        if (!is_array($decoded)) {
            throw new AfroMessageException('AfroMessage API returned an invalid JSON response.', $status);
        }

        $acknowledgement = $decoded['acknowledge'] ?? null;
        if (array_key_exists('acknowledge', $decoded) && $acknowledgement !== 'success') {
            throw new ApiException('AfroMessage API rejected the request.', $status);
        }

        if ($endpoint === 'send' && $acknowledgement !== 'success') {
            throw new AfroMessageException('AfroMessage API did not acknowledge the SMS request.', $status);
        }

        if ($cacheKey !== null && $acknowledgement === 'success') {
            if (count($this->cache) >= self::MAX_CACHE_ENTRIES) {
                array_shift($this->cache);
            }

            $this->cache[$cacheKey] = [
                'expires' => hrtime(true) + $this->config->getCacheTtl() * 1_000_000_000,
                'data' => $decoded,
            ];
        }

        return $decoded;
    }
}
