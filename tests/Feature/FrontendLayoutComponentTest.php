<?php

namespace Tests\Feature;

use App\Models\AcfFieldValue;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FrontendLayoutComponentTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Test that all frontend pages use dynamic PHP Blade header and footer components.
     */
    public function test_frontend_pages_render_via_dynamic_blade_components(): void
    {
        $routes = [
            'home',
            'about',
            'services.accommodation',
            'services.cleaning',
            'approach',
            'faqs',
            'contact',
            'privacy',
            'blog.index',
        ];

        foreach ($routes as $route) {
            $response = $this->get(route($route));
            $response->assertStatus(200);

            // Assert Header component output is present
            $response->assertSee('site-header');
            $response->assertSee('Sayo Bright Future');
            $response->assertSee('Get in Touch');

            // Assert Footer component output is present
            $response->assertSee('site-footer');
            $response->assertSee('Privacy Policy');
            $response->assertSee('Staff Portal');
        }
    }

    public function test_global_options_wire_into_header_footer_and_seo_layout(): void
    {
        $options = [
            'header_logo' => 'assets/custom-logo.png',
            'header_announcement_bar' => 'Now accepting new NDIS participants',
            'header_cta_button' => [
                'title' => 'Book Assessment',
                'url' => 'https://example.com/book',
                'target' => '_blank',
            ],
            'company_information' => [
                'email_address' => 'hello@customsayo.com.au',
                'phone_number' => '0411 222 333',
                'office_address' => '99 Test Street, Melbourne VIC',
                'abn' => '11 222 333 444',
                'acn' => '222 333 444',
                'footer_tagline' => 'Custom Care Tagline',
                'footer_intro' => 'Custom footer intro text.',
                'footer_copyright' => 'Custom rights reserved.',
            ],
            'social_follow' => [
                [
                    'links' => ['title' => 'Facebook', 'url' => 'https://facebook.com/sayo', 'target' => '_blank'],
                    'icon' => 'fa-brands fa-facebook-f',
                ],
            ],
            'site_favicon' => 'assets/custom-favicon.png',
            'default_meta_title' => 'Default Global SEO Title',
            'default_meta_description' => 'Default Global SEO Description',
            'default_og_image' => 'assets/default-og.jpg',
            'default_twitter_card' => 'summary',
        ];

        foreach ($options as $fieldName => $value) {
            AcfFieldValue::updateOrCreate(
                [
                    'entity_type' => 'option',
                    'entity_id' => 0,
                    'field_name' => $fieldName,
                ],
                [
                    'value' => is_array($value) ? json_encode($value) : $value,
                ]
            );
        }

        $response = $this->get(route('blog.index'));
        $response->assertStatus(200);
        $response->assertSee('Now accepting new NDIS participants');
        $response->assertSee('assets/custom-logo.png', false);
        $response->assertSee('Book Assessment');
        $response->assertSee('https://example.com/book', false);
        $response->assertSee('0411 222 333');
        $response->assertSee('hello@customsayo.com.au');
        $response->assertSee('99 Test Street, Melbourne VIC');
        $response->assertSee('11 222 333 444');
        $response->assertSee('Custom Care Tagline');
        $response->assertSee('Custom footer intro text.');
        $response->assertSee('Custom rights reserved.');
        $response->assertSee('https://facebook.com/sayo', false);
        $response->assertSee('fa-brands fa-facebook-f', false);
        $response->assertSee('assets/custom-favicon.png', false);
        $response->assertSee('<meta name="twitter:card" content="summary">', false);
        $response->assertSee('assets/default-og.jpg', false);
    }

    public function test_seo_and_function_settings_render_in_exact_frontend_positions(): void
    {
        $options = [
            'search_console' => '<meta name="google-site-verification" content="test-verify-123">',
            'head_script' => '<!-- HEAD_SCRIPT_TEST -->',
            'body_script' => '<!-- BODY_SCRIPT_TEST -->',
            'custom_css' => 'body { --custom-test: 1; }',
            'custom_javascript' => 'console.log("custom_js_ready");',
        ];

        foreach ($options as $fieldName => $value) {
            AcfFieldValue::updateOrCreate(
                ['entity_type' => 'option', 'entity_id' => 0, 'field_name' => $fieldName],
                ['value' => $value]
            );
        }

        $res = $this->get(route('home'));
        $res->assertStatus(200);
        $html = $res->getContent();

        $headEndPos = strpos($html, '</head>');
        $bodyStartPos = strpos($html, '<body>');
        $bodyEndPos = strpos($html, '</body>');

        $this->assertNotFalse($headEndPos);
        $this->assertNotFalse($bodyStartPos);
        $this->assertNotFalse($bodyEndPos);

        // search_console, head_script, and <style>custom_css</style> inside <head>
        $this->assertLessThan($headEndPos, strpos($html, 'test-verify-123'));
        $this->assertLessThan($headEndPos, strpos($html, '<!-- HEAD_SCRIPT_TEST -->'));
        $this->assertLessThan($headEndPos, strpos($html, '<style>body { --custom-test: 1; }</style>'));

        // body_script right after <body>
        $bodyScriptPos = strpos($html, '<!-- BODY_SCRIPT_TEST -->');
        $this->assertGreaterThan($bodyStartPos, $bodyScriptPos);
        $this->assertLessThan(strpos($html, '<header'), $bodyScriptPos);

        // custom_javascript inside DOMContentLoaded before </body>
        $jsPos = strpos($html, 'console.log("custom_js_ready");');
        $this->assertGreaterThan($bodyStartPos, $jsPos);
        $this->assertLessThan($bodyEndPos, $jsPos);
        $this->assertStringContainsString('document.addEventListener(\'DOMContentLoaded\', function()', $html);
    }
}
