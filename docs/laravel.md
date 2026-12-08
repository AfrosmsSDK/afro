# AfroMessage with Laravel

From your Laravel project root, install the SDK.

```bash
composer require yoha/afromessage-php
```

Laravel discovers `AfroMessage\Providers\Laravel\AfroMessageServiceProvider` automatically. If discovery is disabled, add the class to `bootstrap/providers.php` in Laravel 11 and newer, or to the providers list in `config/app.php` in older apps that use that file. [Laravel package discovery](https://laravel.com/docs/13.x/packages#package-discovery)

## Configure credentials

Set these values in your Laravel environment or local `.env`.

```dotenv
AFROMESSAGE_API_KEY=your-api-key
AFROMESSAGE_SENDER_NAME=your-verified-sender
```

Set `AFROMESSAGE_IDENTIFIER_ID` if you use a specific short code. Run `php artisan vendor:publish --tag=afromessage-config` if you want to customize `config/afromessage.php`. If you deploy with cached configuration, rebuild it with `php artisan config:cache` after updating environment values. Restrict access to that cache because Laravel stores resolved configuration there.

## Send an SMS

Use the Laravel facade in a command, job, or application service. Replace the sample recipient before running the code.

```php
use AfroMessage\Providers\Laravel\AfroMessageFacade;

$result = AfroMessageFacade::sms()->send([
    'to' => '+251900000000',
    'message' => 'Hello from Laravel!',
]);
```

For constructor injection, type-hint `AfroMessage\AfroMessage`. Laravel also resolves the same singleton with `app('afromessage')`.

If your app previously published `config/afromessage.php`, you can keep it. Compare it with the package defaults if you want the current environment names and timeout option. Use the Laravel facade above for container configuration and test doubles.

See [shared configuration and error handling](usage.md).
