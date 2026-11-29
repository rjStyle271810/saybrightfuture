<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Service;
use App\Models\SectionPost;
use App\Models\Setting;
use App\Support\ContentPermalink;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    protected function getCommonData()
    {
        return Setting::publicSettings() + [
            'sections' => Setting::where('group', 'shared_sections')->pluck('value', 'key'),
        ];
    }

    public function home()
    {
        $data = $this->getCommonData();
        $page = Page::published()->where('slug', 'home')->first();
        $services = Service::published()->where('is_trending', true)->get();
        $banners = SectionPost::published('banners')->get();
        $bannerImages = \App\Models\Media::whereIn('path', $banners->pluck('image')->filter()->unique())->get()->keyBy('path');
        $testimonials = SectionPost::published('testimonials')->where('is_trending', true)->get();
        $faqs = Faq::published()->where('is_trending', true)->take(5)->get();

        return view('frontend.home', compact('data', 'page', 'services', 'banners', 'bannerImages', 'testimonials', 'faqs'));
    }

    public function about()
    {
        $data = $this->getCommonData();
        $page = Page::where('original_slug', 'about')->first() ?? Page::where('slug', 'about')->first();
        abort_if($page && !$page->isPubliclyAvailable(), 404);
        if ($page && $page->slug !== 'about') {
            return redirect()->to(ContentPermalink::url($page), 301);
        }
        return view('frontend.about', compact('data', 'page'));
    }

    public function services()
    {
        $data = $this->getCommonData();
        $page = Page::where('original_slug', 'services')->first() ?? Page::where('slug', 'services')->first();
        abort_if($page && !$page->isPubliclyAvailable(), 404);
        if ($page && $page->slug !== 'services') {
            return redirect()->to(\App\Support\ContentPermalink::url($page), 301);
        }
        $services = Service::published()
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(9);

        return view('frontend.services', compact('data', 'page', 'services'));
    }

    public function accommodation()
    {
        $data = $this->getCommonData();
        $service = Service::where('original_slug', 'accommodation-support')->first() ?? Service::where('slug', 'accommodation-support')->first();
        abort_if($service && !$service->isPubliclyAvailable(), 404);
        if ($service && $service->slug !== 'accommodation-support') {
            return redirect()->to(ContentPermalink::url($service), 301);
        }
        return view('frontend.accommodation', compact('data', 'service'));
    }

    public function cleaning()
    {
        $data = $this->getCommonData();
        $service = Service::where('original_slug', 'cleaning-services')->first() ?? Service::where('slug', 'cleaning-services')->first();
        abort_if($service && !$service->isPubliclyAvailable(), 404);
        if ($service && $service->slug !== 'cleaning-services') {
            return redirect()->to(ContentPermalink::url($service), 301);
        }
        return view('frontend.cleaning', compact('data', 'service'));
    }

    public function approach()
    {
        $data = $this->getCommonData();
        $page = Page::where('original_slug', 'our-approach')->first() ?? Page::where('slug', 'our-approach')->first();
        abort_if($page && !$page->isPubliclyAvailable(), 404);
        if ($page && $page->slug !== 'our-approach') {
            return redirect()->to(ContentPermalink::url($page), 301);
        }
        return view('frontend.approach', compact('data', 'page'));
    }

    public function faqs()
    {
        $data = $this->getCommonData();
        $faqs = Faq::published()->get();
        $page = Page::where('original_slug', 'faqs')->first() ?? Page::where('slug', 'faqs')->first();
        abort_if($page && !$page->isPubliclyAvailable(), 404);
        if ($page && $page->slug !== 'faqs') {
            return redirect()->to(ContentPermalink::url($page), 301);
        }
        return view('frontend.faqs', compact('data', 'faqs', 'page'));
    }

    public function contact()
    {
        $data = $this->getCommonData();
        $page = Page::where('original_slug', 'contact')->first() ?? Page::where('slug', 'contact')->first();
        abort_if($page && !$page->isPubliclyAvailable(), 404);
        if ($page && $page->slug !== 'contact') {
            return redirect()->to(ContentPermalink::url($page), 301);
        }
        return view('frontend.contact', compact('data', 'page'));
    }

    public function privacy()
    {
        $data = $this->getCommonData();
        $page = Page::where('original_slug', 'privacy')->first() ?? Page::where('slug', 'privacy')->first();
        abort_if($page && !$page->isPubliclyAvailable(), 404);
        if ($page && $page->slug !== 'privacy') {
            return redirect()->to(ContentPermalink::url($page), 301);
        }
        $view = ($page && $page->template === 'default') ? 'frontend.page' : 'frontend.privacy';
        return view($view, compact('data', 'page'));
    }

    public function thankYou()
    {
        $data = $this->getCommonData();
        $page = Page::where('original_slug', 'thank-you')->first() ?? Page::where('slug', 'thank-you')->first();
        abort_if($page && !$page->isPubliclyAvailable(), 404);
        if ($page && $page->slug !== 'thank-you') {
            return redirect()->to(\App\Support\ContentPermalink::url($page), 301);
        }

        return view('frontend.thank-you', compact('data', 'page'));
    }

    public function customPage(string $slug)
    {
        $page = Page::published()->where('slug', $slug)->first();
        if (!$page) {
            $page = Page::published()->where('original_slug', $slug)->firstOrFail();

            return redirect()->to(ContentPermalink::url($page), 301);
        }
        $data = $this->getCommonData();

        if ($page->template === 'default') {
            return view('frontend.page', compact('data', 'page'));
        }

        $template = match ($page->template ?: $page->original_slug) {
            'about' => 'about',
            'our-approach', 'approach' => 'approach',
            'privacy' => 'privacy',
            'contact' => 'contact',
            'faqs' => 'faqs',
            'services' => 'services',
            'thank-you' => 'thank-you',
            default => null,
        };
        if ($template) {
            $faqs = $template === 'faqs' ? Faq::published()->get() : collect();
            $services = $template === 'services'
                ? Service::published()->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->paginate(9)
                : collect();

            return view('frontend.' . $template, compact('data', 'page', 'faqs', 'services'));
        }

        return view('frontend.custom-content', ['record' => $page, 'page' => $page, 'data' => $data]);
    }

    public function customServiceCategorized(string $category, string $slug)
    {
        abort_unless(\App\Support\ModuleManager::enabled('services.categories'), 404);

        $lookupSlug = $slug === 'cleaning' ? 'cleaning-services' : $slug;
        $service = Service::published()->where('slug', $lookupSlug)->first();
        if (!$service) {
            $service = Service::published()->where('original_slug', $lookupSlug)->firstOrFail();
        }

        abort_unless(
            filled($service->category) && \Illuminate\Support\Str::slug($service->category) === $category,
            404
        );

        return $this->renderServiceView($service);
    }

    public function customService(string $slug)
    {
        if ($slug === 'cleaning') {
            return $this->cleaning();
        }
        $service = Service::published()->where('slug', $slug)->first();
        if (!$service) {
            $service = Service::published()->where('original_slug', $slug)->firstOrFail();

            return redirect()->to(ContentPermalink::url($service), 301);
        }

        if (\App\Support\ModuleManager::enabled('services.categories') && filled($service->category)) {
            abort(404);
        }

        return $this->renderServiceView($service);
    }

    private function renderServiceView(Service $service)
    {
        $data = $this->getCommonData();

        $template = match ($service->original_slug) {
            'accommodation-support' => 'accommodation', 'cleaning-services' => 'cleaning', default => null,
        };
        if ($template) {
            return view('frontend.'.$template, compact('data', 'service'));
        }

        return view('frontend.custom-content', ['record' => $service, 'service' => $service, 'data' => $data]);
    }

    public function blog(Request $request)
    {
        $categories = \App\Models\BlogCategory::listForOptions();
        $category = $request->query('category');
        $tag = $request->query('tag');
        $query = SectionPost::published('blog');
        if (is_string($category) && isset($categories[$category])) {
            $query->whereJsonContains('categories', $category);
        }
        if (is_string($tag) && $tag !== '') {
            $query->where(function ($q) use ($tag) {
                $q->whereJsonContains('tags', $tag)
                    ->orWhereJsonContains('tags', \Illuminate\Support\Str::headline($tag))
                    ->orWhereJsonContains('tags', strtolower($tag));
            });
        }
        $articles = $query->paginate(12)->withQueryString();
        $data = $this->getCommonData();

        return view('frontend.blog', compact('data', 'articles', 'categories', 'category'));
    }

    public function articleCategorized(string $category, string $slug)
    {
        abort_unless(\App\Support\ModuleManager::enabled('blog.categories'), 404);

        $article = SectionPost::published('blog')->where('slug', $slug)->firstOrFail();
        $catSlugs = array_map(fn ($c) => \Illuminate\Support\Str::slug((string) $c), $article->categoryNames());
        abort_unless(in_array($category, $catSlugs, true), 404);

        $data = $this->getCommonData();

        return view('frontend.article', compact('data', 'article'));
    }

    public function article(string $slug)
    {
        $article = SectionPost::published('blog')->where('slug', $slug)->firstOrFail();
        if (\App\Support\ModuleManager::enabled('blog.categories') && !empty($article->categoryNames())) {
            abort(404);
        }

        $data = $this->getCommonData();

        return view('frontend.article', compact('data', 'article'));
    }

    public function submitEnquiry(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'service' => 'nullable|string|max:50',
            'message' => 'required|string|max:2000',
        ]);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service' => $validated['service'] ?? 'general',
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
            'status' => 'new',
        ]);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your enquiry has been received. Our team will contact you shortly.',
                'inquiry_id' => $inquiry->id,
            ], 201);
        }

        return back()->with('success', 'Thank you! Your enquiry has been sent successfully. We will get back to you shortly.');
    }
}
