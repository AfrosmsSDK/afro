# AfroMessage PHP SDK

A PHP SDK for the AfroMessage SMS API.

## Installation

```bash
composer require yoha/afromessage-php
```

## Configuration

Create a `.env` file:

```
API_KEY=your-api-key
BASE_URL=https://api.afromessage.com/api
IDENTIFIER_ID=your-identifier-id
SENDER_NAME=your-sender-name
```

Or use `config/afromessage.php`.

## Usage

```php
use AfroMessage\Facades\AfroMessage;

$response = AfroMessage::sms()->send([
    'to' => '+251900000000', // or array of numbers
    'message' => 'Hello!',
]);
```

## Testing

```bash
vendor/bin/phpunit
```
