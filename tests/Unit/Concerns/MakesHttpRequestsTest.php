<?php

namespace Foutraz\GoogleCalendar\Tests\Unit\Concerns;

use Foutraz\GoogleCalendar\Exceptions\ActionFailed;
use Foutraz\GoogleCalendar\Exceptions\InvalidData;
use Foutraz\GoogleCalendar\Exceptions\ResourceNotFound;
use Foutraz\GoogleCalendar\Exceptions\TooManyRequestsException;
use Foutraz\GoogleCalendar\Exceptions\Unauthorized;
use Foutraz\GoogleCalendar\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class MakesHttpRequestsTest extends TestCase
{
    #[Test]
    public function it_maps_401_to_unauthorized(): void
    {
        $manager = $this->managerWithResponses([$this->jsonResponse(401, ['error' => 'invalid'])]);

        $this->expectException(Unauthorized::class);

        $manager->calendars()->list();
    }

    #[Test]
    public function it_maps_404_to_resource_not_found(): void
    {
        $manager = $this->managerWithResponses([$this->jsonResponse(404, [])]);

        $this->expectException(ResourceNotFound::class);

        $manager->events()->find('primary', 'missing');
    }

    #[Test]
    public function it_maps_422_to_invalid_data(): void
    {
        $manager = $this->managerWithResponses([$this->jsonResponse(422, ['errors' => ['field']])]);

        $this->expectException(InvalidData::class);

        $manager->calendars()->list();
    }

    #[Test]
    public function it_maps_400_to_action_failed(): void
    {
        $manager = $this->managerWithResponses([$this->jsonResponse(400, ['error' => 'bad'])]);

        $this->expectException(ActionFailed::class);

        $manager->calendars()->list();
    }

    #[Test]
    public function it_maps_429_to_too_many_requests(): void
    {
        $manager = $this->managerWithResponses([$this->jsonResponse(429, ['error' => 'rate limited'])]);

        $this->expectException(TooManyRequestsException::class);

        $manager->calendars()->list();
    }
}
