<?php

namespace Tests\Feature;

use App\Models\AcfFieldValue;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    public function test_login_page_has_floating_label_markup_and_modern_elements(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('login-card', false);
        $response->assertDontSee('welcome-features', false);
        $response->assertSee('id="email"', false);
        $response->assertSee('id="password"', false);
        $response->assertSee('placeholder=" "', false);
        $response->assertSee('id="remember"', false);
        $response->assertSee('aria-controls="password"', false);

        $content = $response->getContent();
        $this->assertMatchesRegularExpression('/<input[^>]*id="email"[^>]*placeholder=" "/', $content);
        $this->assertMatchesRegularExpression('/<input[^>]*id="password"[^>]*placeholder=" "/', $content);
    }

    public function test_login_with_remember_me_saves_encrypted_credentials_cookie_and_prefills_after_logout(): void
    {
        $email = 'test@example.com';
        $password = 'TestPass123!';

        User::where('email', $email)->delete();

        $user = User::create([
            'name' => 'Login Test User',
            'display_name' => 'Login Test User',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'editor',
            'status' => 'active',
        ]);

        try {
            $loginResponse = $this->post(route('login.submit'), [
                'email' => $email,
                'password' => $password,
                'remember' => 'on',
            ]);

            $loginResponse->assertRedirect(route('admin.dashboard'));
            $loginResponse->assertCookie('sbf_saved_login');
            $this->assertAuthenticatedAs($user);

            $savedCookie = $loginResponse->getCookie('sbf_saved_login');
            $this->assertNotNull($savedCookie);

            $logoutResponse = $this->post(route('logout'));
            $logoutResponse->assertRedirect(route('login'));
            $this->assertGuest();

            $prefillResponse = $this->withCookie('sbf_saved_login', $savedCookie->getValue())
                ->get(route('login'));

            $prefillResponse->assertStatus(200);
            $prefillResponse->assertSee('value="' . $email . '"', false);
            $prefillResponse->assertSee('value="' . $password . '"', false);
            $this->assertMatchesRegularExpression(
                '/<input[^>]*id="remember"[^>]*checked/i',
                $prefillResponse->getContent()
            );
        } finally {
            $user->delete();
        }
    }

    public function test_login_without_remember_me_forgets_saved_credentials_cookie(): void
    {
        $email = 'forgetcookie@example.com';
        $password = 'TestPass123!';

        User::where('email', $email)->delete();

        $user = User::create([
            'name' => 'Forget Cookie User',
            'display_name' => 'Forget Cookie User',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'editor',
            'status' => 'active',
        ]);

        try {
            $response = $this->post(route('login.submit'), [
                'email' => $email,
                'password' => $password,
            ]);

            $response->assertRedirect(route('admin.dashboard'));
            $response->assertCookieExpired('sbf_saved_login');
            $this->assertAuthenticatedAs($user);
        } finally {
            $user->delete();
        }
    }

    public function test_invalid_saved_cookie_does_not_crash_login_page(): void
    {
        $response = $this->withCookie('sbf_saved_login', 'tampered-invalid-cookie-payload')
            ->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('id="email"', false);
        $response->assertSee('id="password"', false);
        $response->assertDontSee('value="test@example.com"', false);
    }

    public function test_authentication_options_page_renders_tabs_and_auth_fields(): void
    {
        $admin = User::where('role', 'superadmin')->first();
        $createdTempAdmin = false;

        if (! $admin) {
            $admin = User::create([
                'name' => 'Temp Superadmin',
                'display_name' => 'Temp Superadmin',
                'email' => 'temp_auth_admin_' . uniqid() . '@example.com',
                'password' => Hash::make('TestPass123!'),
                'role' => 'superadmin',
                'status' => 'active',
            ]);
            $createdTempAdmin = true;
        }

        try {
            $response = $this->actingAs($admin)->get(route('admin.options.index', ['slug' => 'authentication']));

            $response->assertStatus(200);

            $html = $response->getContent();
            preg_match_all('/<button[^>]*role="tab"[^>]*>(.*?)<\/button>/s', $html, $matches);
            $tabLabels = array_map(
                static fn (string $innerHtml): string => trim(preg_replace('/\s+/', ' ', strip_tags($innerHtml))),
                $matches[1] ?? []
            );

            foreach (['Login', 'Register', 'Forgot Password'] as $expectedTab) {
                $this->assertContains($expectedTab, $tabLabels, "Expected '{$expectedTab}' tab on /admin/options/authentication.");
            }

            $response->assertSee('acf[auth_login_title]', false);
            $response->assertSee('acf[auth_register_bg_image]', false);
            $response->assertSee('acf[auth_forgot_title]', false);
        } finally {
            if ($createdTempAdmin) {
                $admin->delete();
            }
        }
    }

    public function test_register_and_forgot_password_render_modern_markup_and_dynamic_auth_options(): void
    {
        $registerResponse = $this->get(route('register'));
        $registerResponse->assertStatus(200);
        $registerResponse->assertSee('backend/assets/css/admin-login.css', false);
        $registerResponse->assertSee('admin-login--reversed', false);
        $registerResponse->assertSee('placeholder=" "', false);

        $registerHtml = $registerResponse->getContent();
        $this->assertMatchesRegularExpression('/<input[^>]*id="name"[^>]*placeholder=" "/', $registerHtml);
        $this->assertMatchesRegularExpression('/<input[^>]*id="email"[^>]*placeholder=" "/', $registerHtml);
        $this->assertMatchesRegularExpression('/<input[^>]*id="password"[^>]*placeholder=" "/', $registerHtml);

        $forgotResponse = $this->get(route('password.request'));
        $forgotResponse->assertStatus(200);
        $forgotResponse->assertSee('backend/assets/css/admin-login.css', false);
        $forgotResponse->assertSee('placeholder=" "', false);
        $this->assertMatchesRegularExpression('/<input[^>]*id="email"[^>]*placeholder=" "/', $forgotResponse->getContent());

        $admin = User::where('role', 'superadmin')->first();
        $createdTempAdmin = false;

        if (! $admin) {
            $admin = User::create([
                'name' => 'Temp Superadmin',
                'display_name' => 'Temp Superadmin',
                'email' => 'temp_auth_options_' . uniqid() . '@example.com',
                'password' => Hash::make('TestPass123!'),
                'role' => 'superadmin',
                'status' => 'active',
            ]);
            $createdTempAdmin = true;
        }

        $optionKeys = [
            'auth_register_title',
            'auth_register_subtitle',
            'auth_register_welcome_badge',
            'auth_register_welcome_title',
            'auth_register_welcome_description',
            'auth_register_bg_image',
            'auth_forgot_title',
            'auth_forgot_subtitle',
            'auth_forgot_welcome_badge',
            'auth_forgot_welcome_title',
            'auth_forgot_welcome_description',
            'auth_forgot_bg_image',
        ];

        $originalValues = AcfFieldValue::where('entity_type', 'option')
            ->where('entity_id', 0)
            ->whereIn('field_name', $optionKeys)
            ->get()
            ->keyBy('field_name');

        try {
            $payload = [
                'auth_register_title' => 'Dynamic Register Heading',
                'auth_register_subtitle' => 'Dynamic Register Subheading',
                'auth_register_welcome_badge' => 'Dynamic Register Badge',
                'auth_register_welcome_title' => 'Welcome to Dynamic Register',
                'auth_register_welcome_description' => 'Dynamic Register Description Copy',
                'auth_register_bg_image' => 'uploads/dynamic-register-bg.jpg',
                'auth_forgot_title' => 'Dynamic Forgot Heading',
                'auth_forgot_subtitle' => 'Dynamic Forgot Subheading',
                'auth_forgot_welcome_badge' => 'Dynamic Forgot Badge',
                'auth_forgot_welcome_title' => 'Dynamic Forgot Welcome Title',
                'auth_forgot_welcome_description' => 'Dynamic Forgot Description Copy',
                'auth_forgot_bg_image' => 'uploads/dynamic-forgot-bg.jpg',
            ];

            $saveResponse = $this->actingAs($admin)->post(route('admin.options.update', ['slug' => 'authentication']), [
                'acf' => $payload,
                'acf_present' => array_keys($payload),
            ]);

            $saveResponse->assertRedirect(route('admin.options.index', ['slug' => 'authentication']));
            $saveResponse->assertSessionHas('success');

            $this->post(route('logout'));

            $updatedRegister = $this->get(route('register'));
            $updatedRegister->assertStatus(200);
            $updatedRegister->assertSee('Dynamic Register Heading');
            $updatedRegister->assertSee('Dynamic Register Subheading');
            $updatedRegister->assertSee('Dynamic Register Badge');
            $updatedRegister->assertSee('Dynamic Register');
            $updatedRegister->assertSee('Dynamic Register Description Copy');
            $updatedRegister->assertSee('has-bg-image', false);
            $updatedRegister->assertSee('uploads/dynamic-register-bg.jpg', false);

            $updatedForgot = $this->get(route('password.request'));
            $updatedForgot->assertStatus(200);
            $updatedForgot->assertSee('Dynamic Forgot Heading');
            $updatedForgot->assertSee('Dynamic Forgot Subheading');
            $updatedForgot->assertSee('Dynamic Forgot Badge');
            $updatedForgot->assertSee('Dynamic Forgot Welcome Title');
            $updatedForgot->assertSee('Dynamic Forgot Description Copy');
            $updatedForgot->assertSee('has-bg-image', false);
            $updatedForgot->assertSee('uploads/dynamic-forgot-bg.jpg', false);
        } finally {
            foreach ($optionKeys as $key) {
                $existing = $originalValues->get($key);
                if ($existing) {
                    AcfFieldValue::updateOrCreate(
                        [
                            'entity_type' => 'option',
                            'entity_id' => 0,
                            'field_name' => $key,
                        ],
                        [
                            'field_id' => $existing->field_id,
                            'value' => $existing->value,
                        ]
                    );
                } else {
                    AcfFieldValue::where('entity_type', 'option')
                        ->where('entity_id', 0)
                        ->where('field_name', $key)
                        ->delete();
                }
            }

            if ($createdTempAdmin) {
                $admin->delete();
            }
        }
    }
}
