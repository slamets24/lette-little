<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered()
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_new_users_can_register()
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'is_admin' => true,
            'is_super_admin' => true,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('orders.index', absolute: false));

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();

        $this->assertFalse($user->is_admin);
        $this->assertFalse($user->is_super_admin);
    }

    public function test_registration_screen_shares_password_rules_with_the_form()
    {
        $this->get(route('register'))->assertInertia(
            fn (Assert $page) => $page
                ->component('auth/Register')
                ->has('passwordRules')
        );
    }

    public function test_registration_rejects_invalid_input()
    {
        $this->post(route('register.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'password',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_registration_rejects_an_email_that_is_already_taken()
    {
        $existing = User::factory()->create();

        $this->post(route('register.store'), [
            'name' => 'Another User',
            'email' => $existing->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_users_cannot_open_the_registration_screen()
    {
        $this->actingAs(User::factory()->create())
            ->get(route('register'))
            ->assertRedirect();
    }
}
