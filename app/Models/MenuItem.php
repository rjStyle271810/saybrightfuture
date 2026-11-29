<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
        'url',
        'target',
        'css_class',
        'type',
        'model_type',
        'model_id',
        'sort_order',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order', 'asc');
    }

    public function page()
    {
        return $this->belongsTo(Page::class, 'model_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'model_id');
    }

    public function getResolvedUrlAttribute(): string
    {
        if ($this->type === 'page' && $this->model_id) {
            $page = $this->relationLoaded('page') ? $this->getRelation('page') : Page::find($this->model_id);
            if ($page) {
                return \App\Support\ContentPermalink::url($page);
            }
        } elseif ($this->type === 'service' && $this->model_id) {
            $service = $this->relationLoaded('service') ? $this->getRelation('service') : Service::find($this->model_id);
            if ($service) {
                return \App\Support\ContentPermalink::url($service);
            }
        }

        if ($this->type === 'article' && $this->model_id) {
            $article = SectionPost::where('kind', 'blog')->find($this->model_id);
            if ($article) {
                return \App\Support\ContentPermalink::blogUrl($article);
            }
        }

        return $this->url ?? '#';
    }

    public function isCurrentUrl(): bool
    {
        $resolved = trim($this->resolved_url);
        if ($resolved === '' || str_starts_with($resolved, '#') || str_starts_with(strtolower($resolved), 'javascript:')) {
            return false;
        }

        $targetUrl = rtrim(url($resolved), '/');
        $currentUrl = rtrim(request()->url(), '/');
        if ($targetUrl === $currentUrl) {
            return true;
        }

        $targetPath = '/' . trim((string) (parse_url($resolved, PHP_URL_PATH) ?? ''), '/');
        $currentPath = '/' . trim((string) request()->getPathInfo(), '/');

        return $targetPath === $currentPath;
    }

    public function hasActiveDescendant(\Illuminate\Support\Collection $itemsByParent): bool
    {
        foreach ($itemsByParent->get($this->id, []) as $child) {
            if ($child->isCurrentUrl() || $child->hasActiveDescendant($itemsByParent)) {
                return true;
            }
        }

        return false;
    }
}
