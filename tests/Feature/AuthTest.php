<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get(route('data-user.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_login_using_seeded_credentials_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Urban Access');

        $this->post(route('login'), [
            'email' => 'admin@urbanaccess.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'admin@urbanaccess.id',
            'password' => 'password',
        ])->assertRedirect(route('data-user.index'));

        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
