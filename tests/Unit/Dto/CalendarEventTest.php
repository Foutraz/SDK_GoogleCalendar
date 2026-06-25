<?php

namespace Foutraz\GoogleCalendar\Tests\Unit\Dto;

use DateTimeImmutable;
use Foutraz\GoogleCalendar\Dto\CalendarEvent;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CalendarEventTest extends TestCase
{
    #[Test]
    public function it_maps_a_timed_event(): void
    {
        $event = CalendarEvent::fromArray([
            'id' => 'evt_1',
            'status' => 'confirmed',
            'summary' => 'Standup',
            'description' => 'Daily sync',
            'location' => 'Room A',
            'start' => ['dateTime' => '2026-06-25T09:00:00+02:00'],
            'end' => ['dateTime' => '2026-06-25T09:30:00+02:00'],
            'htmlLink' => 'https://calendar.google.com/event?eid=evt_1',
            'updated' => '2026-06-20T12:00:00.000Z',
        ]);

        $this->assertSame('evt_1', $event->id);
        $this->assertSame('confirmed', $event->status);
        $this->assertSame('Standup', $event->summary);
        $this->assertSame('Daily sync', $event->description);
        $this->assertSame('Room A', $event->location);
        $this->assertInstanceOf(DateTimeImmutable::class, $event->start);
        $this->assertSame('2026-06-25T09:00:00+02:00', $event->start->format('c'));
        $this->assertSame('2026-06-25T09:30:00+02:00', $event->end?->format('c'));
        $this->assertFalse($event->allDay);
        $this->assertSame('https://calendar.google.com/event?eid=evt_1', $event->htmlLink);
        $this->assertInstanceOf(DateTimeImmutable::class, $event->updated);
    }

    #[Test]
    public function it_maps_an_all_day_event(): void
    {
        $event = CalendarEvent::fromArray([
            'id' => 'evt_2',
            'status' => 'confirmed',
            'summary' => 'Holiday',
            'start' => ['date' => '2026-07-14'],
            'end' => ['date' => '2026-07-15'],
        ]);

        $this->assertTrue($event->allDay);
        $this->assertSame('2026-07-14', $event->start?->format('Y-m-d'));
        $this->assertSame('2026-07-15', $event->end?->format('Y-m-d'));
        $this->assertNull($event->description);
        $this->assertNull($event->location);
        $this->assertNull($event->htmlLink);
        $this->assertNull($event->updated);
    }

    #[Test]
    public function it_handles_missing_start_and_end(): void
    {
        $event = CalendarEvent::fromArray([
            'id' => 'evt_3',
            'status' => 'cancelled',
        ]);

        $this->assertNull($event->start);
        $this->assertNull($event->end);
        $this->assertFalse($event->allDay);
        $this->assertNull($event->summary);
    }
}
