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

    public function send(array $data): array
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

        if (is_string($data['to'])) {
            if (trim($data['to']) === '') {
                throw new InvalidArgumentException('The to field must be a non-empty string.');
            }
            $to = $data['to'];
        } elseif (is_array($data['to']) && $data['to'] !== []) {
            $numbers = [];
            foreach ($data['to'] as $number) {
                if (!is_string($number) || trim($number) === '') {
                    throw new InvalidArgumentException('Each recipient must be a non-empty string.');
                }
                $numbers[] = trim($number);
            }
            $to = implode(',', $numbers);
        } else {
            throw new InvalidArgumentException('The to field must be a string or array of strings.');
        }

        $params = [
            'from' => $data['from'],
            'sender' => $data['sender'],
            'to' => $to,
            'message' => $data['message'],
        ];


        if (!empty($data['callback'])) {
            if (
                !is_string($data['callback']) ||
                !filter_var($data['callback'], FILTER_VALIDATE_URL)
            ) {
                throw new InvalidArgumentException(
                    'Callback must be a valid URL.'
                );
            }

            $params['callback'] = $data['callback'];
        }

        return $this->client->request('GET', 'send', $params);
    }
}
