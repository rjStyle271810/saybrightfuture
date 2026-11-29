<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsAndAdminTest extends TestCase
{
    /**
     * Test all public routes return 200 OK.
     */
    public function test_all_public_frontend_routes_render(): void
    {
        $routes = [
            '/',
            '/about',
            '/services/accommodation-support',
            '/services/cleaning',
            '/our-approach',
            '/faqs',
            '/contact',
            '/privacy',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
            $response->assertSee('Sayo Bright Future');
        }
    }

    /**
     * Test enquiry submission via API.
     */
    public function test_submitting_enquiry_stores_in_database(): void
    {
        $payload = [
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '0412 345 678',
            'service' => 'accommodation',
            'message' => 'Looking for accommodation support for my sister in Caroline Springs.',
        ];

        $response = $this->postJson('/api/enquiries', $payload);

        $response->assertStatus(201);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('inquiries', [
            'email' => 'jane.smith@example.com',
            'service' => 'accommodation',
            'status' => 'new',
        ]);
    }

    /**
     * Test admin login page has frontend logo and branding.
     */
    public function test_admin_login_page_renders_with_logo(): void
    {
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
        $response->assertSee('Sayo Bright Future');
        $response->assertSee('brand-mark');
    }

    /**
     * Test unauthenticated access to admin redirects to login.
     */
    public function test_unauthenticated_user_cannot_access_admin(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }

    /**
     * Test superadmin can access admin dashboard and modules.
     */
    public function test_superadmin_can_access_dashboard_and_modules(): void
    {
        $superadmin = User::where('role', 'superadmin')->first();

        $this->actingAs($superadmin);

        $response = $this->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Overview');
        $response->assertSee('Inquiry activity');
        $response->assertSee('Weekly inquiry totals');
        $response->assertSee('<span>ACF</span>', false);
        $response->assertSee('<span>Leads</span>', false);
        $response->assertDontSee('WordPress');
        $response->assertSee(asset('backend/assets/images/sayo.svg'));
        $response->assertSee('brand-mark');

        $this->get('/admin/inquiries')->assertStatus(200);
        $this->get('/admin/pages')->assertStatus(200);
        $this->get('/admin/services')->assertStatus(200);
        $this->get('/admin/faqs')->assertStatus(200);
        $this->get('/admin/settings')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
    }

    /**
     * Test subscriber without admin permissions cannot access admin.
     */
    public function test_subscriber_denied_access_to_admin(): void
    {
        $subscriber = User::where('role', 'subscriber')->first() ?? User::factory()->make([
            'role' => 'subscriber',
            'status' => 'active',
        ]);

        $this->actingAs($subscriber);

        $response = $this->get('/admin');
        $response->assertRedirect('/admin/login');
    }
}
