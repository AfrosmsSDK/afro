# Usage

## Basic

```php
use AfroMessage\Facades\AfroMessage;

$response = AfroMessage::sms()->send([
    'to' => '+251900000000',
    'message' => 'Hello!',
]);
```

## Multiple recipients

```php
$response = AfroMessage::sms()->send([
    'to' => ['+251900000000', '+251911111111'],
    'message' => 'Hello group!',
]);
```

## Laravel

Publish config:

```bash
php artisan vendor:publish --tag=afromessage-config
```

Use facade:

```php
use AfroMessage\Facades\AfroMessage;

AfroMessage::sms()->send([...]);
```
