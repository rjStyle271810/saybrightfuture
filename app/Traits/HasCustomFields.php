<?php

namespace App\Traits;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\AcfFieldValue;
use App\Services\AcfFieldManager;

trait HasCustomFields
{
    protected ?\Illuminate\Support\Collection $cachedCustomFieldsMap = null;

    public function customFieldValues()
    {
        return $this->morphMany(AcfFieldValue::class, 'entity', 'entity_type', 'entity_id');
    }

    /**
     * Retrieve a custom field value for this entity (WordPress ACF syntax).
     */
    public function get_field(string $name, $default = null)
    {
        if ($this->cachedCustomFieldsMap === null) {
            $this->cachedCustomFieldsMap = AcfFieldValue::with('field')
                ->where('entity_type', get_class($this))
                ->where('entity_id', $this->id)
                ->get()
                ->keyBy('field_name');
        }

        $record = $this->cachedCustomFieldsMap->get($name);

        if (!$record) {
            return $default;
        }

        $formatted = $record->formatted_value;
        return $formatted !== null ? $formatted : $default;
    }

    /**
     * Update or set a custom field value.
     */
    public function update_field(string $name, $value, $fieldId = null)
    {
        $this->cachedCustomFieldsMap = null;
        // Auto-resolve field_id if not explicitly passed
        if ($fieldId === null) {
            $field = AcfField::where('name', $name)->first();
            if ($field) {
                $fieldId = $field->id;
            }
        }

        // Normalize boolean values to integer / string representation
        if (is_bool($value)) {
            $value = $value ? '1' : '0';
        } elseif (is_array($value) || is_object($value)) {
            // Re-index purely numeric-keyed lists to ensure clean JSON arrays [ ... ]
            if (is_array($value) && !empty($value)) {
                $allKeysNumeric = true;
                foreach (array_keys($value) as $k) {
                    if (!is_int($k) && !ctype_digit((string) $k)) {
                        $allKeysNumeric = false;
                        break;
                    }
                }
                if ($allKeysNumeric) {
                    $value = array_values($value);
                }
            }
            $value = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $record = AcfFieldValue::where('entity_type', get_class($this))
            ->where('entity_id', $this->id)
            ->where('field_name', $name)
            ->first();

        if ($record) {
            $record->update([
                'field_id' => $fieldId ?? $record->field_id,
                'value' => $value,
            ]);
            return $record;
        }

        return AcfFieldValue::create([
            'entity_type' => get_class($this),
            'entity_id' => $this->id,
            'field_name' => $name,
            'field_id' => $fieldId,
            'value' => $value,
        ]);
    }

    /**
     * Sync an array of custom field inputs submitted from admin edit forms.
     */
    public function sync_custom_fields(array $acfInputs, array $presentFields = [], ?string $postType = null): void
    {
        // 1. Resolve matching field groups for this entity
        $matchingGroups = AcfFieldGroup::with(['fields.subFields'])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->filter(fn ($group) => $group->matchesEntity($this, $postType ?? 'pages'));

        $groupIds = $matchingGroups->pluck('id');
        $knownFields = AcfField::whereIn('field_group_id', $groupIds)->get()->keyBy('name');

        // 2. Process submitted values
        foreach ($acfInputs as $fieldName => $value) {
            $field = $knownFields->get($fieldName) ?? AcfField::where('name', $fieldName)->first();
            $fieldType = $field?->type;

            $sanitized = AcfFieldManager::sanitizeFieldValue($value, $fieldType);
            $this->update_field($fieldName, $sanitized, $field?->id);
        }

        // 3. Clear any fields that were rendered on screen but not submitted (e.g. emptied repeaters/galleries)
        if (!empty($presentFields)) {
            foreach ($presentFields as $presentFieldName) {
                if (!array_key_exists($presentFieldName, $acfInputs)) {
                    $field = $knownFields->get($presentFieldName) ?? AcfField::where('name', $presentFieldName)->first();
                    $fieldType = $field?->type;
                    $emptyVal = in_array($fieldType, ['repeater', 'gallery', 'checkbox', 'flexible_content'], true) ? [] : null;
                    $this->update_field($presentFieldName, $emptyVal, $field?->id);
                }
            }
        }
    }

    /**
     * Delete a custom field value for this entity.
     */
    public function delete_field(string $name): bool
    {
        return (bool) AcfFieldValue::where('entity_type', get_class($this))
            ->where('entity_id', $this->id)
            ->where('field_name', $name)
            ->delete();
    }

    /**
     * Check if a custom field exists and is not empty.
     */
    public function has_field(string $name): bool
    {
        $val = $this->get_field($name);
        return !empty($val);
    }
}
