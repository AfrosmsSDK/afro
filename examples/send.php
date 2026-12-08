<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

use AfroMessage\Exceptions\AfroMessageException;
use AfroMessage\Facades\AfroMessage;
use Dotenv\Dotenv;
use Dotenv\Exception\InvalidFileException;
use Dotenv\Repository\Adapter\PutenvAdapter;
use Dotenv\Repository\RepositoryBuilder;

if ($argc > 2) {
    fwrite(STDERR, "Usage: php examples/send.php <recipient>\n");
    exit(1);
}

$root = dirname(__DIR__);
if (!is_file($root . '/vendor/autoload.php')) {
    fwrite(STDERR, "Run composer install from the project root first.\n");
    exit(1);
}

require_once $root . '/vendor/autoload.php';

try {
    if (is_file($root . '/.env')) {
        if (!class_exists(Dotenv::class)) {
            fwrite(STDERR, "Run composer install with development dependencies to load .env.\n");
            exit(1);
        }

        $repository = RepositoryBuilder::createWithDefaultAdapters()
            ->addReader(PutenvAdapter::class)
            ->immutable()
            ->make();
        Dotenv::create($repository, $root)->safeLoad();
    }

    $recipient = $argv[1] ?? $_ENV['AFROMESSAGE_TEST_RECIPIENT'] ?? getenv('AFROMESSAGE_TEST_RECIPIENT');
    if ($recipient === false || trim($recipient) === '') {
        fwrite(STDERR, "Pass a recipient to the script or set AFROMESSAGE_TEST_RECIPIENT.\n");
        exit(1);
    }

    AfroMessage::sms()->send(['to' => $recipient, 'message' => 'Hello from AfroMessage PHP SDK!']);
    fwrite(STDOUT, "AfroMessage accepted the SMS.\n");
} catch (InvalidFileException) {
    fwrite(STDERR, "Could not parse .env. Check its syntax.\n");
    exit(1);
} catch (AfroMessageException | InvalidArgumentException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
