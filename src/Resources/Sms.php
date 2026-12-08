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

    public function send(#[\SensitiveParameter] array $data): array
    {
        $config = $this->client->getConfig();
        $data['from'] = $data['from'] ?? $config->getIdentifierId();
        $data['sender'] = $data['sender'] ?? $config->getSender();

        foreach (['sender', 'message'] as $field) {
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

        if (!is_string($data['from'])) {
            throw new InvalidArgumentException('The from field must be a string.');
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
        if (isset($data['callback']) && $data['callback'] !== '') {
            $url = is_string($data['callback']) ? parse_url($data['callback']) : false;
            if (
                $url === false ||
                filter_var($data['callback'], FILTER_VALIDATE_URL) === false ||
                !in_array(strtolower($url['scheme'] ?? ''), ['http', 'https'], true) ||
                isset($url['user']) || isset($url['pass'])
            ) {
                throw new InvalidArgumentException(
                    'Callback must be a valid HTTP or HTTPS URL without credentials.'
                );
            }
            $callback = $data['callback'];
        }

        $responses = [];
        foreach ($recipients as $recipient) {
            $params = [
                'sender' => $data['sender'],
                'to' => $recipient,
                'message' => $data['message'],
            ];
            if (trim($data['from']) !== '') {
                $params['from'] = $data['from'];
            }
            if ($callback !== null) {
                $params['callback'] = $callback;
            }
            $responses[] = $this->client->request('POST', 'send', $params);
        }

        return count($responses) === 1 ? $responses[0] : $responses;
    }
}
