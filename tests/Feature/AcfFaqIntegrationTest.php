<?php

namespace Tests\Feature;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AcfFaqIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    protected function getAdmin(): User
    {
        return User::where('role', 'superadmin')->first() ?? User::factory()->create(['role' => 'superadmin']);
    }

    public function test_acf_field_group_matches_faq_entity_and_post_types(): void
    {
        $group = AcfFieldGroup::create([
            'title' => 'FAQ Extra Details',
            'key' => 'group_faq_details_' . uniqid(),
            'is_active' => true,
            'location_rules' => [[
                ['param' => 'post_type', 'operator' => '==', 'value' => 'faqs']
            ]],
        ]);

        $faq = new Faq();
        $this->assertTrue($group->matchesEntity($faq));
        $this->assertTrue($group->matchesEntity($faq, 'faqs'));
        $this->assertTrue($group->matchesEntity($faq, 'faq'));

        // Group with 'faq' singular
        $groupSingular = AcfFieldGroup::create([
            'title' => 'FAQ Singular',
            'key' => 'group_faq_singular_' . uniqid(),
            'is_active' => true,
            'location_rules' => [[
                ['param' => 'post_type', 'operator' => '==', 'value' => 'faq']
            ]],
        ]);
        $this->assertTrue($groupSingular->matchesEntity($faq));

        // Negative check: page should not match
        $page = new \App\Models\Page();
        $this->assertFalse($group->matchesEntity($page, 'pages'));
    }

    public function test_faq_admin_create_and_edit_render_with_acf_metabox(): void
    {
        $this->actingAs($this->getAdmin());

        $group = AcfFieldGroup::create([
            'title' => 'FAQ Metadata Group',
            'key' => 'group_faq_meta_test_' . uniqid(),
            'is_active' => true,
            'location_rules' => [[
                ['param' => 'post_type', 'operator' => '==', 'value' => 'faqs']
            ]],
        ]);

        AcfField::create([
            'field_group_id' => $group->id,
            'key' => 'field_helpful_article_link_' . uniqid(),
            'label' => 'Helpful Article Link',
            'name' => 'helpful_article_link',
            'type' => 'text',
        ]);

        // Create view
        $response = $this->get(route('admin.faqs.create'));
        $response->assertStatus(200);
        $response->assertSee('FAQ Metadata Group');
        $response->assertSee('helpful_article_link');

        // Store FAQ with ACF field
        $postData = [
            'question' => 'How does the test work?',
            'answer' => 'It tests FAQ ACF integration thoroughly.',
            'category' => 'general',
            'status' => 'published',
            'acf' => [
                'helpful_article_link' => 'https://example.com/article',
            ],
            'acf_present' => ['helpful_article_link'],
        ];

        $storeResponse = $this->post(route('admin.faqs.store'), $postData);
        $storeResponse->assertSessionHasNoErrors();

        $faq = Faq::where('question', 'How does the test work?')->first();
        $this->assertNotNull($faq);
        $this->assertEquals('https://example.com/article', $faq->get_field('helpful_article_link'));

        // Edit view
        $editResponse = $this->get(route('admin.faqs.edit', $faq));
        $editResponse->assertStatus(200);
        $editResponse->assertSee('FAQ Metadata Group');
        $editResponse->assertSee('https://example.com/article');

        // Update FAQ with ACF field
        $updateData = [
            'question' => 'How does the test work? (Updated)',
            'answer' => 'It tests FAQ ACF integration thoroughly and updates cleanly.',
            'category' => 'general',
            'status' => 'published',
            'acf' => [
                'helpful_article_link' => 'https://example.com/updated-article',
            ],
            'acf_present' => ['helpful_article_link'],
        ];

        $updateResponse = $this->put(route('admin.faqs.update', $faq), $updateData);
        $updateResponse->assertSessionHasNoErrors();

        $this->assertEquals('https://example.com/updated-article', $faq->fresh()->get_field('helpful_article_link'));
    }
}
