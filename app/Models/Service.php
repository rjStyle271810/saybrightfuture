<?php

namespace App\Models;

use App\Traits\HasCustomFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasPublicationSchedule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, HasPublicationSchedule, HasCustomFields, SoftDeletes;

    protected $fillable = [
        'author_id',
        'slug',
        'original_slug',
        'title',
        'category',
        'categories',
        'short_description',
        'full_description',
        'features',
        'icon',
        'image',
        'banner_image',
        'gallery',
        'status',
        'is_trending',
        'published_at',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_trending' => 'boolean',
        'categories' => 'array',
        'gallery' => 'array',
        'features' => 'array',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->publicationDue()->orderBy('sort_order', 'asc');
    }

    public function author()
    {
        return $this->belongsTo(User::class);
    }

    public function categoryNames(): array
    {
        return $this->categories ?: array_filter([$this->category]);
    }
}
