<?php

declare(strict_types=1);

namespace AfroMessage\Tests;

use AfroMessage\Client;
use AfroMessage\Config;
use AfroMessage\Exceptions\ApiException;
use AfroMessage\Resources\Sms;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class SmsTest extends TestCase
{
    private array $history = [];
    private MockHandler $handler;
    private Sms $sms;

    protected function setUp(): void
    {
        $this->handler = new MockHandler();
        $stack = HandlerStack::create($this->handler);
        $stack->push(Middleware::history($this->history));
        $this->sms = new Sms(new Client(new Config(
            apiKey: 'test-key',
            identifierId: 'identifier',
            sender: 'sender',
            cacheEnabled: true,
        ), $stack));
    }

    public function testRequiresFields(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->sms->send([]);
    }

    public function testPostsMessageAsJsonWithoutCachingSends(): void
    {
        $this->queueResponse('first');
        $this->queueResponse('second');

        $data = ['to' => '+251900000000', 'message' => 'hi', 'callback' => 'https://example.com/callback'];
        self::assertSame('first', $this->sms->send($data)['response']['message_id']);
        self::assertSame('second', $this->sms->send($data)['response']['message_id']);

        self::assertCount(2, $this->history);
        $request = $this->history[0]['request'];
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://api.afromessage.com/api/send', (string) $request->getUri());
        self::assertSame('Bearer test-key', $request->getHeaderLine('Authorization'));
        self::assertSame([
            'sender' => 'sender',
            'to' => '+251900000000',
            'message' => 'hi',
            'from' => 'identifier',
            'callback' => 'https://example.com/callback',
        ], json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR));
    }

    public function testOmitsIdentifierWhenUsingTheAccountsDefault(): void
    {
        $this->queueResponse('first');
        $this->sms->send(['to' => '+251900000000', 'message' => 'hi', 'from' => '']);

        $payload = json_decode((string) $this->history[0]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertArrayNotHasKey('from', $payload);
    }

    public function testAcceptsMultipleRecipientsInOrder(): void
    {
        $this->queueResponse('first');
        $this->queueResponse('second');

        $responses = $this->sms->send(['to' => ['+251900000000', '+251911111111'], 'message' => 'hi']);

        self::assertSame(['first', 'second'], array_column(array_column($responses, 'response'), 'message_id'));
    }

    public function testRejectsInvalidRecipientBeforeSendingAnyMessages(): void
    {
        $this->expectException(InvalidArgumentException::class);

        try {
            $this->sms->send(['to' => ['+251900000000', ''], 'message' => 'hi']);
        } finally {
            self::assertSame([], $this->history);
        }
    }

    public function testRejectsInvalidCallback(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->sms->send(['to' => '+251900000000', 'message' => 'hi', 'callback' => 'ftp://example.com/']);
    }

    public function testStopsAfterProviderRejectsARecipient(): void
    {
        $this->queueResponse('first');
        $this->handler->append(new Response(200, [], '{"acknowledge":"error","response":{"errors":["private detail"]}}'));
        $this->queueResponse('third');

        try {
            $this->sms->send(['to' => ['+251900000000', '+251911111111', '+251922222222'], 'message' => 'hi']);
            self::fail('Expected the API rejection to be reported.');
        } catch (ApiException $error) {
            self::assertSame(200, $error->getStatusCode());
            self::assertStringNotContainsString('private detail', $error->getMessage());
            self::assertCount(2, $this->history);
        }
    }

    private function queueResponse(string $messageId): void
    {
        $this->handler->append(new Response(200, [], json_encode([
            'acknowledge' => 'success',
            'response' => ['message_id' => $messageId],
        ], JSON_THROW_ON_ERROR)));
    }
}
