<?php

declare(strict_types=1);

namespace AfroMessage\Providers\Laminas;

use AfroMessage\AfroMessage;
use AfroMessage\Config;
use Psr\Container\ContainerInterface;

final class AfroMessageFactory
{
    public function __invoke(ContainerInterface $container): AfroMessage
    {
        $config = $container->has('config') ? $container->get('config') : [];

        return new AfroMessage(Config::fromArray(
            array_replace_recursive(Config::environmentValues(), $config['afromessage'] ?? []),
        ));
    }
}
