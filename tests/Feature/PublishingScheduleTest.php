<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\SectionPost;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PublishingScheduleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_scheduled_articles_go_live_only_at_the_selected_time(): void
    {
        $this->travelTo(now()->startOfHour());
        $publishAt = now()->addHour();
        $user = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->actingAs($user)->post(route('admin.blog.store'), [
            'title' => 'Scheduled article', 'slug' => 'scheduled-article', 'status' => 'published',
            'categories' => ['home-cleaning'], 'sort_order' => 0, 'published_at' => $publishAt->format('Y-m-d\TH:i'),
        ])->assertSessionHasNoErrors();

        $this->assertTrue(SectionPost::where('slug', 'scheduled-article')->firstOrFail()->isScheduled());
        $this->get(route('admin.blog.index', ['status' => 'scheduled']))->assertOk()->assertSee('Scheduled article');
        $this->get(route('blog.index'))->assertOk()->assertDontSee('Scheduled article');
        $this->get(route('blog.show', 'scheduled-article'))->assertNotFound();

        $this->travelTo($publishAt);
        $this->get(route('blog.show', 'scheduled-article'))->assertOk()->assertSee('Scheduled article');
    }

    public function test_existing_page_can_be_rescheduled_and_edit_screen_keeps_a_single_save_action(): void
    {
        $this->travelTo(now()->startOfHour());
        $publishAt = now()->addHour();
        $page = Page::where('slug', 'about')->firstOrFail();
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $this->get(route('admin.pages.edit', $page))->assertOk()
            ->assertSee('type="datetime-local" name="published_at"', false)
            ->assertSee('Update Date')
            ->assertDontSee('Update & Return to List')
            ->assertDontSee('Cancel & Back');

        $this->put(route('admin.pages.update', $page), [
            'title' => $page->title, 'status' => 'published', 'published_at' => $publishAt->format('Y-m-d\TH:i'),
        ])->assertSessionHasNoErrors();
        $this->get(route('about'))->assertNotFound();

        $this->travelTo($publishAt);
        $this->get(route('about'))->assertOk();
    }
}
