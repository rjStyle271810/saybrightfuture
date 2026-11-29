<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcfFieldGroup;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $counts = [
            'all' => Faq::withoutTrashed()->count(),
            'published' => Faq::withoutTrashed()->where('status', 'published')->publicationDue()->count(),
            'draft' => Faq::withoutTrashed()->where('status', 'draft')->count(),
            'trash' => Faq::onlyTrashed()->count(),
        ];

        $query = Faq::query();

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
            $query->orderBy('question', $dir);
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
            session(['admin_per_page.faqs' => max(5, min(100, (int) $request->query('per_page')))]);
        }
        $perPage = (int) session('admin_per_page.faqs', 20);
        $faqs = $query->with('author')->paginate($perPage)->withQueryString();

        return view('admin.faqs.index', compact('faqs', 'counts', 'status', 'perPage'));
    }

    public function create()
    {
        $faq = new Faq();
        $matchingGroups = AcfFieldGroup::with(['fields.subFields'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($g) => $g->matchesEntity(new Faq(), 'faqs'));
        $fieldValues = [];

        return view('admin.faqs.create', compact('faq', 'matchingGroups', 'fieldValues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category' => 'sometimes|required|string|max:100',
            'categories' => 'sometimes|required|array|min:1|max:10',
            'categories.*' => 'required|string|max:100|distinct',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
            'acf' => 'nullable|array',
            'acf.*' => 'nullable',
            'acf_present' => 'nullable|array',
        ]);

        if (isset($validated['categories'])) {
            $validated['category'] = reset($validated['categories']);
        } elseif (isset($validated['category'])) {
            $validated['categories'] = [$validated['category']];
        }
        $validated['is_trending'] = $request->boolean('is_trending');
        $faq = Faq::create($validated + ['author_id' => $request->user()->id, 'category' => 'general']);

        if ($request->has('acf') || $request->has('acf_present')) {
            $faq->sync_custom_fields($request->input('acf', []), $request->input('acf_present', []), 'faqs');
        }

        if ($request->input('submit_action') === 'save_close') {
            return redirect()->route('admin.faqs.index')->with('success', 'FAQ item created successfully.');
        }

        return redirect()->route('admin.faqs.edit', $faq)->with('success', 'FAQ item created successfully.');
    }

    public function edit(Faq $faq)
    {
        $matchingGroups = AcfFieldGroup::with(['fields.subFields'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($g) => $g->matchesEntity($faq, 'faqs'));
        $fieldValues = $faq->customFieldValues()->get()->mapWithKeys(fn ($r) => [$r->field_name => $r->formatted_value])->all();

        return view('admin.faqs.edit', compact('faq', 'matchingGroups', 'fieldValues'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category' => 'sometimes|required|string|max:100',
            'categories' => 'sometimes|required|array|min:1|max:10',
            'categories.*' => 'required|string|max:100|distinct',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date_format:Y-m-d\TH:i',
            'acf' => 'nullable|array',
            'acf.*' => 'nullable',
            'acf_present' => 'nullable|array',
        ]);

        if (isset($validated['categories'])) {
            $validated['category'] = reset($validated['categories']);
        } elseif (isset($validated['category'])) {
            $validated['categories'] = [$validated['category']];
        }
        $validated['is_trending'] = $request->boolean('is_trending');
        $faq->update($validated);

        if ($request->has('acf') || $request->has('acf_present')) {
            $faq->sync_custom_fields($request->input('acf', []), $request->input('acf_present', []), 'faqs');
        }

        if ($request->input('submit_action') === 'save_close') {
            return redirect()->route('admin.faqs.index')->with('success', 'FAQ item updated successfully.');
        }

        return redirect()->route('admin.faqs.edit', $faq)->with('success', 'FAQ item saved successfully.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete(); // Soft delete
        return redirect()->route('admin.faqs.index')->with('success', 'FAQ item moved to Trash.');
    }

    public function restore($id)
    {
        $faq = Faq::onlyTrashed()->findOrFail($id);
        $faq->restore();
        return redirect()->route('admin.faqs.index', ['status' => 'trash'])->with('success', 'FAQ item restored successfully.');
    }

    public function forceDelete($id)
    {
        $faq = Faq::onlyTrashed()->findOrFail($id);
        $faq->forceDelete(); // Permanently remove from database
        return redirect()->route('admin.faqs.index', ['status' => 'trash'])->with('success', 'FAQ item permanently removed from database.');
    }

    public function emptyTrash()
    {
        $trashed = Faq::onlyTrashed()->get();
        foreach ($trashed as $faq) {
            $faq->forceDelete();
        }
        return redirect()->route('admin.faqs.index')->with('success', 'FAQs trash emptied successfully.');
    }
}
