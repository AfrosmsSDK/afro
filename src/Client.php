<?php

declare(strict_types=1);

namespace AfroMessage;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\GuzzleException;
use AfroMessage\Exceptions\ApiException;
use AfroMessage\Exceptions\AfroMessageException;

final class Client
{
    private HttpClient $http;

    public function getConfig(): Config
    {
        return $this->config;
    }

    public function __construct(
        private readonly Config $config
    ) {
        $this->http = new HttpClient([
            'base_uri' => $config->getBaseUrl() . '/',
            'timeout' => $config->getTimeout(),
            'http_errors' => false,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);
    }

    public function request(
        string $method,
        string $endpoint,
        array $data = []
    ): array {
        try {
            $method = strtoupper($method);

            $options = [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->config->getApiKey(),
                ],
            ];

            if ($method === 'GET') {
                $options['query'] = $data;
            } elseif ($data !== []) {
                $options['json'] = $data;
            }

            $response = $this->http->request(
                $method,
                ltrim($endpoint, '/'),
                $options
            );

            $status = $response->getStatusCode();
            $body = (string) $response->getBody();

            $decoded = json_decode($body, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                throw new AfroMessageException(
                    sprintf(
                        "Invalid JSON response.\nHTTP Status: %d\nResponse: %s",
                        $status,
                        substr($body, 0, 1000)
                    )
                );
            }

            if ($status < 200 || $status >= 300) {
                throw new ApiException(
                    $decoded['message'] ?? 'AfroMessage API request failed.',
                    $status
                );
            }

            return $decoded;

        } catch (ApiException | AfroMessageException $e) {
            throw $e;
        } catch (GuzzleException $e) {
            throw new AfroMessageException(
                'Could not communicate with AfroMessage API.',
                0,
                $e
            );
        }
    }
}
