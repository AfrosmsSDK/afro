<?php

declare(strict_types=1);

namespace AfroMessage\Laravel;

use Illuminate\Support\ServiceProvider;
use AfroMessage\Config;
use AfroMessage\AfroMessage;
use AfroMessage\Facades\AfroMessage as Facade;

class AfroMessageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/afromessage.php', 'afromessage');

        $this->app->singleton(AfroMessage::class, function ($app) {
            $cfg = $app['config']['afromessage'];
            return new AfroMessage(new Config(
                apiKey: $cfg['api_key'] ?? '',
                baseUrl: $cfg['base_url'] ?? 'https://api.afromessage.com/api',
                timeout: (int) ($cfg['timeout'] ?? 30),
                identifierId: $cfg['identifier_id'] ?? '',
                sender: $cfg['sender'] ?? '',
            ));
        });

        $this->app->alias(AfroMessage::class, 'afromessage');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../../config/afromessage.php' => config_path('afromessage.php'),
        ], 'afromessage-config');
    }
}
