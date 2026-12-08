<?php

declare(strict_types=1);

namespace AfroMessage;

use AfroMessage\Resources\Sms;

final class AfroMessage
{
    private Client $client;

    public function __construct(Config $config)
    {
        $this->client = new Client($config);
    }

    public function sms(): Sms
    {
        return new Sms($this->client);
    }
}


