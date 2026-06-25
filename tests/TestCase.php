<?php

namespace Foutraz\GoogleCalendar\Tests;

use Foutraz\GoogleCalendar\GoogleCalendarManager;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * @var array<int, array<string, mixed>>
     */
    protected array $history = [];

    /**
     * Builds a GoogleCalendarManager whose Guzzle client replays the queued responses.
     *
     * @param  array<int, Response>  $responses
     */
    protected function managerWithResponses(array $responses): GoogleCalendarManager
    {
        $mock = new MockHandler($responses);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($this->history));

        $client = new Client([
            'handler' => $stack,
            'http_errors' => false,
            'base_uri' => 'https://www.googleapis.com/calendar/v3/',
        ]);

        return new GoogleCalendarManager(
            'https://www.googleapis.com/calendar/v3',
            'access-token',
            'client-id',
            'client-secret',
            'https://example.test/callback',
            $client,
        );
    }

    /**
     * Builds a JSON-bodied Guzzle response.
     *
     * @param  array<mixed>  $body
     */
    protected function jsonResponse(int $status, array $body): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], (string) json_encode($body));
    }

    protected function lastRequestUri(): string
    {
        $request = end($this->history)['request'];

        return (string) $request->getUri();
    }

    protected function lastRequestContentType(): string
    {
        $request = end($this->history)['request'];

        return $request->getHeaderLine('Content-Type');
    }

    /**
     * Parses the last request body as a query string.
     *
     * @return array<string, string>
     */
    protected function lastRequestForm(): array
    {
        $request = end($this->history)['request'];

        parse_str((string) $request->getBody(), $form);

        return $form;
    }
}
