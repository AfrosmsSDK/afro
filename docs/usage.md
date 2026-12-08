# AfroMessage usage guide

Choose the setup guide for your application.

| Application | Setup |
| --- | --- |
| Vanilla PHP | [Direct SDK, standalone facade, and CLI example](vanilla-php.md) |
| Laravel | [Service provider and facade](laravel.md) |
| Symfony | [Bundle and service injection](symfony.md) |
| Laminas MVC | [Module configuration and service factory](laminas.md) |
| Mezzio | [Config aggregator and ServiceManager](mezzio.md) |
| Slim 4 | [PHP-DI definitions](slim.md) |

## Configuration

| Environment setting | Purpose | Default |
| --- | --- | --- |
| `AFROMESSAGE_API_KEY` | AfroMessage bearer token | Required |
| `AFROMESSAGE_BASE_URL` | Trusted HTTPS API base URL | `https://api.afromessage.com/api` |
| `AFROMESSAGE_TIMEOUT` | Per-request timeout in seconds | `30` |
| `AFROMESSAGE_IDENTIFIER_ID` | Short-code identifier | Account default |
| `AFROMESSAGE_SENDER_NAME` | Verified sender name | Supply in config or in each send |
| `AFROMESSAGE_CACHE_ENABLED` | Enable read caching | `false` |
| `AFROMESSAGE_CACHE_TTL` | Cache lifetime in seconds | `300` |

The legacy variables `API_KEY`, `BASE_URL`, `IDENTIFIER_ID`, `SENDER_NAME`, `CACHE_ENABLED`, and `CACHE_TTL` still work as fallbacks. The SDK reads the application's environment. Load any local `.env` through your framework or your application's bootstrap.

Keep the SDK and any `.env` outside the document root. Set the API base URL and any callback URL from trusted application configuration. In production set `zend.exception_ignore_args=On` so stack traces omit argument values.

## Sending and handling errors

The SDK sends each recipient a separate JSON POST and returns the decoded response for one recipient or an ordered list for multiple recipients. You can override the configured `from` and `sender` on each send. Supply `callback` to receive delivery updates at an HTTP or HTTPS endpoint.

```php
$result = $sdk->sms()->send([
    'to' => ['+251900000000', '+251911111111'],
    'message' => 'Hello!',
    'callback' => 'https://example.com/sms/status',
]);
```

A successful acknowledgement means AfroMessage accepted the request for processing. Use the returned `response.message_id` and delivery updates to track delivery. [AfroMessage API documentation](https://afromessage.com/developers)

- `InvalidArgumentException` identifies invalid local input or configuration.
- `ApiException` identifies an HTTP failure or an API rejection, including a rejection returned with HTTP 200. Use `getStatusCode()` to read the HTTP status.
- `AfroMessageException` also covers transport failures and malformed responses. Exception messages omit raw provider bodies and transport details.

A batch stops on the first failure. Earlier recipients may already have been accepted, and a timeout can leave a send's outcome unknown. Send recipients individually and persist each acknowledgement if you need per-recipient recovery. The SDK makes one attempt per recipient.

## Cache and upgrades

- The optional cache now stores successful balance and status responses in memory per client. SMS and other operations always reach the API. The SDK stops reading or writing the former system temp files. Remove old `afromessage_*.json` cache files you own through your normal host cleanup.
- Low-level `Client::request()` callers pass a relative endpoint and supply query parameters separately in the data array. The configured base URL must use HTTPS.
- Loading the SDK no longer defines global `d()` or `dd()` functions.
