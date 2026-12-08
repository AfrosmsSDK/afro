<?php

declare(strict_types=1);

namespace AfroMessage\Facades;

use AfroMessage\AfroMessage as SDK;
use AfroMessage\Config;
use AfroMessage\Resources\Sms;

final class AfroMessage
{
    private static ?SDK $instance = null;

    public static function instance(): SDK
    {
        return self::$instance ??= new SDK(Config::fromEnvironment());
    }

    public static function sms(): Sms
    {
        return self::instance()->sms();
    }

    public static function reset(): void
    {
        self::$instance = null;
    }
}
