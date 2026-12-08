<?php
declare(strict_types=1);

namespace AfroMessage\Resources;

use AfroMessage\Client;
use InvalidArgumentException;

final class Sms
{
    public function __construct(
        private readonly Client $client
    ) {}

    public function send(array $data): mixed
    {
        $config = $this->client->getConfig();
        $data['from'] = $data['from'] ?? $config->getIdentifierId();
        $data['sender'] = $data['sender'] ?? $config->getSender();

        foreach (['from', 'sender', 'message'] as $field) {
            if (
                !isset($data[$field]) ||
                !is_string($data[$field]) ||
                trim($data[$field]) === ''
            ) {
                throw new InvalidArgumentException(
                    "The {$field} field is required and must be a non-empty string."
                );
            }
        }

        if (!isset($data['to'])) {
            throw new InvalidArgumentException('The to field is required.');
        }

        $recipients = [];
        if (is_string($data['to'])) {
            if (trim($data['to']) === '') {
                throw new InvalidArgumentException('The to field must be a non-empty string.');
            }
            $recipients[] = trim($data['to']);
        } elseif (is_array($data['to']) && $data['to'] !== []) {
            foreach ($data['to'] as $number) {
                if (!is_string($number) || trim($number) === '') {
                    throw new InvalidArgumentException('Each recipient must be a non-empty string.');
                }
                $recipients[] = trim($number);
            }
        } else {
            throw new InvalidArgumentException('The to field must be a string or array of strings.');
        }

        $callback = null;
        if (!empty($data['callback'])) {
            if (
                !is_string($data['callback']) ||
                !filter_var($data['callback'], FILTER_VALIDATE_URL)
            ) {
                throw new InvalidArgumentException(
                    'Callback must be a valid URL.'
                );
            }
            $callback = $data['callback'];
        }

        $responses = [];
        foreach ($recipients as $recipient) {
            $params = [
                'from' => $data['from'],
                'sender' => $data['sender'],
                'to' => $recipient,
                'message' => $data['message'],
            ];
            if ($callback !== null) {
                $params['callback'] = $callback;
            }
            $responses[] = $this->client->request('GET', 'send', $params);
        }

        return count($responses) === 1 ? $responses[0] : $responses;
    }
}
