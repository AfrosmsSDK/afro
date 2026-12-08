<?php

declare(strict_types=1);

namespace AfroMessage\Providers\Symfony;

use AfroMessage\AfroMessage;
use AfroMessage\Config;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class AfroMessageBundle extends AbstractBundle
{
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->register(Config::class)
            ->setFactory([Config::class, 'fromEnvironment']);

        $builder->register(AfroMessage::class)
            ->setArgument(0, new Reference(Config::class));
    }
}
