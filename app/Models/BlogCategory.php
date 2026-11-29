<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'banner_image',
        'thumbnail_image',
        'sort_order',
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function posts()
    {
        return SectionPost::where('kind', 'blog')
            ->whereJsonContains('categories', $this->slug);
    }

    public function getPostsCountAttribute(): int
    {
        return SectionPost::where('kind', 'blog')
            ->withoutTrashed()
            ->whereJsonContains('categories', $this->slug)
            ->count();
    }

    public static function listForOptions(): array
    {
        $fromDb = static::orderBy('name')->pluck('name', 'slug')->all();
        $fromConfig = config('blog-categories', []);

        return array_replace($fromConfig, $fromDb);
    }
}
