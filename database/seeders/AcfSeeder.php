<?php

namespace Database\Seeders;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\Page;
use Illuminate\Database\Seeder;

class AcfSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Home Page Hero & Highlights Field Group
        $homeGroup = AcfFieldGroup::updateOrCreate(
            ['key' => 'group_home_hero'],
            [
                'title' => 'Home Page Hero & Key Highlights',
                'description' => 'Custom fields for managing the primary homepage hero copy and highlights.',
                'position' => 'normal',
                'style' => 'default',
                'is_active' => true,
                'sort_order' => 1,
                'location_rules' => [
                    [
                        ['param' => 'page', 'operator' => '==', 'value' => 'home']
                    ]
                ],
            ]
        );

        $f1 = AcfField::updateOrCreate(
            ['key' => 'field_home_hero_eyebrow'],
            [
                'field_group_id' => $homeGroup->id,
                'label' => 'Hero Eyebrow Text',
                'name' => 'hero_eyebrow',
                'type' => 'text',
                'instructions' => 'Top small uppercase tag above the main headline.',
                'default_value' => 'Support & cleaning in Victoria',
                'required' => true,
                'sort_order' => 1,
            ]
        );

        $f2 = AcfField::updateOrCreate(
            ['key' => 'field_home_cta_primary'],
            [
                'field_group_id' => $homeGroup->id,
                'label' => 'Primary Button Text',
                'name' => 'hero_cta_primary',
                'type' => 'text',
                'instructions' => 'Text shown on the green call-to-action button.',
                'default_value' => 'Explore Our Services',
                'required' => false,
                'sort_order' => 2,
            ]
        );

        $f3 = AcfField::updateOrCreate(
            ['key' => 'field_home_why_choose_repeater'],
            [
                'field_group_id' => $homeGroup->id,
                'label' => 'Why Choose Us Highlights',
                'name' => 'why_choose_highlights',
                'type' => 'repeater',
                'instructions' => 'Add key benefit points shown on the homepage.',
                'required' => false,
                'sort_order' => 3,
            ]
        );

        // Subfields for Why Choose Us Repeater
        AcfField::updateOrCreate(
            ['key' => 'field_why_title'],
            [
                'field_group_id' => $homeGroup->id,
                'parent_id' => $f3->id,
                'label' => 'Highlight Title',
                'name' => 'title',
                'type' => 'text',
                'sort_order' => 1,
            ]
        );

        AcfField::updateOrCreate(
            ['key' => 'field_why_desc'],
            [
                'field_group_id' => $homeGroup->id,
                'parent_id' => $f3->id,
                'label' => 'Description',
                'name' => 'description',
                'type' => 'textarea',
                'sort_order' => 2,
            ]
        );

        // Seed initial values for Home page
        $homePage = Page::where('slug', 'home')->first();
        if ($homePage) {
            $homePage->update_field('hero_eyebrow', 'Support & cleaning in Victoria', $f1->id);
            $homePage->update_field('hero_cta_primary', 'Explore Our Services', $f2->id);
            $homePage->update_field('why_choose_highlights', [
                ['title' => 'Respect and Dignity', 'description' => 'Your choices and preferences guide the conversation.'],
                ['title' => 'Personalised Attention', 'description' => 'We ask what matters to you and how you want your space to feel.'],
                ['title' => 'Comfortable Living', 'description' => 'We focus on the practical details that make a space easier to enjoy.'],
                ['title' => 'Clear Communication', 'description' => 'We discuss availability and explain what happens next.'],
            ], $f3->id);
        }

        // 2. About Page Values Field Group
        $aboutGroup = AcfFieldGroup::updateOrCreate(
            ['key' => 'group_about_values'],
            [
                'title' => 'About Us Values & Pillars',
                'description' => 'Manage the core commitment pillars for the About Us page.',
                'position' => 'normal',
                'style' => 'default',
                'is_active' => true,
                'sort_order' => 2,
                'location_rules' => [
                    [
                        ['param' => 'page', 'operator' => '==', 'value' => 'about']
                    ]
                ],
            ]
        );

        $af1 = AcfField::updateOrCreate(
            ['key' => 'field_about_pillar_1'],
            [
                'field_group_id' => $aboutGroup->id,
                'label' => 'Core Value #1',
                'name' => 'core_value_1',
                'type' => 'text',
                'default_value' => 'Respectful Approach',
                'sort_order' => 1,
            ]
        );

        $af2 = AcfField::updateOrCreate(
            ['key' => 'field_about_pillar_2'],
            [
                'field_group_id' => $aboutGroup->id,
                'label' => 'Core Value #2',
                'name' => 'core_value_2',
                'type' => 'text',
                'default_value' => 'Individual Needs',
                'sort_order' => 2,
            ]
        );

        $af3 = AcfField::updateOrCreate(
            ['key' => 'field_about_pillar_3'],
            [
                'field_group_id' => $aboutGroup->id,
                'label' => 'Core Value #3',
                'name' => 'core_value_3',
                'type' => 'text',
                'default_value' => 'Comfortable Environments',
                'sort_order' => 3,
            ]
        );

        $aboutPage = Page::where('slug', 'about')->first();
        if ($aboutPage) {
            $aboutPage->update_field('core_value_1', 'Respectful Approach', $af1->id);
            $aboutPage->update_field('core_value_2', 'Individual Needs', $af2->id);
            $aboutPage->update_field('core_value_3', 'Comfortable Environments', $af3->id);
        }
    }
}
