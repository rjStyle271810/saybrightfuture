<?php

namespace App\Support;

use App\Models\Page;
use App\Models\SectionPost;
use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ContentPermalink
{
    public static function url(Page|Service $record): string
    {
        if ($record instanceof Service) {
            $slug = self::editableSlug($record) ?: $record->slug;
            if (ModuleManager::enabled('services.categories') && filled($record->category)) {
                return route('services.show.categorized', [Str::slug($record->category), $slug]);
            }

            return $record->slug === 'cleaning-services'
                ? route('services.cleaning') : route('services.show', $record->slug);
        }

        return match ($record->slug) {
            'home' => route('home'),
            'accommodation-support' => route('services.accommodation'),
            'cleaning-services' => route('services.cleaning'),
            default => route('pages.show', $record->slug),
        };
    }

    public static function prefix(Page|Service $record): string
    {
        if ($record instanceof Service) {
            if (ModuleManager::enabled('services.categories') && filled($record->category)) {
                return rtrim(url('services/' . Str::slug($record->category)), '/') . '/';
            }

            return rtrim(url('services'), '/') . '/';
        }

        return rtrim(url('/'), '/') . '/';
    }

    public static function blogUrl(SectionPost $post): string
    {
        $cats = $post->categoryNames();
        if (ModuleManager::enabled('blog.categories') && !empty($cats)) {
            return route('blog.show.categorized', [Str::slug((string) reset($cats)), $post->slug]);
        }

        return route('blog.show', $post->slug);
    }

    public static function blogPrefix(SectionPost $post): string
    {
        $cats = $post->categoryNames();
        if (ModuleManager::enabled('blog.categories') && !empty($cats)) {
            return rtrim(url('blog/' . Str::slug((string) reset($cats))), '/') . '/';
        }

        return rtrim(url('blog'), '/') . '/';
    }

    public static function editableSlug(Page|Service $record): ?string
    {
        return $record instanceof Service && $record->slug === 'cleaning-services' ? 'cleaning' : $record->slug;
    }

    public static function slugRules(Page|Service $record): array
    {
        $table = $record->getTable();
        $reserved = $record instanceof Page
            ? ['home', 'blog', 'admin', 'login', 'register', 'forgot-password', 'banners', 'testimonials', 'services']
            : ($record->slug === 'cleaning-services' ? [] : ['cleaning']);

        return [
            'sometimes', 'required', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            Rule::unique($table, 'slug')->ignore($record->id),
            Rule::unique($table, 'original_slug')->ignore($record->id),
            Rule::notIn($reserved),
        ];
    }

    public static function preserveOriginal(Page|Service $record, array $values): array
    {
        if ($record instanceof Page && $record->slug === 'home') {
            unset($values['slug']);
        }

        if ($record instanceof Service && $record->slug === 'cleaning-services' && ($values['slug'] ?? null) === 'cleaning') {
            unset($values['slug']);
        }

        if (isset($values['slug']) && $values['slug'] !== $record->slug) {
            $values['original_slug'] = $record->original_slug ?: $record->slug;
        }

        return $values;
    }
}
