<?php

declare(strict_types=1);

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

final class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private const string REGISTER = <<<'GRAPHQL'
        mutation Register($input: RegisterInput!) {
            register(input: $input) { id name email }
        }
        GRAPHQL;

    private const string LOGIN = <<<'GRAPHQL'
        mutation Login($input: LoginInput!) {
            login(input: $input) { id name email }
        }
        GRAPHQL;

    /**
     * Send a GraphQL request the way the first-party SPA does.
     */
    private function sendGraphQL(string $query, array $variables = []): TestResponse
    {
        return $this->postJson(
            '/graphql',
            ['query' => $query, 'variables' => $variables],
            ['Origin' => config('app.url')],
        );
    }

    /**
     * A new user can register and is signed in.
     */
    public function test_user_can_register(): void
    {
        $response = $this->sendGraphQL(self::REGISTER, [
            'input' => ['name' => 'Jane Doe', 'email' => 'jane@example.com', 'password' => 'secret-pass'],
        ]);

        $response->assertOk()->assertJsonPath('data.register.email', 'jane@example.com');
        $this->assertDatabaseHas('users', ['email' => 'jane@example.com']);
        $this->assertAuthenticated();
    }

    /**
     * Registration rejects a taken email and a short password.
     */
    public function test_registration_validates_input(): void
    {
        User::factory()->create(['email' => 'jane@example.com']);

        $response = $this->sendGraphQL(self::REGISTER, [
            'input' => ['name' => 'Jane', 'email' => 'jane@example.com', 'password' => 'short'],
        ]);

        $response->assertOk()->assertJsonStructure(['errors' => [['message', 'extensions' => ['validation']]]]);
        $this->assertGuest();
    }

    /**
     * A user can log in with valid credentials.
     */
    public function test_user_can_log_in(): void
    {
        $user = User::factory()->create(['email' => 'jane@example.com', 'password' => 'password123']);

        $response = $this->sendGraphQL(self::LOGIN, [
            'input' => ['email' => 'jane@example.com', 'password' => 'password123'],
        ]);

        $response->assertOk()->assertJsonPath('data.login.id', (string) $user->id);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Login fails with a wrong password.
     */
    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'jane@example.com', 'password' => 'password123']);

        $response = $this->sendGraphQL(self::LOGIN, [
            'input' => ['email' => 'jane@example.com', 'password' => 'wrong-password'],
        ]);

        $response->assertOk()->assertJsonPath('errors.0.message', 'These credentials do not match our records.');
        $this->assertGuest();
    }

    /**
     * The me query returns the signed-in user.
     */
    public function test_me_returns_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->sendGraphQL('{ me { id email } }')
            ->assertOk()
            ->assertJsonPath('data.me.email', $user->email);
    }

    /**
     * The me query returns null for guests.
     */
    public function test_me_returns_null_for_guest(): void
    {
        $this->sendGraphQL('{ me { id email } }')
            ->assertOk()
            ->assertJsonPath('data.me', null);
    }

    /**
     * A signed-in user can log out.
     */
    public function test_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create());

        $this->sendGraphQL('mutation { logout }')
            ->assertOk()
            ->assertJsonPath('data.logout', true);

        $this->assertGuest('web');
    }

    /**
     * Logging out as a guest is rejected.
     */
    public function test_logout_requires_authentication(): void
    {
        $this->sendGraphQL('mutation { logout }')
            ->assertOk()
            ->assertJsonPath('data', null);
    }
}