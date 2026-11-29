<?php

namespace Tests\Feature;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcfAllFieldTypesTest extends TestCase
{
    protected User $admin;
    protected Page $page;

    protected function setUp(): void
    {
        parent::setUp();

        AcfFieldGroup::withTrashed()->where('key', 'like', 'group_comprehensive_%')->each(function ($g) {
            $g->fields()->delete();
            $g->forceDelete();
        });

        $this->admin = User::factory()->create(['role' => 'superadmin', 'status' => 'active']);
        $this->page = Page::firstOrCreate(
            ['slug' => 'test-acf-page'],
            [
                'title' => 'Test ACF Page',
                'subtitle' => 'Testing all field types',
                'content' => 'Test content body',
                'template' => 'default',
                'status' => 'published',
            ]
        );
    }

    public function test_all_custom_field_types_can_be_saved_and_retrieved(): void
    {
        $this->actingAs($this->admin);

        // 1. Create a field group with multiple complex field types
        $fieldGroup = AcfFieldGroup::create([
            'title' => 'Comprehensive Test Suite Group',
            'key' => 'group_comprehensive_' . uniqid(),
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'location_rules' => [
                [['param' => 'page', 'operator' => '==', 'value' => $this->page->slug]],
            ],
            'sort_order' => 1,
        ]);

        $fields = [
            ['name' => 'test_range', 'label' => 'Slider Range', 'type' => 'range', 'options' => ['min' => 0, 'max' => 100, 'step' => 5]],
            ['name' => 'test_email', 'label' => 'Contact Email', 'type' => 'email', 'options' => []],
            ['name' => 'test_url', 'label' => 'Web Link', 'type' => 'url', 'options' => []],
            ['name' => 'test_password', 'label' => 'API Secret', 'type' => 'password', 'options' => []],
            ['name' => 'test_select', 'label' => 'Preferred Tier', 'type' => 'select', 'options' => ['choices' => "basic:Basic Tier\npro:Pro Tier\nenterprise:Enterprise Tier"]],
            ['name' => 'test_checkbox', 'label' => 'Included Features', 'type' => 'checkbox', 'options' => ['choices' => "wifi:Wi-Fi\nparking:Free Parking\nbreakfast:Breakfast Included"]],
            ['name' => 'test_radio', 'label' => 'Delivery Speed', 'type' => 'radio', 'options' => ['choices' => "standard:Standard (3-5 days)\nexpress:Express (Next day)"]],
            ['name' => 'test_button_group', 'label' => 'Size Variant', 'type' => 'button_group', 'options' => ['choices' => "s:Small\nm:Medium\nl:Large"]],
            ['name' => 'test_boolean', 'label' => 'Feature Active', 'type' => 'boolean', 'options' => []],
            ['name' => 'test_file', 'label' => 'Brochure PDF', 'type' => 'file', 'options' => ['allowed_file_types' => 'pdf,docx']],
            ['name' => 'test_gallery', 'label' => 'Project Photos', 'type' => 'gallery', 'options' => []],
            ['name' => 'test_oembed', 'label' => 'Video Walkthrough', 'type' => 'oembed', 'options' => []],
            ['name' => 'test_link', 'label' => 'Action Button', 'type' => 'link', 'options' => []],
            ['name' => 'test_page_link', 'label' => 'Internal Destination', 'type' => 'page_link', 'options' => []],
            ['name' => 'test_google_map', 'label' => 'Branch Location', 'type' => 'google_map', 'options' => []],
            ['name' => 'test_date', 'label' => 'Event Date', 'type' => 'date_picker', 'options' => []],
            ['name' => 'test_time', 'label' => 'Start Time', 'type' => 'time_picker', 'options' => []],
            ['name' => 'test_datetime', 'label' => 'Meeting Slot', 'type' => 'date_time_picker', 'options' => []],
            ['name' => 'test_color', 'label' => 'Brand Accent', 'type' => 'color_picker', 'options' => []],
            ['name' => 'test_repeater', 'label' => 'Feature Items', 'type' => 'repeater', 'options' => []],
            ['name' => 'test_flexible', 'label' => 'Content Blocks', 'type' => 'flexible_content', 'options' => []],
        ];

        foreach ($fields as $idx => $fData) {
            AcfField::create([
                'field_group_id' => $fieldGroup->id,
                'name' => $fData['name'],
                'label' => $fData['label'],
                'key' => 'field_' . $fData['name'],
                'type' => $fData['type'],
                'options' => $fData['options'],
                'sort_order' => $idx + 1,
            ]);
        }

        // 2. Submit values via Page update endpoint
        $payload = [
            'title' => $this->page->title,
            'slug' => $this->page->slug,
            'subtitle' => $this->page->subtitle,
            'content' => $this->page->content,
            'template' => 'default',
            'status' => 'published',
            'acf' => [
                'test_range' => 75,
                'test_email' => 'client@saybrightfuture.test',
                'test_url' => 'https://example.com/project',
                'test_password' => 'SuperSecret123!',
                'test_select' => 'pro',
                'test_checkbox' => ['wifi', 'breakfast'],
                'test_radio' => 'express',
                'test_button_group' => 'm',
                'test_boolean' => '1',
                'test_file' => 'https://example.com/files/brochure.pdf',
                'test_gallery' => [
                    'https://example.com/img1.webp',
                    'https://example.com/img2.webp',
                ],
                'test_oembed' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'test_link' => [
                    'title' => 'Learn More Today',
                    'url' => '/about',
                    'target' => '_blank',
                ],
                'test_page_link' => '/accommodation-support',
                'test_google_map' => [
                    'address' => 'Caroline Springs, VIC 3336',
                    'lat' => -37.75,
                    'lng' => 144.73,
                    'zoom' => 14,
                ],
                'test_date' => '2026-12-01',
                'test_time' => '14:30',
                'test_datetime' => '2026-12-01T14:30',
                'test_color' => '#143e38',
                'test_repeater' => [
                    ['title' => 'First Row', 'desc' => 'First row description'],
                    ['title' => 'Second Row', 'desc' => 'Second row description'],
                ],
                'test_flexible' => [
                    [
                        'acf_fc_layout' => 'hero_banner',
                        'heading' => 'Welcome to Melbourne Care',
                        'subheading' => 'Professional Living Support',
                    ],
                ],
            ],
            'acf_present' => array_column($fields, 'name'),
        ];

        $response = $this->put(route('admin.pages.update', $this->page), $payload);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.pages.edit', $this->page));

        // 3. Verify retrieved values via get_field() & helpers
        $freshPage = $this->page->fresh();

        $this->assertSame(75, $freshPage->get_field('test_range'));
        $this->assertSame('client@saybrightfuture.test', $freshPage->get_field('test_email'));
        $this->assertSame('https://example.com/project', $freshPage->get_field('test_url'));
        $this->assertSame('SuperSecret123!', $freshPage->get_field('test_password'));
        $this->assertSame('pro', $freshPage->get_field('test_select'));
        $this->assertSame(['wifi', 'breakfast'], $freshPage->get_field('test_checkbox'));
        $this->assertSame('express', $freshPage->get_field('test_radio'));
        $this->assertSame('m', $freshPage->get_field('test_button_group'));
        $this->assertTrue($freshPage->get_field('test_boolean'));
        $this->assertSame('https://example.com/files/brochure.pdf', $freshPage->get_field('test_file'));
        $this->assertSame(['https://example.com/img1.webp', 'https://example.com/img2.webp'], get_gallery('test_gallery', $freshPage));

        $oembedHtml = get_oembed('test_oembed', $freshPage);
        $this->assertStringContainsString('youtube-nocookie.com/embed/dQw4w9WgXcQ', $oembedHtml);
        $this->assertStringContainsString('ratio ratio-16x9', $oembedHtml);

        $link = $freshPage->get_field('test_link');
        $this->assertSame('Learn More Today', $link['title']);
        $this->assertSame('/about', $link['url']);
        $this->assertSame('_blank', $link['target']);

        $map = $freshPage->get_field('test_google_map');
        $this->assertSame('Caroline Springs, VIC 3336', $map['address']);
        $this->assertEquals(-37.75, $map['lat']);

        $this->assertSame('2026-12-01', $freshPage->get_field('test_date'));
        $this->assertSame('14:30', $freshPage->get_field('test_time'));
        $this->assertSame('2026-12-01T14:30', $freshPage->get_field('test_datetime'));
        $this->assertSame('#143e38', $freshPage->get_field('test_color'));

        $this->assertTrue(have_rows('test_repeater', $freshPage));
        $rows = $freshPage->get_field('test_repeater');
        $this->assertCount(2, $rows);
        $this->assertSame('First Row', $rows[0]['title']);

        $blocks = get_flexible_content('test_flexible', $freshPage);
        $this->assertCount(1, $blocks);
        $this->assertSame('hero_banner', $blocks[0]['acf_fc_layout']);
        $this->assertSame('Welcome to Melbourne Care', $blocks[0]['heading']);

        // 4. Test rendering edit screen displays all fields without errors
        $editResponse = $this->get(route('admin.pages.edit', $freshPage));
        $editResponse->assertOk();
        $editResponse->assertSee('Slider Range');
        $editResponse->assertSee('Contact Email');
        $editResponse->assertSee('Web Link');
        $editResponse->assertSee('API Secret');
        $editResponse->assertSee('Preferred Tier');
        $editResponse->assertSee('Included Features');
        $editResponse->assertSee('Delivery Speed');
        $editResponse->assertSee('Size Variant');
        $editResponse->assertSee('Brochure PDF');
        $editResponse->assertSee('Project Photos');
        $editResponse->assertSee('Video Walkthrough');
        $editResponse->assertSee('Branch Location');
        $editResponse->assertSee('Brand Accent');

        // Cleanup
        $fieldGroup->fields()->delete();
        $fieldGroup->delete();
        $this->page->customFieldValues()->delete();
        $this->page->forceDelete();
    }
}
