<?php

namespace Foutraz\GoogleCalendar\Tests\Feature\Actions;

use Foutraz\GoogleCalendar\Dto\TokenResponse;
use Foutraz\GoogleCalendar\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ManagesAuthenticationTest extends TestCase
{
    #[Test]
    public function it_builds_the_authorize_url_with_default_scope(): void
    {
        $manager = $this->managerWithResponses([]);

        $url = $manager->auth()->authorizeUrl();

        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth?', $url);
        $this->assertStringContainsString('client_id=client-id', $url);
        $this->assertStringContainsString('access_type=offline', $url);
        $this->assertStringContainsString('prompt=consent', $url);
        $this->assertStringContainsString('scope=https%3A%2F%2Fwww.googleapis.com%2Fauth%2Fcalendar.readonly', $url);
    }

    #[Test]
    public function it_allows_overriding_the_scopes(): void
    {
        $manager = $this->managerWithResponses([]);

        $url = $manager->auth()->authorizeUrl([
            'https://www.googleapis.com/auth/calendar',
            'https://www.googleapis.com/auth/calendar.events',
        ]);

        $this->assertStringContainsString('calendar.events', $url);
        $this->assertStringContainsString('auth%2Fcalendar+https', $url);
    }

    #[Test]
    public function it_exchanges_a_code_for_a_token_response(): void
    {
        $manager = $this->managerWithResponses([
            $this->jsonResponse(200, [
                'access_token' => 'ya29.access',
                'refresh_token' => '1//refresh',
                'expires_in' => 3599,
                'token_type' => 'Bearer',
                'scope' => 'https://www.googleapis.com/auth/calendar.readonly',
            ]),
        ]);

        $token = $manager->auth()->exchangeToken('the-code');

        $this->assertInstanceOf(TokenResponse::class, $token);
        $this->assertSame('ya29.access', $token->accessToken);
        $this->assertSame('1//refresh', $token->refreshToken);
        $this->assertSame('https://oauth2.googleapis.com/token', $this->lastRequestUri());
        $this->assertSame('application/x-www-form-urlencoded', $this->lastRequestContentType());

        $form = $this->lastRequestForm();
        $this->assertSame('client-id', $form['client_id']);
        $this->assertSame('client-secret', $form['client_secret']);
        $this->assertSame('the-code', $form['code']);
        $this->assertSame('https://example.test/callback', $form['redirect_uri']);
        $this->assertSame('authorization_code', $form['grant_type']);
    }

    #[Test]
    public function it_refreshes_a_token(): void
    {
        $manager = $this->managerWithResponses([
            $this->jsonResponse(200, [
                'access_token' => 'ya29.new',
                'expires_in' => 3599,
                'token_type' => 'Bearer',
                'scope' => 'https://www.googleapis.com/auth/calendar.readonly',
            ]),
        ]);

        $token = $manager->auth()->refreshToken('1//refresh');

        $this->assertSame('ya29.new', $token->accessToken);
        $this->assertNull($token->refreshToken);
        $this->assertSame('https://oauth2.googleapis.com/token', $this->lastRequestUri());
        $this->assertSame('application/x-www-form-urlencoded', $this->lastRequestContentType());

        $form = $this->lastRequestForm();
        $this->assertSame('refresh_token', $form['grant_type']);
        $this->assertSame('1//refresh', $form['refresh_token']);
    }
}
