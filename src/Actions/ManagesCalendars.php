<?php

namespace Foutraz\GoogleCalendar\Actions;

use Foutraz\GoogleCalendar\Dto\Calendar;
use Foutraz\GoogleCalendar\Exceptions\ActionFailed;
use Foutraz\GoogleCalendar\Exceptions\InvalidData;
use Foutraz\GoogleCalendar\Exceptions\ResourceNotFound;
use Foutraz\GoogleCalendar\Exceptions\TooManyRequestsException;
use Foutraz\GoogleCalendar\Exceptions\Unauthorized;
use Foutraz\GoogleCalendar\GoogleCalendarManager;
use GuzzleHttp\Exception\GuzzleException;

class ManagesCalendars extends GoogleCalendarManager
{
    /**
     * @return array<int, Calendar>
     *
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function list(): array
    {
        $response = $this->get('users/me/calendarList');

        return array_map(static fn (array $calendar): Calendar => Calendar::fromArray($calendar), $response['items'] ?? []);
    }
}
