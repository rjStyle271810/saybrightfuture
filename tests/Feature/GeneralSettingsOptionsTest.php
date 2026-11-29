<?php

namespace Tests\Feature;

use App\Models\AcfFieldValue;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GeneralSettingsOptionsTest extends TestCase
{
    use DatabaseTransactions;

    protected function getSuperadmin(): User
    {
        return User::where('role', 'superadmin')->first() ?? User::factory()->create([
            'role' => 'superadmin',
            'email' => 'options_admin_' . uniqid() . '@example.com',
        ]);
    }

    public function test_admin_options_renders_company_information_with_seeded_values(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        $response = $this->get(route('admin.options.index'));
        $response->assertStatus(200);

        // Nested tabs inside company_information group
        $response->assertSee('acf[company_information][email_address]', false);
        $response->assertSee('acf[company_information][google_map_embed]', false);
        $response->assertSee('acf[company_information][footer_tagline]', false);

        // Seeded default values
        $response->assertSee('info@sayobrightfuture.com.au');
        $response->assertSee('0402 933 561');
        $response->assertSee('95 688 625 845');
        $response->assertSee('688 625 845');
    }

    public function test_admin_options_renders_tabs_without_count_badges_and_includes_tab_persistence_js(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        $response = $this->get(route('admin.options.index'));
        $response->assertStatus(200);

        $html = $response->getContent();
        preg_match_all('/<button[^>]*role="tab"[^>]*>(.*?)<\/button>/s', $html, $matches);
        $tabButtons = $matches[1] ?? [];

        $this->assertNotEmpty($tabButtons, 'Expected ACF tab buttons to be rendered on /admin/options.');

        $tabLabels = array_map(
            static fn (string $innerHtml): string => trim(preg_replace('/\s+/', ' ', strip_tags($innerHtml))),
            $tabButtons
        );

        foreach (['Header', 'Information', 'Social', 'Info', 'Map', 'Footer'] as $expectedTab) {
            $this->assertContains($expectedTab, $tabLabels, "Expected tab '{$expectedTab}' without a count badge.");
        }

        foreach ($tabButtons as $innerHtml) {
            $this->assertDoesNotMatchRegularExpression(
                '/<span\b[^>]*class="[^"]*\bbadge\b/i',
                $innerHtml,
                'ACF tab buttons must not render count badge spans beside the tab text.'
            );
        }

        $response->assertSee('sessionStorage', false);
        $response->assertSee('acf_last_path', false);
        $response->assertSee('acf_active_tabs:', false);
    }

    public function test_saving_admin_options_persists_all_company_information_subfields(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        $updatedCompanyInfo = [
            'email_address' => 'updated@sayobrightfuture.com.au',
            'phone_number' => '0499 888 777',
            'address' => '100 Updated St, Melbourne VIC 3000',
            'office_address' => 'Suite 5, 100 Updated St, Melbourne VIC 3000',
            'abn' => '12 345 678 901',
            'acn' => '345 678 901',
            'google_map_embed' => '<iframe src="https://maps.google.com/test"></iframe>',
            'footer_tagline' => 'Updated Tagline For Living',
            'footer_intro' => 'Updated footer intro paragraph.',
            'footer_copyright' => '© 2026 Updated Sayo Bright Future.',
        ];

        $response = $this->post(route('admin.options.update'), [
            'acf' => [
                'company_information' => $updatedCompanyInfo,
            ],
            'acf_present' => ['company_information'],
        ]);

        $response->assertRedirect(route('admin.options.index'));
        $response->assertSessionHas('success');

        $record = AcfFieldValue::where('entity_type', 'option')
            ->where('entity_id', 0)
            ->where('field_name', 'company_information')
            ->first();

        $this->assertNotNull($record);
        $saved = $record->formatted_value;
        $this->assertIsArray($saved);

        foreach ($updatedCompanyInfo as $key => $expectedValue) {
            $this->assertArrayHasKey($key, $saved, "Missing company_information subfield: {$key}");
            $this->assertSame($expectedValue, $saved[$key], "Mismatch for company_information subfield: {$key}");
        }
    }

    public function test_frontend_home_renders_saved_company_information_and_no_hardcoded_fallbacks_when_empty(): void
    {
        $customInfo = [
            'email_address' => 'custom-care@sayobrightfuture.com.au',
            'phone_number' => '0488 111 222',
            'address' => '22 Custom Lane, Geelong VIC 3220',
            'office_address' => '22 Custom Lane, Geelong VIC 3220',
            'abn' => '99 111 222 333',
            'acn' => '111 222 333',
            'google_map_embed' => '',
            'footer_tagline' => 'Custom Tagline Text',
            'footer_intro' => 'Custom Footer Intro Text',
            'footer_copyright' => 'Custom Copyright 2026',
        ];

        AcfFieldValue::updateOrCreate(
            ['entity_type' => 'option', 'entity_id' => 0, 'field_name' => 'company_information'],
            ['value' => json_encode($customInfo, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]
        );

        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('0488 111 222');
        $response->assertSee('custom-care@sayobrightfuture.com.au');
        $response->assertSee('22 Custom Lane, Geelong VIC 3220');
        $response->assertSee('99 111 222 333');
        $response->assertSee('111 222 333');
        $response->assertSee('Custom Tagline Text');
        $response->assertSee('Custom Footer Intro Text');
        $response->assertSee('Custom Copyright 2026');

        // When fields are empty, hardcoded fallback values must NOT appear
        $emptyInfo = [
            'email_address' => '',
            'phone_number' => '',
            'address' => '',
            'office_address' => '',
            'abn' => '',
            'acn' => '',
            'google_map_embed' => '',
            'footer_tagline' => '',
            'footer_intro' => '',
            'footer_copyright' => '',
        ];

        AcfFieldValue::updateOrCreate(
            ['entity_type' => 'option', 'entity_id' => 0, 'field_name' => 'company_information'],
            ['value' => json_encode($emptyInfo, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)]
        );

        // Also clear legacy Setting keys if present so only fallback behavior is tested
        Setting::whereIn('key', [
            'primary_phone_number',
            'primary_support_email',
            'footer_copyright_notice',
            'contact_phone',
            'contact_phone_raw',
            'contact_email',
            'contact_address',
            'service_area',
            'abn',
            'acn',
            'default_meta_title',
            'default_meta_description',
        ])->delete();

        $page = \App\Models\Page::where('slug', 'home')->first();
        if ($page) {
            $page->update(['meta_title' => null, 'meta_description' => null]);
        }

        $emptyResponse = $this->get(route('home'));
        $emptyResponse->assertStatus(200);
        $emptyResponse->assertDontSee('0402 933 561');
        $emptyResponse->assertDontSee('info@sayobrightfuture.com.au');
        $emptyResponse->assertDontSee('95 688 625 845');
        $emptyResponse->assertDontSee('688 625 845');
    }
}
