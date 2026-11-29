<?php

namespace Tests\Feature;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\Page;
use App\Models\Term;
use App\Models\User;
use Database\Seeders\AcfSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TaxonomyAcfTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AcfSeeder::class);
    }

    protected function getSuperadmin(): User
    {
        return User::where('role', 'superadmin')->first() ?? User::factory()->create(['role' => 'superadmin']);
    }

    public function test_superadmin_can_access_terms_index_and_see_default_seeded_terms(): void
    {
        $this->actingAs($this->getSuperadmin());

        $response = $this->get(route('admin.terms.index'));
        $response->assertStatus(200);
        $response->assertSee('Categories &amp; Tags', false);
        $response->assertSee('Accommodation Support');
        $response->assertSee('Home Cleaning');
        $response->assertSee('NDIS');
    }

    public function test_can_filter_terms_by_taxonomy(): void
    {
        $this->actingAs($this->getSuperadmin());

        // Filter service categories
        $serviceResponse = $this->get(route('admin.terms.taxonomy', 'service_category'));
        $serviceResponse->assertStatus(200);
        $serviceResponse->assertSee('Service Categories');
        $serviceResponse->assertSee('Accommodation');
        $serviceResponse->assertSee('Cleaning');

        // Filter blog tags
        $tagResponse = $this->get(route('admin.terms.taxonomy', 'blog_tag'));
        $tagResponse->assertStatus(200);
        $tagResponse->assertSee('Blog Tags');
        $tagResponse->assertSee('NDIS');
        $tagResponse->assertSee('Wellbeing');
    }

    public function test_can_create_new_term_via_store(): void
    {
        $this->actingAs($this->getSuperadmin());

        $response = $this->post(route('admin.terms.store'), [
            'name' => 'Community Nursing',
            'slug' => 'community-nursing',
            'taxonomy' => 'service_category',
            'description' => 'Clinical and in-home nursing support services.',
        ]);

        $response->assertRedirect(route('admin.terms.taxonomy', 'service_category'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('terms', [
            'name' => 'Community Nursing',
            'slug' => 'community-nursing',
            'taxonomy' => 'service_category',
        ]);
    }

    public function test_acf_location_rule_taxonomy_matching(): void
    {
        // 1. Group matching ALL taxonomies
        $allTaxGroup = AcfFieldGroup::create([
            'title' => 'Global Taxonomy Meta',
            'key' => 'group_all_tax_' . uniqid(),
            'is_active' => true,
            'location_rules' => [
                [
                    ['param' => 'taxonomy', 'operator' => '==', 'value' => 'all']
                ]
            ]
        ]);

        // 2. Group matching only Blog Categories
        $blogCatGroup = AcfFieldGroup::create([
            'title' => 'Blog Category Visuals',
            'key' => 'group_blog_cat_' . uniqid(),
            'is_active' => true,
            'location_rules' => [
                [
                    ['param' => 'taxonomy', 'operator' => '==', 'value' => 'blog_category']
                ]
            ]
        ]);

        $blogCatTerm = Term::firstOrCreate(
            ['slug' => 'test-blog-cat', 'taxonomy' => 'blog_category'],
            ['name' => 'Test Blog Category']
        );

        $blogTagTerm = Term::firstOrCreate(
            ['slug' => 'test-blog-tag', 'taxonomy' => 'blog_tag'],
            ['name' => 'Test Blog Tag']
        );

        $page = Page::firstOrCreate(
            ['slug' => 'test-page'],
            ['title' => 'Test Page', 'template' => 'default']
        );

        // All taxonomies group should match both blog category and tag, but not page
        $this->assertTrue($allTaxGroup->matchesEntity($blogCatTerm, 'taxonomy'));
        $this->assertTrue($allTaxGroup->matchesEntity($blogTagTerm, 'taxonomy'));
        $this->assertFalse($allTaxGroup->matchesEntity($page, 'pages'));

        // Blog Category group should match blog category, but not blog tag or page
        $this->assertTrue($blogCatGroup->matchesEntity($blogCatTerm, 'taxonomy'));
        $this->assertFalse($blogCatGroup->matchesEntity($blogTagTerm, 'taxonomy'));
        $this->assertFalse($blogCatGroup->matchesEntity($page, 'pages'));
    }

    public function test_term_edit_screen_renders_acf_metabox_for_matching_groups(): void
    {
        $this->actingAs($this->getSuperadmin());

        $group = AcfFieldGroup::create([
            'title' => 'Service Category Extra Fields',
            'key' => 'group_service_cat_extra_' . uniqid(),
            'is_active' => true,
            'location_rules' => [
                [
                    ['param' => 'taxonomy', 'operator' => '==', 'value' => 'service_category']
                ]
            ]
        ]);

        AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Highlight Color Hex',
            'name' => 'highlight_color_hex',
            'key' => 'field_highlight_color_hex_' . uniqid(),
            'type' => 'text',
            'sort_order' => 1,
        ]);

        $term = Term::where('taxonomy', 'service_category')->firstOrFail();

        $response = $this->get(route('admin.terms.edit', $term));
        $response->assertStatus(200);
        $response->assertSee('Service Category Extra Fields');
        $response->assertSee('highlight_color_hex');
        $response->assertSee('Highlight Color Hex');
    }

    public function test_term_update_saves_acf_custom_field_values_and_retrieves_via_get_field(): void
    {
        $this->actingAs($this->getSuperadmin());

        $group = AcfFieldGroup::create([
            'title' => 'Category Badges & Highlights',
            'key' => 'group_cat_badges_' . uniqid(),
            'is_active' => true,
            'location_rules' => [
                [
                    ['param' => 'taxonomy', 'operator' => '==', 'value' => 'blog_category']
                ]
            ]
        ]);

        AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Badge Color Code',
            'name' => 'badge_color_code',
            'key' => 'field_badge_color_code_' . uniqid(),
            'type' => 'text',
            'sort_order' => 1,
        ]);

        $term = Term::where('taxonomy', 'blog_category')->firstOrFail();

        $response = $this->put(route('admin.terms.update', $term), [
            'name' => $term->name,
            'slug' => $term->slug,
            'taxonomy' => $term->taxonomy,
            'description' => 'Updated description with custom field testing.',
            'acf' => [
                'badge_color_code' => '#143e38',
            ],
            'acf_present' => ['badge_color_code'],
        ]);

        $response->assertRedirect(route('admin.terms.edit', $term));
        $response->assertSessionHas('success');

        $term->refresh();
        $this->assertEquals('#143e38', $term->get_field('badge_color_code'));

        $this->assertDatabaseHas('acf_field_values', [
            'entity_type' => Term::class,
            'entity_id' => $term->id,
            'field_name' => 'badge_color_code',
            'value' => '#143e38',
        ]);
    }

    public function test_can_delete_term(): void
    {
        $this->actingAs($this->getSuperadmin());

        $term = Term::create([
            'name' => 'Temporary Tag',
            'slug' => 'temporary-tag',
            'taxonomy' => 'blog_tag',
        ]);

        $response = $this->delete(route('admin.terms.destroy', $term));
        $response->assertRedirect(route('admin.terms.taxonomy', 'blog_tag'));
        $response->assertSessionHas('success');

        $this->assertSoftDeleted('terms', ['id' => $term->id]);
    }
}
