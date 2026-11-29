<?php

namespace Tests\Feature;

use App\Models\AcfFieldGroup;
use App\Models\AcfOptionsPage;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class WpAcfProFeaturesTest extends TestCase
{
    use DatabaseTransactions;

    protected function getSuperadmin(): User
    {
        return User::where('role', 'superadmin')->first() ?? User::factory()->create([
            'role' => 'superadmin',
            'email' => 'wp_acf_admin_' . uniqid() . '@example.com',
        ]);
    }

    public function test_acf_index_supports_wp_status_tabs_search_duplicate_and_trash(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        $group = AcfFieldGroup::create([
            'title' => 'WP Style Group Test',
            'key' => 'group_wp_' . uniqid(),
            'description' => 'Test description for index',
            'is_active' => true,
            'location_rules' => [[['param' => 'page', 'operator' => '==', 'value' => 'home']]],
        ]);

        // Index & search
        $res = $this->get(route('admin.acf.index', ['s' => 'WP Style Group Test']));
        $res->assertStatus(200);
        $res->assertSee('WP Style Group Test');
        $res->assertDontSee('Local JSON');

        // Duplicate
        $dupRes = $this->post(route('admin.acf.duplicate', $group));
        $dupRes->assertRedirect(route('admin.acf.index'));
        $this->assertDatabaseHas('acf_field_groups', ['title' => 'WP Style Group Test (Copy)']);

        // Trash & Restore
        $this->delete(route('admin.acf.destroy', $group))->assertRedirect(route('admin.acf.index'));
        $this->assertSoftDeleted('acf_field_groups', ['id' => $group->id]);

        $trashRes = $this->get(route('admin.acf.index', ['status' => 'trash']));
        $trashRes->assertStatus(200);
        $trashRes->assertSee('WP Style Group Test');

        $this->post(route('admin.acf.restore', $group->id))->assertRedirect(route('admin.acf.index', ['status' => 'trash']));
        $this->assertDatabaseHas('acf_field_groups', ['id' => $group->id, 'deleted_at' => null]);
    }

    public function test_acf_builder_saves_group_subfields_conditional_logic_and_and_or_location_rules(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        $payload = [
            'title' => 'Home Page Section WP',
            'description' => 'Full home section fields',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => '1',
            'sort_order' => 1,
            'location_rules' => [
                // Group 1 (AND)
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'home'],
                    ['param' => 'template', 'operator' => '==', 'value' => 'home'],
                ],
                // Group 2 (OR)
                [
                    ['param' => 'post_type', 'operator' => '==', 'value' => 'faqs'],
                ],
            ],
            'fields' => [
                [
                    'label' => 'Banner Tab',
                    'name' => 'banner_tab',
                    'type' => 'tab',
                ],
                [
                    'label' => 'Video Section',
                    'name' => 'video_section',
                    'type' => 'group',
                    'wrapper' => ['width' => '100', 'class' => 'video-box', 'id' => 'vid1'],
                    'conditional_logic_enabled' => '1',
                    'conditional_logic' => [
                        [
                            ['field' => 'banner_tab', 'operator' => '!=empty', 'value' => ''],
                        ],
                    ],
                    'sub_fields' => [
                        [
                            'label' => 'Video Type',
                            'name' => 'video_type',
                            'type' => 'select',
                            'options' => ['choices' => "youtube : YouTube Link\nvimeo : Vimeo Link"],
                        ],
                        [
                            'label' => 'Video Link',
                            'name' => 'video_link',
                            'type' => 'url',
                        ],
                    ],
                ],
            ],
        ];

        $res = $this->post(route('admin.acf.store'), $payload);
        $group = AcfFieldGroup::where('title', 'Home Page Section WP')->firstOrFail();
        $res->assertRedirect(route('admin.acf.index'));

        // Verify AND / OR location rules
        $this->assertCount(2, $group->location_rules);
        $homePage = Page::where('slug', 'home')->first() ?? new Page(['slug' => 'home', 'template' => 'home']);
        $homePage->template = 'home';
        $this->assertTrue($group->matchesEntity($homePage, 'pages'));
        $this->assertTrue($group->matchesEntity(new \App\Models\Faq(), 'faqs'));

        // Verify Group field & subfields
        $group->load('fields.subFields');
        $videoGroup = $group->fields->firstWhere('name', 'video_section');
        $this->assertNotNull($videoGroup);
        $this->assertEquals('group', $videoGroup->type);
        $this->assertTrue($videoGroup->options['conditional_logic_enabled']);
        $this->assertEquals('100', $videoGroup->options['wrapper']['width']);
        $this->assertCount(2, $videoGroup->subFields);
    }

    public function test_custom_options_page_creation_assignment_and_global_access(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        // 1. Create custom Options Page via AJAX (as triggered from Location Rules)
        $ajaxRes = $this->postJson(route('admin.options.pages.store'), [
            'title' => 'SEO Global Settings',
            'description' => 'Global SEO defaults',
        ]);
        $ajaxRes->assertStatus(200)->assertJson(['success' => true]);

        $optPage = AcfOptionsPage::where('title', 'SEO Global Settings')->firstOrFail();

        // 2. Assign an ACF field group to that specific Options Page
        $group = AcfFieldGroup::create([
            'title' => 'SEO Defaults Group',
            'key' => 'group_seo_opt_' . uniqid(),
            'is_active' => true,
            'location_rules' => [[['param' => 'options_page', 'operator' => '==', 'value' => $optPage->slug]]],
        ]);

        \App\Models\AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Default Meta Suffix',
            'name' => 'default_meta_suffix',
            'key' => 'field_meta_suffix_' . uniqid(),
            'type' => 'text',
        ]);

        // 3. Visit that specific Options Page and save
        $viewRes = $this->get(route('admin.options.index', ['slug' => $optPage->slug]));
        $viewRes->assertStatus(200);
        $viewRes->assertSee('SEO Defaults Group');
        $viewRes->assertSee('Default Meta Suffix');

        $this->post(route('admin.options.update', ['slug' => $optPage->slug]), [
            'acf' => ['default_meta_suffix' => '| Sayo Bright Future'],
            'acf_present' => ['default_meta_suffix'],
        ])->assertRedirect(route('admin.options.index', ['slug' => $optPage->slug]));

        // 4. Retrieve globally
        $this->assertEquals('| Sayo Bright Future', option_field('default_meta_suffix'));
        $this->assertEquals('| Sayo Bright Future', get_field('default_meta_suffix', 'option'));
    }

    public function test_acf_link_search_endpoint_returns_cms_content(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        $res = $this->getJson(route('admin.acf.link-search'));
        $res->assertStatus(200)->assertJsonStructure(['items']);
    }

    public function test_move_field_to_another_group(): void
    {
        $admin = $this->getSuperadmin();
        $this->actingAs($admin);

        $source = AcfFieldGroup::create([
            'title' => 'Source Group',
            'key' => 'group_src_' . uniqid(),
            'is_active' => true,
        ]);
        $target = AcfFieldGroup::create([
            'title' => 'Target Group',
            'key' => 'group_tgt_' . uniqid(),
            'is_active' => true,
        ]);

        $field = \App\Models\AcfField::create([
            'field_group_id' => $source->id,
            'label' => 'Movable Field',
            'name' => 'movable_field',
            'key' => 'field_move_' . uniqid(),
            'type' => 'text',
        ]);

        $res = $this->post(route('admin.acf.move-field', $source), [
            'field_id' => $field->id,
            'target_group_id' => $target->id,
        ]);

        $res->assertRedirect(route('admin.acf.edit', $source));
        $field->refresh();
        $this->assertEquals($target->id, $field->field_group_id);
    }
}
