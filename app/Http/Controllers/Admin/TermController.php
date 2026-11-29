<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcfFieldGroup;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TermController extends Controller
{
    private function guardTaxonomy(?string $taxonomy): void
    {
        $map = [
            'blog_category' => 'blog.categories',
            'blog_tag' => 'blog.tags',
            'service_category' => 'services.categories',
            'faq_category' => 'faqs',
        ];
        if ($taxonomy && isset($map[$taxonomy]) && !\App\Support\ModuleManager::enabled($map[$taxonomy])) {
            abort(404);
        }
    }

    /**
     * Display listing of terms with taxonomy filters.
     */
    public function index(Request $request, ?string $taxonomy = null)
    {
        $currentTaxonomy = $taxonomy ?? $request->query('taxonomy', 'all');
        $this->guardTaxonomy($currentTaxonomy);
        $search = $request->query('search');

        $query = Term::query();

        if ($currentTaxonomy && $currentTaxonomy !== 'all') {
            $query->where('taxonomy', $currentTaxonomy);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $terms = $query->with('parent')
            ->orderBy('taxonomy', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all' => Term::count(),
            'blog_category' => Term::where('taxonomy', 'blog_category')->count(),
            'service_category' => Term::where('taxonomy', 'service_category')->count(),
            'faq_category' => Term::where('taxonomy', 'faq_category')->count(),
            'blog_tag' => Term::where('taxonomy', 'blog_tag')->count(),
        ];

        $taxonomyOptions = [
            'blog_category' => 'Blog Categories',
            'service_category' => 'Service Categories',
            'faq_category' => 'FAQ Categories',
            'blog_tag' => 'Blog Tags',
        ];

        // Potential parent terms for the selected taxonomy in the add form
        $parentTerms = Term::when($currentTaxonomy !== 'all', fn($q) => $q->where('taxonomy', $currentTaxonomy))
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.terms.index', compact(
            'terms',
            'currentTaxonomy',
            'counts',
            'taxonomyOptions',
            'parentTerms',
            'search'
        ));
    }

    /**
     * Alias for filtered taxonomy route.
     */
    public function indexTaxonomy(Request $request, string $taxonomy)
    {
        return $this->index($request, $taxonomy);
    }

    /**
     * Store a newly created term.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'taxonomy' => 'required|string|in:category,tag,blog_category,service_category,faq_category,blog_tag',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|integer|exists:terms,id',
        ]);
        $this->guardTaxonomy($validated['taxonomy']);

        $slug = Str::slug($validated['slug'] ?: $validated['name']);
        if (empty($slug)) {
            $slug = 'term-' . Str::random(6);
        }

        $originalSlug = $slug;
        if ($request->expectsJson()) {
            $existing = Term::where('taxonomy', $validated['taxonomy'])->where('slug', $originalSlug)->first();
            if ($existing) {
                return response()->json(['success' => true, 'term' => $existing, 'created' => false]);
            }
        }

        $counter = 1;
        while (Term::where('taxonomy', $validated['taxonomy'])->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        $term = Term::create($validated);

        // Sync custom fields if any were submitted
        if ($request->has('acf') || $request->has('acf_present')) {
            $term->sync_custom_fields(
                $request->input('acf', []),
                $request->input('acf_present', []),
                'taxonomy'
            );
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'term' => $term, 'created' => true]);
        }

        return redirect()->route('admin.terms.taxonomy', $term->taxonomy)
            ->with('success', "{$term->taxonomy_label} '{$term->name}' created successfully.");
    }

    /**
     * Show edit form with matching ACF custom fields metabox.
     */
    public function edit(Term $term)
    {
        // 1. Find matching ACF Field Groups
        $matchingGroups = AcfFieldGroup::with(['fields.subFields'])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->filter(fn ($group) => $group->matchesEntity($term, 'taxonomy'));

        // 2. Resolve current values
        $fieldValues = [];
        foreach ($matchingGroups as $group) {
            foreach ($group->fields as $field) {
                $fieldValues[$field->name] = $term->get_field($field->name);
            }
        }

        // 3. Parent terms of same taxonomy
        $parentTerms = Term::where('taxonomy', $term->taxonomy)
            ->where('id', '!=', $term->id)
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.terms.edit', compact(
            'term',
            'matchingGroups',
            'fieldValues',
            'parentTerms'
        ));
    }

    /**
     * Update term and its ACF custom fields.
     */
    public function update(Request $request, Term $term)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'taxonomy' => 'required|string|in:category,tag,blog_category,service_category,faq_category,blog_tag',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|integer|exists:terms,id',
        ]);
        $this->guardTaxonomy($validated['taxonomy']);

        $slug = Str::slug($validated['slug'] ?: $validated['name']);
        if (empty($slug)) {
            $slug = 'term-' . Str::random(6);
        }

        $originalSlug = $slug;
        $counter = 1;
        while (Term::where('taxonomy', $validated['taxonomy'])->where('slug', $slug)->where('id', '!=', $term->id)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        $term->update($validated);

        // Sync custom fields
        $term->sync_custom_fields(
            $request->input('acf', []),
            $request->input('acf_present', []),
            'taxonomy'
        );

        return redirect()->route('admin.terms.edit', $term)
            ->with('success', "{$term->taxonomy_label} '{$term->name}' updated successfully.");
    }

    /**
     * Remove term.
     */
    public function destroy(Term $term)
    {
        $tax = $term->taxonomy;
        $name = $term->name;
        $term->delete();

        return redirect()->route('admin.terms.taxonomy', $tax)
            ->with('success', "Taxonomy item '{$name}' deleted successfully.");
    }
}
