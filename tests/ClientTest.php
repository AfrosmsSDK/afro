<?php

declare(strict_types=1);

namespace AfroMessage\Tests;

use AfroMessage\Client;
use AfroMessage\Config;
use AfroMessage\Exceptions\AfroMessageException;
use AfroMessage\Exceptions\ApiException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    #[DataProvider('invalidEndpoints')]
    public function testRejectsEndpointsOutsideTheApiPath(string $endpoint): void
    {
        $client = new Client(new Config('test-key'), HandlerStack::create(new MockHandler()));
        $this->expectException(InvalidArgumentException::class);
        $client->request('GET', $endpoint);
    }

    public static function invalidEndpoints(): iterable
    {
        yield ['https://example.com/status'];
        yield ['//external/status'];
        yield ['../status'];
        yield ['%2e%2e/status'];
        yield ['status?id=some-id'];
    }

    public function testRedirectIsReturnedAsAnApiFailure(): void
    {
        $handler = new MockHandler([new Response(302, ['Location' => 'https://example.com/'])]);
        $client = new Client(new Config('test-key'), HandlerStack::create($handler));

        $this->expectException(ApiException::class);
        $this->expectExceptionCode(302);
        $client->request('GET', '/balance');
    }

    public function testCacheIsScopedToClientAndQuery(): void
    {
        $first = new MockHandler([
            new Response(200, [], '{"acknowledge":"success","response":{"messageId":"1"}}'),
            new Response(200, [], '{"acknowledge":"success","response":{"messageId":"2"}}'),
        ]);
        $second = new MockHandler([
            new Response(200, [], '{"acknowledge":"success","response":{"messageId":"3"}}'),
        ]);
        $firstClient = new Client(new Config('first-key', cacheEnabled: true), HandlerStack::create($first));
        $secondClient = new Client(new Config('second-key', cacheEnabled: true), HandlerStack::create($second));

        self::assertSame('1', $firstClient->request('GET', '/status', ['id' => '1'])['response']['messageId']);
        self::assertSame('1', $firstClient->request('GET', 'status', ['id' => '1'])['response']['messageId']);
        self::assertSame('2', $firstClient->request('GET', 'status', ['id' => '2'])['response']['messageId']);
        self::assertSame('3', $secondClient->request('GET', 'status', ['id' => '1'])['response']['messageId']);
    }

    public function testSendRequiresProviderAcknowledgement(): void
    {
        $handler = new MockHandler([new Response(200, [], '{"response":{"message_id":"1"}}')]);
        $client = new Client(new Config('test-key'), HandlerStack::create($handler));

        $this->expectException(AfroMessageException::class);
        $this->expectExceptionMessage('did not acknowledge');
        $client->request('POST', 'send', ['message' => 'hello']);
    }

    public function testMalformedResponseAndTransportDetailsAreNotExposed(): void
    {
        $handler = new MockHandler([
            new Response(200, [], 'private response'),
            new ConnectException('private transport details', new Request('GET', 'https://example.com')),
        ]);
        $client = new Client(new Config('test-key'), HandlerStack::create($handler));

        for ($attempt = 0; $attempt < 2; $attempt++) {
            try {
                $client->request('GET', 'balance');
                self::fail('Expected a client failure.');
            } catch (AfroMessageException $error) {
                self::assertStringNotContainsString('private', $error->getMessage());
                self::assertNull($error->getPrevious());
            }
        }
    }
}
