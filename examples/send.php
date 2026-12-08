<?php
require_once __DIR__ . '/../vendor/autoload.php';

use AfroMessage\Facades\AfroMessage;

$response = AfroMessage::sms()->send([
    'to' => ['+251900000000', '+251911111111'],
    'message' => 'Hello from AfroMessage PHP SDK!',
]);

print_r($response);
