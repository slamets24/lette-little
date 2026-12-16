<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://localhost/auth/google/callback',
        ]);
    }

    public function test_redirect_sends_guest_to_google(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')->once()->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get(route('auth.google'))->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_redirect_without_credentials_returns_to_login_with_friendly_error(): void
    {
        config(['services.google.client_id' => null]);

        $this->get(route('auth.google'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('google_error');
    }

    public function test_login_and_register_pages_hide_google_button_without_credentials(): void
    {
        config(['services.google.client_secret' => '']);

        $this->get(route('login'))->assertInertia(fn (Assert $page) => $page->where('googleEnabled', false));
        $this->get(route('register'))->assertInertia(fn (Assert $page) => $page->where('googleEnabled', false));
    }

    public function test_login_and_register_pages_show_google_button_with_credentials(): void
    {
        $this->get(route('login'))->assertInertia(fn (Assert $page) => $page->where('googleEnabled', true));
        $this->get(route('register'))->assertInertia(fn (Assert $page) => $page->where('googleEnabled', true));
    }

    public function test_callback_creates_new_verified_user_and_logs_in(): void
    {
        $this->mockGoogleUser($this->googleUser('g-123', 'Ayu Lestari', 'ayu@example.com'));

        $response = $this->get(route('auth.google.callback'));

        $user = User::where('email', 'ayu@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('orders.index', absolute: false));
        $this->assertSame('Ayu Lestari', $user->name);
        $this->assertSame('g-123', $user->google_id);
        $this->assertNotNull($user->email_verified_at);
        $this->assertNull($user->password);
    }

    public function test_callback_links_existing_form_account_without_duplicating(): void
    {
        $existing = User::factory()->create(['email' => 'ayu@example.com']);
        $this->mockGoogleUser($this->googleUser('g-123', 'Ayu Google', 'ayu@example.com'));

        $this->get(route('auth.google.callback'));

        $this->assertAuthenticatedAs($existing);
        $this->assertSame(1, User::where('email', 'ayu@example.com')->count());
        $this->assertSame('g-123', $existing->refresh()->google_id);
        $this->assertTrue($existing->password !== null);
    }

    public function test_returning_google_user_is_not_duplicated(): void
    {
        $this->mockGoogleUser($this->googleUser('g-123', 'Ayu', 'ayu@example.com'));
        $this->get(route('auth.google.callback'));
        $this->post(route('logout'));

        $this->get(route('auth.google.callback'));

        $this->assertSame(1, User::count());
        $this->assertAuthenticated();
    }

    public function test_linking_unverified_account_drops_password_and_verifies_email(): void
    {
        $existing = User::factory()->unverified()->create(['email' => 'ayu@example.com']);
        $this->mockGoogleUser($this->googleUser('g-123', 'Ayu', 'ayu@example.com'));

        $this->get(route('auth.google.callback'));

        $existing->refresh();
        $this->assertNotNull($existing->email_verified_at);
        $this->assertNull($existing->password);
    }

    public function test_admin_google_user_is_redirected_to_dashboard(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com']);
        $this->mockGoogleUser($this->googleUser('g-9', 'Admin', 'admin@example.com'));

        $this->get(route('auth.google.callback'))->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_user_with_two_factor_is_sent_to_challenge(): void
    {
        $user = User::factory()->withTwoFactor()->create(['email' => 'ayu@example.com']);
        $this->mockGoogleUser($this->googleUser('g-123', 'Ayu', 'ayu@example.com'));

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('two-factor.login'))
            ->assertSessionHas('login.id', $user->id);
        $this->assertGuest();
    }

    public function test_unverified_google_email_is_rejected(): void
    {
        $this->mockGoogleUser($this->googleUser('g-123', 'Ayu', 'ayu@example.com', emailVerified: false));

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('google_error');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_cancelled_consent_returns_to_login_with_friendly_message(): void
    {
        Socialite::shouldReceive('driver')->never();

        $this->get(route('auth.google.callback', ['error' => 'access_denied']))
            ->assertRedirect(route('login'))
            ->assertSessionHas('google_error');

        $this->assertGuest();
    }

    public function test_invalid_state_returns_to_login_without_signing_in(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andThrow(new InvalidStateException);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->get(route('auth.google.callback', ['state' => 'forged', 'code' => 'abc']))
            ->assertRedirect(route('login'))
            ->assertSessionHas('google_error');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_login_page_exposes_google_error(): void
    {
        $this->withSession(['google_error' => 'Try again'])
            ->get(route('login'))
            ->assertInertia(fn (Assert $page) => $page->where('googleError', 'Try again'));
    }

    public function test_google_only_account_cannot_log_in_with_a_password(): void
    {
        $user = User::factory()->create(['password' => null]);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);

        $this->assertGuest();
    }

    public function test_google_only_account_can_set_password_through_reset_flow(): void
    {
        $user = User::factory()->create(['password' => null]);
        $token = app('auth.password.broker')->createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasNoErrors();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'new-password-123']);
        $this->assertAuthenticatedAs($user);
    }

    private function googleUser(string $id, string $name, string $email, bool $emailVerified = true): SocialiteUser
    {
        $user = new SocialiteUser;
        $user->map(['id' => $id, 'name' => $name, 'email' => $email]);
        $user->user = ['email_verified' => $emailVerified];

        return $user;
    }

    private function mockGoogleUser(SocialiteUser $googleUser): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }
}
