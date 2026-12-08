<?php

declare(strict_types=1);

namespace AfroMessage\Providers\Slim;

use AfroMessage\AfroMessage;
use AfroMessage\Config;

use function DI\create;
use function DI\factory;
use function DI\get;

final class Definitions
{
    public static function get(): array
    {
        return [
            Config::class => factory([Config::class, 'fromEnvironment']),
            AfroMessage::class => create(AfroMessage::class)->constructor(get(Config::class)),
        ];
    }
}
