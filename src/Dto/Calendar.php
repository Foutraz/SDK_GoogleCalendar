<?php

namespace Foutraz\GoogleCalendar\Dto;

class Calendar
{
    public function __construct(
        public string $id,
        public string $summary,
        public ?string $description,
        public ?string $timeZone,
        public bool $primary,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (string) ($data['id'] ?? ''),
            (string) ($data['summary'] ?? ''),
            isset($data['description']) ? (string) $data['description'] : null,
            isset($data['timeZone']) ? (string) $data['timeZone'] : null,
            (bool) ($data['primary'] ?? false),
        );
    }
}
