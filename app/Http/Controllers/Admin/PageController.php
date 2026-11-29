<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $counts = [
            'all' => Page::withoutTrashed()->count(),
            'published' => Page::withoutTrashed()->where('status', 'published')->publicationDue()->count(),
            'draft' => Page::withoutTrashed()->where('status', 'draft')->count(),
            'trash' => Page::onlyTrashed()->count(),
        ];

        $query = Page::query();

        $sort = $request->query('sort');
        $dir = strtolower((string) $request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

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
            session(['admin_per_page.pages' => max(5, min(100, (int) $request->query('per_page')))]);
        }
        $perPage = (int) session('admin_per_page.pages', 20);
        $pages = $query->with('author')->paginate($perPage)->withQueryString();

        return view('admin.pages.index', compact('pages', 'counts', 'status', 'perPage'));
    }

    public function create()
    {
        $page = new Page();
        $matchingGroups = collect();
        $fieldValues = [];
        return view('admin.pages.create', compact('page', 'matchingGroups', 'fieldValues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'banner_image' => 'nullable|string|max:255',
            'banner_content' => 'nullable|string',
            'template' => 'nullable|string|max:100',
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

        $page = Page::create($validated + ['author_id' => $request->user()->id]);

        if ($request->has('acf') || $request->has('acf_present')) {
            $page->sync_custom_fields($request->input('acf', []), $request->input('acf_present', []), 'pages');
        }

        if ($request->input('submit_action') === 'save_close') {
            return redirect()->route('admin.pages.index')->with('success', 'Page "' . $page->title . '" created successfully.');
        }

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page "' . $page->title . '" created successfully.');
    }

    public function edit(Page $page)
    {
        // Find all ACF Field Groups that match this Page
        $allGroups = AcfFieldGroup::with(['fields.subFields'])->where('is_active', true)->orderBy('sort_order', 'asc')->get();
        
        $matchingGroups = $allGroups->filter(function ($group) use ($page) {
            return $group->matchesEntity($page, 'pages');
        });

        // Load existing custom field values keyed by field_name
        $fieldValues = [];
        $records = $page->customFieldValues()->get();
        foreach ($records as $record) {
            $fieldValues[$record->field_name] = $record->formatted_value;
        }

        return view('admin.pages.edit', compact('page', 'matchingGroups', 'fieldValues'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'slug' => \App\Support\ContentPermalink::slugRules($page),
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'banner_image' => 'nullable|string|max:255',
            'banner_content' => 'nullable|string',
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
            'template' => 'sometimes|required|in:default,home,about,approach,contact,faqs,privacy,service,services,thank-you',
            'status' => 'required|in:published,draft,archived',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
            'acf' => 'nullable|array',
            'acf.*' => 'nullable',
            'acf.*.title' => 'nullable|string|max:255',
            'acf.*.url' => ['nullable', 'string', 'max:2048'],
            'acf.*.target' => 'nullable|string|max:20',
            'gallery' => 'nullable|array|max:20',
            'gallery.*' => 'nullable|string|max:255',
        ]);

        if ($request->has('gallery_present')) {
            $validated['gallery'] = array_values(array_filter($request->input('gallery', [])));
        }

        $page->update(\App\Support\ContentPermalink::preserveOriginal($page, $validated));

        // Process ACF Custom Fields if submitted
        if ($request->has('acf') || $request->has('acf_present')) {
            $page->sync_custom_fields($request->input('acf', []), $request->input('acf_present', []), 'pages');
        }

        // Check if user requested "Save & Close" to return to list
        if ($request->input('submit_action') === 'save_close') {
            return redirect()->route('admin.pages.index')->with('success', 'Page "' . $page->title . '" and custom fields updated successfully.');
        }

        // By default, STAY on the edit page (WordPress behavior)
        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page "' . $page->title . '" and custom fields saved successfully.');
    }

    public function destroy(Page $page)
    {
        $page->delete(); // Soft delete (moves to Trash)
        return redirect()->route('admin.pages.index')->with('success', 'Page "' . $page->title . '" moved to Trash.');
    }

    public function restore($id)
    {
        $page = Page::onlyTrashed()->findOrFail($id);
        $page->restore();
        return redirect()->route('admin.pages.index', ['status' => 'trash'])->with('success', 'Page "' . $page->title . '" restored successfully.');
    }

    public function forceDelete($id)
    {
        $page = Page::onlyTrashed()->findOrFail($id);
        $page->customFieldValues()->delete();
        $page->forceDelete(); // Permanently remove from database
        return redirect()->route('admin.pages.index', ['status' => 'trash'])->with('success', 'Page "' . $page->title . '" permanently removed from database.');
    }

    public function emptyTrash()
    {
        $trashed = Page::onlyTrashed()->get();
        foreach ($trashed as $page) {
            $page->customFieldValues()->delete();
            $page->forceDelete();
        }
        return redirect()->route('admin.pages.index')->with('success', 'Pages trash emptied successfully.');
    }
}
