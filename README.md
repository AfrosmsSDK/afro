# AfroMessage PHP SDK

Send SMS through AfroMessage from PHP 8.1 or newer. Use the SDK directly or wire it into Laravel, Symfony, Laminas, Mezzio, or Slim.

## Install

```bash
composer require yoha/afromessage-php
```

Set `AFROMESSAGE_API_KEY` and `AFROMESSAGE_SENDER_NAME` in your application's environment. Set `AFROMESSAGE_IDENTIFIER_ID` if you use a specific short code.

## Choose your setup guide

- [Vanilla PHP](docs/vanilla-php.md), including the CLI test example
- [Laravel](docs/laravel.md)
- [Symfony](docs/symfony.md)
- [Laminas MVC](docs/laminas.md)
- [Mezzio](docs/mezzio.md)
- [Slim 4 with PHP-DI](docs/slim.md)

See the [shared usage guide](docs/usage.md) for configuration, SMS responses, error handling, and upgrade notes.

## Test

```bash
composer install
composer test
```

On PHP 8.1 or 8.2, run `composer update` to resolve a compatible development toolchain. The unit suite uses mocked HTTP responses. Provider tests run when their optional framework packages are installed.
