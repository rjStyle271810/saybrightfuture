<?php

namespace App\Services;

class AcfFieldManager
{
    /**
     * Get all ACF field types grouped by category.
     *
     * Categories:
     * - Basic
     * - Choice
     * - Content & Media
     * - Relational
     * - Advanced & Pickers
     * - Layout
     * - Modular
     *
     * @return array<string, array<string, array>>
     */
    public static function getFieldTypes(): array
    {
        return [
            'Basic' => [
                'text' => [
                    'key' => 'text',
                    'label' => 'Text',
                    'description' => 'Single-line text input for titles, short strings, and headings.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'placeholder' => '',
                        'prepend' => '',
                        'append' => '',
                        'maxlength' => null,
                    ],
                ],
                'textarea' => [
                    'key' => 'textarea',
                    'label' => 'Text Area',
                    'description' => 'Multi-line text input for paragraphs, summaries, and plain text notes.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'placeholder' => '',
                        'rows' => 4,
                        'maxlength' => null,
                        'new_lines' => 'br', // 'br', 'wpautop', ''
                    ],
                ],
                'number' => [
                    'key' => 'number',
                    'label' => 'Number',
                    'description' => 'Numeric input field with optional minimum, maximum, and step controls.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'min' => null,
                        'max' => null,
                        'step' => 1,
                        'placeholder' => '',
                    ],
                ],
                'range' => [
                    'key' => 'range',
                    'label' => 'Range',
                    'description' => 'Interactive slider control for selecting numeric values within a range.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                        'default_value' => 50,
                    ],
                ],
                'email' => [
                    'key' => 'email',
                    'label' => 'Email',
                    'description' => 'Standard email address input field with format validation.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'placeholder' => 'user@example.com',
                    ],
                ],
                'url' => [
                    'key' => 'url',
                    'label' => 'URL',
                    'description' => 'Website URL input field with web address validation.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'placeholder' => 'https://',
                    ],
                ],
                'password' => [
                    'key' => 'password',
                    'label' => 'Password',
                    'description' => 'Masked input field for sensitive text or private keys.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'placeholder' => '',
                    ],
                ],
            ],

            'Choice' => [
                'select' => [
                    'key' => 'select',
                    'label' => 'Select',
                    'description' => 'Dropdown menu allowing single or multiple choice selection.',
                    'storage_type' => 'scalar', // or 'array' when multiple is true
                    'is_layout' => false,
                    'default_options' => [
                        'choices' => '',
                        'multiple' => false,
                        'allow_null' => true,
                        'default_value' => '',
                    ],
                ],
                'checkbox' => [
                    'key' => 'checkbox',
                    'label' => 'Checkbox',
                    'description' => 'Checkbox list allowing users to select multiple options.',
                    'storage_type' => 'array',
                    'is_layout' => false,
                    'default_options' => [
                        'choices' => '',
                        'layout' => 'vertical', // 'vertical' or 'horizontal'
                        'toggle_all' => false,
                    ],
                ],
                'radio' => [
                    'key' => 'radio',
                    'label' => 'Radio Button',
                    'description' => 'Radio button list allowing users to choose exactly one option.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'choices' => '',
                        'layout' => 'vertical',
                        'other_choice' => false,
                    ],
                ],
                'button_group' => [
                    'key' => 'button_group',
                    'label' => 'Button Group',
                    'description' => 'Segmented visual button group for selecting an option.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'choices' => '',
                        'allow_null' => false,
                        'default_value' => '',
                    ],
                ],
                'boolean' => [
                    'key' => 'boolean',
                    'label' => 'True / False',
                    'description' => 'Binary switch toggle for on/off or yes/no flags.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'message' => '',
                        'default_value' => 0,
                        'ui' => true,
                    ],
                ],
            ],

            'Content & Media' => [
                'image' => [
                    'key' => 'image',
                    'label' => 'Image',
                    'description' => 'Single image file upload or media selector with preview.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'return_format' => 'url', // 'url', 'array', 'id'
                        'preview_size' => 'medium',
                        'library' => 'all',
                    ],
                ],
                'file' => [
                    'key' => 'file',
                    'label' => 'File',
                    'description' => 'General file upload for downloadable assets (PDF, DOCX, ZIP, etc.).',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'return_format' => 'url',
                        'allowed_types' => 'pdf,doc,docx,zip,csv,xlsx',
                    ],
                ],
                'wysiwyg' => [
                    'key' => 'wysiwyg',
                    'label' => 'WYSIWYG Editor',
                    'description' => 'Rich text HTML editor with formatting controls and media insertion.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'toolbar' => 'full', // 'full', 'basic'
                        'media_upload' => true,
                        'rows' => 8,
                    ],
                ],
                'oembed' => [
                    'key' => 'oembed',
                    'label' => 'oEmbed',
                    'description' => 'Embed video players from YouTube, Vimeo, and external media providers.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'responsive' => true,
                        'width' => '100%',
                        'height' => '450',
                    ],
                ],
                'gallery' => [
                    'key' => 'gallery',
                    'label' => 'Gallery',
                    'description' => 'Multi-image gallery manager with image ordering and uploads.',
                    'storage_type' => 'array',
                    'is_layout' => false,
                    'default_options' => [
                        'min' => 0,
                        'max' => 50,
                        'return_format' => 'url',
                    ],
                ],
            ],

            'Relational' => [
                'link' => [
                    'key' => 'link',
                    'label' => 'Link',
                    'description' => 'Structured link object containing title, URL, and target (_blank / _self).',
                    'storage_type' => 'array',
                    'is_layout' => false,
                    'default_options' => [
                        'return_format' => 'array', // 'array' or 'url'
                    ],
                ],
                'page_link' => [
                    'key' => 'page_link',
                    'label' => 'Page Link',
                    'description' => 'Select an existing internal page or service to link to.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'post_type' => ['page', 'service'],
                        'allow_null' => true,
                    ],
                ],
            ],

            'Advanced & Pickers' => [
                'google_map' => [
                    'key' => 'google_map',
                    'label' => 'Google Map',
                    'description' => 'Interactive map location picker storing address, latitude, and longitude.',
                    'storage_type' => 'array',
                    'is_layout' => false,
                    'default_options' => [
                        'center_lat' => 6.5244,
                        'center_lng' => 3.3792,
                        'zoom' => 14,
                    ],
                ],
                'date_picker' => [
                    'key' => 'date_picker',
                    'label' => 'Date Picker',
                    'description' => 'Interactive calendar date picker with customizable formatting.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'display_format' => 'd/m/Y',
                        'return_format' => 'Y-m-d',
                    ],
                ],
                'time_picker' => [
                    'key' => 'time_picker',
                    'label' => 'Time Picker',
                    'description' => 'Time selection input with 12-hour or 24-hour display options.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'display_format' => 'g:i a',
                        'return_format' => 'H:i:s',
                    ],
                ],
                'date_time_picker' => [
                    'key' => 'date_time_picker',
                    'label' => 'Date Time Picker',
                    'description' => 'Combined calendar date and time selection picker.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'display_format' => 'd/m/Y g:i a',
                        'return_format' => 'Y-m-d H:i:s',
                    ],
                ],
                'color_picker' => [
                    'key' => 'color_picker',
                    'label' => 'Color Picker',
                    'description' => 'Hex or RGBA color selection tool with visual palette.',
                    'storage_type' => 'scalar',
                    'is_layout' => false,
                    'default_options' => [
                        'default_value' => '#143e38',
                        'enable_opacity' => false,
                    ],
                ],
            ],

            'Layout' => [
                'group' => [
                    'key' => 'group',
                    'label' => 'Group',
                    'description' => 'Container field grouping sub-fields together into an associative array.',
                    'storage_type' => 'array',
                    'is_layout' => false,
                    'default_options' => [
                        'layout' => 'block', // 'block', 'table', 'row'
                    ],
                ],
                'accordion' => [
                    'key' => 'accordion',
                    'label' => 'Accordion',
                    'description' => 'Collapsible visual accordion panel to organize admin fields neatly.',
                    'storage_type' => 'none',
                    'is_layout' => true,
                    'default_options' => [
                        'open' => false,
                        'multi_expand' => true,
                    ],
                ],
                'tab' => [
                    'key' => 'tab',
                    'label' => 'Tab',
                    'description' => 'Tab navigation divider splitting complex field editors into horizontal tabs.',
                    'storage_type' => 'none',
                    'is_layout' => true,
                    'default_options' => [
                        'placement' => 'top', // 'top' or 'left'
                    ],
                ],
                'message' => [
                    'key' => 'message',
                    'label' => 'Message',
                    'description' => 'Instructional text or alert note box inside the admin form without storing data.',
                    'storage_type' => 'none',
                    'is_layout' => true,
                    'default_options' => [
                        'message' => '',
                        'new_lines' => 'wpautop',
                        'esc_html' => false,
                    ],
                ],
            ],

            'Modular' => [
                'repeater' => [
                    'key' => 'repeater',
                    'label' => 'Repeater',
                    'description' => 'Repeatable rows of customizable sub-fields (e.g. features, stats, list items).',
                    'storage_type' => 'array',
                    'is_layout' => false,
                    'default_options' => [
                        'min' => 0,
                        'max' => 100,
                        'layout' => 'table', // 'table', 'block', 'row'
                        'button_label' => 'Add Row',
                    ],
                ],
                'flexible_content' => [
                    'key' => 'flexible_content',
                    'label' => 'Flexible Content',
                    'description' => 'Dynamic modular page builder with customizable layout blocks.',
                    'storage_type' => 'array',
                    'is_layout' => false,
                    'default_options' => [
                        'button_label' => 'Add Block',
                        'min' => 0,
                        'max' => 50,
                        'layouts' => [],
                    ],
                ],
            ],
        ];
    }

    /**
     * Get a flat list of all registered field types keyed by type name.
     *
     * @return array<string, array>
     */
    public static function getAllFieldTypes(): array
    {
        $flattened = [];
        foreach (self::getFieldTypes() as $category => $types) {
            foreach ($types as $key => $def) {
                $def['category'] = $category;
                $flattened[$key] = $def;
            }
        }
        return $flattened;
    }

    /**
     * Get definition for a single field type.
     * Supports aliases like 'true_false' -> 'boolean'.
     *
     * @param string $type
     * @return array|null
     */
    public static function getFieldType(string $type): ?array
    {
        if ($type === 'true_false') {
            $type = 'boolean';
        }

        $all = self::getAllFieldTypes();
        return $all[$type] ?? null;
    }

    /**
     * Check if a field type is registered.
     */
    public static function isValidType(string $type): bool
    {
        return self::getFieldType($type) !== null;
    }

    /**
     * Check if a field type is purely layout-oriented (does not store content).
     */
    public static function isLayoutOnly(string $type): bool
    {
        $def = self::getFieldType($type);
        return $def ? (bool) ($def['is_layout'] ?? false) : false;
    }

    /**
     * Helper to parse newline or comma separated 'key : Label' into an associative array.
     *
     * Examples:
     * - "red : Red\nblue : Blue\ngreen : Green" -> ['red' => 'Red', 'blue' => 'Blue', 'green' => 'Green']
     * - "Option 1, Option 2, Option 3" -> ['Option 1' => 'Option 1', 'Option 2' => 'Option 2', ...]
     *
     * @param string|array|null $choices
     * @return array<string, string>
     */
    public static function parseChoices(string|array|null $choices): array
    {
        if (empty($choices)) {
            return [];
        }

        if (is_array($choices)) {
            $normalized = [];
            foreach ($choices as $k => $v) {
                if (is_string($v) && str_contains($v, ':') && !str_contains($v, '://')) {
                    $parts = explode(':', $v, 2);
                    $key = trim($parts[0]);
                    $label = trim($parts[1]);
                    $normalized[$key] = $label !== '' ? $label : $key;
                } else {
                    $normalized[$k] = (string) $v;
                }
            }
            return $normalized;
        }

        $parsed = [];
        $lines = preg_split('/\r\n|\r|\n/', trim($choices));

        // If single line and contains commas without newlines, split by comma if not key:value format
        if (count($lines) === 1 && str_contains($lines[0], ',') && !str_contains($lines[0], ':')) {
            $lines = explode(',', $lines[0]);
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (str_contains($line, ':') && !preg_match('~^https?://~i', $line)) {
                $parts = explode(':', $line, 2);
                $key = trim($parts[0]);
                $label = trim($parts[1]);
                $parsed[$key] = $label !== '' ? $label : $key;
            } else {
                $parsed[$line] = $line;
            }
        }

        return $parsed;
    }

    /**
     * Detects YouTube or Vimeo URL (or raw iframe) and returns responsive iframe HTML.
     *
     * @param string $url
     * @param array $args Options: 'responsive' (bool), 'class' (string), 'title' (string), 'width' (string), 'height' (string)
     * @return string
     */
    public static function renderOEmbed(string $url, array $args = []): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        $responsive = $args['responsive'] ?? true;
        $title = htmlspecialchars($args['title'] ?? 'Embedded Media', ENT_QUOTES, 'UTF-8');
        $customClass = !empty($args['class']) ? ' ' . htmlspecialchars($args['class'], ENT_QUOTES, 'UTF-8') : '';
        $width = htmlspecialchars((string) ($args['width'] ?? '100%'), ENT_QUOTES, 'UTF-8');
        $height = htmlspecialchars((string) ($args['height'] ?? '450'), ENT_QUOTES, 'UTF-8');

        // 1. If already raw iframe HTML, ensure it wraps nicely if responsive
        if (stripos($url, '<iframe') !== false) {
            if ($responsive && stripos($url, 'class="ratio') === false) {
                return '<div class="ratio ratio-16x9' . $customClass . '">' . $url . '</div>';
            }
            return $url;
        }

        // 2. Detect YouTube URL
        // Matches: youtube.com/watch?v=..., youtu.be/..., youtube.com/embed/..., youtube.com/shorts/...
        $youtubePattern = '~^(?:https?:)?//(?:www\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|v/|shorts/)|youtu\.be/)([\w-]{11})~i';
        if (preg_match($youtubePattern, $url, $matches)) {
            $videoId = $matches[1];
            $embedSrc = "https://www.youtube-nocookie.com/embed/{$videoId}?rel=0&enablejsapi=1";

            $iframe = sprintf(
                '<iframe src="%s" title="%s" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen%s></iframe>',
                htmlspecialchars($embedSrc, ENT_QUOTES, 'UTF-8'),
                $title,
                !$responsive ? sprintf(' width="%s" height="%s"', $width, $height) : ''
            );

            if ($responsive) {
                return '<div class="ratio ratio-16x9' . $customClass . '">' . $iframe . '</div>';
            }
            return $iframe;
        }

        // 3. Detect Vimeo URL
        // Matches: vimeo.com/12345678, player.vimeo.com/video/12345678
        $vimeoPattern = '~^(?:https?:)?//(?:www\.)?(?:player\.)?vimeo\.com/(?:video/)?(\d+)~i';
        if (preg_match($vimeoPattern, $url, $matches)) {
            $videoId = $matches[1];
            $embedSrc = "https://player.vimeo.com/video/{$videoId}?title=0&byline=0&portrait=0";

            $iframe = sprintf(
                '<iframe src="%s" title="%s" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen%s></iframe>',
                htmlspecialchars($embedSrc, ENT_QUOTES, 'UTF-8'),
                $title,
                !$responsive ? sprintf(' width="%s" height="%s"', $width, $height) : ''
            );

            if ($responsive) {
                return '<div class="ratio ratio-16x9' . $customClass . '">' . $iframe . '</div>';
            }
            return $iframe;
        }

        // 4. Fallback for generic web URLs or video embeds
        if (preg_match('~^https?://~i', $url)) {
            $iframe = sprintf(
                '<iframe src="%s" title="%s" frameborder="0" allowfullscreen%s></iframe>',
                htmlspecialchars($url, ENT_QUOTES, 'UTF-8'),
                $title,
                !$responsive ? sprintf(' width="%s" height="%s"', $width, $height) : ''
            );

            if ($responsive) {
                return '<div class="ratio ratio-16x9' . $customClass . '">' . $iframe . '</div>';
            }
            return $iframe;
        }

        return '';
    }

    /**
     * Sanitize and format an incoming custom field value according to its field type.
     * Handles arrays such as galleries, checkboxes, repeaters, flexible content,
     * compound links, google map coordinates, and numeric/boolean scalars.
     *
     * @param mixed $value
     * @param string|null $fieldType
     * @return mixed
     */
    public static function sanitizeFieldValue(mixed $value, ?string $fieldType): mixed
    {
        // Decode JSON string if supplied by interactive JS widgets or raw payload
        if (is_string($value) && (str_starts_with(trim($value), '[') || str_starts_with(trim($value), '{'))) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_object($decoded))) {
                $value = $decoded;
            }
        }

        // 0. Group Field: associative array of sub-fields — preserve all sub-field keys intact
        if ($fieldType === 'group') {
            return is_array($value) ? $value : [];
        }

        // 1. Link Field: ['title' => ..., 'url' => ..., 'target' => ...]
        if ($fieldType === 'link' || ($fieldType === null && is_array($value) && (isset($value['title']) || isset($value['url'])))) {
            if (is_array($value)) {
                $title = trim((string) ($value['title'] ?? ''));
                $url = trim((string) ($value['url'] ?? ''));
                $target = trim((string) ($value['target'] ?? '_self'));
                if ($title === '' && $url === '') {
                    return null;
                }
                return [
                    'title' => $title,
                    'url' => $url,
                    'target' => in_array($target, ['_blank', '_self', '_top', '_parent'], true) ? $target : '_self',
                ];
            }
            return $value;
        }

        // 2. Gallery Field: array of image URLs/paths
        if ($fieldType === 'gallery') {
            if (is_array($value)) {
                return array_values(array_filter($value, fn ($item) => !is_null($item) && $item !== ''));
            }
            return is_string($value) && trim($value) !== '' ? [trim($value)] : [];
        }

        // 3. Checkbox Field: array of selected choices
        if ($fieldType === 'checkbox') {
            if (is_array($value)) {
                return array_values(array_filter($value, fn ($item) => !is_null($item) && $item !== ''));
            }
            return is_string($value) && trim($value) !== '' ? [trim($value)] : [];
        }

        // 4. Google Map Field: ['address' => ..., 'lat' => ..., 'lng' => ..., 'zoom' => ...]
        if ($fieldType === 'google_map' || ($fieldType === null && is_array($value) && (isset($value['address']) || isset($value['lat']) || isset($value['lng'])))) {
            if (is_array($value)) {
                $address = trim((string) ($value['address'] ?? ''));
                $lat = isset($value['lat']) && is_numeric($value['lat']) ? (float) $value['lat'] : null;
                $lng = isset($value['lng']) && is_numeric($value['lng']) ? (float) $value['lng'] : null;
                $zoom = isset($value['zoom']) && is_numeric($value['zoom']) ? (int) $value['zoom'] : 14;
                if ($address === '' && $lat === null && $lng === null) {
                    return null;
                }
                return [
                    'address' => $address,
                    'lat' => $lat,
                    'lng' => $lng,
                    'zoom' => $zoom,
                ];
            }
            return $value;
        }

        // 5. Repeater Field: array of row associative arrays
        if ($fieldType === 'repeater' || ($fieldType === null && is_array($value) && !empty($value) && is_array(reset($value)))) {
            if (is_array($value)) {
                $cleanRows = [];
                foreach ($value as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $hasContent = false;
                    foreach ($row as $k => $v) {
                        if (!is_null($v) && $v !== '') {
                            $hasContent = true;
                            break;
                        }
                    }
                    if ($hasContent) {
                        $cleanRows[] = $row;
                    }
                }
                return array_values($cleanRows);
            }
            return [];
        }

        // 6. Flexible Content Field: array of layout blocks
        if ($fieldType === 'flexible_content') {
            if (is_array($value)) {
                return array_values($value);
            }
            return [];
        }

        // 7. Boolean / True-False Switch
        if ($fieldType === 'boolean' || $fieldType === 'true_false') {
            if ($value === '1' || $value === 1 || $value === true || $value === 'true') {
                return 1;
            }
            return 0;
        }

        // 8. Number / Range
        if ($fieldType === 'number' || $fieldType === 'range') {
            if ($value === '' || is_null($value)) {
                return null;
            }
            if (is_numeric($value)) {
                return str_contains((string) $value, '.') ? (float) $value : (int) $value;
            }
        }

        return $value;
    }
}
