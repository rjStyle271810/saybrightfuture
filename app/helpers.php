<?php

use App\Models\AcfFieldValue;
use App\Models\Setting;
use App\Services\AcfFieldManager;

if (!function_exists('get_field')) {
    /**
     * Emulate WordPress ACF get_field($field_name, $entity = null, $default = null)
     */
    function get_field(string $fieldName, $entity = null, $default = null)
    {
        // 1. If requesting global site option (WordPress ACF: get_field('field', 'option'))
        if ($entity === 'option' || $entity === 'options') {
            $cachedOptions = request()->attributes->get('sbf_site_options');
            if (is_array($cachedOptions) && array_key_exists($fieldName, $cachedOptions)) {
                if ($cachedOptions[$fieldName] !== null) {
                    return $cachedOptions[$fieldName];
                }
            } else {
                $optionRecord = AcfFieldValue::with('field')
                    ->where('entity_type', 'option')
                    ->where('entity_id', 0)
                    ->where('field_name', $fieldName)
                    ->first();
                if ($optionRecord && $optionRecord->formatted_value !== null) {
                    return $optionRecord->formatted_value;
                }
            }

            $settingVal = Setting::get($fieldName);
            if ($settingVal !== null) {
                return $settingVal;
            }
            return $default;
        }

        // 1b. If entity string is a taxonomy term key e.g. 'term_5' or 'category_1'
        if (is_string($entity) && preg_match('/^(?:term|category|tag)_([0-9]+)$/', $entity, $matches)) {
            $termId = (int) $matches[1];
            $term = \App\Models\Term::find($termId);
            if ($term && method_exists($term, 'get_field')) {
                return $term->get_field($fieldName, $default);
            }
        }

        // 2. If entity is provided
        if (is_object($entity) && method_exists($entity, 'get_field')) {
            $val = $entity->get_field($fieldName);
            return $val !== null ? $val : $default;
        }

        // 3. If no entity provided, check current view shared page/entity
        $viewEntity = view()->shared('page') ?? view()->shared('service') ?? null;
        if (is_object($viewEntity) && method_exists($viewEntity, 'get_field')) {
            $val = $viewEntity->get_field($fieldName);
            if ($val !== null) {
                return $val;
            }
        }

        // 4. Check ACF field value records
        $record = AcfFieldValue::where('field_name', $fieldName)->latest()->first();
        if ($record && $record->formatted_value !== null) {
            return $record->formatted_value;
        }

        // 5. Check global settings table as universal fallback
        $globalSetting = Setting::get($fieldName);
        if ($globalSetting !== null) {
            return $globalSetting;
        }

        return $default;
    }
}

if (!function_exists('the_field')) {
    /**
     * Emulate WordPress ACF the_field($field_name, $entity = null, $default = '')
     */
    function the_field(string $fieldName, $entity = null, $default = '')
    {
        echo e(get_field($fieldName, $entity, $default));
    }
}

if (!function_exists('option_field')) {
    /**
     * Retrieve a global ACF option field value (WordPress ACF: get_field($name, 'option')).
     */
    function option_field(string $fieldName, $default = null)
    {
        return get_field($fieldName, 'option', $default);
    }
}

if (!function_exists('the_option_field')) {
    /**
     * Output a global ACF option field value.
     */
    function the_option_field(string $fieldName, $default = '')
    {
        echo e(option_field($fieldName, $default));
    }
}

if (!function_exists('acf_option')) {
    /**
     * Alias for option_field().
     */
    function acf_option(string $fieldName, $default = null)
    {
        return option_field($fieldName, $default);
    }
}

if (!function_exists('get_taxonomy_field')) {
    /**
     * Retrieve an ACF custom field value for a taxonomy term (category / tag).
     */
    function get_taxonomy_field($term, string $fieldName, $default = null)
    {
        if (is_numeric($term)) {
            $term = \App\Models\Term::find($term);
        } elseif (is_string($term)) {
            $term = \App\Models\Term::where('slug', $term)->first();
        }

        if (is_object($term) && method_exists($term, 'get_field')) {
            return $term->get_field($fieldName, $default);
        }

        return $default;
    }
}

