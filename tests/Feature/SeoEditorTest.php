<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class SeoEditorTest extends TestCase
{
    use DatabaseTransactions;

    public function test_page_and_service_editors_share_the_seo_sections(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $page = Page::where('slug', 'home')->firstOrFail();
        $service = Service::where('slug', 'cleaning-services')->firstOrFail();

        foreach ([
            route('admin.pages.create'),
            route('admin.pages.edit', $page),
            route('admin.services.create'),
            route('admin.services.edit', $service),
        ] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('Focus keyphrase')
                ->assertSee('Search appearance')
                ->assertSee('Social appearance')
                ->assertDontSee('X appearance')
                ->assertDontSee('Discover related keyphrases');
        }
    }

    public function test_saved_service_metadata_is_published_with_social_fallbacks_for_x(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $service = Service::where('slug', 'cleaning-services')->firstOrFail();

        $this->put(route('admin.services.update', $service), [
            'title' => $service->title,
            'category' => $service->category,
            'status' => $service->status,
            'meta_title' => 'Cleaning & support',
            'og_title' => 'Social card headline',
            'og_description' => 'Social card description',
            'og_image' => 'frontend/assets/images/hero.jpg',
            'twitter_title' => 'X card headline',
            'twitter_card' => 'summary',
        ])->assertSessionHasNoErrors();

        $this->get(route('services.cleaning'))->assertOk()
            ->assertSee('<title>Cleaning &amp; support</title>', false)
            ->assertSee('<meta property="og:title" content="Social card headline">', false)
            ->assertSee('<meta name="twitter:title" content="X card headline">', false)
            ->assertSee('<meta name="twitter:description" content="Social card description">', false)
            ->assertSee('<meta name="twitter:image" content="'.asset('frontend/assets/images/hero.jpg').'">', false)
            ->assertSee('<meta name="twitter:card" content="summary">', false);
    }

    public function test_social_settings_supply_x_tags_without_a_separate_editor_section(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $page = Page::where('slug', 'about')->firstOrFail();
        $page->update([
            'og_title' => 'Shared social headline',
            'og_description' => 'Shared social description',
            'og_image' => 'frontend/assets/images/hero.jpg',
            'twitter_title' => null,
            'twitter_description' => null,
            'twitter_image' => null,
            'twitter_card' => 'summary_large_image',
        ]);

        $this->get(route('admin.pages.edit', $page))->assertOk()
            ->assertSee('Social appearance')->assertDontSee('Existing X overrides');
        $this->get(route('about'))->assertOk()
            ->assertSee('<meta name="twitter:title" content="Shared social headline">', false)
            ->assertSee('<meta name="twitter:description" content="Shared social description">', false)
            ->assertSee('<meta name="twitter:image" content="'.asset('frontend/assets/images/hero.jpg').'">', false);

        $page->update(['twitter_title' => 'Existing custom title']);
        $this->get(route('admin.pages.edit', $page))->assertOk()->assertSee('Existing X overrides');
    }
}
