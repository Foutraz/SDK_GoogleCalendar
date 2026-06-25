<?php

namespace Foutraz\GoogleCalendar\Tests\Unit\Dto;

use Foutraz\GoogleCalendar\Dto\Calendar;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class CalendarTest extends TestCase
{
    #[Test]
    public function it_maps_a_primary_calendar(): void
    {
        $calendar = Calendar::fromArray([
            'id' => 'me@example.com',
            'summary' => 'me@example.com',
            'description' => 'My calendar',
            'timeZone' => 'Europe/Paris',
            'primary' => true,
        ]);

        $this->assertSame('me@example.com', $calendar->id);
        $this->assertSame('me@example.com', $calendar->summary);
        $this->assertSame('My calendar', $calendar->description);
        $this->assertSame('Europe/Paris', $calendar->timeZone);
        $this->assertTrue($calendar->primary);
    }

    #[Test]
    public function it_defaults_optional_fields_and_primary_to_false(): void
    {
        $calendar = Calendar::fromArray([
            'id' => 'team@group.calendar.google.com',
            'summary' => 'Team',
        ]);

        $this->assertNull($calendar->description);
        $this->assertNull($calendar->timeZone);
        $this->assertFalse($calendar->primary);
    }
}
