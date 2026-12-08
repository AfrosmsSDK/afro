---
name: afromessage-php
description: Use when implementing, debugging, reviewing, or documenting this AfroMessage PHP SDK, including SMS requests, configuration, framework integration, and tests.
---

# AfroMessage PHP SDK

## Project shape

- This is a Composer library for the AfroMessage SMS API. It requires PHP `^8.1`.
- The `AfroMessage\` namespace maps to `src/`; shared helper functions are loaded from `src/helpers.php`.
- `AfroMessage` is the entry point, `Config` holds SDK settings, and `Client` performs HTTP requests using Guzzle.
- `Resources/Sms` validates send parameters and calls the `send` endpoint. `Exceptions/` contains the SDK and API exception types.
- Framework integration lives under `src/Providers/`; the static facade is `AfroMessage\Facades\AfroMessage`.

## Existing behavior to preserve

- The client sends a bearer token in the `Authorization` header. GET request data is sent as query parameters; other methods send JSON.
- Responses must decode to JSON arrays. API status failures raise `ApiException`; transport and response-format failures raise `AfroMessageException`.
- Optional GET caching is configured through `cache.enabled` and `cache.ttl`.
- SMS sends require non-empty `from`, `sender`, `message`, and `to` values. `to` accepts one phone-number string or a non-empty array of strings. An optional callback must be a valid URL.
- SMS sends issue one request per recipient. A single recipient returns one decoded response; multiple recipients return a list of decoded responses.
- Check the implementation and tests before relying on README examples or assuming a response wrapper is used.

## Configuration and integrations

- The package config file is `config/afromessage.php`; it reads `API_KEY`, `BASE_URL`, `IDENTIFIER_ID`, and `SENDER_NAME`, plus `CACHE_ENABLED` and `CACHE_TTL`.
- The facade loads the project `.env` when present and lazily creates the SDK instance. Its `reset()` method clears that singleton.
- Laravel integration is registered through the provider declared in `composer.json`; preserve its container binding and config-publishing behavior when changing it.
- Never expose, log, commit, or copy credentials from `.env`. Use placeholders in examples and tests.

## Change and verification workflow

1. Read the relevant implementation, callers, tests, and docs before editing. Preserve unrelated worktree changes.
2. Keep changes focused and follow existing PHP conventions, including `declare(strict_types=1)` and PSR-4 namespaces.
3. For behavior changes, add focused tests alongside the existing tests. Keep tests independent of real API credentials and network access.
4. Update user-facing documentation when public behavior or configuration changes.
5. Run the focused PHPUnit tests, or the full suite with `vendor/bin/phpunit`. Check `composer.json` before assuming a build or lint script exists.
