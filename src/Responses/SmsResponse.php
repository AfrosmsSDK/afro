<?php

declare(strict_types=1);

namespace AfroMessage\Responses;

final class SmsResponse
{
    public function __construct(
        #[\SensitiveParameter] private readonly array $data,
        private readonly int $httpStatusCode
    ) {
    }

    public function isSuccessful(): bool
    {
        return $this->httpStatusCode >= 200
            && $this->httpStatusCode < 300
            && (!array_key_exists('acknowledge', $this->data) || $this->data['acknowledge'] === 'success');
    }

    public function getHttpStatusCode(): int
    {
        return $this->httpStatusCode;
    }

    public function getSystemCode(): ?string
    {
        $code = $this->data['code'] ?? null;

        return is_string($code) || is_int($code) ? (string) $code : null;
    }

    public function getMessage(): ?string
    {
        $message = $this->data['message'] ?? null;

        return is_string($message) ? $message : null;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function toArray(): array
    {
        return [
            'http_status' => $this->httpStatusCode,
            'system_code' => $this->getSystemCode(),
            'message' => $this->getMessage(),
            'response' => $this->data,
        ];
    }
}
