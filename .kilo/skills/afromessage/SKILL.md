---
name: afromessage
description: AfroMessage PHP SDK project overview and workflows
---

# AfroMessage PHP SDK

PHP SDK for AfroMessage SMS API.

## Project structure
- `src/` core SDK (AfroMessage, Client, Config, Resources/Sms, Facades, Providers)
- `config/afromessage.php` configuration
- `docs/usage.md` usage docs
- `tests/` PHPUnit tests
- `examples/send.php` example

## Setup
```bash
composer install
cp .env.example .env  # or create .env
```

## Config
`.env` keys: API_KEY, BASE_URL, IDENTIFIER_ID, SENDER_NAME, CACHE_ENABLED, CACHE_TTL

## Send SMS
```php
use AfroMessage\Facades\AfroMessage;
$response = AfroMessage::sms()->send([
    'to' => '+251900000000', // string or array
    'message' => 'Hello!',
]);
```

## Tests
```bash
vendor/bin/phpunit
```

## Frameworks
Laravel provider: `AfroMessage\Providers\Laravel\AfroMessageServiceProvider`
Symfony bundle: `AfroMessage\Providers\Symfony\AfroMessageBundle`
