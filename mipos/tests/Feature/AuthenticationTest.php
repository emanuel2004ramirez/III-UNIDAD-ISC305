<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_login_requires_valid_credentials_and_logout_ends_the_session(): void
    {
        $user = User::factory()->create();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_api_issues_and_revokes_only_the_current_token(): void
    {
        $user = User::factory()->create();
        $otherToken = $user->createToken('otro')->accessToken;
        $this->get('/api/me')->assertUnauthorized()->assertJsonStructure(['message']);

        $response = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()->assertJsonPath('token_type', 'Bearer')->assertJsonStructure(['token', 'expires_at']);
        $headers = ['Authorization' => 'Bearer '.$response->json('token')];

        $this->getJson('/api/me', $headers)->assertOk()
            ->assertExactJson(['id' => $user->id, 'name' => $user->name, 'email' => $user->email]);

        $this->app['auth']->forgetGuards();
        $this->postJson('/api/logout', [], $headers)->assertNoContent();
        $this->assertDatabaseCount('personal_access_tokens', 1);
        $this->assertModelExists($otherToken);

        $this->app['auth']->forgetGuards();
        $this->getJson('/api/me', $headers)->assertUnauthorized();
    }

    public function test_api_login_limits_repeated_attempts(): void
    {
        $credentials = ['email' => 'prueba@example.com', 'password' => 'incorrecta'];
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->postJson('/api/login', $credentials)->assertUnprocessable();
        }

        $this->postJson('/api/login', $credentials)->assertTooManyRequests();
    }
}
