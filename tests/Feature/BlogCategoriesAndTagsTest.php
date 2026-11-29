<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\SectionPost;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BlogCategoriesAndTagsTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
    }

    public function test_blog_editor_has_categories_and_tags_cards_in_sidebar(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.blog.create'));

        $response->assertOk();
        // Assert Categories and Tags cards exist as draggable sidebar panels
        $response->assertSee('data-editor-panel="categories"', false);
        $response->assertSee('data-editor-panel="tags"', false);
        $response->assertSee('+ Add Category');
        $response->assertSee('Choose from the most used tags');
        $response->assertSee('Separate tags with commas');
        $response->assertSee('id="btn-add-quick-category"', false);
        $response->assertSee('id="tag-input-field"', false);
    }

    public function test_categories_page_renders_50_50_banner_and_thumbnail_cards_and_five_suggestions(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.blog.categories'));

        $response->assertOk();
        // 50-50 banner and thumbnail
        $response->assertSee('Banner Image (50%)');
        $response->assertSee('Thumbnail Image (50%)');
        $response->assertSee('name="banner_image"', false);
        $response->assertSee('name="thumbnail_image"', false);

        // 5 suggestions
        $response->assertSee('5 Suggested Categories');
        $response->assertSee('Community Participation');
        $response->assertSee('Personal Care &amp; Daily Living', false);
        $response->assertSee('Respite &amp; Short-Term Accommodation', false);
        $response->assertSee('Support Coordination &amp; NDIS', false);
        $response->assertSee('Assistive Technology &amp; Home Mobility', false);
    }

    public function test_can_create_category_via_form_and_quick_add(): void
    {
        $postData = [
            'name' => 'Independent Housing',
            'slug' => 'independent-housing',
            'description' => 'Specialized disability accommodation and housing options.',
            'banner_image' => '/frontend/assets/images/hero.jpg',
            'thumbnail_image' => '/frontend/assets/images/hero.jpg',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.blog.categories.store'), $postData);
        $response->assertRedirect(route('admin.blog.categories'));
        $this->assertDatabaseHas('blog_categories', ['slug' => 'independent-housing']);

        // Quick add JSON endpoint
        $quickResponse = $this->actingAs($this->admin)->postJson(route('admin.blog.categories.quick-create'), [
            'name' => 'Social Activities',
        ]);
        $quickResponse->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('blog_categories', ['slug' => 'social-activities']);
    }

    public function test_tags_page_renders_add_tag_form_and_table_with_post_counts(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.blog.tags'));

        $response->assertOk();
        $response->assertSee('Add Tag');
        $response->assertSee('The name is how it appears on your site.');
        $response->assertSee('The &ldquo;slug&rdquo; is the URL-friendly version', false);
        $response->assertSee('Count');
    }

    public function test_post_tags_are_synced_and_listed_on_tags_page_and_filterable(): void
    {
        $uniqueTag = 'wellness-' . uniqid();
        $uniqueSlug = 'article-' . uniqid();

        $this->actingAs($this->admin)->post(route('admin.blog.store'), [
            'title' => 'Article With Custom Tags',
            'slug' => $uniqueSlug,
            'status' => 'published',
            'categories' => ['home-cleaning'],
            'tags' => $uniqueTag . ', daily-routine',
            'sort_order' => 0,
        ])->assertSessionHasNoErrors();

        // Check tag was automatically synced to blog_tags
        $this->assertDatabaseHas('blog_tags', ['slug' => $uniqueTag]);

        // Check tag appears on tags management page
        $tagsPage = $this->actingAs($this->admin)->get(route('admin.blog.tags'));
        $tagsPage->assertOk()->assertSee($uniqueTag);

        // Check blog posts list filters by tag
        $filterPage = $this->actingAs($this->admin)->get(route('admin.blog.index', ['tag' => $uniqueTag]));
        $filterPage->assertOk()->assertSee('Article With Custom Tags')->assertSee('Filtered by tag:');
    }

    public function test_popular_tags_json_endpoint(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('admin.blog.tags.popular'));
        $response->assertOk();
    }
}
