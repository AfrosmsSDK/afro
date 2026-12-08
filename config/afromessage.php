<?php

return [
    'api_key' => $_ENV['API_KEY'] ?? '',
    'base_url' => $_ENV['BASE_URL'] ?? 'https://api.afromessage.com/api',
    'timeout' => 30,
    'identifier_id' => $_ENV['IDENTIFIER_ID'] ?? '',
    'sender' => $_ENV['SENDER_NAME'] ?? '',
];
