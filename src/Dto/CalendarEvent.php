<?php

namespace Foutraz\GoogleCalendar\Dto;

use DateTimeImmutable;

class CalendarEvent
{
    public function __construct(
        public string $id,
        public string $status,
        public ?string $summary,
        public ?string $description,
        public ?string $location,
        public ?DateTimeImmutable $start,
        public ?DateTimeImmutable $end,
        public bool $allDay,
        public ?string $htmlLink,
        public ?DateTimeImmutable $updated,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $start = is_array($data['start'] ?? null) ? $data['start'] : [];
        $end = is_array($data['end'] ?? null) ? $data['end'] : [];

        $allDay = ! isset($start['dateTime']) && isset($start['date']);

        return new self(
            (string) ($data['id'] ?? ''),
            (string) ($data['status'] ?? ''),
            isset($data['summary']) ? (string) $data['summary'] : null,
            isset($data['description']) ? (string) $data['description'] : null,
            isset($data['location']) ? (string) $data['location'] : null,
            self::resolveDate($start),
            self::resolveDate($end),
            $allDay,
            isset($data['htmlLink']) ? (string) $data['htmlLink'] : null,
            isset($data['updated']) ? new DateTimeImmutable($data['updated']) : null,
        );
    }

    /**
     * Resolves a Google event endpoint into a date, handling timed and all-day shapes.
     *
     * @param  array<string, mixed>  $endpoint
     */
    private static function resolveDate(array $endpoint): ?DateTimeImmutable
    {
        if (isset($endpoint['dateTime'])) {
            return new DateTimeImmutable($endpoint['dateTime']);
        }

        if (isset($endpoint['date'])) {
            return new DateTimeImmutable($endpoint['date']);
        }

        return null;
    }
}
