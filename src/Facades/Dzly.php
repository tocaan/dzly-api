<?php

declare(strict_types=1);

namespace Dzly\Facades;

use Dzly\Resources\CannedReplies;
use Dzly\Resources\ContactGroups;
use Dzly\Resources\Contacts;
use Dzly\Resources\Messages;
use Dzly\Resources\Templates;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Contacts contacts()
 * @method static ContactGroups contactGroups()
 * @method static Messages messages()
 * @method static Templates templates()
 * @method static CannedReplies cannedReplies()
 *
 * @see \Dzly\Dzly
 */
class Dzly extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Dzly\Dzly::class;
    }
}

