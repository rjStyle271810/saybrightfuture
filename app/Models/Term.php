<?php

namespace App\Models;

use App\Traits\HasCustomFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Term extends Model
{
    use HasFactory, SoftDeletes, HasCustomFields;

    protected $fillable = [
        'name',
        'slug',
        'taxonomy',
        'description',
        'parent_id',
        'count',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'count' => 'integer',
    ];

    /**
     * Scope query to a specific taxonomy or all.
     */
    public function scopeTaxonomy($query, $tax)
    {
        if ($tax && $tax !== 'all') {
            return $query->where('taxonomy', $tax);
        }
        return $query;
    }

    /**
     * Parent term relationship.
     */
    public function parent()
    {
        return $this->belongsTo(Term::class, 'parent_id');
    }

    /**
     * Children terms relationship.
     */
    public function children()
    {
        return $this->hasMany(Term::class, 'parent_id');
    }

    /**
     * Human-readable taxonomy label.
     */
    public function getTaxonomyLabelAttribute(): string
    {
        return match ($this->taxonomy) {
            'blog_category' => 'Blog Category',
            'service_category' => 'Service Category',
            'faq_category' => 'FAQ Category',
            'blog_tag' => 'Blog Tag',
            'category' => 'Category',
            'tag' => 'Tag',
            default => ucwords(str_replace('_', ' ', (string) $this->taxonomy)),
        };
    }

    /**
     * Badge CSS class for taxonomy.
     */
    public function getTaxonomyBadgeClassAttribute(): string
    {
        return match ($this->taxonomy) {
            'blog_category' => 'bg-primary-subtle text-primary border border-primary-subtle',
            'service_category' => 'bg-success-subtle text-success border border-success-subtle',
            'faq_category' => 'bg-warning-subtle text-warning border border-warning-subtle',
            'blog_tag' => 'bg-info-subtle text-info border border-info-subtle',
            'category' => 'bg-purple-subtle text-purple border border-purple-subtle',
            'tag' => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
            default => 'bg-light text-dark border',
        };
    }
}
