# foutraz/google-calendar

A framework-agnostic PHP SDK for the [Google Calendar API v3](https://developers.google.com/calendar/api/v3/reference), with first-class Laravel integration (ServiceProvider + Facade). Built on Guzzle, it returns typed DTOs, maps HTTP errors to named exceptions, and handles OAuth token exchange/refresh.

## Requirements

- PHP `^8.4`
- `guzzlehttp/guzzle` `^7.0`
- `illuminate/support` `^11.0|^12.0` (Laravel integration only)

## Installation

```bash
composer require foutraz/google-calendar
```

## Environment variables

| Variable | Description | Default |
| --- | --- | --- |
| `GOOGLE_CALENDAR_CLIENT_ID` | OAuth application client id | — |
| `GOOGLE_CALENDAR_CLIENT_SECRET` | OAuth application client secret | — |
| `GOOGLE_CALENDAR_REDIRECT_URI` | OAuth callback URL registered with Google | — |
| `GOOGLE_CALENDAR_BASE_URL` | API base endpoint | `https://www.googleapis.com/calendar/v3` |
| `GOOGLE_CALENDAR_TOKEN` | Default access token | — |

In Laravel, the `GoogleCalendarServiceProvider` is auto-discovered and binds `GoogleCalendarManager` as a singleton resolvable via the `GoogleCalendar` facade.

## Building a manager

### Laravel

```php
use Foutraz\GoogleCalendar\GoogleCalendarManager;

$calendar = app(GoogleCalendarManager::class);
```

### Standalone

```php
use Foutraz\GoogleCalendar\GoogleCalendarManager;

$calendar = new GoogleCalendarManager(
    endpoint: 'https://www.googleapis.com/calendar/v3',
    apiToken: $accessToken,
    clientId: $clientId,
    clientSecret: $clientSecret,
    redirectUri: $redirectUri,
);
```

## OAuth flow

### 1. Redirect the user to the consent screen

```php
$url = $calendar->auth()->authorizeUrl(); // default scope ['https://www.googleapis.com/auth/calendar.readonly']
$url = $calendar->auth()->authorizeUrl([
    'https://www.googleapis.com/auth/calendar',
    'https://www.googleapis.com/auth/calendar.events',
]);
```

The URL targets `https://accounts.google.com/o/oauth2/v2/auth` with `access_type=offline` and `prompt=consent` so a refresh token is returned.

### 2. Exchange the callback code for tokens

```php
use Foutraz\GoogleCalendar\Dto\TokenResponse;

$token = $calendar->auth()->exchangeToken($_GET['code']); // TokenResponse

$token->accessToken;
$token->refreshToken; // ?string
$token->expiresAt;    // unix timestamp (computed from expires_in)
$token->expiresIn;
$token->scope;        // ?string
```

### 3. Refresh the access token

```php
$token = $calendar->auth()->refreshToken($storedRefreshToken);

$calendar->setToken($token->accessToken);
```

## Calendars

```php
$calendars = $calendar->calendars()->list(); // array<Calendar>

$calendars[0]->id;
$calendars[0]->summary;
$calendars[0]->timeZone;   // ?string
$calendars[0]->primary;    // bool
```

## Events

```php
// Events from the primary calendar with query filters.
$events = $calendar->events()->list('primary', [
    'timeMin' => '2026-06-01T00:00:00Z',
    'timeMax' => '2026-06-30T00:00:00Z',
    'singleEvents' => 'true',
    'orderBy' => 'startTime',
]);

foreach ($events as $event) {
    $event->summary;
    $event->start;   // DateTimeImmutable|null (handles timed and all-day events)
    $event->end;     // DateTimeImmutable|null
    $event->allDay;  // bool
    $event->htmlLink;
}

// A single event.
$event = $calendar->events()->find('primary', 'evt_42'); // CalendarEvent
```

## DTOs

All DTOs live under `Foutraz\GoogleCalendar\Dto` and expose a static `fromArray(array): self` factory mapping Google payloads to typed properties: `Calendar`, `CalendarEvent` (handles `dateTime` and all-day `date` endpoints), and `TokenResponse`.

## Error handling

HTTP errors are mapped to named exceptions under `Foutraz\GoogleCalendar\Exceptions`:

| Status | Exception |
| --- | --- |
| 401 | `Unauthorized` |
| 404 | `ResourceNotFound` |
| 422 | `InvalidData` |
| 429 | `TooManyRequestsException` |
| other 4xx/5xx | `ActionFailed` |

## Testing

```bash
composer test
```
