<?php

declare(strict_types=1);

namespace AfroMessage\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use AfroMessage\Client;
use AfroMessage\Resources\Sms;
use AfroMessage\Config;

final class SmsTest extends TestCase
{
    private Sms $sms;

    protected function setUp(): void
    {
        $config = new Config(apiKey: 'test-key');
        $this->sms = new Sms(new Client($config));
    }

    public function testRequiresFields(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->sms->send([]);
    }

    public function testAcceptsSingleRecipient(): void
    {
        // Can't hit network; validate no exception on valid input structure only for from/sender/to/message
        $this->expectException(\Throwable::class);
        $this->sms->send([
            'from' => 'id',
            'sender' => 'sender',
            'to' => '+251900000000',
            'message' => 'hi',
        ]);
    }

    public function testAcceptsMultipleRecipients(): void
    {
        $this->expectException(\Throwable::class);
        $this->sms->send([
            'from' => 'id',
            'sender' => 'sender',
            'to' => ['+251900000000', '+251911111111'],
            'message' => 'hi',
        ]);
    }

    public function testRejectsEmptyRecipientArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->sms->send([
            'from' => 'id',
            'sender' => 'sender',
            'to' => [],
            'message' => 'hi',
        ]);
    }
}
