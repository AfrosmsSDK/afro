<?php

declare(strict_types=1);

namespace AfroMessage\Providers\Laravel;

use AfroMessage\AfroMessage;
use AfroMessage\Resources\Sms;
use Illuminate\Support\Facades\Facade;

/** @method static Sms sms() */
final class AfroMessageFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return AfroMessage::class;
    }
}
