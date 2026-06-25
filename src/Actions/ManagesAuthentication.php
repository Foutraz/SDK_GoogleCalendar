<?php

namespace Foutraz\GoogleCalendar\Actions;

use Foutraz\GoogleCalendar\Dto\TokenResponse;
use Foutraz\GoogleCalendar\Exceptions\ActionFailed;
use Foutraz\GoogleCalendar\Exceptions\InvalidData;
use Foutraz\GoogleCalendar\Exceptions\ResourceNotFound;
use Foutraz\GoogleCalendar\Exceptions\TooManyRequestsException;
use Foutraz\GoogleCalendar\Exceptions\Unauthorized;
use Foutraz\GoogleCalendar\GoogleCalendarManager;
use GuzzleHttp\Exception\GuzzleException;

class ManagesAuthentication extends GoogleCalendarManager
{
    /**
     * @param  array<int, string>  $scopes
     */
    public function authorizeUrl(array $scopes = ['https://www.googleapis.com/auth/calendar.readonly']): string
    {
        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'response_type' => 'code',
            'access_type' => 'offline',
            'prompt' => 'consent',
            'scope' => implode(' ', $scopes),
        ]);
    }

    /**
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function exchangeToken(string $code): TokenResponse
    {
        return TokenResponse::fromArray($this->postForm('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'code' => $code,
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code',
        ]));
    }

    /**
     * @throws ActionFailed
     * @throws GuzzleException
     * @throws InvalidData
     * @throws ResourceNotFound
     * @throws TooManyRequestsException
     * @throws Unauthorized
     */
    public function refreshToken(string $refreshToken): TokenResponse
    {
        return TokenResponse::fromArray($this->postForm('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
        ]));
    }
}
