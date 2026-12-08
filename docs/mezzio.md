# AfroMessage with Mezzio

This guide uses Mezzio with Laminas ServiceManager. From your application root, install the SDK.

```bash
composer require yoha/afromessage-php
```

In `config/config.php`, add the SDK provider to the list passed to your existing `ConfigAggregator`.

```php
\AfroMessage\Providers\Laminas\ConfigProvider::class,
```

The provider supplies a factory under `dependencies.factories`. The standard Mezzio ServiceManager bootstrap reads these dependencies when it builds the container. If your application caches aggregated configuration, regenerate the cache after adding the provider. [Mezzio container configuration](https://docs.mezzio.dev/mezzio/v3/features/container/config/)

## Configure credentials and send

Set `AFROMESSAGE_API_KEY` and `AFROMESSAGE_SENDER_NAME` in the application environment. Load any local `.env` through your application's bootstrap. Set `AFROMESSAGE_IDENTIFIER_ID` if you use a specific short code.

You can override SDK settings through an `afromessage` key in the application's merged configuration. For example, add `['afromessage' => ['timeout' => 15]]` to the array returned by a file in `config/autoload/` that your aggregator loads.

Resolve `AfroMessage\AfroMessage` in your handler or middleware factory and inject it into the constructor. From a command or another entry point that already has the container, you can call the service directly. Replace the sample recipient before running this code.

```php
use AfroMessage\AfroMessage;

$sdk = $container->get(AfroMessage::class);
$result = $sdk->sms()->send([
    'to' => '+251900000000',
    'message' => 'Hello from Mezzio!',
]);
```

See [shared configuration and error handling](usage.md).
