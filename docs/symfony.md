# AfroMessage with Symfony

From your Symfony project root, install the SDK.

```bash
composer require yoha/afromessage-php
```

The bundle targets Symfony 6.4 and newer. Add this entry to the array in `config/bundles.php`. [Symfony bundle system](https://symfony.com/doc/current/bundles.html)

```php
AfroMessage\Providers\Symfony\AfroMessageBundle::class => ['all' => true],
```

## Configure credentials

Set `AFROMESSAGE_API_KEY` and `AFROMESSAGE_SENDER_NAME` in the environment loaded by your Symfony application. For local development, use `.env.local` if your app uses Symfony Dotenv. Set `AFROMESSAGE_IDENTIFIER_ID` if you use a specific short code.

## Inject the SDK

For an app with Symfony's default service discovery, add a service such as `src/Service/SmsNotifier.php`. Inject it into a command, controller, or another service and call `send()` with the recipient and message.

```php
<?php

namespace App\Service;

use AfroMessage\AfroMessage;

final class SmsNotifier
{
    public function __construct(private readonly AfroMessage $afroMessage)
    {
    }

    public function send(string $recipient, string $message): array
    {
        return $this->afroMessage->sms()->send([
            'to' => $recipient,
            'message' => $message,
        ]);
    }
}
```

The bundle registers `AfroMessage\AfroMessage` for injection. If your app registers services explicitly, add `App\Service\SmsNotifier` to your service configuration and enable autowiring for it.

See [shared configuration and error handling](usage.md).
