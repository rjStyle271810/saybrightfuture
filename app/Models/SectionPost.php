<?php

namespace App\Models;

use App\Traits\HasPublicationSchedule;
use App\Traits\HasCustomFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SectionPost extends Model
{
    use HasCustomFields, HasPublicationSchedule, SoftDeletes;

    protected $fillable = [
        'kind', 'title', 'eyebrow', 'content', 'image', 'banner_image', 'button_label', 'button_url',
        'sort_order', 'status', 'is_trending', 'published_at', 'author_id', 'slug', 'excerpt', 'categories', 'tags',
        'image_alt', 'highlight_text', 'mobile_image', 'caption', 'secondary_label', 'secondary_url',
    ];

    protected $casts = ['published_at' => 'datetime', 'is_trending' => 'boolean', 'categories' => 'array', 'tags' => 'array'];

    public function categoryNames(): array
    {
        $all = BlogCategory::listForOptions();
        return array_values(array_intersect_key($all, array_flip($this->categories ?? [])));
    }

    public function author()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query, string $kind)
    {
        return $query->where('kind', $kind)->where('status', 'published')->publicationDue()->orderBy('sort_order')->orderBy('id');
    }
}
