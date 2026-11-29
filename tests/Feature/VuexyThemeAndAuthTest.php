<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VuexyThemeAndAuthTest extends TestCase
{
    public function test_documentation_screen_renders_for_superadmin(): void
    {
        $superadmin = User::where('role', 'superadmin')->first();
        $response = $this->actingAs($superadmin)->get(route('admin.documentation'));

        $response->assertStatus(200);
        $response->assertSee('Rapidly build stunning Web Apps with Sayo Bright Future');
        $response->assertSee('Quick Start');
        $response->assertSee('ACF');
    }

    public function test_auth_login_renders_branded_split_layout(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Welcome to');
        $response->assertSee(asset('backend/assets/images/sayo.svg'));
        $response->assertSee(asset('backend/assets/css/admin-login.css'));
        $response->assertSee(route('login.submit'));
        $response->assertSee(route('register'));
        $response->assertSee(route('password.request'));
        $response->assertSee('aria-controls="password"', false);
    }

    public function test_auth_register_renders_and_allows_registration(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Adventure starts here');

        $regResponse = $this->post(route('register.submit'), [
            'name' => 'Vuexy Tester',
            'email' => 'vuexytest' . time() . '@example.com',
            'password' => 'Password123!',
            'terms' => 'on',
        ]);

        $regResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_auth_forgot_password_renders_and_accepts_submission(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertStatus(200);
        $response->assertSee('Forgot Password?');
        $response->assertSee('Send Reset Link');

        $postResponse = $this->post(route('password.email'), [
            'email' => 'superadmin@saybrightfuture.test',
        ]);

        $postResponse->assertSessionHas('status');
    }

    public function test_admin_topbar_renders_notification_dropdown(): void
    {
        $superadmin = User::where('role', 'superadmin')->first();
        $response = $this->actingAs($superadmin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('vuexy-notification-dropdown');
        $response->assertSee('View all notifications');
        $response->assertSee('Documentation');
    }
}