if (!function_exists('get_oembed')) {
    /**
     * Retrieve responsive oEmbed HTML (YouTube, Vimeo, etc.) for an ACF field.
     *
     * @param string $fieldName
     * @param mixed $entity
     * @param array $args Options: 'responsive' => bool, 'class' => string, 'title' => string, etc.
     * @return string|null
     */
    function get_oembed(string $fieldName, $entity = null, array $args = []): ?string
    {
        $raw = get_field($fieldName, $entity);
        if (!$raw || !is_string($raw)) {
            return null;
        }

        $html = AcfFieldManager::renderOEmbed($raw, $args);
        return $html !== '' ? $html : null;
    }
}

if (!function_exists('the_oembed')) {
    /**
     * Output responsive oEmbed HTML for an ACF field.
     *
     * @param string $fieldName
     * @param mixed $entity
     * @param array $args
     * @return void
     */
    function the_oembed(string $fieldName, $entity = null, array $args = []): void
    {
        $html = get_oembed($fieldName, $entity, $args);
        if ($html) {
            echo $html;
        }
    }
}

if (!function_exists('get_gallery')) {
    /**
     * Retrieve an array of image URLs for an ACF gallery field.
     *
     * @param string $fieldName
     * @param mixed $entity
     * @return array<int, string>
     */
    function get_gallery(string $fieldName, $entity = null): array
    {
        $val = get_field($fieldName, $entity);
        if (empty($val)) {
            return [];
        }

        // If stored as a JSON string, decode it
        if (is_string($val)) {
            $decoded = json_decode($val, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $val = $decoded;
            } else {
                // Comma-separated image list fallback
                $val = array_map('trim', explode(',', $val));
            }
        }

        if (!is_array($val)) {
            return is_string($val) && trim($val) !== '' ? [trim($val)] : [];
        }

        $urls = [];
        foreach ($val as $item) {
            if (is_string($item) && trim($item) !== '') {
                $urls[] = trim($item);
            } elseif (is_array($item)) {
                if (!empty($item['url'])) {
                    $urls[] = (string) $item['url'];
                } elseif (!empty($item['src'])) {
                    $urls[] = (string) $item['src'];
                } elseif (!empty($item['path'])) {
                    $urls[] = (string) $item['path'];
                }
            }
        }

        return array_values(array_filter($urls));
    }
}

if (!function_exists('have_rows')) {
    /**
     * Check if a repeater or flexible content field has any rows/blocks.
     *
     * @param string $fieldName
     * @param mixed $entity
     * @return bool
     */
    function have_rows(string $fieldName, $entity = null): bool
    {
        $val = get_field($fieldName, $entity);
        if (empty($val)) {
            return false;
        }

        if (is_string($val)) {
            $decoded = json_decode($val, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return count($decoded) > 0;
            }
            return false;
        }

        if (is_array($val)) {
            return count($val) > 0;
        }

        return false;
    }
}

if (!function_exists('get_sub_field')) {
    /**
     * Retrieve a sub-field value from a repeater row, group, or flexible content block.
     *
     * @param array|object|string $row Row array or object (or subfield name if transposed)
     * @param string|array|object|null $subFieldName Subfield name (or row array/object if transposed)
     * @param mixed $default
     * @return mixed
     */
    function get_sub_field($row, $subFieldName = null, $default = null)
    {
        // Support developer parameter transposition ($fieldName, $row)
        if (is_string($row) && (is_array($subFieldName) || is_object($subFieldName))) {
            $temp = $row;
            $row = $subFieldName;
            $subFieldName = $temp;
        }

        if (is_string($subFieldName) && is_array($row)) {
            return $row[$subFieldName] ?? $default;
        }

        if (is_string($subFieldName) && is_object($row)) {
            return $row->{$subFieldName} ?? $default;
        }

        return $default;
    }
}

if (!function_exists('get_flexible_content')) {
    /**
     * Retrieve decoded flexible content layout blocks.
     *
     * @param string $fieldName
     * @param mixed $entity
     * @return array
     */
    function get_flexible_content(string $fieldName, $entity = null): array
    {
        $val = get_field($fieldName, $entity);
        if (empty($val)) {
            return [];
        }

        if (is_string($val)) {
            $decoded = json_decode($val, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            return [];
        }

        if (is_array($val)) {
            return $val;
        }

        return [];
    }
}
