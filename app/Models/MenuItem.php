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

    public function getResolvedUrlAttribute(): string
    {
        if ($this->type === 'page' && $this->model_id) {
            $page = Page::find($this->model_id);
            if ($page) {
                return \App\Support\ContentPermalink::url($page);
            }
        } elseif ($this->type === 'service' && $this->model_id) {
            $service = Service::find($this->model_id);
            if ($service) {
                return \App\Support\ContentPermalink::url($service);
            }
        }

        if ($this->type === 'article' && $this->model_id) {
            $article = SectionPost::where('kind', 'blog')->find($this->model_id);
            if ($article) {
                return route('blog.show', $article->slug);
            }
        }

        return $this->url ?? '#';
    }
}
