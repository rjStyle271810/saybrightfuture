<?php

namespace Tests\Unit;

use App\Services\AcfFieldManager;
use Tests\TestCase;

class AcfFieldManagerTest extends TestCase
{
    public function test_get_field_types_contains_all_seven_categories(): void
    {
        $categories = AcfFieldManager::getFieldTypes();

        $expectedCategories = [
            'Basic',
            'Choice',
            'Content & Media',
            'Relational',
            'Advanced & Pickers',
            'Layout',
            'Modular',
        ];

        foreach ($expectedCategories as $cat) {
            $this->assertArrayHasKey($cat, $categories, "Missing category: {$cat}");
        }
    }

    public function test_all_twelve_requested_field_groups_are_registered(): void
    {
        $all = AcfFieldManager::getAllFieldTypes();

        $requiredTypes = [
            // 1. Text & Text Area
            'text', 'textarea',
            // 2. Number & Range
            'number', 'range',
            // 3. Email, URL & Password
            'email', 'url', 'password',
            // 4. Image & File
            'image', 'file',
            // 5. WYSIWYG Editor & oEmbed
            'wysiwyg', 'oembed',
            // 6. Gallery
            'gallery',
            // 7. Select, Checkbox & Radio Button
            'select', 'checkbox', 'radio',
            // 8. Button Group & True / False
            'button_group', 'boolean',
            // 9. Link & Page Link
            'link', 'page_link',
            // 10. Group, Accordion, Tab & Message
            'group', 'accordion', 'tab', 'message',
            // 11. Google Map & Date/Time Picker
            'google_map', 'date_picker', 'time_picker', 'date_time_picker', 'color_picker',
            // 12. Repeater, Flexible Content
            'repeater', 'flexible_content',
        ];

        foreach ($requiredTypes as $type) {
            $this->assertArrayHasKey($type, $all, "Missing ACF field type: {$type}");
            $this->assertTrue(AcfFieldManager::isValidType($type));
            $def = $all[$type];
            $this->assertNotEmpty($def['label']);
            $this->assertNotEmpty($def['description']);
            $this->assertArrayHasKey('storage_type', $def);
            $this->assertArrayHasKey('is_layout', $def);
            $this->assertArrayHasKey('default_options', $def);
        }

        // Test alias true_false
        $this->assertNotNull(AcfFieldManager::getFieldType('true_false'));
        $this->assertSame('boolean', AcfFieldManager::getFieldType('true_false')['key']);
    }

    public function test_layout_only_types_are_flagged_correctly(): void
    {
        $this->assertTrue(AcfFieldManager::isLayoutOnly('accordion'));
        $this->assertTrue(AcfFieldManager::isLayoutOnly('tab'));
        $this->assertTrue(AcfFieldManager::isLayoutOnly('message'));
        $this->assertFalse(AcfFieldManager::isLayoutOnly('text'));
        $this->assertFalse(AcfFieldManager::isLayoutOnly('repeater'));
    }

    public function test_parse_choices_helper(): void
    {
        // Multiline key : label
        $input = "red : Red Wine\nblue : Ocean Blue\ngreen : Forest Green";
        $parsed = AcfFieldManager::parseChoices($input);

        $this->assertSame([
            'red' => 'Red Wine',
            'blue' => 'Ocean Blue',
            'green' => 'Forest Green',
        ], $parsed);

        // Simple comma separated without key
        $commaInput = "Small, Medium, Large";
        $parsedComma = AcfFieldManager::parseChoices($commaInput);
        $this->assertSame([
            'Small' => 'Small',
            'Medium' => 'Medium',
            'Large' => 'Large',
        ], $parsedComma);

        // Array input
        $arrayInput = ['opt1' => 'Option 1', 'opt2' => 'Option 2'];
        $this->assertSame($arrayInput, AcfFieldManager::parseChoices($arrayInput));
    }

