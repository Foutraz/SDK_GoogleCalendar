<?php

namespace Foutraz\GoogleCalendar\Tests\Feature\Actions;

use Foutraz\GoogleCalendar\Dto\CalendarEvent;
use Foutraz\GoogleCalendar\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ManagesEventsTest extends TestCase
{
    #[Test]
    public function it_lists_events_as_dtos_from_the_primary_calendar(): void
    {
        $manager = $this->managerWithResponses([
            $this->jsonResponse(200, [
                'items' => [
                    [
                        'id' => 'evt_1',
                        'status' => 'confirmed',
                        'summary' => 'Standup',
                        'start' => ['dateTime' => '2026-06-25T09:00:00+02:00'],
                        'end' => ['dateTime' => '2026-06-25T09:30:00+02:00'],
                    ],
                    [
                        'id' => 'evt_2',
                        'status' => 'confirmed',
                        'summary' => 'Holiday',
                        'start' => ['date' => '2026-07-14'],
                        'end' => ['date' => '2026-07-15'],
                    ],
                ],
            ]),
        ]);

        $events = $manager->events()->list();

        $this->assertCount(2, $events);
        $this->assertContainsOnlyInstancesOf(CalendarEvent::class, $events);
        $this->assertFalse($events[0]->allDay);
        $this->assertTrue($events[1]->allDay);
        $this->assertStringContainsString('calendars/primary/events', $this->lastRequestUri());
    }

    #[Test]
    public function it_passes_query_params_when_listing(): void
    {
        $manager = $this->managerWithResponses([$this->jsonResponse(200, ['items' => []])]);

        $manager->events()->list('primary', [
            'timeMin' => '2026-06-01T00:00:00Z',
            'timeMax' => '2026-06-30T00:00:00Z',
            'singleEvents' => 'true',
            'orderBy' => 'startTime',
        ]);

        $uri = $this->lastRequestUri();

        $this->assertStringContainsString('singleEvents=true', $uri);
        $this->assertStringContainsString('orderBy=startTime', $uri);
        $this->assertStringContainsString('timeMin=', $uri);
        $this->assertStringContainsString('timeMax=', $uri);
    }

    #[Test]
    public function it_finds_a_single_event(): void
    {
        $manager = $this->managerWithResponses([
            $this->jsonResponse(200, [
                'id' => 'evt_42',
                'status' => 'confirmed',
                'summary' => 'Solo',
                'start' => ['dateTime' => '2026-06-25T09:00:00+02:00'],
                'end' => ['dateTime' => '2026-06-25T10:00:00+02:00'],
            ]),
        ]);

        $event = $manager->events()->find('primary', 'evt_42');

        $this->assertSame('evt_42', $event->id);
        $this->assertStringContainsString('calendars/primary/events/evt_42', $this->lastRequestUri());
    }
}
