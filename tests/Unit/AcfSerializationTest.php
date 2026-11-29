<?php

namespace Tests\Unit;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\AcfFieldValue;
use App\Models\Page;
use App\Services\AcfFieldManager;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AcfSerializationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_update_field_json_encodes_cleanly_with_unescaped_slashes_and_unicode()
    {
        $page = Page::create([
            'title' => 'Test Page Slashes',
            'slug' => 'test-page-slashes',
            'status' => 'published',
        ]);

        // 1. Array with slashes and unicode
        $data = [
            ['url' => 'https://example.com/path/to/page', 'label' => 'English & Español (日本語)'],
            ['url' => '/about/services', 'label' => 'Local Link'],
        ];

        $page->update_field('test_links', $data);

        $record = AcfFieldValue::where('entity_type', get_class($page))
            ->where('entity_id', $page->id)
            ->where('field_name', 'test_links')
            ->first();

        $this->assertNotNull($record);
        // Verify unescaped slashes
        $this->assertStringContainsString('https://example.com/path/to/page', $record->value);
        $this->assertStringNotContainsString('https:\/\/example.com', $record->value);
        // Verify unescaped unicode
        $this->assertStringContainsString('Español (日本語)', $record->value);
        $this->assertStringNotContainsString('\u', $record->value);

        // Verify formatted_value returns clean array
        $formatted = $page->get_field('test_links');
        $this->assertIsArray($formatted);
        $this->assertCount(2, $formatted);
        $this->assertEquals('https://example.com/path/to/page', $formatted[0]['url']);
        $this->assertEquals('English & Español (日本語)', $formatted[0]['label']);
    }

    public function test_formatted_value_handles_scalars_and_types_accurately()
    {
        $page = Page::create([
            'title' => 'Test Page Scalars',
            'slug' => 'test-page-scalars',
            'status' => 'published',
        ]);

        $group = AcfFieldGroup::create([
            'title' => 'Scalar Types Group',
            'key' => 'group_scalar_test',
            'is_active' => true,
        ]);

        // Plain string
        $page->update_field('plain_str', 'Simple Plain Text');
        $this->assertSame('Simple Plain Text', $page->get_field('plain_str'));

        // Plain boolean true / false with boolean field type
        $boolField = AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Active Status',
            'name' => 'is_featured',
            'key' => 'field_is_featured',
            'type' => 'boolean',
        ]);

        $page->update_field('is_featured', true, $boolField->id);
        $this->assertTrue($page->get_field('is_featured'));

        $page->update_field('is_featured', false, $boolField->id);
        $this->assertFalse($page->get_field('is_featured'));

        // Number field type
        $numField = AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Total Count',
            'name' => 'total_count',
            'key' => 'field_total_count',
            'type' => 'number',
        ]);
        $page->update_field('total_count', 42, $numField->id);
        $this->assertSame(42, $page->get_field('total_count'));

        // Float / decimal range
        $rangeField = AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Rating',
            'name' => 'rating',
            'key' => 'field_rating',
            'type' => 'range',
        ]);
        $page->update_field('rating', '9.5', $rangeField->id);
        $this->assertSame(9.5, $page->get_field('rating'));

        // Numeric string with leading zeros should not lose leading zeros when field is text
        $textField = AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Zip Code',
            'name' => 'zip_code',
            'key' => 'field_zip_code',
            'type' => 'text',
        ]);
        $page->update_field('zip_code', '08021', $textField->id);
        $this->assertSame('08021', $page->get_field('zip_code'));
    }

    public function test_compound_link_with_target_sanitization()
    {
        $linkValue = [
            'title' => 'Contact Us Today',
            'url' => 'https://sayobrightfuture.com.au/contact',
            'target' => '_blank',
        ];

        $sanitized = AcfFieldManager::sanitizeFieldValue($linkValue, 'link');

        $this->assertIsArray($sanitized);
        $this->assertEquals('Contact Us Today', $sanitized['title']);
        $this->assertEquals('https://sayobrightfuture.com.au/contact', $sanitized['url']);
        $this->assertEquals('_blank', $sanitized['target']);
    }

    public function test_google_map_sanitization()
    {
        $mapValue = [
            'address' => '123 Collins St, Melbourne VIC 3000',
            'lat' => '-37.8136',
            'lng' => '144.9631',
            'zoom' => '15',
        ];

        $sanitized = AcfFieldManager::sanitizeFieldValue($mapValue, 'google_map');

        $this->assertIsArray($sanitized);
        $this->assertEquals('123 Collins St, Melbourne VIC 3000', $sanitized['address']);
        $this->assertSame(-37.8136, $sanitized['lat']);
        $this->assertSame(144.9631, $sanitized['lng']);
        $this->assertSame(15, $sanitized['zoom']);
    }

    public function test_gallery_and_checkbox_arrays_sanitization()
    {
        $gallery = ['/img1.jpg', '', null, '/img2.jpg', '/img3.jpg'];
        $cleanGallery = AcfFieldManager::sanitizeFieldValue($gallery, 'gallery');
        $this->assertEquals(['/img1.jpg', '/img2.jpg', '/img3.jpg'], $cleanGallery);

        $checkboxes = ['opt_a', '', null, 'opt_b'];
        $cleanBoxes = AcfFieldManager::sanitizeFieldValue($checkboxes, 'checkbox');
        $this->assertEquals(['opt_a', 'opt_b'], $cleanBoxes);
    }

    public function test_repeater_filters_completely_empty_rows()
    {
        $repeaterInput = [
            ['title' => 'Row 1', 'desc' => 'Content 1'],
            ['title' => '', 'desc' => ''], // empty row should be stripped
            ['title' => 'Row 2', 'desc' => 'Content 2'],
        ];

        $sanitized = AcfFieldManager::sanitizeFieldValue($repeaterInput, 'repeater');
        $this->assertCount(2, $sanitized);
        $this->assertEquals('Row 1', $sanitized[0]['title']);
        $this->assertEquals('Row 2', $sanitized[1]['title']);
    }

    public function test_sync_custom_fields_clears_omitted_screen_fields()
    {
        $page = Page::create([
            'title' => 'Test Page Sync',
            'slug' => 'test-page-sync',
            'status' => 'published',
        ]);

        $group = AcfFieldGroup::create([
            'title' => 'Services Group',
            'key' => 'group_services_meta',
            'is_active' => true,
            'location_rules' => [[['param' => 'post_type', 'operator' => '==', 'value' => 'pages']]],
        ]);

        $repField = AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Highlights',
            'name' => 'page_highlights',
            'key' => 'field_page_highlights',
            'type' => 'repeater',
        ]);

        // First save 2 rows
        $page->update_field('page_highlights', [['title' => 'A'], ['title' => 'B']], $repField->id);
        $this->assertCount(2, $page->get_field('page_highlights'));

        // Simulate form submit where user removed all rows: 'page_highlights' is present in screen fields, but not in acf
        $page->sync_custom_fields(
            acfInputs: ['other_field' => 'Value'],
            presentFields: ['page_highlights', 'other_field'],
            postType: 'pages'
        );

        $this->assertEquals([], $page->get_field('page_highlights'));
    }
}
