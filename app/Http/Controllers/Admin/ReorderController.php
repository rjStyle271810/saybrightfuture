<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Page;
use App\Models\SectionPost;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReorderController extends Controller
{
    public function __invoke(Request $request, string $module)
    {
        $modelClass = match ($module) {
            'pages' => Page::class,
            'services' => Service::class,
            'faqs' => Faq::class,
            'banners', 'testimonials', 'why_items', 'process_steps', 'blog' => SectionPost::class,
            default => null,
        };

        abort_if($modelClass === null, 404);

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer',
            'offset' => 'nullable|integer|min:0',
        ]);

        $offset = (int) ($validated['offset'] ?? 0);

        DB::transaction(function () use ($modelClass, $module, $validated, $offset) {
            foreach ($validated['ids'] as $index => $id) {
                $query = $modelClass::whereKey($id);
                if ($modelClass === SectionPost::class) {
                    $query->where('kind', $module);
                }
                $query->update(['sort_order' => $offset + $index + 1]);
            }
        });

        return response()->json(['success' => true]);
    }
}
