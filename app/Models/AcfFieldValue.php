<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcfFieldValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type',
        'entity_id',
        'field_name',
        'field_id',
        'value',
    ];

    public function field()
    {
        return $this->belongsTo(AcfField::class, 'field_id');
    }

    /**
     * Parse formatted value. If JSON (e.g. for repeater, gallery, or flexible content), decode it.
     * Leaves plain strings, numbers, and booleans in their expected types.
     */
    public function getFormattedValueAttribute()
    {
        $raw = $this->value;
        if (is_null($raw)) {
            return null;
        }

        $fieldType = $this->field?->type;

        // 1. Boolean field types
        if ($fieldType === 'boolean' || $fieldType === 'true_false') {
            if ($raw === '1' || $raw === 'true' || $raw === 1 || $raw === true) {
                return true;
            }
            if ($raw === '0' || $raw === 'false' || $raw === 0 || $raw === false || $raw === '') {
                return false;
            }
        }

        // 2. Numeric field types
        if ($fieldType === 'number' || $fieldType === 'range') {
            if ($raw === '') {
                return null;
            }
            if (is_numeric($raw)) {
                return str_contains((string) $raw, '.') ? (float) $raw : (int) $raw;
            }
        }

        // 3. Empty string handling for array types vs scalar types
        if ($raw === '') {
            if (in_array($fieldType, ['repeater', 'flexible_content', 'gallery', 'checkbox'], true)) {
                return [];
            }
            return '';
        }

        // 4. JSON array/object decode
        $trimmed = trim($raw);
        if (str_starts_with($trimmed, '[') || str_starts_with($trimmed, '{')) {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_object($decoded))) {
                return $decoded;
            }
        }

        // 5. Fallback for array field types with empty JSON array string
        if (in_array($fieldType, ['repeater', 'flexible_content', 'gallery', 'checkbox'], true) && $trimmed === '[]') {
            return [];
        }

        // 6. Generic boolean string detection when field definition is not attached
        if ($raw === 'true') {
            return true;
        }
        if ($raw === 'false') {
            return false;
        }

        return $raw;
    }
}
