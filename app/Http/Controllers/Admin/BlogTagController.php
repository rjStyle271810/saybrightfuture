<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use App\Models\SectionPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogTagController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('s');
        $query = BlogTag::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tags = $query->orderBy('name')->paginate(25)->withQueryString();

        return view('admin.blog.tags', compact('tags', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191|unique:blog_tags,slug',
            'description' => 'nullable|string|max:2000',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = BlogTag::where('slug', 'like', $validated['slug'] . '%')->count();
            if ($count > 0) {
                $validated['slug'] .= '-' . ($count + 1);
            }
        }

        $tag = BlogTag::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'tag' => $tag,
                'message' => 'Tag created successfully.',
            ]);
        }

        return redirect()->route('admin.blog.tags')->with('success', 'Tag "' . $tag->name . '" created.');
    }

    public function edit(BlogTag $tag)
    {
        return view('admin.blog.tags-edit', compact('tag'));
    }

    public function update(Request $request, BlogTag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => ['required', 'string', 'max:191', Rule::unique('blog_tags', 'slug')->ignore($tag->id)],
            'description' => 'nullable|string|max:2000',
        ]);

        $tag->update($validated);

        return redirect()->route('admin.blog.tags')->with('success', 'Tag "' . $tag->name . '" updated.');
    }

    public function destroy(BlogTag $tag)
    {
        $name = $tag->name;
        $tag->delete();

        return redirect()->route('admin.blog.tags')->with('success', 'Tag "' . $name . '" deleted.');
    }

    public function popular()
    {
        $tags = BlogTag::all()->map(function ($tag) {
            return [
                'id' => $tag->id,
                'name' => $tag->name,
                'slug' => $tag->slug,
                'count' => $tag->posts_count,
            ];
        })->sortByDesc('count')->values()->take(20);

        return response()->json($tags);
    }
}
