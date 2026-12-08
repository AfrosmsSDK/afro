<?php

declare(strict_types=1);

namespace AfroMessage\Providers\Laravel;

use AfroMessage\AfroMessage;
use AfroMessage\Config;
use Illuminate\Support\ServiceProvider;

class AfroMessageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(dirname(__DIR__, 3) . '/config/afromessage.php', 'afromessage');

        $this->app->singleton(AfroMessage::class, static function ($app): AfroMessage {
            return new AfroMessage(Config::fromArray($app['config']->get('afromessage')));
        });

        $this->app->alias(AfroMessage::class, 'afromessage');
    }

    public function boot(): void
    {
        $this->publishes([
            dirname(__DIR__, 3) . '/config/afromessage.php' => $this->app->configPath('afromessage.php'),
        ], 'afromessage-config');
    }
}
