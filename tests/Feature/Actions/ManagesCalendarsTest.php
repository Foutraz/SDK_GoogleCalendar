<?php

namespace Foutraz\GoogleCalendar\Tests\Feature\Actions;

use Foutraz\GoogleCalendar\Dto\Calendar;
use Foutraz\GoogleCalendar\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ManagesCalendarsTest extends TestCase
{
    #[Test]
    public function it_lists_calendars_as_dtos(): void
    {
        $manager = $this->managerWithResponses([
            $this->jsonResponse(200, [
                'items' => [
                    ['id' => 'me@example.com', 'summary' => 'me@example.com', 'primary' => true],
                    ['id' => 'team@group.calendar.google.com', 'summary' => 'Team'],
                ],
            ]),
        ]);

        $calendars = $manager->calendars()->list();

        $this->assertCount(2, $calendars);
        $this->assertContainsOnlyInstancesOf(Calendar::class, $calendars);
        $this->assertTrue($calendars[0]->primary);
        $this->assertFalse($calendars[1]->primary);
        $this->assertStringContainsString('users/me/calendarList', $this->lastRequestUri());
    }

    #[Test]
    public function it_returns_an_empty_array_when_there_are_no_calendars(): void
    {
        $manager = $this->managerWithResponses([$this->jsonResponse(200, [])]);

        $this->assertSame([], $manager->calendars()->list());
    }
}
