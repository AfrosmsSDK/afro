<?php

declare(strict_types=1);

namespace AfroMessage\Facades;

use Symfony\Component\Dotenv\Dotenv;
use AfroMessage\AfroMessage as SDK;
use AfroMessage\Config;

final class AfroMessage
{
    private static ?SDK $instance = null;

    public static function instance(): SDK
    {
        if (self::$instance === null) {
            if (file_exists(__DIR__ . '/../../.env')) {
                (new Dotenv())->load(__DIR__ . '/../../.env');
            }

            $values = [];
            $configFile = __DIR__ . '/../../config/afromessage.php';
            if (file_exists($configFile)) {
                $values = require $configFile;
            }

            $config = new Config(
                apiKey: $values['api_key'] ?? ($_ENV['API_KEY'] ?? ''),
                baseUrl: $values['base_url'] ?? ($_ENV['BASE_URL'] ?? 'https://api.afromessage.com/api'),
                timeout: (int) ($values['timeout'] ?? 30),
                identifierId: $values['identifier_id'] ?? ($_ENV['IDENTIFIER_ID'] ?? ''),
                sender: $values['sender'] ?? ($_ENV['SENDER_NAME'] ?? ''),
            );

            self::$instance = new SDK($config);
        }

        return self::$instance;
    }

    public static function sms(): \AfroMessage\Resources\Sms
    {
        return self::instance()->sms();
    }

    public static function reset(): void
    {
        self::$instance = null;
    }
}
