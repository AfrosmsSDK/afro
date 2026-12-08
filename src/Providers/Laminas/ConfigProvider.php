<?php

declare(strict_types=1);

namespace AfroMessage\Providers\Laminas;

use AfroMessage\AfroMessage;

final class ConfigProvider
{
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'factories' => [AfroMessage::class => AfroMessageFactory::class],
            ],
        ];
    }
}
