<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\SectionPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SectionPostController extends Controller
{
    public function index(Request $request)
    {
        $kind = $this->kind($request);
        $status = $request->query('status', 'all');
        $category = $request->query('category');
        $tag = $request->query('tag');
        if ($request->filled('per_page')) {
            session(["admin_per_page.{$kind}" => max(5, min(100, (int) $request->query('per_page')))]);
        }
        $sort = $request->query('sort');
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        $perPage = (int) session("admin_per_page.{$kind}", 20);
        $postsQuery = SectionPost::where('kind', $kind)
            ->when($status === 'trash', fn ($query) => $query->onlyTrashed())
            ->when($status === 'scheduled', fn ($query) => $query->scheduled())
            ->when($status === 'published', fn ($query) => $query->where('status', 'published')->publicationDue())
            ->when($status === 'draft', fn ($query) => $query->where('status', 'draft'))
            ->when($kind === 'blog' && filled($category), fn ($query) => $query->whereJsonContains('categories', $category))
            ->when($kind === 'blog' && filled($tag), function ($query) use ($tag) {
                $query->where(function ($q) use ($tag) {
                    $q->whereJsonContains('tags', $tag)
                        ->orWhereJsonContains('tags', Str::headline($tag))
                        ->orWhereJsonContains('tags', strtolower($tag));
                });
            })
            ->with('author');

        if ($sort === 'title') {
            $postsQuery->orderBy('title', $dir);
        } elseif ($sort === 'date') {
            $postsQuery->orderBy('created_at', $dir);
        } else {
            $postsQuery->orderBy('sort_order')->orderBy('id');
        }

        $posts = $postsQuery->paginate($perPage)->withQueryString();

        return view('admin.section-posts.index', compact('kind', 'status', 'posts', 'category', 'tag', 'perPage'));
    }

    public function create(Request $request)
    {
        $kind = $this->kind($request);
        $post = new SectionPost(['kind' => $kind]);
        $matchingGroups = $this->matchingFieldGroups($post, $kind);
        $fieldValues = [];
        $allCategories = BlogCategory::orderBy('name')->get();
        $mostUsedCategories = BlogCategory::all()->sortByDesc('posts_count')->values()->take(5);
        $popularTags = BlogTag::all()->sortByDesc('posts_count')->values()->take(15);

        return view('admin.section-posts.edit', compact('kind', 'post', 'matchingGroups', 'fieldValues', 'allCategories', 'mostUsedCategories', 'popularTags'));
    }

    public function store(Request $request)
    {
        $kind = $this->kind($request);
        $validated = $this->validated($request);
        $post = SectionPost::create($validated + ['kind' => $kind, 'author_id' => $request->user()->id]);
        $this->saveCustomFields($request, $post, $kind);

        if (!empty($validated['tags']) && is_array($validated['tags'])) {
            BlogTag::syncFromNames($validated['tags']);
        }

        return redirect()->route("admin.{$kind}.edit", $post)->with('success', 'Saved.');
    }

    public function edit(Request $request, int $id)
    {
        $kind = $this->kind($request);
        $post = SectionPost::where('kind', $kind)->findOrFail($id);
        $matchingGroups = $this->matchingFieldGroups($post, $kind);
        $fieldValues = $post->customFieldValues()->get()->mapWithKeys(
            fn ($record) => [$record->field_name => $record->formatted_value]
        )->all();
        $allCategories = BlogCategory::orderBy('name')->get();
        $mostUsedCategories = BlogCategory::all()->sortByDesc('posts_count')->values()->take(5);
        $popularTags = BlogTag::all()->sortByDesc('posts_count')->values()->take(15);

        return view('admin.section-posts.edit', compact('kind', 'post', 'matchingGroups', 'fieldValues', 'allCategories', 'mostUsedCategories', 'popularTags'));
    }

    public function update(Request $request, int $id)
    {
        $kind = $this->kind($request);
        $post = SectionPost::where('kind', $kind)->findOrFail($id);
        $validated = $this->validated($request, $id);
        $post->update($validated);
        $this->saveCustomFields($request, $post, $kind);

        if (!empty($validated['tags']) && is_array($validated['tags'])) {
            BlogTag::syncFromNames($validated['tags']);
        }

        return $request->input('submit_action') === 'save_back'
            ? redirect()->route("admin.{$kind}.index")->with('success', 'Updated.')
            : back()->with('success', 'Updated.');
    }

    private function matchingFieldGroups(SectionPost $post, string $kind)
    {
        return AcfFieldGroup::with(['fields.subFields'])->where('is_active', true)->orderBy('sort_order')
            ->get()->filter(fn (AcfFieldGroup $group) => $group->matchesEntity($post, $kind));
    }

    private function saveCustomFields(Request $request, SectionPost $post, string $kind): void
    {
        $groupIds = $this->matchingFieldGroups($post, $kind)->modelKeys();
        foreach ($request->input('acf', []) as $fieldName => $value) {
            $field = AcfField::whereIn('field_group_id', $groupIds)->where('name', $fieldName)->first();
            if ($field) {
                $post->update_field($fieldName, $value, $field->id);
            }
        }
    }

    public function destroy(Request $request, int $id)
    {
        $kind = $this->kind($request);
        SectionPost::where('kind', $kind)->findOrFail($id)->delete();

        return redirect()->route("admin.{$kind}.index")->with('success', 'Moved to Trash.');
    }

    public function restore(Request $request, int $id)
    {
        SectionPost::where('kind', $this->kind($request))->onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Restored.');
    }

    public function quickEdit(Request $request, string $module, int $id)
    {
        $query = match ($module) {
            'pages' => \App\Models\Page::query(),
            'services' => \App\Models\Service::query(),
            'faqs' => \App\Models\Faq::query(),
            'banners', 'testimonials', 'blog' => SectionPost::where('kind', $module),
            default => abort(404),
        };
        $record = $query->findOrFail($id);
        $rules = [
            'title' => 'required|string|max:255',
            'status' => $module === 'pages' ? 'required|in:published,draft,archived' : 'required|in:published,draft',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
        ];
        if ($module === 'blog') {
            $rules['slug'] = ['sometimes', 'required', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('section_posts', 'slug')->where('kind', 'blog')->ignore($record->id)];
        } elseif (in_array($module, ['pages', 'services'], true)) {
            $rules['slug'] = \App\Support\ContentPermalink::slugRules($record);
        }
        $validated = $request->validate($rules);
        $updates = [
            $module === 'faqs' ? 'question' : 'title' => $validated['title'],
            'status' => $validated['status'],
            ...array_intersect_key($validated, ['published_at' => true]),
        ];
        $updates += array_intersect_key($validated, ['slug' => true]);
        if (in_array($module, ['pages', 'services'], true)) {
            $updates = \App\Support\ContentPermalink::preserveOriginal($record, $updates);
        }
        $record->update($updates);

        return back()->with('success', 'Updated.');
    }

    public function bulkAction(Request $request, string $module)
    {
        $action = $request->input('bulk_action');
        $ids = array_values(array_filter(array_map('intval', (array) $request->input('ids', []))));

        if (empty($ids) || !$action) {
            return back();
        }

        $query = match ($module) {
            'pages' => \App\Models\Page::query(),
            'services' => \App\Models\Service::query(),
            'faqs' => \App\Models\Faq::query(),
            'banners', 'testimonials', 'blog' => SectionPost::where('kind', $module),
            default => abort(404),
        };

        if ($action === 'publish') {
            $query->whereIn('id', $ids)->update(['status' => 'published']);
        } elseif ($action === 'draft') {
            $query->whereIn('id', $ids)->update(['status' => 'draft']);
        } elseif ($action === 'trash') {
            if ($module === 'pages') {
                $query->where('slug', '!=', 'home');
            }
            $query->whereIn('id', $ids)->get()->each->delete();
        } elseif ($action === 'restore') {
            $query->onlyTrashed()->whereIn('id', $ids)->restore();
        } elseif ($action === 'force_delete') {
            if ($module === 'pages') {
                $query->where('slug', '!=', 'home');
            }
            $query->onlyTrashed()->whereIn('id', $ids)->get()->each->forceDelete();
        }

        return back()->with('success', 'Bulk action applied successfully.');
    }

    public function toggleTrending(Request $request, string $module, int $id)
    {
        $record = match ($module) {
            'services' => \App\Models\Service::findOrFail($id),
            'faqs' => \App\Models\Faq::findOrFail($id),
            'testimonials', 'blog' => SectionPost::where('kind', $module)->findOrFail($id),
            default => abort(404),
        };

        $record->is_trending = $request->has('is_trending')
            ? $request->boolean('is_trending')
            : !$record->is_trending;
        $record->save();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'is_trending' => (bool) $record->is_trending]);
        }

        return back()->with('success', 'Trending status updated.');
    }

    private function kind(Request $request): string
    {
        return explode('.', $request->route()->getName())[1];
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'eyebrow' => 'nullable|string|max:255',
            'content' => 'nullable|string|max:20000',
            'image' => 'nullable|string|max:255',
            'banner_image' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
            'sort_order' => 'required|integer|min:0|max:99999',
            'acf' => 'nullable|array',
            'acf.*.title' => 'nullable|string|max:100',
            'acf.*.url' => ['nullable', 'string', 'max:2048', 'regex:~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[a-zA-Z0-9_-]+|mailto:[^\s]+|tel:[+\d(). -]+)$~i'],
        ];
        if ($this->kind($request) === 'banners') {
            $rules += [
                'button_label' => 'nullable|string|max:100',
                'highlight_text' => 'nullable|string|max:191',
                'mobile_image' => 'nullable|string|max:191',
                'caption' => 'nullable|string|max:191',
                'secondary_label' => 'nullable|string|max:100',
                'secondary_url' => ['nullable', 'string', 'max:191', 'regex:~^(?:https?://[^\s]+|/(?![/\x5c])[^\s]*|#[a-zA-Z0-9_-]+)$~i'],
                'button_url' => ['nullable', 'string', 'max:255', 'regex:~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[a-zA-Z0-9_-]+)$~i'],
            ];
        }

        if ($this->kind($request) === 'blog') {
            $unique = Rule::unique('section_posts', 'slug')->where('kind', 'blog');
            if ($id !== null) {
                $unique->ignore($id);
            }
            $rules += [
                'slug' => ['required', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $unique],
                'excerpt' => 'nullable|string|max:1000',
                'categories' => 'required|array|min:1|max:20',
                'categories.*' => ['required', 'string', 'distinct'],
                'tags' => 'nullable|string|max:1000',
            ];
        }

        $validated = $request->validate($rules);
        $validated['is_trending'] = $request->boolean('is_trending');
        if (array_key_exists('tags', $validated)) {
            $validated['tags'] = array_values(array_unique(array_filter(array_map('trim', explode(',', $validated['tags'] ?? '')))));
        }

        return $validated;
    }
}
