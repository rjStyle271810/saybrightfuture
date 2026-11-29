<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public static function defaultSuggestions(): array
    {
        return [
            [
                'name' => 'Community Participation',
                'slug' => 'community-participation',
                'description' => 'Activities, social groups, and civic events fostering community connection.',
                'banner_image' => '/frontend/assets/images/hero.jpg',
                'thumbnail_image' => '/frontend/assets/images/hero.jpg',
            ],
            [
                'name' => 'Personal Care & Daily Living',
                'slug' => 'personal-care-daily-living',
                'description' => 'Practical daily routines, personal hygiene guidance, and domestic skill building.',
                'banner_image' => '/frontend/assets/images/about.jpg',
                'thumbnail_image' => '/frontend/assets/images/about.jpg',
            ],
            [
                'name' => 'Respite & Short-Term Accommodation',
                'slug' => 'respite-short-term',
                'description' => 'Flexible respite support and comfortable short-term accommodation options.',
                'banner_image' => '/frontend/assets/images/home.jpg',
                'thumbnail_image' => '/frontend/assets/images/home.jpg',
            ],
            [
                'name' => 'Support Coordination & NDIS',
                'slug' => 'support-coordination',
                'description' => 'Navigating NDIS plans, budgets, reviews, and connecting with trusted local providers.',
                'banner_image' => '/frontend/assets/images/hero.jpg',
                'thumbnail_image' => '/frontend/assets/images/hero.jpg',
            ],
            [
                'name' => 'Assistive Technology & Home Mobility',
                'slug' => 'assistive-technology',
                'description' => 'Everyday equipment, adaptive mobility aids, and smart home tools for greater independence.',
                'banner_image' => '/frontend/assets/images/about.jpg',
                'thumbnail_image' => '/frontend/assets/images/about.jpg',
            ],
        ];
    }

    public function index(Request $request)
    {
        $search = $request->query('s');
        $query = BlogCategory::query()->with('parent');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->orderBy('sort_order')->orderBy('name')->get();
        $parentCategories = BlogCategory::whereNull('parent_id')->orderBy('name')->get();
        $suggestions = self::defaultSuggestions();

        return view('admin.blog.categories', compact('categories', 'parentCategories', 'suggestions', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191|unique:blog_categories,slug',
            'description' => 'nullable|string|max:2000',
            'parent_id' => 'nullable|exists:blog_categories,id',
            'banner_image' => 'nullable|string|max:255',
            'thumbnail_image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:99999',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = BlogCategory::where('slug', 'like', $validated['slug'] . '%')->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        $category = BlogCategory::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'category' => $category,
                'message' => 'Category created successfully.',
            ]);
        }

        return redirect()->route('admin.blog.categories')->with('success', 'Category "' . $category->name . '" created.');
    }

    public function edit(BlogCategory $category)
    {
        $parentCategories = BlogCategory::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')->get();
        $suggestions = self::defaultSuggestions();

        return view('admin.blog.categories-edit', compact('category', 'parentCategories', 'suggestions'));
    }

    public function update(Request $request, BlogCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => ['required', 'string', 'max:191', Rule::unique('blog_categories', 'slug')->ignore($category->id)],
            'description' => 'nullable|string|max:2000',
            'parent_id' => ['nullable', 'exists:blog_categories,id', Rule::notIn([$category->id])],
            'banner_image' => 'nullable|string|max:255',
            'thumbnail_image' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:99999',
        ]);

        $category->update($validated);

        return redirect()->route('admin.blog.categories')->with('success', 'Category "' . $category->name . '" updated.');
    }

    public function destroy(BlogCategory $category)
    {
        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.blog.categories')->with('success', 'Category "' . $name . '" deleted.');
    }

    public function quickCreate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'parent_id' => 'nullable|exists:blog_categories,id',
        ]);

        $slug = Str::slug($validated['name']);
        $existing = BlogCategory::where('slug', $slug)->first();
        if ($existing) {
            return response()->json([
                'success' => true,
                'category' => $existing,
                'created' => false,
            ]);
        }

        $category = BlogCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => $validated['parent_id'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'category' => $category,
            'created' => true,
        ]);
    }
}
