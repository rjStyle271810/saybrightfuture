<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Support\RichText;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BlogAndPermalinkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_blog_has_four_populated_categories_and_editable_tags(): void
    {
        $this->get(route('blog.index'))->assertOk();
        foreach (config('blog-categories') as $category => $label) {
            $this->get(route('blog.index', ['category' => $category]))->assertOk()->assertSee($label)
                ->assertDontSee('No articles found.');
        }

        $author = User::factory()->create(['role' => 'editor', 'status' => 'active']);
        $this->actingAs($author)->get(route('admin.blog.create'))->assertOk()->assertSee('Visual')->assertSee('Code');
        $this->post(route('admin.blog.store'), [
            'title' => 'An authored article', 'slug' => 'an-authored-article', 'status' => 'published',
            'content' => '<p>A <strong>formatted</strong> article.</p>', 'categories' => ['home-cleaning', 'service-guides'],
            'tags' => 'home, guide, home', 'sort_order' => 0,
        ])->assertSessionHasNoErrors();
        $this->get(route('blog.show', 'an-authored-article'))->assertOk()
            ->assertSee('<strong>formatted</strong>', false)->assertSee($author->display_name)->assertSee('guide');
        $this->assertDatabaseHas('section_posts', ['slug' => 'an-authored-article', 'author_id' => $author->id]);
    }

    public function test_quick_edit_changes_permalink_and_preserves_the_previous_route(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $page = Page::where('slug', 'about')->firstOrFail();
        $this->patch(route('admin.content.quick-edit', ['pages', $page->id]), [
            'title' => 'Our care team', 'status' => 'published', 'slug' => 'our-care-team',
        ])->assertSessionHasNoErrors();
        $this->get('/about')->assertStatus(301)->assertRedirect(route('pages.show', 'our-care-team'));
        $this->get('/our-care-team')->assertOk()->assertSee('Our care team');
    }

    public function test_formatted_content_strips_unsafe_markup(): void
    {
        $html = RichText::render('<p onclick="bad()">Hello <strong>world</strong><a href="javascript:bad()">link</a><script>bad()</script></p>');
        $this->assertStringContainsString('<strong>world</strong>', $html);
        $this->assertStringNotContainsString('bad', $html);
        $this->assertStringContainsString('<strong>legacy</strong>', RichText::render('**legacy**'));
    }

    public function test_every_heading_level_survives_rich_text_rendering(): void
    {
        foreach (range(1, 6) as $level) {
            $heading = "<h{$level}>Heading {$level}</h{$level}>";
            $this->assertSame($heading, RichText::render($heading));
        }
    }

    public function test_full_editor_saves_only_the_slug_and_puts_eyebrows_in_section_fields(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $page = Page::where('slug', 'about')->firstOrFail();
        $this->get(route('admin.pages.edit', $page))->assertOk()
            ->assertSee('name="slug"', false)->assertDontSee('name="subtitle"', false)
            ->assertSee('About Intro')->assertSee('data-image-drop', false);
        $service = \App\Models\Service::where('slug', 'cleaning-services')->firstOrFail();
        $this->get(route('admin.services.edit', $service))->assertOk()
            ->assertSee(url('services').'/')->assertSee('value="cleaning"', false);

        $this->put(route('admin.pages.update', $page), [
            'title' => $page->title,
            'slug' => 'about-our-team',
            'status' => 'published',
            'acf' => ['about_intro_eyebrow' => 'Our team and values'],
        ])->assertSessionHasNoErrors();
        $this->get(route('about'))->assertRedirect(route('pages.show', 'about-our-team'));
        $this->get(route('pages.show', 'about-our-team'))->assertOk()->assertSee('Our team and values');
    }
}
