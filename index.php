<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use AfroMessage\Facades\AfroMessage;


$recipient = ['+251949388825']; // Replace with the actual recipient phone number(s)
$message = "Hello! Message from AfroMessage PHP SDK.";

try {
    $response = AfroMessage::sms()->send(['to' => $recipient,'message' => $message]);

    
    echo "\n========== SMS API RESPONSE ==========\n";
    var_dump($response);
    echo "\n======================================\n";

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
