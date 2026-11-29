<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\SectionPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::orderBy('name')->get();
        if ($request->filled('menu')) {
            session(['admin_last_menu_id' => (int) $request->query('menu')]);
        }
        $selectedMenuId = $request->query('menu', session('admin_last_menu_id', $menus->first()?->id));
        $currentMenu = Menu::with('items')->find($selectedMenuId)
            ?? ($menus->first() ? Menu::with('items')->find($menus->first()->id) : null);
        if ($currentMenu) {
            session(['admin_last_menu_id' => $currentMenu->id]);
        }

        $pages = Page::withoutTrashed()->orderBy('title')->get();
        $services = Service::withoutTrashed()->orderBy('title')->get();

        $articles = SectionPost::published('blog')->orderBy('title')->get(['id', 'title']);
        $publicLinks = $this->publicLinks();

        return view('admin.menus.index', compact('menus', 'currentMenu', 'pages', 'services', 'articles', 'publicLinks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:50',
        ]);

        $menu = Menu::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'location' => $validated['location'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.menus.index', ['menu' => $menu->id])->with('success', 'Menu created successfully.');
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:50',
            'menu_structure' => 'sometimes|required|json',
        ]);

        $structure = isset($validated['menu_structure'])
            ? Validator::make(['items' => json_decode($validated['menu_structure'], true)], [
                'items' => ['present', 'array', 'list'],
                'items.*.id' => ['required', 'integer', 'distinct'],
                'items.*.parent_id' => ['present', 'nullable', 'integer'],
                'items.*.title' => ['sometimes', 'required', 'string', 'max:255'],
                'items.*.css_class' => ['nullable', 'string', 'max:255'],
            ])->validate()['items']
            : null;

        DB::transaction(function () use ($menu, $validated, $structure) {
            Menu::whereKey($menu->id)->lockForUpdate()->firstOrFail();

            if ($structure !== null) {
                $this->saveMenuHierarchy($menu, $structure);
            }

            $menu->update([
                'name' => $validated['name'],
                'location' => $validated['location'] ?? null,
            ]);
        });

        return redirect()->route('admin.menus.index', ['menu' => $menu->id])->with('success', 'Menu structure saved successfully.');
    }

    public function addItem(Request $request, Menu $menu)
    {
        $type = $request->input('type');

        if ($type === 'page' && $request->has('page_ids')) {
            foreach ($request->input('page_ids', []) as $pageId) {
                $page = Page::find($pageId);
                if ($page) {
                    MenuItem::create([
                        'menu_id' => $menu->id,
                        'title' => $page->title,
                        'url' => url($page->slug === 'home' ? '/' : $page->slug),
                        'type' => 'page',
                        'model_type' => 'Page',
                        'model_id' => $page->id,
                        'sort_order' => MenuItem::where('menu_id', $menu->id)->max('sort_order') + 1,
                    ]);
                }
            }
        } elseif ($type === 'service' && $request->has('service_ids')) {
            foreach ($request->input('service_ids', []) as $serviceId) {
                $service = Service::find($serviceId);
                if ($service) {
                    MenuItem::create([
                        'menu_id' => $menu->id,
                        'title' => $service->title,
                        'url' => url('services/' . $service->slug),
                        'type' => 'service',
                        'model_type' => 'Service',
                        'model_id' => $service->id,
                        'sort_order' => MenuItem::where('menu_id', $menu->id)->max('sort_order') + 1,
                    ]);
                }
            }
        } elseif ($type === 'article') {
            $validated = $request->validate([
                'article_ids' => 'required|array|max:100',
                'article_ids.*' => 'required|integer|distinct',
            ]);
            $order = $menu->items()->max('sort_order') ?? 0;
            foreach (SectionPost::published('blog')->whereKey($validated['article_ids'])->get() as $article) {
                $menu->items()->create([
                    'title' => $article->title,
                    'url' => route('blog.show', $article->slug),
                    'type' => 'article',
                    'model_type' => SectionPost::class,
                    'model_id' => $article->id,
                    'sort_order' => ++$order,
                ]);
            }
        } elseif ($type === 'public-link') {
            $links = collect($this->publicLinks())->collapse();
            $validated = $request->validate([
                'link_keys' => 'required|array|max:20',
                'link_keys.*' => ['required', 'distinct', \Illuminate\Validation\Rule::in($links->keys()->all())],
            ]);
            $order = $menu->items()->max('sort_order') ?? 0;
            foreach ($validated['link_keys'] as $key) {
                $menu->items()->create($links[$key] + ['type' => 'custom', 'sort_order' => ++$order]);
            }
        } elseif ($type === 'custom') {
            $request->validate([
                'link_text' => 'required|string|max:255',
                'link_url' => 'required|string|max:255',
            ]);

            MenuItem::create([
                'menu_id' => $menu->id,
                'title' => $request->link_text,
                'url' => $request->link_url,
                'type' => 'custom',
                'sort_order' => MenuItem::where('menu_id', $menu->id)->max('sort_order') + 1,
            ]);
        }

        return redirect()->route('admin.menus.index', ['menu' => $menu->id])->with('success', 'Item(s) added to menu.');
    }

    private function publicLinks(): array
    {
        $categories = [];
        foreach (config('blog-categories') as $key => $title) {
            $categories['category-'.$key] = ['title' => $title, 'url' => route('blog.index', ['category' => $key])];
        }

        $serviceCategories = [];
        $serviceTerms = \App\Models\Term::where('taxonomy', 'service_category')->orderBy('name')->get();
        foreach ($serviceTerms as $term) {
            $serviceCategories['service-category-'.$term->slug] = [
                'title' => $term->name,
                'url' => url('/services?category='.urlencode($term->slug)),
            ];
        }
        if (empty($serviceCategories)) {
            foreach (Service::withoutTrashed()->get()->flatMap(fn ($s) => $s->categoryNames())->unique()->sort() as $catName) {
                $slug = Str::slug($catName);
                $serviceCategories['service-category-'.$slug] = [
                    'title' => Str::headline($catName),
                    'url' => url('/services?category='.urlencode($slug)),
                ];
            }
        }

        return [
            'archives' => [
                'blog' => ['title' => 'Blog', 'url' => route('blog.index')],
                'faqs' => ['title' => 'FAQs', 'url' => route('faqs')],
                'gallery' => ['title' => 'Gallery', 'url' => route('gallery')],
                'staff-portal' => ['title' => 'Staff Portal', 'url' => route('admin.dashboard')],
            ],
            'categories' => $categories,
            'service_categories' => $serviceCategories,
        ];
    }

    public function removeItem(MenuItem $item)
    {
        $menuId = $item->menu_id;
        DB::transaction(function () use ($item) {
            $item->children()->update(['parent_id' => $item->parent_id]);
            $item->delete();
        });
        return redirect()->route('admin.menus.index', ['menu' => $menuId])->with('success', 'Menu item removed.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Menu deleted.');
    }

    protected function saveMenuHierarchy(Menu $menu, array $items): void
    {
        $existing = $menu->items()->lockForUpdate()->get()->keyBy('id');
        $submitted = collect($items)->keyBy('id');
        if ($existing->keys()->diff($submitted->keys())->isNotEmpty()
            || $submitted->keys()->diff($existing->keys())->isNotEmpty()) {
            throw ValidationException::withMessages(['menu_structure' => 'The menu items changed. Reload the menu and try again.']);
        }

        foreach ($items as $node) {
            $ancestors = [(int) $node['id'] => true];
            $parent = $node['parent_id'];
            while ($parent !== null) {
                if (isset($ancestors[$parent]) || !$submitted->has($parent)) {
                    throw ValidationException::withMessages(['menu_structure' => 'Choose a valid parent for each menu item.']);
                }
                $ancestors[$parent] = true;
                $parent = $submitted[$parent]['parent_id'];
            }
        }

        $orders = [];
        foreach ($items as $node) {
            $item = $existing[$node['id']];
            $parent = $node['parent_id'];
            $group = $parent ?? 0;
            $orders[$group] = ($orders[$group] ?? 0) + 1;
            $cssClass = isset($node['css_class'])
                ? trim((string) preg_replace('/\s+/', ' ', preg_replace('/[^A-Za-z0-9_\- ]/', '', (string) $node['css_class'])))
                : null;
            $item->update([
                'parent_id' => $parent,
                'sort_order' => $orders[$group],
                'title' => isset($node['title']) ? trim($node['title']) : $item->title,
                'css_class' => $cssClass !== '' ? $cssClass : null,
            ]);
        }
    }
}