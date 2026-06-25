<?php

namespace Foutraz\GoogleCalendar\Tests\Unit\Dto;

use Foutraz\GoogleCalendar\Dto\TokenResponse;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TokenResponseTest extends TestCase
{
    #[Test]
    public function it_maps_a_full_token_payload(): void
    {
        $before = time();

        $token = TokenResponse::fromArray([
            'access_token' => 'ya29.access',
            'refresh_token' => '1//refresh',
            'expires_in' => 3599,
            'token_type' => 'Bearer',
            'scope' => 'https://www.googleapis.com/auth/calendar.readonly',
        ]);

        $this->assertSame('ya29.access', $token->accessToken);
        $this->assertSame('1//refresh', $token->refreshToken);
        $this->assertSame(3599, $token->expiresIn);
        $this->assertGreaterThanOrEqual($before + 3599, $token->expiresAt);
        $this->assertSame('Bearer', $token->tokenType);
        $this->assertSame('https://www.googleapis.com/auth/calendar.readonly', $token->scope);
    }

    #[Test]
    public function it_defaults_optional_fields_to_null(): void
    {
        $token = TokenResponse::fromArray([
            'access_token' => 'ya29.access',
            'expires_in' => 3599,
        ]);

        $this->assertNull($token->refreshToken);
        $this->assertNull($token->scope);
        $this->assertSame('Bearer', $token->tokenType);
    }
}
