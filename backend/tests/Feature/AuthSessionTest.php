<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSessionTest extends TestCase
{
    use RefreshDatabase;

    private const ORIGIN = 'http://localhost:5173';

    private function registerPayload(string $email): array
    {
        return [
            'name' => 'Session Tester',
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];
    }

    public function test_register_without_origin_does_not_crash(): void
    {
        $response = $this->postJson('/api/register', $this->registerPayload('no-origin@example.com'));

        $response->assertStatus(201);
        $response->assertJson(['message' => 'Registration successful']);

        $this->assertDatabaseHas('users', ['email' => 'no-origin@example.com']);
    }

    public function test_register_from_stateful_origin_starts_session_and_me_works(): void
    {
        $this->withHeader('Origin', self::ORIGIN)
            ->withHeader('Referer', self::ORIGIN.'/');

        $registerResponse = $this->postJson('/api/register', $this->registerPayload('stateful@example.com'));

        $registerResponse->assertStatus(201);

        $sessionName = config('session.cookie');

        $sessionValue = null;

        foreach ($registerResponse->baseResponse->headers->getCookies() as $cookie) {
            if ($cookie->getName() === $sessionName) {
                $sessionValue = $cookie->getValue();
            }
        }

        $this->assertNotNull($sessionValue, 'Expected the register response to set a session cookie.');

        $meResponse = $this->withUnencryptedCookies([$sessionName => $sessionValue])
            ->getJson('/api/me');

        $meResponse->assertOk();
        $meResponse->assertJsonPath('user.email', 'stateful@example.com');
    }

    public function test_logout_without_session_returns_ok(): void
    {
        $this->postJson('/api/logout')
            ->assertOk()
            ->assertJson(['message' => 'Logout successful']);
    }

    public function test_me_without_session_returns_401(): void
    {
        $response = $this->getJson('/api/me');

        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated']);
    }
}