    public function test_render_oembed_youtube_and_vimeo(): void
    {
        // YouTube watch URL
        $yt = AcfFieldManager::renderOEmbed('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
        $this->assertStringContainsString('ratio ratio-16x9', $yt);
        $this->assertStringContainsString('youtube-nocookie.com/embed/dQw4w9WgXcQ', $yt);

        // YouTube share URL (youtu.be)
        $ytShort = AcfFieldManager::renderOEmbed('https://youtu.be/dQw4w9WgXcQ');
        $this->assertStringContainsString('youtube-nocookie.com/embed/dQw4w9WgXcQ', $ytShort);

        // Vimeo URL
        $vimeo = AcfFieldManager::renderOEmbed('https://vimeo.com/76979871');
        $this->assertStringContainsString('ratio ratio-16x9', $vimeo);
        $this->assertStringContainsString('player.vimeo.com/video/76979871', $vimeo);

        // Raw iframe
        $rawIframe = '<iframe src="https://example.com/embed"></iframe>';
        $rendered = AcfFieldManager::renderOEmbed($rawIframe);
        $this->assertStringContainsString('ratio ratio-16x9', $rendered);
        $this->assertStringContainsString('<iframe src="https://example.com/embed"></iframe>', $rendered);

        // Empty URL
        $this->assertSame('', AcfFieldManager::renderOEmbed(''));
    }

    public function test_helpers_exist_and_behave_properly(): void
    {
        $this->assertTrue(function_exists('get_oembed'));
        $this->assertTrue(function_exists('the_oembed'));
        $this->assertTrue(function_exists('get_gallery'));
        $this->assertTrue(function_exists('have_rows'));
        $this->assertTrue(function_exists('get_sub_field'));
        $this->assertTrue(function_exists('get_flexible_content'));

        // Test get_sub_field
        $row = ['title' => 'Sample Heading', 'url' => '/about'];
        $this->assertSame('Sample Heading', get_sub_field($row, 'title'));
        $this->assertSame('/about', get_sub_field($row, 'url'));
        $this->assertNull(get_sub_field($row, 'nonexistent'));
        $this->assertSame('Default Value', get_sub_field($row, 'nonexistent', 'Default Value'));

        // Test object support for get_sub_field
        $obj = (object) ['badge' => 'Featured'];
        $this->assertSame('Featured', get_sub_field($obj, 'badge'));

        // Test parameter transposition support
        $this->assertSame('Featured', get_sub_field('badge', $obj));

        // Test have_rows with null / empty
        $this->assertFalse(have_rows('non_existing_repeater_field_xyz'));

        // Test gallery helper with mock entity
        $entity = new class {
            public function get_field($name) {
                if ($name === 'test_gallery_json') {
                    return json_encode(['https://example.com/img1.jpg', 'https://example.com/img2.jpg']);
                }
                if ($name === 'test_gallery_assoc') {
                    return [
                        ['url' => 'https://example.com/photo1.webp'],
                        ['path' => '/uploads/photo2.png'],
                    ];
                }
                if ($name === 'test_repeater') {
                    return [
                        ['col1' => 'val1'],
                        ['col1' => 'val2'],
                    ];
                }
                if ($name === 'test_flex') {
                    return [
                        ['acf_fc_layout' => 'hero_block', 'headline' => 'Welcome'],
                        ['acf_fc_layout' => 'cards_block', 'cards' => []],
                    ];
                }
                return null;
            }
        };

        $galleryJson = get_gallery('test_gallery_json', $entity);
        $this->assertCount(2, $galleryJson);
        $this->assertSame('https://example.com/img1.jpg', $galleryJson[0]);

        $galleryAssoc = get_gallery('test_gallery_assoc', $entity);
        $this->assertCount(2, $galleryAssoc);
        $this->assertSame('https://example.com/photo1.webp', $galleryAssoc[0]);
        $this->assertSame('/uploads/photo2.png', $galleryAssoc[1]);

        $this->assertTrue(have_rows('test_repeater', $entity));
        $this->assertFalse(have_rows('empty_repeater', $entity));

        $flex = get_flexible_content('test_flex', $entity);
        $this->assertCount(2, $flex);
        $this->assertSame('hero_block', $flex[0]['acf_fc_layout']);
    }
}
