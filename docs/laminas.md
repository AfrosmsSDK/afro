# AfroMessage with Laminas MVC

From your Laminas MVC project root, install the SDK.

```bash
composer require yoha/afromessage-php
```

This integration uses Laminas ServiceManager. In a registered module's `config/module.config.php`, add the factory to the existing `service_manager.factories` configuration. [Laminas MVC service configuration](https://docs.laminas.dev/laminas-mvc/services/)

```php
<?php

use AfroMessage\AfroMessage;
use AfroMessage\Providers\Laminas\AfroMessageFactory;

return [
    'service_manager' => [
        'factories' => [
            AfroMessage::class => AfroMessageFactory::class,
        ],
    ],
    'afromessage' => [
        'timeout' => 15,
    ],
];
```

The `afromessage` entry is optional. The factory reads environment settings and applies any values from that configuration entry as overrides.

## Configure credentials and send

Set `AFROMESSAGE_API_KEY` and `AFROMESSAGE_SENDER_NAME` in your application's environment. If your app uses a local `.env` file, load it in your bootstrap before resolving the service. Set `AFROMESSAGE_IDENTIFIER_ID` if you use a specific short code.

In a controller factory or another service factory, resolve the SDK with `$container->get(AfroMessage::class)` and pass it to the consumer's constructor. If you already have the application service manager, you can also resolve it directly. Replace the sample recipient before running this code.

```php
use AfroMessage\AfroMessage;

$sdk = $serviceManager->get(AfroMessage::class);
$result = $sdk->sms()->send([
    'to' => '+251900000000',
    'message' => 'Hello from Laminas MVC!',
]);
```

See [shared configuration and error handling](usage.md).
