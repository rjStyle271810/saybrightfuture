<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogTag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function posts()
    {
        return SectionPost::where('kind', 'blog')
            ->where(function ($query) {
                $query->whereJsonContains('tags', $this->slug)
                    ->orWhereJsonContains('tags', $this->name);
            });
    }

    public function getPostsCountAttribute(): int
    {
        return SectionPost::where('kind', 'blog')
            ->withoutTrashed()
            ->where(function ($query) {
                $query->whereJsonContains('tags', $this->slug)
                    ->orWhereJsonContains('tags', $this->name);
            })
            ->count();
    }

    public static function syncFromNames(array $tags): void
    {
        foreach ($tags as $tag) {
            $name = trim((string) $tag);
            if ($name === '') {
                continue;
            }
            $slug = Str::slug($name);
            if ($slug === '') {
                continue;
            }

            static::firstOrCreate(
                ['slug' => $slug],
                ['name' => Str::headline($name), 'description' => null]
            );
        }
    }
}
