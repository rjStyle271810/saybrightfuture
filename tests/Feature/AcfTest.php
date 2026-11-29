<?php

namespace Tests\Feature;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\Page;
use App\Models\SectionPost;
use App\Models\User;
use Database\Seeders\AcfSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AcfTest extends TestCase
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

    public function test_superadmin_can_access_acf_field_groups_index(): void
    {
        $this->actingAs($this->getSuperadmin());

        $response = $this->get('/admin/acf');
        $response->assertStatus(200);
        $response->assertSee('Advanced Custom Fields');
        $response->assertSee('+ Add Field Group');
    }

    public function test_page_edit_screen_renders_matching_acf_metabox(): void
    {
        $this->actingAs($this->getSuperadmin());

        $homePage = Page::where('slug', 'home')->first();
        $this->assertNotNull($homePage);

        $response = $this->get('/admin/pages/' . $homePage->id . '/edit');
        $response->assertStatus(200);
        $response->assertSee('Home Page Hero &amp; Key Highlights', false);
        $response->assertSee('hero_eyebrow');
        $response->assertSee('why_choose_highlights');
    }

    public function test_updating_page_with_acf_fields_saves_to_database(): void
    {
        $this->actingAs($this->getSuperadmin());
        SectionPost::where('kind', 'banners')->update(['status' => 'draft']);

        $homePage = Page::where('slug', 'home')->first();
        $this->assertNotNull($homePage);

        $payload = [
            'title' => $homePage->title,
            'subtitle' => $homePage->subtitle,
            'content' => $homePage->content,
            'status' => 'published',
            'acf' => [
                'hero_eyebrow' => 'Updated Custom Eyebrow from Test',
                'hero_cta_primary' => 'Get Started Today',
                'why_choose_highlights' => [
                    ['title' => 'Test Benefit One', 'description' => 'Test Description One'],
                    ['title' => 'Test Benefit Two', 'description' => 'Test Description Two'],
                ],
            ],
        ];

        $response = $this->put('/admin/pages/' . $homePage->id, $payload);
        $response->assertRedirect('/admin/pages/' . $homePage->id . '/edit');

        // Verify custom fields stored in database
        $this->assertEquals('Updated Custom Eyebrow from Test', get_field('hero_eyebrow', $homePage));
        $this->assertEquals('Get Started Today', get_field('hero_cta_primary', $homePage));

        $repeaterVal = get_field('why_choose_highlights', $homePage);
        $this->assertIsArray($repeaterVal);
        $this->assertCount(2, $repeaterVal);
        $this->assertEquals('Test Benefit One', $repeaterVal[0]['title']);

        // Verify frontend displays the updated ACF values
        $frontendResponse = $this->get('/');
        $frontendResponse->assertStatus(200);
        $frontendResponse->assertSee('Updated Custom Eyebrow from Test');
        $frontendResponse->assertSee('Get Started Today');
        $frontendResponse->assertSee('Test Benefit One');
    }

    public function test_superadmin_can_create_new_acf_field_group(): void
    {
        $this->actingAs($this->getSuperadmin());

        $payload = [
            'title' => 'Test FAQ Banner Group',
            'position' => 'normal',
            'is_active' => '1',
            'location_rules' => [
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'faqs']
                ]
            ],
            'fields' => [
                [
                    'label' => 'FAQ Notice Text',
                    'name' => 'faq_notice_text',
                    'type' => 'text',
                    'instructions' => 'Notice displayed above FAQs',
                    'default_value' => 'All FAQs are reviewed quarterly.',
                    'required' => '1',
                ],
                [
                    'label' => 'FAQ Action',
                    'name' => 'faq_action',
                    'type' => 'link',
                    'instructions' => 'Button label and destination',
                ]
            ]
        ];

        $response = $this->post('/admin/acf', $payload);
        $response->assertRedirect('/admin/acf');

        $this->assertDatabaseHas('acf_field_groups', [
            'title' => 'Test FAQ Banner Group',
        ]);

        $this->assertDatabaseHas('acf_fields', [
            'name' => 'faq_notice_text',
            'type' => 'text',
        ]);
        $this->assertDatabaseHas('acf_fields', [
            'name' => 'faq_action',
            'type' => 'link',
        ]);

        AcfFieldGroup::where('title', 'Test FAQ Banner Group')->orderByDesc('id')->firstOrFail()->forceDelete();
    }

    public function test_banner_link_fields_and_highlight_text_are_editable_and_rendered(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'status' => 'active']));
        $this->seed(\Database\Seeders\BannerAcfSeeder::class);

        $this->post(route('admin.banners.store'), [
            'title' => 'Banner with custom links',
            'content' => 'Banner text.',
            'status' => 'published',
            'sort_order' => 1,
            'acf' => [
                'highlight_text' => 'Better living',
                'primary_button' => ['title' => 'Explore support', 'url' => '/services/accommodation-support'],
                'secondary_button' => ['title' => 'Speak with our team', 'url' => '/contact'],
                'banner_caption' => 'A caption shown over the image',
            ],
        ])->assertSessionHasNoErrors();

        $banner = \App\Models\SectionPost::where('title', 'Banner with custom links')->firstOrFail();
        $this->assertSame('Better living', $banner->get_field('highlight_text'));
        $this->assertSame('/services/accommodation-support', $banner->get_field('primary_button')['url']);

        $this->get(route('admin.banners.edit', $banner))->assertOk()
            ->assertSee('Highlight text')
            ->assertSee('Button text')
            ->assertSee('Image caption')
            ->assertSee('Open full attachment details')
            ->assertDontSee('Image alternative text');

        $html = $this->get(route('home'))->assertOk()
            ->assertSee('<em>Better living</em>', false)
            ->assertSee('href="http://localhost/services/accommodation-support"', false)
            ->assertSee('Explore support')
            ->assertSee('Speak with our team')
            ->assertSee('A caption shown over the image')
            ->getContent();

        $captionPosition = strpos($html, '<figcaption>A caption shown over the image</figcaption>');
        $imagePosition = strpos($html, '<img ', $captionPosition);
        $this->assertNotFalse($captionPosition);
        $this->assertNotFalse($imagePosition);
        $this->assertGreaterThan($captionPosition, $imagePosition, 'The image caption should appear before the banner image.');
        $this->assertSame(1, substr_count($html, '<em>Better living</em>'));
        $this->assertSame(1, substr_count($html, 'Explore support'));
        $this->assertSame(1, substr_count($html, 'A caption shown over the image'));

        $banner->customFieldValues()->delete();
        $banner->forceDelete();
    }

    public function test_acf_builder_supports_all_field_types_and_saves_type_options(): void
    {
        $this->actingAs($this->getSuperadmin());

        // 1. Verify create screen renders all 7 optgroups
        $createRes = $this->get('/admin/acf/create');
        $createRes->assertOk();
        $createRes->assertSee('optgroup label="Basic"', false);
        $createRes->assertSee('optgroup label="Choice"', false);
        $createRes->assertSee('optgroup label="Content & Media"', false);
        $createRes->assertSee('optgroup label="Relational"', false);
        $createRes->assertSee('optgroup label="Advanced & Pickers"', false);
        $createRes->assertSee('optgroup label="Layout"', false);
        $createRes->assertSee('optgroup label="Modular"', false);
        $createRes->assertSee('value="flexible_content"', false);
        $createRes->assertSee('value="google_map"', false);

        // 2. Submit new field group with rich options
        $payload = [
            'title' => 'Comprehensive Type Test Group',
            'position' => 'normal',
            'is_active' => '1',
            'location_rules' => [
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'home']
                ]
            ],
            'fields' => [
                [
                    'label' => 'Preferred Color',
                    'name' => 'pref_color',
                    'type' => 'select',
                    'options' => [
                        'choices' => "red : Red\nblue : Blue\ngreen : Green",
                        'allow_null' => '1',
                    ],
                ],
                [
                    'label' => 'Rating Score',
                    'name' => 'rating_score',
                    'type' => 'number',
                    'options' => [
                        'min' => '1',
                        'max' => '10',
                        'step' => '1',
                    ],
                ],
                [
                    'label' => 'Brochure File',
                    'name' => 'brochure_file',
                    'type' => 'file',
                    'options' => [
                        'allowed_file_types' => 'pdf, doc, docx',
                    ],
                ],
                [
                    'label' => 'Notice Box',
                    'name' => 'notice_box',
                    'type' => 'message',
                    'options' => [
                        'message_body' => 'Important policy disclaimer for editors.',
                    ],
                ],
                [
                    'label' => 'Appointment Date',
                    'name' => 'appointment_date',
                    'type' => 'date_picker',
                    'options' => [
                        'display_format' => 'd/m/Y',
                    ],
                ],
            ],
        ];

        $postRes = $this->post('/admin/acf', $payload);
        $postRes->assertRedirect('/admin/acf');

        $group = AcfFieldGroup::where('title', 'Comprehensive Type Test Group')->firstOrFail();
        $this->assertCount(5, $group->fields);

        $colorField = $group->fields()->where('name', 'pref_color')->firstOrFail();
        $this->assertSame('select', $colorField->type);
        $this->assertIsArray($colorField->options);
        $this->assertStringContainsString('red : Red', $colorField->options['choices']);
        $this->assertEquals('1', $colorField->options['allow_null']);

        $numberField = $group->fields()->where('name', 'rating_score')->firstOrFail();
        $this->assertSame('number', $numberField->type);
        $this->assertEquals('1', $numberField->options['min']);
        $this->assertEquals('10', $numberField->options['max']);

        $fileField = $group->fields()->where('name', 'brochure_file')->firstOrFail();
        $this->assertSame('file', $fileField->type);
        $this->assertEquals('pdf, doc, docx', $fileField->options['allowed_file_types']);

        $messageField = $group->fields()->where('name', 'notice_box')->firstOrFail();
        $this->assertSame('message', $messageField->type);
        $this->assertEquals('Important policy disclaimer for editors.', $messageField->options['message_body']);

        $dateField = $group->fields()->where('name', 'appointment_date')->firstOrFail();
        $this->assertSame('date_picker', $dateField->type);
        $this->assertEquals('d/m/Y', $dateField->options['display_format']);

        // 3. Verify edit view loads existing fields and serialized options
        $editRes = $this->get('/admin/acf/' . $group->id . '/edit');
        $editRes->assertOk();
        $editRes->assertSee('optgroup label="Modular"', false);
        $editRes->assertSee('pref_color');
        $editRes->assertSee('rating_score');
        $editRes->assertSee('brochure_file');
        $editRes->assertSee('Important policy disclaimer for editors.');

        $group->fields()->delete();
        $group->forceDelete();
    }
}
