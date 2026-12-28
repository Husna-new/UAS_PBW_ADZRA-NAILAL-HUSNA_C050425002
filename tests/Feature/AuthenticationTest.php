<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_for_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk Administrator Portal')
            ->assertDontSee('Daftar Akun Baru');
    }

    public function test_authenticated_user_cannot_open_login_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_guests_are_redirected_to_login_when_accessing_admin_area(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.users.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@poliban.test',
        ]);

        $this->post(route('login.store'), [
            'email' => 'admin@poliban.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('admin.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_editor_can_login(): void
    {
        $editor = User::factory()->editor()->create([
            'email' => 'editor@poliban.test',
        ]);

        $this->post(route('login.store'), [
            'email' => 'editor@poliban.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@poliban.test',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@poliban.test',
                'password' => 'salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@poliban.test',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))
                ->post(route('login.store'), [
                    'email' => 'admin@poliban.test',
                    'password' => 'salah',
                ])
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => 'admin@poliban.test',
            'password' => 'password',
        ])->assertStatus(429);

        $this->assertGuest();
    }

    public function test_successful_login_clears_failed_attempt_counter(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@poliban.test',
        ]);

        for ($i = 0; $i < 4; $i++) {
            $this->post(route('login.store'), [
                'email' => 'admin@poliban.test',
                'password' => 'salah',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), [
            'email' => 'admin@poliban.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_there_is_no_public_registration_route(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }
}
