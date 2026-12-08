# AfroMessage with Slim 4 and PHP-DI

From your Slim project root, install the SDK and PHP-DI.

```bash
composer require yoha/afromessage-php php-di/php-di
```

Set `AFROMESSAGE_API_KEY` and `AFROMESSAGE_SENDER_NAME` in the application environment. If your app uses a `.env` loader, run it during bootstrap before resolving the service. Set `AFROMESSAGE_IDENTIFIER_ID` if you use a specific short code.

## Register the definitions

Add the SDK definitions to your existing PHP-DI builder before calling `build()`. The example below shows the bootstrap for a new container. [Slim dependency container](https://www.slimframework.com/docs/v4/concepts/di.html)

```php
use AfroMessage\Providers\Slim\Definitions;
use DI\ContainerBuilder;
use Slim\Factory\AppFactory;

$builder = new ContainerBuilder();
$builder->addDefinitions(Definitions::get());
$container = $builder->build();

AppFactory::setContainer($container);
$app = AppFactory::create();
```

Keep the app's existing PSR-7 implementation and route registration.

## Send an SMS

In a console command or an application service with access to the container, resolve `AfroMessage\AfroMessage`. You can also inject it into a PHP-DI-managed action. Replace the sample recipient before running this code.

```php
use AfroMessage\AfroMessage;

$sdk = $container->get(AfroMessage::class);
$result = $sdk->sms()->send([
    'to' => '+251900000000',
    'message' => 'Hello from Slim!',
]);
```

See [shared configuration and error handling](usage.md).
