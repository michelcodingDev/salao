<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_after_login_redirect_defaults_to_dashboard(): void
    {
        $this->assertSame('/dashboard', config('tyro-login.redirects.after_login'));
    }

    public function test_login_page_renders_logo_for_both_themes(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('class="logo-light"', false);
        $response->assertSee('class="logo-dark"', false);
        $response->assertSee('/images/logo-vila-renata.webp');
    }

    public function test_successful_login_redirects_to_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'editor@salao.com',
            'password' => 'admin123456',
        ]);

        $this->get('/login')->assertOk();

        $response = $this->post(route('tyro-login.login.submit'), [
            '_token' => csrf_token(),
            'email' => 'editor@salao.com',
            'password' => 'admin123456',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }
}
