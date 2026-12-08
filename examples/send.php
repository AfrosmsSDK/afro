<?php
require_once __DIR__ . '/../vendor/autoload.php';

use AfroMessage\Facades\AfroMessage;

$response = AfroMessage::sms()->send([
    'to' => ['+251949388825', '+251777388825'], // Replace with the actual recipient phone number(s)
    'message' => 'Hello from AfroMessage PHP SDK!',
]);

print_r($response);
