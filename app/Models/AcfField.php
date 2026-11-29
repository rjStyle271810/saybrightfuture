<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcfField extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_group_id',
        'parent_id',
        'label',
        'name',
        'key',
        'type',
        'instructions',
        'required',
        'default_value',
        'options',
        'sort_order',
    ];

    protected $casts = [
        'required' => 'boolean',
        'options' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($field) {
            if (empty($field->key)) {
                $field->key = 'field_' . \Illuminate\Support\Str::random(12);
            }
        });
    }

    public function group()
    {
        return $this->belongsTo(AcfFieldGroup::class, 'field_group_id');
    }

    public function parent()
    {
        return $this->belongsTo(AcfField::class, 'parent_id');
    }

    public function subFields()
    {
        return $this->hasMany(AcfField::class, 'parent_id')->orderBy('sort_order', 'asc');
    }
}
