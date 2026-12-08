<?php

require_once __DIR__ . '/../vendor/autoload.php';

use AfroMessage\AfroMessage;
use AfroMessage\Config;

$config = new Config(
    apiKey: getenv('AFROMESSAGE_API_KEY') ?: '',
    baseUrl: getenv('AFROMESSAGE_BASE_URL') ?: 'https://example.com',
);

$afromessage = new AfroMessage($config);

try {
    $response = $afromessage->sms()->send([
        'to' => '251900000000',
        'message' => 'Hello! This message is sent using our PHP SDK.',
    ]);

    print_r($response);

} catch (Throwable $e) {
    echo 'Error: ' . $e->getMessage();
}
