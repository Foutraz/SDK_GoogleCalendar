<?php

namespace Foutraz\GoogleCalendar\Facades;

use Illuminate\Support\Facades\Facade;

class GoogleCalendar extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'google-calendar';
    }
}
