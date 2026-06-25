<?php

namespace Foutraz\GoogleCalendar\Actions;

use Foutraz\GoogleCalendar\Dto\CalendarEvent;
use Foutraz\GoogleCalendar\Exceptions\ActionFailed;
use Foutraz\GoogleCalendar\Exceptions\InvalidData;
use Foutraz\GoogleCalendar\Exceptions\ResourceNotFound;
use Foutraz\GoogleCalendar\Exceptions\TooManyRequestsException;
use Foutraz\GoogleCalendar\Exceptions\Unauthorized;
use Foutraz\GoogleCalendar\GoogleCalendarManager;
use GuzzleHttp\Exception\GuzzleException;

class ManagesEvents extends GoogleCalendarManager
{
    /**
     * @param  array<string, mixed>  $params
     * @return array<int, CalendarEvent>
     *
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function list(string $calendarId = 'primary', array $params = []): array
    {
        $response = $this->get('calendars/'.rawurlencode($calendarId).'/events', $params);

        return array_map(static fn (array $event): CalendarEvent => CalendarEvent::fromArray($event), $response['items'] ?? []);
    }

    /**
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function find(string $calendarId, string $eventId): CalendarEvent
    {
        return CalendarEvent::fromArray($this->get('calendars/'.rawurlencode($calendarId).'/events/'.rawurlencode($eventId)));
    }
}
