<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $counts = [
            'all' => Service::withoutTrashed()->count(),
            'published' => Service::withoutTrashed()->where('status', 'published')->publicationDue()->count(),
            'draft' => Service::withoutTrashed()->where('status', 'draft')->count(),
            'trash' => Service::onlyTrashed()->count(),
        ];

        $query = Service::query();

        $category = $request->query('category');
        $sort = $request->query('sort');
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if (filled($category)) {
            $query->where(function ($q) use ($category) {
                $q->where('category', $category)->orWhereJsonContains('categories', $category);
            });
        }

        if ($status === 'trash') {
            $query->onlyTrashed();
        } elseif ($status === 'scheduled') {
            $query->scheduled();
        } elseif ($status === 'published') {
            $query->where('status', 'published')->publicationDue();
        } elseif ($status === 'draft') {
            $query->where('status', 'draft');
        } else {
            $query->withoutTrashed();
        }

        if ($sort === 'title') {
            $query->orderBy('title', $dir);
        } elseif ($sort === 'date') {
            $query->orderBy('created_at', $dir);
        } elseif ($status === 'trash') {
            $query->orderBy('deleted_at', 'desc');
        } elseif ($status === 'scheduled') {
            $query->orderBy('published_at');
        } else {
            $query->orderBy('sort_order', 'asc');
        }

        if ($request->filled('per_page')) {
            session(['admin_per_page.services' => max(5, min(100, (int) $request->query('per_page')))]);
        }
        $perPage = (int) session('admin_per_page.services', 20);
        $services = $query->with('author')->paginate($perPage)->withQueryString();

        return view('admin.services.index', compact('services', 'counts', 'status', 'perPage'));
    }

    public function create()
    {
        $service = new Service();
        $matchingGroups = collect();
        $fieldValues = [];
        return view('admin.services.create', compact('service', 'matchingGroups', 'fieldValues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'category' => 'nullable|string|max:100',
            'categories' => 'nullable|array|min:1|max:10',
            'categories.*' => 'required|string|max:100|distinct',
            'short_description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'banner_image' => 'nullable|string|max:255',
            'gallery' => 'nullable|array|max:20',
            'gallery.*' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|string',
            'canonical_url' => 'nullable|string',
            'twitter_card' => 'sometimes|required|in:summary,summary_large_image',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',
            'twitter_image' => 'nullable|string|max:255',
            'acf' => 'nullable|array',
            'acf.*' => 'nullable',
            'acf.*.title' => 'nullable|string|max:255',
            'acf.*.url' => ['nullable', 'string', 'max:2048'],
            'acf.*.target' => 'nullable|string|max:20',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        }

        if ($request->has('gallery_present')) {
            $validated['gallery'] = array_values(array_filter($validated['gallery'] ?? []));
        }

        if (isset($validated['categories'])) {
            $validated['category'] = reset($validated['categories']);
        } elseif (isset($validated['category'])) {
            $validated['categories'] = [$validated['category']];
        }
        $validated['is_trending'] = $request->boolean('is_trending');
        $service = Service::create($validated + ['author_id' => $request->user()->id]);

        if ($request->has('acf') || $request->has('acf_present')) {
            $service->sync_custom_fields($request->input('acf', []), $request->input('acf_present', []), 'services');
        }

        if ($request->input('submit_action') === 'save_close') {
            return redirect()->route('admin.services.index')->with('success', 'Service "' . $service->title . '" created successfully.');
        }

        return redirect()->route('admin.services.edit', $service)->with('success', 'Service "' . $service->title . '" created successfully.');
    }

    public function categories()
    {
        $services = Service::withoutTrashed()->get();
        $categories = $services->flatMap(fn ($item) => $item->categoryNames())->unique()->sort()->values();
        return view('admin.services.categories', compact('categories', 'services'));
    }

    public function edit(Service $service)
    {
        $allGroups = AcfFieldGroup::with(['fields.subFields'])->where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $matchingGroups = $allGroups->filter(function ($group) use ($service) {
            return $group->matchesEntity($service, 'services');
        });

        $fieldValues = [];
        $records = $service->customFieldValues()->get();
        foreach ($records as $record) {
            $fieldValues[$record->field_name] = $record->formatted_value;
        }

        return view('admin.services.edit', compact('service', 'matchingGroups', 'fieldValues'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'slug' => \App\Support\ContentPermalink::slugRules($service),
            'title' => 'required|string|max:255',
            'category' => 'required_without:categories|string|max:100',
            'categories' => 'required_without:category|array|min:1|max:10',
            'categories.*' => 'required|string|max:100|distinct',
            'short_description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'image' => 'nullable|string|max:255',
            'banner_image' => 'nullable|string|max:255',
            'gallery' => 'nullable|array|max:20',
            'gallery.*' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'og_image' => 'nullable|string|max:255',
            'canonical_url' => 'nullable|string|max:255',
            'twitter_card' => 'sometimes|required|in:summary,summary_large_image',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',
            'twitter_image' => 'nullable|string|max:255',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
            'acf' => 'nullable|array',
            'acf.*' => 'nullable',
            'acf.*.title' => 'nullable|string|max:255',
            'acf.*.url' => ['nullable', 'string', 'max:2048'],
            'acf.*.target' => 'nullable|string|max:20',
        ]);

        if ($request->has('gallery_present')) {
            $validated['gallery'] = array_values(array_filter($validated['gallery'] ?? []));
        }

        if (isset($validated['categories'])) {
            $validated['category'] = reset($validated['categories']);
        } elseif (isset($validated['category'])) {
            $validated['categories'] = [$validated['category']];
        }
        $validated['is_trending'] = $request->boolean('is_trending');
        $service->update(\App\Support\ContentPermalink::preserveOriginal($service, $validated));

        if ($request->has('acf') || $request->has('acf_present')) {
            $service->sync_custom_fields($request->input('acf', []), $request->input('acf_present', []), 'services');
        }

        if ($request->input('submit_action') === 'save_close') {
            return redirect()->route('admin.services.index')->with('success', 'Service "' . $service->title . '" updated successfully.');
        }

        return redirect()->route('admin.services.edit', $service)->with('success', 'Service "' . $service->title . '" saved successfully.');
    }

    public function destroy(Service $service)
    {
        $service->delete(); // Soft delete
        return redirect()->route('admin.services.index')->with('success', 'Service "' . $service->title . '" moved to Trash.');
    }

    public function restore($id)
    {
        $service = Service::onlyTrashed()->findOrFail($id);
        $service->restore();
        return redirect()->route('admin.services.index', ['status' => 'trash'])->with('success', 'Service "' . $service->title . '" restored successfully.');
    }

    public function forceDelete($id)
    {
        $service = Service::onlyTrashed()->findOrFail($id);
        $service->customFieldValues()->delete();
        $service->forceDelete(); // Permanently remove from database
        return redirect()->route('admin.services.index', ['status' => 'trash'])->with('success', 'Service "' . $service->title . '" permanently removed from database.');
    }

    public function emptyTrash()
    {
        $trashed = Service::onlyTrashed()->get();
        foreach ($trashed as $service) {
            $service->customFieldValues()->delete();
            $service->forceDelete();
        }
        return redirect()->route('admin.services.index')->with('success', 'Services trash emptied successfully.');
    }
}
