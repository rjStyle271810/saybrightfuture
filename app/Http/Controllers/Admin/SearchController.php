<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Page;
use App\Models\SectionPost;
use App\Models\Service;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = $request->validate(['q' => 'required|string|min:2|max:100'])['q'];
        $pattern = '%'.$query.'%';

        $results = collect([
            ['Pages', Page::where('title', 'like', $pattern)->orderBy('title')->limit(5)->get(), 'admin.pages.edit'],
            ['Services', Service::where('title', 'like', $pattern)->orderBy('title')->limit(5)->get(), 'admin.services.edit'],
            ['Blog', SectionPost::where('kind', 'blog')->where('title', 'like', $pattern)->orderBy('title')->limit(5)->get(), 'admin.blog.edit'],
            ['Media', Media::where(fn ($builder) => $builder->where('title', 'like', $pattern)->orWhere('original_name', 'like', $pattern))->latest()->limit(5)->get(), 'admin.media.index'],
        ])->flatMap(fn ($group) => $group[1]->map(fn ($record) => [
            'title' => $record->title ?: $record->original_name,
            'type' => $group[0],
            'url' => route($group[2], $record instanceof Media ? ['selected' => $record->id] : $record),
        ]));

        return response()->json($results->values());
    }
}
