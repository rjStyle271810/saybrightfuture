<?php

namespace App\Models;

use App\Traits\HasCustomFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\HasPublicationSchedule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use HasFactory, HasPublicationSchedule, HasCustomFields, SoftDeletes;

    protected $fillable = [
        'author_id',
        'slug',
        'original_slug',
        'title',
        'subtitle',
        'content',
        'sections',
        'template',
        'banner_image',
        'banner_content',
        'gallery',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'canonical_url',
        'sort_order',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'sections' => 'array',
        'gallery' => 'array',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->publicationDue();
    }

    public function author()
    {
        return $this->belongsTo(User::class);
    }
}
