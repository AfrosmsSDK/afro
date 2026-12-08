# AfroMessage with vanilla PHP

From your project root, install the SDK.

```bash
composer require yoha/afromessage-php
```

## Configure and send

Set `AFROMESSAGE_API_KEY` and `AFROMESSAGE_SENDER_NAME` in the environment of the PHP process that will run your script. Set `AFROMESSAGE_IDENTIFIER_ID` if you use a specific short code.

If you keep those settings in a local `.env`, install a loader with `composer require vlucas/phpdotenv`. Create `.env` beside your script and keep it out of version control.

```dotenv
AFROMESSAGE_API_KEY=your-api-key
AFROMESSAGE_SENDER_NAME=your-verified-sender
```

Save this example as `send.php` beside `vendor/` and replace the sample recipient with a phone number you want to text.

```php
<?php

use AfroMessage\AfroMessage;
use AfroMessage\Config;
use AfroMessage\Exceptions\AfroMessageException;
use Dotenv\Dotenv;
use Dotenv\Exception\InvalidFileException;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/vendor/autoload.php';

try {
    // Include this line if your project uses a .env file.
    Dotenv::createImmutable(__DIR__)->safeLoad();

    $sdk = new AfroMessage(Config::fromEnvironment());
    $result = $sdk->sms()->send([
        'to' => '+251900000000',
        'message' => 'Hello!',
    ]);

    echo 'Accepted by AfroMessage. Message ID: '
        . ($result['response']['message_id'] ?? 'unavailable') . PHP_EOL;
} catch (InvalidFileException) {
    fwrite(STDERR, "Could not parse .env. Check its syntax.\n");
    exit(1);
} catch (AfroMessageException | InvalidArgumentException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
```

Run `php send.php` from the terminal. If your host or application bootstrap already supplies environment variables, you can remove the Dotenv imports, loader call, and parse-error handler.

## Use the standalone facade

After loading Composer and your application's environment, you can use the standalone facade.

```php
use AfroMessage\Facades\AfroMessage;

$result = AfroMessage::sms()->send([
    'to' => '+251900000000',
    'message' => 'Hello!',
]);
```

## Run the example from the SDK checkout

Run `composer install`, then `php index.php <recipient>` with the number you want to text. The example loads `.env` from the checkout root. To run `php index.php` without arguments, set `AFROMESSAGE_TEST_RECIPIENT` in that file.

See [shared configuration and error handling](usage.md).
