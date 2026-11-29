<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\SectionPost;
use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CmsSectionEditorTest extends TestCase
{
    use DatabaseTransactions;

    public function test_published_banners_enable_slider_only_when_more_than_one_is_available(): void
    {
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        SectionPost::where('kind', 'banners')->update(['status' => 'draft']);
        Media::updateOrCreate(['path' => 'frontend/assets/images/hero.jpg'], ['filename' => 'hero.jpg', 'original_name' => 'hero.jpg', 'disk' => 'public', 'alt_text' => 'Bright living room', 'mime_type' => 'image/jpeg', 'size' => 12345]);
        $this->seed(\Database\Seeders\BannerAcfSeeder::class);
        $this->actingAs($user)->get(route('admin.banners.index'))->assertOk()->assertSee('Banners');
        $this->get(route('home'))->assertOk()->assertDontSee('data-home-slider', false);

        $this->post(route('admin.banners.store'), [
            'title' => 'First homepage banner',
            'image' => 'frontend/assets/images/hero.jpg',
            'mobile_image' => 'frontend/assets/images/hero.jpg',
            'acf' => [
                'banner_caption' => 'Accessible spaces',
                'secondary_button' => ['title' => 'Ask a question', 'url' => '/contact'],
            ],
            'content' => '**Banner copy**',
            'status' => 'published',
            'sort_order' => 1,
        ])->assertSessionHasNoErrors();
        $banner = SectionPost::where('title', 'First homepage banner')->firstOrFail();
        $this->assertSame($user->id, (int) $banner->author_id);
        $this->get(route('admin.banners.edit', $banner))->assertOk()->assertDontSee('Permalink');
        $this->get(route('home'))->assertOk()->assertSee('First homepage banner')
            ->assertSee('<strong>Banner copy</strong>', false)->assertSee('Bright living room')->assertSee('Accessible spaces')->assertSee('Ask a question')->assertDontSee('data-home-slider', false);

        $second = SectionPost::create([
            'kind' => 'banners', 'title' => 'Second homepage banner', 'status' => 'draft', 'sort_order' => 2,
        ]);
        $this->get(route('home'))->assertOk()->assertDontSee('Second homepage banner')->assertDontSee('data-home-slider', false);
        $second->update(['status' => 'published']);
        $this->get(route('home'))->assertOk()->assertSee('data-home-slider', false)->assertSee('Second homepage banner');
        $this->get('/banners/first-homepage-banner')->assertNotFound();
        $this->get('/testimonials/example')->assertNotFound();
        $this->get('/faqs/example')->assertNotFound();
    }

    public function test_shared_sections_and_multi_category_lists_use_saved_values(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        \App\Models\AcfFieldValue::whereIn('field_name', ['home_faq_eyebrow', 'home_faq_title', 'home_faq_content', 'home_faq_button', 'faq_eyebrow', 'faq_title', 'faq_content', 'faq_button_label', 'faq_button_url'])->delete();
        $page = Page::where('slug', 'home')->firstOrFail();
        $this->get(route('admin.pages.edit', $page))->assertOk()
            ->assertSee('Home Page Section')->assertSee('SEO &amp; Social Media', false);

        $this->post(route('admin.settings.update', ['section' => 'faq']), [
            'title' => 'Questions from our community',
        ])->assertSessionHasNoErrors();
        $this->get(route('admin.settings.index', ['section' => 'faq']))->assertOk()->assertSee('Questions and answers come from');
        $this->get(route('home'))->assertOk()->assertSee('Questions from our community');
        $this->get(route('faqs'))->assertOk()->assertSee('Questions from our community');
        $this->post(route('admin.faqs.store'), [
            'question' => 'Can I select two categories?',
            'answer' => 'Yes.',
            'categories' => ['general', 'cleaning'],
            'status' => 'published',
            'sort_order' => 1,
        ])->assertSessionHasNoErrors();
        $this->get(route('admin.faqs.index', ['category' => 'cleaning']))->assertOk()
            ->assertSee('Can I select two categories?')->assertDontSee('<th scope="col">Categories</th>', false);
    }

    public function test_service_gallery_and_quick_edit_preserve_content(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $service = \App\Models\Service::where('slug', 'cleaning-services')->firstOrFail();

        $this->put(route('admin.services.update', $service), [
            'title' => $service->title,
            'status' => 'published',
            'categories' => ['cleaning', 'general'],
            'banner_image' => 'frontend/assets/images/cleaning.jpg',
            'gallery_present' => '1',
            'gallery' => ['frontend/assets/images/welcome.jpg', 'frontend/assets/images/detail.jpg'],
        ])->assertSessionHasNoErrors();
        $this->get(route('services.cleaning'))->assertOk()->assertSee('Gallery')->assertSee('frontend/assets/images/detail.jpg');
        $this->patch(route('admin.content.quick-edit', ['services', $service->id]), [
            'title' => 'Updated service',
            'status' => 'published',
        ])->assertSessionHasNoErrors();
        $this->assertSame(['frontend/assets/images/welcome.jpg', 'frontend/assets/images/detail.jpg'], $service->fresh()->gallery);
        $this->get(route('admin.services.index'))->assertOk()->assertSee('Updated service')->assertSee('Cleaning, General');
    }

    public function test_process_steps_use_saved_repeater_rows_and_preserve_legacy_content(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        \App\Models\AcfFieldValue::where('entity_type', 'option')->whereIn('field_name', ['process_steps', 'process_eyebrow', 'process_title', 'process_button_label', 'process_button_url'])->delete();
        \App\Models\Setting::set('process_step_2_title', 'Existing custom step', 'shared_sections');
        $settings = ['section' => 'process'];
        $this->get(route('admin.settings.index', $settings))->assertOk()
            ->assertSee('Add step')->assertSee('Existing custom step');

        $this->post(route('admin.settings.update', $settings), [
            'steps_present' => '1',
            'steps' => array_map(fn ($n) => ['title' => "Custom step {$n}", 'content' => "Description {$n}"], range(1, 4)),
        ])->assertSessionHasNoErrors();
        $this->get(route('home'))->assertOk()
            ->assertSeeInOrder(['Custom step 1', 'Custom step 2', 'Custom step 3', 'Custom step 4'])
            ->assertDontSee('Existing custom step');

        $this->post(route('admin.settings.update', $settings), ['steps_present' => '1'])
            ->assertSessionHasNoErrors();
        $this->get(route('home'))->assertOk()->assertDontSee('Custom step 1')->assertDontSee('Connect With Us');
    }

    public function test_general_settings_values_are_used_on_public_pages(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        \App\Models\AcfFieldValue::where('entity_type', 'option')->delete();
        $values = [
            'site_name' => 'Test Website',
            'site_tagline' => 'A new tagline',
            'site_intro' => 'Our updated introduction.',
            'service_area' => 'Example Western Suburbs',
            'contact_phone' => '0400 000 000',
            'contact_phone_raw' => '+61400000000',
            'contact_email' => 'contact@example.test',
            'contact_address' => '12 Example Street, Victoria',
            'abn' => '11 222 333 444',
            'acn' => '222 333 444',
        ];
        $this->post(route('admin.settings.update'), $values)->assertSessionHasNoErrors();
        $this->get(route('admin.settings.index'))->assertOk()->assertSee('A new tagline');
        $response = $this->get(route('home'))->assertOk();
        foreach ($values as $value) {
            $response->assertSee($value);
        }
        $this->get(route('contact'))->assertOk()->assertSee('12 Example Street, Victoria')
            ->assertSee('query=12+Example+Street%2C+Victoria');
    }

    public function test_bulk_actions_update_status_trash_and_restore_posts(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));

        $b1 = \App\Models\SectionPost::create([
            'kind' => 'banners',
            'title' => 'Bulk Banner 1',
            'slug' => 'bulk-banner-1',
            'status' => 'published',
        ]);
        $b2 = \App\Models\SectionPost::create([
            'kind' => 'banners',
            'title' => 'Bulk Banner 2',
            'slug' => 'bulk-banner-2',
            'status' => 'published',
        ]);

        // Bulk move to draft
        $this->post(route('admin.content.bulk-action', 'banners'), [
            'bulk_action' => 'draft',
            'ids' => [$b1->id, $b2->id],
        ])->assertSessionHasNoErrors();
        $this->assertSame('draft', $b1->fresh()->status);
        $this->assertSame('draft', $b2->fresh()->status);

        // Bulk publish
        $this->post(route('admin.content.bulk-action', 'banners'), [
            'bulk_action' => 'publish',
            'ids' => [$b1->id],
        ])->assertSessionHasNoErrors();
        $this->assertSame('published', $b1->fresh()->status);
        $this->assertSame('draft', $b2->fresh()->status);

        // Bulk trash & restore
        $this->post(route('admin.content.bulk-action', 'banners'), [
            'bulk_action' => 'trash',
            'ids' => [$b1->id, $b2->id],
        ])->assertSessionHasNoErrors();
        $this->assertSoftDeleted('section_posts', ['id' => $b1->id]);
        $this->assertSoftDeleted('section_posts', ['id' => $b2->id]);

        $this->post(route('admin.content.bulk-action', 'banners'), [
            'bulk_action' => 'restore',
            'ids' => [$b1->id, $b2->id],
        ])->assertSessionHasNoErrors();
        $this->assertNotSoftDeleted('section_posts', ['id' => $b1->id]);
        $this->assertNotSoftDeleted('section_posts', ['id' => $b2->id]);
    }

    public function test_homepage_renders_seeded_banners_and_general_settings_why_choose_us(): void
    {
        $response = $this->get(route('home'))->assertOk();
        $response->assertSee('Consistent local team')
            ->assertSee('Making everyday living feel');
    }

    public function test_only_trending_services_and_faqs_appear_on_homepage(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        \App\Models\Faq::query()->update(['is_trending' => false]);

        $this->post(route('admin.services.store'), [
            'title' => 'Trending Test Service',
            'category' => 'cleaning',
            'short_description' => 'Shown on home.',
            'full_description' => 'Full description.',
            'status' => 'published',
            'is_trending' => '1',
        ])->assertSessionHasNoErrors();

        $this->post(route('admin.services.store'), [
            'title' => 'Non-Trending Test Service',
            'category' => 'cleaning',
            'short_description' => 'Hidden from home.',
            'full_description' => 'Full description.',
            'status' => 'published',
            'is_trending' => '0',
        ])->assertSessionHasNoErrors();

        $this->post(route('admin.faqs.store'), [
            'question' => 'Trending Home FAQ?',
            'answer' => 'Yes, shown on home.',
            'category' => 'general',
            'status' => 'published',
            'is_trending' => '1',
            'sort_order' => 1,
        ])->assertSessionHasNoErrors();

        $this->post(route('admin.faqs.store'), [
            'question' => 'Non-Trending FAQ?',
            'answer' => 'Hidden from home.',
            'category' => 'general',
            'status' => 'published',
            'is_trending' => '0',
            'sort_order' => 1,
        ])->assertSessionHasNoErrors();

        $this->get(route('home'))->assertOk()
            ->assertSee('Trending Test Service')
            ->assertDontSee('Non-Trending Test Service')
            ->assertSee('Trending Home FAQ?')
            ->assertDontSee('Non-Trending FAQ?');

        // Listing table displays Trending column and toggle endpoint updates it
        $nonTrending = \App\Models\Service::where('title', 'Non-Trending Test Service')->firstOrFail();
        $this->get(route('admin.services.index'))->assertOk()->assertSee('Trending');
        $this->patchJson(route('admin.content.toggle-trending', ['services', $nonTrending->id]), ['is_trending' => true])
            ->assertOk()
            ->assertJson(['ok' => true, 'is_trending' => true]);
        $this->assertTrue($nonTrending->fresh()->is_trending);
    }
}
