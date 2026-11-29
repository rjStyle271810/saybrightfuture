<?php

namespace Tests\Feature;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\AcfFieldValue;
use App\Models\Faq;
use App\Models\Term;
use App\Models\User;
use Database\Seeders\AcfSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FaqTaxonomyGlobalOptionsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AcfSeeder::class);
    }

    protected function getSuperadmin(): User
    {
        return User::where('role', 'superadmin')->first() ?? User::factory()->create([
            'role' => 'superadmin',
            'email' => 'admin_test_' . uniqid() . '@example.com',
        ]);
    }

    /**
     * Test FAQ Post Type ACF integration.
     */
    public function test_faq_post_type_acf_integration_lifecycle(): void
    {
        $superadmin = $this->getSuperadmin();

        // 1. Create an ACF Field Group for FAQs
        $group = AcfFieldGroup::create([
            'title' => 'FAQ Extra Details',
            'key' => 'group_faq_details_' . uniqid(),
            'location_rules' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'faqs',
                    ]
                ]
            ],
            'is_active' => true,
        ]);

        $field = AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Audience Target',
            'name' => 'faq_audience_target',
            'key' => 'field_faq_audience_' . uniqid(),
            'type' => 'text',
        ]);

        // Verify matchesEntity
        $faq = new Faq();
        $this->assertTrue($group->matchesEntity($faq, 'faqs'));

        // 2. Open FAQ create view
        $res = $this->actingAs($superadmin)->get(route('admin.faqs.create'));
        $res->assertStatus(200);
        $res->assertSee('FAQ Extra Details');
        $res->assertSee('Audience Target');

        // 3. Store new FAQ with ACF custom field
        $storeRes = $this->actingAs($superadmin)->post(route('admin.faqs.store'), [
            'question' => 'How does pricing work?',
            'answer' => 'We offer transparent, NDIS-compliant pricing.',
            'category' => 'general',
            'status' => 'published',
            'acf' => [
                'faq_audience_target' => 'NDIS Participants & Plan Managers',
            ],
            'acf_present' => ['faq_audience_target'],
        ]);

        $createdFaq = Faq::where('question', 'How does pricing work?')->first();
        $this->assertNotNull($createdFaq);

        // 4. Verify custom field value saved and retrievable
        $this->assertEquals('NDIS Participants & Plan Managers', $createdFaq->get_field('faq_audience_target'));
        $this->assertEquals('NDIS Participants & Plan Managers', get_field('faq_audience_target', $createdFaq));

        // 5. Edit view shows saved value
        $editRes = $this->actingAs($superadmin)->get(route('admin.faqs.edit', $createdFaq));
        $editRes->assertStatus(200);
        $editRes->assertSee('NDIS Participants &amp; Plan Managers', false);

        // 6. Update FAQ with new custom field value
        $updateRes = $this->actingAs($superadmin)->put(route('admin.faqs.update', $createdFaq), [
            'question' => 'How does pricing work? (Updated)',
            'answer' => 'We offer transparent, NDIS-compliant pricing.',
            'category' => 'general',
            'status' => 'published',
            'acf' => [
                'faq_audience_target' => 'All Care Partners',
            ],
            'acf_present' => ['faq_audience_target'],
        ]);

        $createdFaq->refresh();
        $this->assertEquals('All Care Partners', $createdFaq->get_field('faq_audience_target'));
    }

    /**
     * Test Taxonomy (Category & Tags) ACF integration.
     */
    public function test_taxonomy_categories_and_tags_acf_integration_lifecycle(): void
    {
        $superadmin = $this->getSuperadmin();

        // 1. Create an ACF Field Group for Taxonomies
        $group = AcfFieldGroup::create([
            'title' => 'Category Visual Options',
            'key' => 'group_category_options_' . uniqid(),
            'location_rules' => [
                [
                    [
                        'param' => 'taxonomy',
                        'operator' => '==',
                        'value' => 'all',
                    ]
                ]
            ],
            'is_active' => true,
        ]);

        AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Category Color Code',
            'name' => 'cat_color_code',
            'key' => 'field_cat_color_' . uniqid(),
            'type' => 'text',
        ]);

        // 2. Access Terms listing
        $listRes = $this->actingAs($superadmin)->get(route('admin.terms.index'));
        $listRes->assertStatus(200);
        $listRes->assertSee('Categories &amp; Tags', false);

        // 3. Create a new Category Term
        $term = Term::create([
            'name' => 'Support Coordination',
            'slug' => 'support-coordination-' . uniqid(),
            'taxonomy' => 'service_category',
            'description' => 'Dedicated NDIS support coordination services.',
        ]);

        $this->assertTrue($group->matchesEntity($term, 'taxonomy'));

        // 4. Edit view renders ACF field
        $editRes = $this->actingAs($superadmin)->get(route('admin.terms.edit', $term));
        $editRes->assertStatus(200);
        $editRes->assertSee('Category Visual Options');
        $editRes->assertSee('Category Color Code');

        // 5. Update term with custom field
        $this->actingAs($superadmin)->put(route('admin.terms.update', $term), [
            'name' => 'Support Coordination',
            'slug' => $term->slug,
            'taxonomy' => 'service_category',
            'description' => 'Dedicated NDIS support coordination services.',
            'acf' => [
                'cat_color_code' => '#143e38',
            ],
            'acf_present' => ['cat_color_code'],
        ]);

        $term->refresh();
        $this->assertEquals('#143e38', $term->get_field('cat_color_code'));
        $this->assertEquals('#143e38', get_taxonomy_field($term->slug, 'cat_color_code'));
        $this->assertEquals('#143e38', get_field('cat_color_code', 'term_' . $term->id));
    }

    /**
     * Test Global ACF Options Page & Global Data Retrieval.
     */
    public function test_global_options_page_and_global_data_retrieval(): void
    {
        $superadmin = $this->getSuperadmin();

        $primaryOptSlug = \App\Models\AcfOptionsPage::where('is_active', true)->orderBy('sort_order')->value('slug') ?? 'general_settings';

        // 1. Create Options Page field group
        $group = AcfFieldGroup::create([
            'title' => 'Site Global Identity',
            'key' => 'group_site_global_identity_' . uniqid(),
            'location_rules' => [
                [
                    [
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => $primaryOptSlug,
                    ]
                ]
            ],
            'is_active' => true,
        ]);

        AcfField::create([
            'field_group_id' => $group->id,
            'label' => 'Top Banner Notice',
            'name' => 'top_banner_notice',
            'key' => 'field_top_banner_notice_' . uniqid(),
            'type' => 'text',
        ]);

        $this->assertTrue($group->matchesEntity('option', $primaryOptSlug));

        // 2. Superadmin opens /admin/options
        $optionsView = $this->actingAs($superadmin)->get(route('admin.options.index'));
        $optionsView->assertStatus(200);
        $optionsView->assertSee('Global Options Page');
        $optionsView->assertSee('Site Global Identity');
        $optionsView->assertSee('Top Banner Notice');

        // 3. Save options page
        $postRes = $this->actingAs($superadmin)->post(route('admin.options.update'), [
            'acf' => [
                'top_banner_notice' => 'Welcome to Sayo Bright Future Support Services!',
            ],
            'acf_present' => ['top_banner_notice'],
        ]);

        $postRes->assertRedirect(route('admin.options.index'));
        $postRes->assertSessionHas('success');

        // 4. Verify stored in AcfFieldValue with entity_type = 'option' and entity_id = 0
        $record = AcfFieldValue::where('entity_type', 'option')
            ->where('entity_id', 0)
            ->where('field_name', 'top_banner_notice')
            ->first();

        $this->assertNotNull($record);
        $this->assertEquals('Welcome to Sayo Bright Future Support Services!', $record->formatted_value);

        // 5. Test global helper functions
        $this->assertEquals('Welcome to Sayo Bright Future Support Services!', get_field('top_banner_notice', 'option'));
        $this->assertEquals('Welcome to Sayo Bright Future Support Services!', get_field('top_banner_notice', 'options'));
        $this->assertEquals('Welcome to Sayo Bright Future Support Services!', option_field('top_banner_notice'));
        $this->assertEquals('Welcome to Sayo Bright Future Support Services!', acf_option('top_banner_notice'));

        // 6. Test Blade view composer global sharing ($site_options)
        $homeRes = $this->get(route('home'));
        $homeRes->assertStatus(200);
        $sharedOptions = $homeRes->viewData('site_options');
        $this->assertIsArray($sharedOptions);
        $this->assertArrayHasKey('top_banner_notice', $sharedOptions);
        $this->assertEquals('Welcome to Sayo Bright Future Support Services!', $sharedOptions['top_banner_notice']);
    }
}
