<?php

declare(strict_types=1);

namespace AfroMessage;

final class Config
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $baseUrl = 'https://api.afromessage.com/api',
        private readonly int $timeout = 30,
        private readonly string $identifierId = '',
        private readonly string $sender = ''
    ) {
        if (trim($this->apiKey) === '') {
            throw new \InvalidArgumentException(
                'AfroMessage API key cannot be empty.'
            );
        }

        if (filter_var($this->baseUrl, FILTER_VALIDATE_URL) === false) {
            throw new \InvalidArgumentException(
                'Invalid AfroMessage API base URL.'
            );
        }

        if ($this->timeout <= 0) {
            throw new \InvalidArgumentException(
                'Timeout must be greater than zero.'
            );
        }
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
}
