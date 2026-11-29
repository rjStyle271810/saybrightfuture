<?php

namespace Database\Seeders;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\AcfFieldValue;
use App\Models\AcfOptionsPage;
use App\Models\Page;
use Illuminate\Database\Seeder;

class CleanWpAcfSeeder extends Seeder
{
    public function run(): void
    {
        // Step 1: Cleanly remove all old/cluttered ACF field groups & fields
        AcfFieldValue::whereIn('field_name', ['why_choose_highlights', 'hero_eyebrow', 'hero_cta_primary', 'hero_secondary_button', 'hero_caption', 'testimonials_title', 'home_faq_eyebrow', 'home_faq_title', 'home_faq_content', 'home_faq_button', 'welcome_checks', 'core_value_1', 'core_value_2', 'core_value_3'])->delete();
        AcfField::query()->delete();
        AcfFieldGroup::withTrashed()->forceDelete();

        // Reset acf_options_pages to the exact 3 Options Pages (positions 1, 2, 3)
        AcfOptionsPage::query()->delete();

        AcfOptionsPage::create([
            'title' => 'General Settings',
            'slug' => 'general_settings',
            'menu_title' => 'General Settings',
            'description' => 'Header branding, company information, social links, and default SEO settings.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        AcfOptionsPage::create([
            'title' => 'SEO Settings',
            'slug' => 'seo_settings',
            'menu_title' => 'SEO Settings',
            'description' => 'Global search engine optimization and metadata configuration.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        AcfOptionsPage::create([
            'title' => 'Function Settings',
            'slug' => 'function_settings',
            'menu_title' => 'Function Settings',
            'description' => 'Functional site integrations and behavioral toggles.',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Step 2: Create clean, focused ACF Field Groups 1 by 1

        // 1. General Settings
        $generalGroup = AcfFieldGroup::create([
            'title' => 'General Settings',
            'key' => 'group_general_settings',
            'description' => 'Global site branding, company details, social links, and default SEO metadata.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 1,
            'location_rules' => [
                [
                    ['param' => 'options_page', 'operator' => '==', 'value' => 'general_settings'],
                ],
            ],
        ]);

        $gOrder = 1;

        // Tab: Header
        $this->createField($generalGroup->id, null, 'Header', 'tab_header', 'field_gs_tab_header', 'tab', $gOrder++);
        $this->createField($generalGroup->id, null, 'Header Logo', 'header_logo', 'field_gs_header_logo', 'image', $gOrder++);
        $this->createField($generalGroup->id, null, 'Site Favicon', 'site_favicon', 'field_gs_site_favicon', 'image', $gOrder++);
        $this->createField($generalGroup->id, null, 'Common Banner', 'common_banner', 'field_gs_common_banner', 'image', $gOrder++);
        $this->createField($generalGroup->id, null, 'Header CTA Button', 'header_cta_button', 'field_gs_header_cta_button', 'link', $gOrder++);
        $this->createField($generalGroup->id, null, 'Header Announcement Bar', 'header_announcement_bar', 'field_gs_header_announcement_bar', 'text', $gOrder++);

        // Tab: Information
        $this->createField($generalGroup->id, null, 'Information', 'tab_information', 'field_gs_tab_information', 'tab', $gOrder++);
        $companyInfo = $this->createField($generalGroup->id, null, 'Company Information', 'company_information', 'field_gs_company_information', 'group', $gOrder++);

        $cOrder = 1;
        // Nested Tab: Info
        $this->createField($generalGroup->id, $companyInfo->id, 'Info', 'tab_company_info', 'field_gs_ci_tab_info', 'tab', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Email Address', 'email_address', 'field_gs_ci_email_address', 'email', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Phone Number', 'phone_number', 'field_gs_ci_phone_number', 'text', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Address', 'address', 'field_gs_ci_address', 'textarea', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Office Address', 'office_address', 'field_gs_ci_office_address', 'textarea', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'ABN', 'abn', 'field_gs_ci_abn', 'text', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'ACN', 'acn', 'field_gs_ci_acn', 'text', $cOrder++);

        // Nested Tab: Map
        $this->createField($generalGroup->id, $companyInfo->id, 'Map', 'tab_company_map', 'field_gs_ci_tab_map', 'tab', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Google Map Embed', 'google_map_embed', 'field_gs_ci_google_map_embed', 'textarea', $cOrder++);

        // Nested Tab: Footer
        $this->createField($generalGroup->id, $companyInfo->id, 'Footer', 'tab_company_footer', 'field_gs_ci_tab_footer', 'tab', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Footer Tagline', 'footer_tagline', 'field_gs_ci_footer_tagline', 'text', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Footer Intro', 'footer_intro', 'field_gs_ci_footer_intro', 'textarea', $cOrder++);
        $this->createField($generalGroup->id, $companyInfo->id, 'Footer Copyright', 'footer_copyright', 'field_gs_ci_footer_copyright', 'text', $cOrder++);

        // Tab: Social
        $this->createField($generalGroup->id, null, 'Social', 'tab_social', 'field_gs_tab_social', 'tab', $gOrder++);
        $socialFollow = $this->createField($generalGroup->id, null, 'Social Follow', 'social_follow', 'field_gs_social_follow', 'repeater', $gOrder++);

        $this->createField($generalGroup->id, $socialFollow->id, 'Links', 'links', 'field_gs_sf_links', 'url', 1, ['required' => true]);
        $this->createField($generalGroup->id, $socialFollow->id, 'Icon', 'icon', 'field_gs_sf_icon', 'select', 2, [
            'options' => [
                'unique_choices' => true,
                'allow_null' => true,
                'choices' => "facebook : Facebook\ninstagram : Instagram\nyoutube : Youtube\nx_twitter : X Twitter\nlinkedin : LinkedIn\nwhatsapp : WhatsApp\ngoogle_business : Google Business",
            ],
        ]);

        // Tab: Default SEO
        $this->createField($generalGroup->id, null, 'Default SEO', 'tab_default_seo', 'field_gs_tab_default_seo', 'tab', $gOrder++);
        $this->createField($generalGroup->id, null, 'Default Meta Title', 'default_meta_title', 'field_gs_default_meta_title', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'Default Meta Description', 'default_meta_description', 'field_gs_default_meta_description', 'textarea', $gOrder++);
        $this->createField($generalGroup->id, null, 'Default OG Image', 'default_og_image', 'field_gs_default_og_image', 'image', $gOrder++);
        $this->createField($generalGroup->id, null, 'Default Twitter Card', 'default_twitter_card', 'field_gs_default_twitter_card', 'select', $gOrder++, [
            'options' => [
                'choices' => "summary_large_image : Summary Large Image\nsummary : Summary",
            ],
        ]);

        // Tab 5: FAQ Section
        $this->createField($generalGroup->id, null, 'FAQ', 'tab_faq_section', 'field_gs_tab_faq_section', 'tab', $gOrder++);
        $this->createField($generalGroup->id, null, 'FAQ Eyebrow', 'faq_eyebrow', 'field_gs_faq_eyebrow', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'FAQ Title', 'faq_title', 'field_gs_faq_title', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'FAQ Content', 'faq_content', 'field_gs_faq_content', 'textarea', $gOrder++, ['options' => ['rows' => 3]]);
        $this->createField($generalGroup->id, null, 'FAQ Button Text', 'faq_button_label', 'field_gs_faq_button_label', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'FAQ Button Destination', 'faq_button_url', 'field_gs_faq_button_url', 'text', $gOrder++);

        // Tab 6: Our Process Section
        $this->createField($generalGroup->id, null, 'Our Process', 'tab_process_section', 'field_gs_tab_process_section', 'tab', $gOrder++);
        $this->createField($generalGroup->id, null, 'Process Eyebrow', 'process_eyebrow', 'field_gs_process_eyebrow', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'Process Title', 'process_title', 'field_gs_process_title', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'Process Button Text', 'process_button_label', 'field_gs_process_button_label', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'Process Button Destination', 'process_button_url', 'field_gs_process_button_url', 'text', $gOrder++);
        $processSteps = $this->createField($generalGroup->id, null, 'Process Steps', 'process_steps', 'field_gs_process_steps', 'repeater', $gOrder++, [
            'options' => ['button_label' => 'Add Step'],
        ]);
        $this->createField($generalGroup->id, $processSteps->id, 'Title', 'title', 'field_gs_process_step_title', 'text', 1);
        $this->createField($generalGroup->id, $processSteps->id, 'Content', 'content', 'field_gs_process_step_content', 'textarea', 2, ['options' => ['rows' => 3]]);

        // Tab 7: Why Choose Us Section
        $this->createField($generalGroup->id, null, 'Why Choose Us', 'tab_why_section', 'field_gs_tab_why_section', 'tab', $gOrder++);
        $this->createField($generalGroup->id, null, 'Why Choose Us Eyebrow', 'why_eyebrow', 'field_gs_why_eyebrow', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'Why Choose Us Title', 'why_title', 'field_gs_why_title', 'text', $gOrder++);
        $whyHighlights = $this->createField($generalGroup->id, null, 'Why Choose Us Highlights', 'why_highlights', 'field_gs_why_highlights', 'repeater', $gOrder++, [
            'options' => ['button_label' => 'Add Highlight'],
        ]);
        $this->createField($generalGroup->id, $whyHighlights->id, 'Title', 'title', 'field_gs_why_hl_title', 'text', 1);
        $this->createField($generalGroup->id, $whyHighlights->id, 'Description', 'description', 'field_gs_why_hl_desc', 'textarea', 2, ['options' => ['rows' => 2]]);
        $this->createField($generalGroup->id, null, 'Section Image', 'why_image', 'field_gs_why_image', 'image', $gOrder++);

        // Tab 8: Call to Action Section
        $this->createField($generalGroup->id, null, 'Call to Action', 'tab_cta_section', 'field_gs_tab_cta_section', 'tab', $gOrder++);
        $this->createField($generalGroup->id, null, 'CTA Eyebrow', 'cta_eyebrow', 'field_gs_cta_eyebrow', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'CTA Title', 'cta_title', 'field_gs_cta_title', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'CTA Content', 'cta_content', 'field_gs_cta_content', 'textarea', $gOrder++, ['options' => ['rows' => 3]]);
        $this->createField($generalGroup->id, null, 'CTA Button Text', 'cta_button_label', 'field_gs_cta_button_label', 'text', $gOrder++);
        $this->createField($generalGroup->id, null, 'CTA Button Destination', 'cta_button_url', 'field_gs_cta_button_url', 'text', $gOrder++);

        // 2. Home Page Section
        $homeGroup = AcfFieldGroup::create([
            'title' => 'Home Page Section',
            'key' => 'group_home_page_section',
            'description' => 'Hero, Welcome, and Services section fields for the Home page.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 2,
            'location_rules' => [
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'home'],
                ],
            ],
        ]);

        $hOrder = 1;
        // Tab 1: Hero
        $this->createField($homeGroup->id, null, 'Hero', 'tab_home_hero', 'field_home_tab_hero', 'tab', $hOrder++);
        $this->createField($homeGroup->id, null, 'Hero Banners Managed in Banners Module', 'hero_banner_notice', 'field_home_hero_banner_notice', 'message', $hOrder++, [
            'instructions' => 'All homepage hero banner slides, titles, highlight text, buttons, and images are managed in the Banners module (Content Architecture -> Banners).',
        ]);

        // Tab 2: Quick Strip
        $this->createField($homeGroup->id, null, 'Quick Strip', 'tab_home_quick_strip', 'field_home_tab_quick_strip', 'tab', $hOrder++);
        $qsRepeater = $this->createField($homeGroup->id, null, 'Quick Strip Items', 'quick_strip_items', 'field_home_quick_strip_items', 'repeater', $hOrder++, [
            'options' => ['button_label' => 'Add Strip Item'],
        ]);
        $this->createField($homeGroup->id, $qsRepeater->id, 'Label', 'label', 'field_home_qs_label', 'text', 1);
        $this->createField($homeGroup->id, $qsRepeater->id, 'URL', 'url', 'field_home_qs_url', 'text', 2);

        // Tab 3: Welcome
        $this->createField($homeGroup->id, null, 'Welcome', 'tab_home_welcome', 'field_home_tab_welcome', 'tab', $hOrder++);
        $this->createField($homeGroup->id, null, 'Welcome Eyebrow', 'home_welcome_eyebrow', 'field_home_welcome_eyebrow', 'text', $hOrder++);
        $this->createField($homeGroup->id, null, 'Welcome Title', 'welcome_title', 'field_home_welcome_title', 'text', $hOrder++);
        $this->createField($homeGroup->id, null, 'Welcome Content', 'welcome_content', 'field_home_welcome_content', 'wysiwyg', $hOrder++, ['options' => ['rows' => 8]]);
        $this->createField($homeGroup->id, null, 'Welcome Image 1', 'welcome_image_1', 'field_home_welcome_image_1', 'image', $hOrder++);
        $this->createField($homeGroup->id, null, 'Welcome Image 2', 'welcome_image_2', 'field_home_welcome_image_2', 'image', $hOrder++);
        $this->createField($homeGroup->id, null, 'Welcome Button', 'welcome_button', 'field_home_welcome_button', 'link', $hOrder++);

        // Tab 4: Services
        $this->createField($homeGroup->id, null, 'Services', 'tab_home_services', 'field_home_tab_services', 'tab', $hOrder++);
        $this->createField($homeGroup->id, null, 'Services Eyebrow', 'home_services_eyebrow', 'field_home_services_eyebrow', 'text', $hOrder++);
        $this->createField($homeGroup->id, null, 'Services Title', 'services_title', 'field_home_services_title', 'text', $hOrder++);
        $this->createField($homeGroup->id, null, 'Services Description', 'services_description', 'field_home_services_description', 'textarea', $hOrder++, ['options' => ['rows' => 3]]);

        // Tab 5: Feature Banner
        $this->createField($homeGroup->id, null, 'Feature Banner', 'tab_home_feature', 'field_home_tab_feature', 'tab', $hOrder++);
        $this->createField($homeGroup->id, null, 'Feature Background Image', 'feature_image', 'field_home_feature_image', 'image', $hOrder++);
        $this->createField($homeGroup->id, null, 'Feature Title', 'feature_title', 'field_home_feature_title', 'text', $hOrder++);
        $this->createField($homeGroup->id, null, 'Feature Description', 'feature_description', 'field_home_feature_description', 'textarea', $hOrder++, ['options' => ['rows' => 3]]);
        $this->createField($homeGroup->id, null, 'Feature Button', 'feature_button', 'field_home_feature_button', 'link', $hOrder++);

        // Tab 6: Service Area
        $this->createField($homeGroup->id, null, 'Service Area', 'tab_home_service_area', 'field_home_tab_service_area', 'tab', $hOrder++);
        $this->createField($homeGroup->id, null, 'Service Area Eyebrow', 'home_service_area_eyebrow', 'field_home_service_area_eyebrow', 'text', $hOrder++);
        $this->createField($homeGroup->id, null, 'Service Area Title', 'service_area_title', 'field_home_service_area_title', 'text', $hOrder++);
        $this->createField($homeGroup->id, null, 'Service Area Description', 'service_area_description', 'field_home_service_area_description', 'textarea', $hOrder++, ['options' => ['rows' => 3]]);
        $this->createField($homeGroup->id, null, 'Service Area Button', 'service_area_button', 'field_home_service_area_button', 'link', $hOrder++);

        // Tab 7: Why Choose Us (Notice only — managed in General Settings)
        $this->createField($homeGroup->id, null, 'Why Choose Us', 'tab_home_why', 'field_home_tab_why', 'tab', $hOrder++);
        $this->createField($homeGroup->id, null, 'Why Choose Us Managed in General Settings', 'why_choose_us_notice', 'field_home_why_notice', 'message', $hOrder++, [
            'instructions' => 'The Why Choose Us section heading, eyebrow, image, and highlights are managed globally in General Settings -> Why Choose Us.',
        ]);

        // Tab 8: FAQ (Notice only — managed in General Settings & FAQs module)
        $this->createField($homeGroup->id, null, 'FAQ', 'tab_home_faq', 'field_home_tab_faq', 'tab', $hOrder++);
        $this->createField($homeGroup->id, null, 'FAQ Section Managed in General Settings', 'home_faq_notice', 'field_home_faq_notice', 'message', $hOrder++, [
            'instructions' => 'The FAQ section heading, description, and button are managed globally in General Settings -> FAQ, and individual Q&As come from the FAQs module (items marked Trending appear on the homepage).',
        ]);

        // 3. Hero Banner Fields
        $bannerGroup = AcfFieldGroup::create([
            'title' => 'Hero Banner Fields',
            'key' => 'group_hero_banner_fields',
            'description' => 'Highlight text, action buttons, and image caption for hero banners.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 3,
            'location_rules' => [
                [
                    ['param' => 'post_type', 'operator' => '==', 'value' => 'banners'],
                ],
            ],
        ]);

        $this->createField($bannerGroup->id, null, 'Banner Highlight Text', 'highlight_text', 'field_banner_highlight_text', 'text', 1);
        $this->createField($bannerGroup->id, null, 'Banner Primary Button', 'primary_button', 'field_banner_primary_button', 'link', 2);
        $this->createField($bannerGroup->id, null, 'Banner Secondary Button', 'secondary_button', 'field_banner_secondary_button', 'link', 3);
        $this->createField($bannerGroup->id, null, 'Banner Image Caption', 'banner_caption', 'field_banner_image_caption', 'text', 4);

        // 4. Service Details
        $serviceGroup = AcfFieldGroup::create([
            'title' => 'Service Details',
            'key' => 'group_service_details',
            'description' => 'Eyebrow and key highlights for individual services.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 4,
            'location_rules' => [
                [
                    ['param' => 'post_type', 'operator' => '==', 'value' => 'services'],
                ],
            ],
        ]);

        $this->createField($serviceGroup->id, null, 'Service Eyebrow', 'service_eyebrow', 'field_service_eyebrow', 'text', 1);
        $serviceHighlights = $this->createField($serviceGroup->id, null, 'Service Highlights', 'service_highlights', 'field_service_highlights', 'repeater', 2);
        $this->createField($serviceGroup->id, $serviceHighlights->id, 'Title', 'title', 'field_service_hl_title', 'text', 1);
        $this->createField($serviceGroup->id, $serviceHighlights->id, 'Description', 'description', 'field_service_hl_description', 'textarea', 2);

        // 5. About Page Section
        $aboutGroup = AcfFieldGroup::create([
            'title' => 'About Page Section',
            'key' => 'group_about_page_section',
            'description' => 'All sections and values for the About Us page.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 5,
            'location_rules' => [
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'about'],
                ],
            ],
        ]);

        $aOrder = 1;
        $this->createField($aboutGroup->id, null, 'Intro', 'tab_about_intro', 'field_about_tab_intro', 'tab', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Intro Eyebrow', 'about_intro_eyebrow', 'field_about_intro_eyebrow', 'text', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Intro Description', 'about_intro_description', 'field_about_intro_description', 'textarea', $aOrder++, ['options' => ['rows' => 3]]);

        $this->createField($aboutGroup->id, null, 'Story & Values', 'tab_about_story', 'field_about_tab_story', 'tab', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Primary Image', 'about_image_1', 'field_about_image_1', 'image', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Secondary Image', 'about_image_2', 'field_about_image_2', 'image', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Section Heading', 'about_section_heading', 'field_about_section_heading', 'text', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Section Content', 'about_section_body', 'field_about_section_body', 'wysiwyg', $aOrder++, ['options' => ['rows' => 8]]);
        $this->createField($aboutGroup->id, null, 'Section Button', 'about_button', 'field_about_button', 'link', $aOrder++);

        $this->createField($aboutGroup->id, null, 'What We Do', 'tab_about_what_we_do', 'field_about_tab_wwd', 'tab', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Heading', 'about_services_heading', 'field_about_services_heading', 'text', $aOrder++);
        $this->createField($aboutGroup->id, null, 'Description', 'about_services_description', 'field_about_services_description', 'textarea', $aOrder++, ['options' => ['rows' => 2]]);

        // 6. Our Approach Page Section
        $approachGroup = AcfFieldGroup::create([
            'title' => 'Our Approach Page Section',
            'key' => 'group_approach_page_section',
            'description' => 'Sections and process steps for the Our Approach page.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 6,
            'location_rules' => [
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'our-approach'],
                ],
            ],
        ]);

        $apOrder = 1;
        $this->createField($approachGroup->id, null, 'Intro', 'tab_approach_intro', 'field_approach_tab_intro', 'tab', $apOrder++);
        $this->createField($approachGroup->id, null, 'Intro Eyebrow', 'approach_intro_eyebrow', 'field_approach_intro_eyebrow', 'text', $apOrder++);
        $this->createField($approachGroup->id, null, 'Intro Description', 'approach_intro_description', 'field_approach_intro_description', 'textarea', $apOrder++, ['options' => ['rows' => 3]]);

        $this->createField($approachGroup->id, null, 'Care Details', 'tab_approach_details', 'field_approach_tab_details', 'tab', $apOrder++);
        $this->createField($approachGroup->id, null, 'Details Heading', 'approach_details_heading', 'field_approach_details_heading', 'text', $apOrder++);
        $this->createField($approachGroup->id, null, 'Section Image', 'approach_details_image', 'field_approach_details_image', 'image', $apOrder++);
        $apBenefits = $this->createField($approachGroup->id, null, 'Care Pillars', 'approach_benefits', 'field_approach_benefits', 'repeater', $apOrder++, ['options' => ['button_label' => 'Add Pillar']]);
        $this->createField($approachGroup->id, $apBenefits->id, 'Title', 'title', 'field_ap_benefit_title', 'text', 1);
        $this->createField($approachGroup->id, $apBenefits->id, 'Description', 'description', 'field_ap_benefit_desc', 'textarea', 2);

        $this->createField($approachGroup->id, null, 'Process Steps', 'tab_approach_process', 'field_approach_tab_process', 'tab', $apOrder++);
        $this->createField($approachGroup->id, null, 'Process Heading', 'approach_process_heading', 'field_approach_process_heading', 'text', $apOrder++);
        $apSteps = $this->createField($approachGroup->id, null, 'Steps', 'approach_process_steps', 'field_approach_process_steps', 'repeater', $apOrder++, ['options' => ['button_label' => 'Add Step']]);
        $this->createField($approachGroup->id, $apSteps->id, 'Title', 'title', 'field_ap_step_title', 'text', 1);
        $this->createField($approachGroup->id, $apSteps->id, 'Description', 'description', 'field_ap_step_desc', 'textarea', 2);

        // 7. Contact Page Section
        $contactGroup = AcfFieldGroup::create([
            'title' => 'Contact Page Section',
            'key' => 'group_contact_page_section',
            'description' => 'Intro, contact details, and enquiry form headings for the Contact Us page.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 7,
            'location_rules' => [
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'contact'],
                ],
            ],
        ]);

        $cOrder = 1;
        $this->createField($contactGroup->id, null, 'Intro', 'tab_contact_intro', 'field_contact_tab_intro', 'tab', $cOrder++);
        $this->createField($contactGroup->id, null, 'Intro Eyebrow', 'contact_intro_eyebrow', 'field_contact_intro_eyebrow', 'text', $cOrder++);
        $this->createField($contactGroup->id, null, 'Intro Description', 'contact_intro_description', 'field_contact_intro_description', 'textarea', $cOrder++, ['options' => ['rows' => 3]]);

        $this->createField($contactGroup->id, null, 'Contact Details', 'tab_contact_details', 'field_contact_tab_details', 'tab', $cOrder++);
        $this->createField($contactGroup->id, null, 'Contact Info Heading', 'contact_talk_heading', 'field_contact_talk_heading', 'text', $cOrder++);
        $this->createField($contactGroup->id, null, 'Contact Info Description', 'contact_talk_description', 'field_contact_talk_description', 'textarea', $cOrder++, ['options' => ['rows' => 2]]);

        $this->createField($contactGroup->id, null, 'Enquiry Form', 'tab_contact_form', 'field_contact_tab_form', 'tab', $cOrder++);
        $this->createField($contactGroup->id, null, 'Enquiry Form Heading', 'contact_form_heading', 'field_contact_form_heading', 'text', $cOrder++);
        $this->createField($contactGroup->id, null, 'Enquiry Form Note', 'contact_form_note', 'field_contact_form_note', 'textarea', $cOrder++, ['options' => ['rows' => 2]]);

        // 8. FAQs Page Section
        $faqsGroup = AcfFieldGroup::create([
            'title' => 'FAQs Page Section',
            'key' => 'group_faqs_page_section',
            'description' => 'Intro and sidebar copy for the FAQs page.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 8,
            'location_rules' => [
                [
                    ['param' => 'page', 'operator' => '==', 'value' => 'faqs'],
                ],
            ],
        ]);

        $fOrder = 1;
        $this->createField($faqsGroup->id, null, 'Intro', 'tab_faqs_intro', 'field_faqs_tab_intro', 'tab', $fOrder++);
        $this->createField($faqsGroup->id, null, 'Intro Eyebrow', 'faqs_intro_eyebrow', 'field_faqs_intro_eyebrow', 'text', $fOrder++);
        $this->createField($faqsGroup->id, null, 'Intro Description', 'faqs_intro_description', 'field_faqs_intro_description', 'textarea', $fOrder++, ['options' => ['rows' => 3]]);
        $this->createField($faqsGroup->id, null, 'Sidebar Heading', 'faqs_sidebar_heading', 'field_faqs_sidebar_heading', 'text', $fOrder++);
        $this->createField($faqsGroup->id, null, 'Sidebar Description', 'faqs_sidebar_description', 'field_faqs_sidebar_description', 'textarea', $fOrder++, ['options' => ['rows' => 2]]);
        $this->createField($faqsGroup->id, null, 'Sidebar Button', 'faqs_sidebar_button', 'field_faqs_sidebar_button', 'link', $fOrder++);

        // 6. SEO Settings (Options Page: seo_settings)
        $seoSettingsGroup = AcfFieldGroup::create([
            'title' => 'SEO Settings',
            'key' => 'group_seo_settings',
            'description' => 'Search console verification and tracking scripts for head & body.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 6,
            'location_rules' => [
                [
                    ['param' => 'options_page', 'operator' => '==', 'value' => 'seo_settings'],
                ],
            ],
        ]);

        $this->createField($seoSettingsGroup->id, null, 'Search Console', 'search_console', 'field_seo_search_console', 'textarea', 1, [
            'instructions' => 'Meta tag or verification snippet placed inside the <head> tag on the frontend.',
            'options' => ['rows' => 4],
        ]);
        $this->createField($seoSettingsGroup->id, null, 'Head Script', 'head_script', 'field_seo_head_script', 'textarea', 2, [
            'instructions' => 'Analytics or tracking scripts placed inside the <head> tag on the frontend.',
            'options' => ['rows' => 5],
        ]);
        $this->createField($seoSettingsGroup->id, null, 'Body Script', 'body_script', 'field_seo_body_script', 'textarea', 3, [
            'instructions' => 'Noscript or tracking snippets placed immediately after the opening <body> tag.',
            'options' => ['rows' => 5],
        ]);

        // 7. Function Settings (Options Page: function_settings)
        $functionSettingsGroup = AcfFieldGroup::create([
            'title' => 'Function Settings',
            'key' => 'group_function_settings',
            'description' => 'Custom CSS and JavaScript injected globally on the frontend.',
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'sort_order' => 7,
            'location_rules' => [
                [
                    ['param' => 'options_page', 'operator' => '==', 'value' => 'function_settings'],
                ],
            ],
        ]);

        $this->createField($functionSettingsGroup->id, null, 'CSS', 'custom_css', 'field_fn_custom_css', 'textarea', 1, [
            'instructions' => 'Custom CSS injected inside <style> at the end of the <head> tag.',
            'options' => ['rows' => 6],
        ]);
        $this->createField($functionSettingsGroup->id, null, 'JavaScript', 'custom_javascript', 'field_fn_custom_javascript', 'textarea', 2, [
            'instructions' => 'Custom JavaScript executed inside DOMContentLoaded at the end of the <body> tag.',
            'options' => ['rows' => 6],
        ]);

        // Step 3: Seed default ACF field values for General Settings & Home Page
        $this->seedDefaultValues();

        // Step 4: Seed Authentication Options Page, fields, and defaults
        $this->seedAuthenticationOptions();

        // Step 5: Seed inner pages, clean up leftover pages, and populate inner-page ACF values
        $this->seedInnerPagesAndData();
    }

    private function seedDefaultValues(): void
    {
        $fieldsByName = AcfField::whereNull('parent_id')->get()->keyBy('name');

        $saveValue = function (string $entityType, int $entityId, string $fieldName, mixed $value) use ($fieldsByName): void {
            $field = $fieldsByName->get($fieldName);
            $encoded = is_array($value) ? json_encode($value) : (string) $value;

            $existing = AcfFieldValue::where('entity_type', $entityType)
                ->where('entity_id', $entityId)
                ->where('field_name', $fieldName)
                ->first();

            if ($existing) {
                if ($field && $existing->field_id !== $field->id) {
                    $existing->update(['field_id' => $field->id]);
                }
                if ($existing->value === null || $existing->value === '' || $existing->value === '[]') {
                    $existing->update(['value' => $encoded]);
                } elseif (is_array($value) && !array_is_list($value)) {
                    $decoded = json_decode((string) $existing->value, true);
                    if (is_array($decoded)) {
                        $merged = $decoded;
                        $changed = false;
                        foreach ($value as $subKey => $subDefault) {
                            if (!array_key_exists($subKey, $merged) || $merged[$subKey] === null || $merged[$subKey] === '') {
                                $merged[$subKey] = $subDefault;
                                $changed = true;
                            }
                        }
                        if ($changed) {
                            $existing->update(['value' => json_encode($merged)]);
                        }
                    }
                }
                return;
            }

            AcfFieldValue::create([
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'field_name' => $fieldName,
                'field_id' => $field?->id,
                'value' => $encoded,
            ]);
        };

        // General Settings (Options Page: entity_type = 'option', entity_id = 0)
        $generalDefaults = [
            'header_logo' => 'frontend/assets/images/sayo.svg',
            'header_cta_button' => ['title' => 'Get in Touch', 'url' => '/contact', 'target' => '_self'],
            'header_announcement_bar' => 'NDIS-friendly accommodation support & trusted home cleaning across Victoria.',
            'company_information' => [
                'email_address' => 'info@sayobrightfuture.com.au',
                'phone_number' => '0402 933 561',
                'address' => 'Caroline Springs, VIC 3336, Australia',
                'office_address' => 'Serving Caroline Springs & Greater Melbourne Western Suburbs.',
                'abn' => '95 688 625 845',
                'acn' => '688 625 845',
                'google_map_embed' => 'https://www.google.com/maps?q=Caroline+Springs+VIC+3336+Australia&output=embed',
                'footer_tagline' => 'Supporting Better Living, Every Day.',
                'footer_intro' => 'Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.',
                'footer_copyright' => '© Sayo Bright Future Support. All rights reserved.',
            ],
            'default_meta_title' => 'Sayo Bright Future Support — Accommodation Support & Cleaning Services',
            'default_meta_description' => 'Thoughtful accommodation support and professional cleaning services in Caroline Springs and Greater Melbourne Western Suburbs.',
            'default_twitter_card' => 'summary_large_image',
            'faq_eyebrow' => 'Questions',
            'faq_title' => 'Common questions, clear answers.',
            'faq_content' => 'Practical information about our accommodation support, home cleaning, and service availability.',
            'faq_button_label' => 'View All FAQs',
            'faq_button_url' => '/faqs',
            'process_eyebrow' => 'Our Process',
            'process_title' => 'A simple, supportive process from start to finish.',
            'process_button_label' => 'See Our Approach',
            'process_button_url' => '/our-approach',
            'process_steps' => [
                ['title' => 'Initial Enquiry', 'content' => 'Share your needs, preferred timing, and suburb with our friendly team.'],
                ['title' => 'Tailored Plan', 'content' => 'We match the right support and cleaning schedule to your household or property.'],
                ['title' => 'Reliable Delivery', 'content' => 'Consistent, respectful visits delivered with care and attention to detail.'],
            ],
            'why_eyebrow' => 'Why Choose Us',
            'why_title' => 'Care that feels dependable, respectful, and tailored.',
            'why_highlights' => [
                ['title' => 'Consistent local team', 'description' => 'Familiar, vetted support workers and cleaners across Caroline Springs and Melbourne West.'],
                ['title' => 'Respectful in-home care', 'description' => 'Calm, person-centred support tailored around your daily routines and privacy.'],
                ['title' => 'Flexible scheduling', 'description' => 'Regular weekly visits, short-term assistance, or one-off deep cleans.'],
            ],
            'why_image' => 'frontend/assets/images/why.jpg',
            'cta_eyebrow' => 'Get Started',
            'cta_title' => 'Ready for practical support you can rely on?',
            'cta_content' => 'Reach out to discuss accommodation support or home cleaning in Caroline Springs and surrounding suburbs.',
            'cta_button_label' => 'Contact Our Team',
            'cta_button_url' => '/contact',
        ];

        foreach ($generalDefaults as $fieldName => $val) {
            $saveValue('option', 0, $fieldName, $val);
        }

        // Home Page (entity_type = Page::class, entity_id = $homePage->id)
        $homePage = Page::where('slug', 'home')->first();
        if ($homePage) {
            $homeDefaults = [
                'quick_strip_items' => [
                    ['label' => 'Accommodation Support', 'url' => '/services'],
                    ['label' => 'Home Cleaning', 'url' => '/services'],
                    ['label' => 'Caroline Springs & surrounds', 'url' => '/contact'],
                ],
                'home_welcome_eyebrow' => 'Welcome',
                'welcome_title' => 'Making everyday living feel <em>easier.</em>',
                'welcome_content' => "<p>Sayo Bright Future Support is based in Caroline Springs and provides accommodation support and dependable cleaning services designed around comfort, dignity, and consistency.</p>\n<ul>\n  <li>Person-centred, respectful support</li>\n  <li>Reliable residential &amp; deep cleaning</li>\n  <li>Clear communication &amp; local care</li>\n</ul>",
                'welcome_image_1' => 'frontend/assets/images/welcome.jpg',
                'welcome_image_2' => 'frontend/assets/images/detail.jpg',
                'welcome_button' => ['title' => 'Learn More About Us', 'url' => '/about', 'target' => '_self'],
                'home_services_eyebrow' => 'Our Services',
                'services_title' => 'Thoughtful services for better everyday living.',
                'services_description' => 'Find out how we can help you or someone you care for live more comfortably and independently.',
                'feature_image' => 'frontend/assets/images/comfort.jpg',
                'feature_title' => 'Creating spaces where comfort comes first.',
                'feature_description' => 'From accommodation-related support to spotless home upkeep, our team focuses on detail, warmth, and reliability.',
                'feature_button' => ['title' => 'Talk to Our Team', 'url' => '/contact', 'target' => '_self'],
                'home_service_area_eyebrow' => 'Service Area',
                'service_area_title' => 'Caroline Springs & Greater Melbourne Western Suburbs',
                'service_area_description' => 'Tell us your suburb or postcode and we will confirm availability and support options in your area.',
                'service_area_button' => ['title' => 'Enquire About Availability', 'url' => '/contact', 'target' => '_self'],
            ];

            foreach ($homeDefaults as $fieldName => $val) {
                $saveValue(Page::class, (int) $homePage->id, $fieldName, $val);
            }
        }

        // Banners (entity_type = SectionPost::class)
        $bannerDefaults = [
            'support-at-home' => [
                'highlight_text' => 'Made Practical.',
                'primary_button' => ['title' => 'Explore Accommodation Support', 'url' => '/services/accommodation-support', 'target' => '_self'],
                'secondary_button' => ['title' => 'Contact Our Team', 'url' => '/contact', 'target' => '_self'],
                'banner_caption' => 'Support that starts with you',
            ],
            'home-cleaning' => [
                'highlight_text' => 'Clean & Fresh.',
                'primary_button' => ['title' => 'Explore Cleaning Services', 'url' => '/services/cleaning', 'target' => '_self'],
                'secondary_button' => ['title' => 'Contact Our Team', 'url' => '/contact', 'target' => '_self'],
                'banner_caption' => 'Care in the details',
            ],
            'comfortable-living' => [
                'highlight_text' => 'Comfort First.',
                'primary_button' => ['title' => 'See How We Work', 'url' => '/our-approach', 'target' => '_self'],
                'secondary_button' => ['title' => 'Contact Our Team', 'url' => '/contact', 'target' => '_self'],
                'banner_caption' => 'Comfort comes first',
            ],
        ];

        foreach ($bannerDefaults as $slug => $fields) {
            $banner = \App\Models\SectionPost::where('kind', 'banners')->where('slug', $slug)->first();
            if ($banner) {
                foreach ($fields as $fieldName => $val) {
                    $saveValue(\App\Models\SectionPost::class, (int) $banner->id, $fieldName, $val);
                }
            }
        }
    }

    private function createField(
        int $groupId,
        ?int $parentId,
        string $label,
        string $name,
        string $key,
        string $type,
        int $sortOrder,
        array $extra = []
    ): AcfField {
        return AcfField::create(array_merge([
            'field_group_id' => $groupId,
            'parent_id' => $parentId,
            'label' => $label,
            'name' => $name,
            'key' => $key,
            'type' => $type,
            'required' => false,
            'sort_order' => $sortOrder,
        ], $extra));
    }

    /**
     * Safely seed or merge missing/empty company_information subfields in acf_field_values
     * without truncating or overwriting any user-edited pages, posts, or options.
     */
    public function seedCompanyInfoDefaults(): void
    {
        $field = AcfField::whereNull('parent_id')->where('name', 'company_information')->first();

        $defaults = [
            'email_address' => 'info@sayobrightfuture.com.au',
            'phone_number' => '0402 933 561',
            'address' => 'Caroline Springs, VIC 3336, Australia',
            'office_address' => 'Serving Caroline Springs & Greater Melbourne Western Suburbs.',
            'abn' => '95 688 625 845',
            'acn' => '688 625 845',
            'google_map_embed' => 'https://www.google.com/maps?q=Caroline+Springs+VIC+3336+Australia&output=embed',
            'footer_tagline' => 'Supporting Better Living, Every Day.',
            'footer_intro' => 'Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.',
            'footer_copyright' => '© Sayo Bright Future Support. All rights reserved.',
        ];

        $existing = AcfFieldValue::where('entity_type', 'option')
            ->where('entity_id', 0)
            ->where('field_name', 'company_information')
            ->first();

        if (!$existing) {
            AcfFieldValue::create([
                'entity_type' => 'option',
                'entity_id' => 0,
                'field_name' => 'company_information',
                'field_id' => $field?->id,
                'value' => json_encode($defaults),
            ]);
            return;
        }

        $decoded = json_decode((string) $existing->value, true);
        $current = is_array($decoded) ? $decoded : [];

        // Remove stale non-schema keys (e.g. legacy lat/lng/zoom) if present
        unset($current['lat'], $current['lng'], $current['zoom']);

        foreach ($defaults as $key => $val) {
            if (!array_key_exists($key, $current) || $current[$key] === null || $current[$key] === '') {
                $current[$key] = $val;
            }
        }

        $existing->update([
            'field_id' => $field?->id ?? $existing->field_id,
            'value' => json_encode($current),
        ]);
    }

    /**
     * Safely and idempotently seed the Authentication Options Page,
     * its Authentication Settings ACF Field Group & fields, and default copy values.
     */
    public function seedAuthenticationOptions(): void
    {
        AcfOptionsPage::updateOrCreate(
            ['slug' => 'authentication'],
            [
                'title' => 'Authentication',
                'menu_title' => 'Authentication',
                'description' => 'Customize Login, Register, and Forgot Password screen copy and background imagery.',
                'icon' => 'bi-shield-lock',
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        $authGroup = AcfFieldGroup::withTrashed()->updateOrCreate(
            ['key' => 'group_authentication_settings'],
            [
                'title' => 'Authentication Settings',
                'description' => 'Customize Login, Register, and Forgot Password screen copy and background imagery.',
                'position' => 'normal',
                'style' => 'default',
                'is_active' => true,
                'sort_order' => 4,
                'location_rules' => [
                    [
                        ['param' => 'options_page', 'operator' => '==', 'value' => 'authentication'],
                    ],
                ],
            ]
        );

        if ($authGroup->trashed()) {
            $authGroup->restore();
        }

        $fields = [
            // Tab: Login
            ['label' => 'Login', 'name' => 'tab_auth_login', 'key' => 'field_auth_tab_login', 'type' => 'tab'],
            ['label' => 'Login Title', 'name' => 'auth_login_title', 'key' => 'field_auth_login_title', 'type' => 'text'],
            ['label' => 'Login Subtitle', 'name' => 'auth_login_subtitle', 'key' => 'field_auth_login_subtitle', 'type' => 'text'],
            ['label' => 'Login Welcome Badge', 'name' => 'auth_login_welcome_badge', 'key' => 'field_auth_login_welcome_badge', 'type' => 'text'],
            ['label' => 'Login Welcome Title', 'name' => 'auth_login_welcome_title', 'key' => 'field_auth_login_welcome_title', 'type' => 'text'],
            ['label' => 'Login Welcome Description', 'name' => 'auth_login_welcome_description', 'key' => 'field_auth_login_welcome_description', 'type' => 'textarea', 'options' => ['rows' => 3]],
            ['label' => 'Login Background Image', 'name' => 'auth_login_bg_image', 'key' => 'field_auth_login_bg_image', 'type' => 'image'],

            // Tab: Register
            ['label' => 'Register', 'name' => 'tab_auth_register', 'key' => 'field_auth_tab_register', 'type' => 'tab'],
            ['label' => 'Register Title', 'name' => 'auth_register_title', 'key' => 'field_auth_register_title', 'type' => 'text'],
            ['label' => 'Register Subtitle', 'name' => 'auth_register_subtitle', 'key' => 'field_auth_register_subtitle', 'type' => 'text'],
            ['label' => 'Register Welcome Badge', 'name' => 'auth_register_welcome_badge', 'key' => 'field_auth_register_welcome_badge', 'type' => 'text'],
            ['label' => 'Register Welcome Title', 'name' => 'auth_register_welcome_title', 'key' => 'field_auth_register_welcome_title', 'type' => 'text'],
            ['label' => 'Register Welcome Description', 'name' => 'auth_register_welcome_description', 'key' => 'field_auth_register_welcome_description', 'type' => 'textarea', 'options' => ['rows' => 3]],
            ['label' => 'Register Background Image', 'name' => 'auth_register_bg_image', 'key' => 'field_auth_register_bg_image', 'type' => 'image'],

            // Tab: Forgot Password
            ['label' => 'Forgot Password', 'name' => 'tab_auth_forgot', 'key' => 'field_auth_tab_forgot', 'type' => 'tab'],
            ['label' => 'Forgot Password Title', 'name' => 'auth_forgot_title', 'key' => 'field_auth_forgot_title', 'type' => 'text'],
            ['label' => 'Forgot Password Subtitle', 'name' => 'auth_forgot_subtitle', 'key' => 'field_auth_forgot_subtitle', 'type' => 'text'],
            ['label' => 'Forgot Password Welcome Badge', 'name' => 'auth_forgot_welcome_badge', 'key' => 'field_auth_forgot_welcome_badge', 'type' => 'text'],
            ['label' => 'Forgot Password Welcome Title', 'name' => 'auth_forgot_welcome_title', 'key' => 'field_auth_forgot_welcome_title', 'type' => 'text'],
            ['label' => 'Forgot Password Welcome Description', 'name' => 'auth_forgot_welcome_description', 'key' => 'field_auth_forgot_welcome_description', 'type' => 'textarea', 'options' => ['rows' => 3]],
            ['label' => 'Forgot Password Background Image', 'name' => 'auth_forgot_bg_image', 'key' => 'field_auth_forgot_bg_image', 'type' => 'image'],
        ];

        $savedFields = [];
        foreach ($fields as $index => $def) {
            $savedFields[$def['name']] = AcfField::updateOrCreate(
                ['key' => $def['key']],
                [
                    'field_group_id' => $authGroup->id,
                    'parent_id' => null,
                    'label' => $def['label'],
                    'name' => $def['name'],
                    'type' => $def['type'],
                    'required' => false,
                    'options' => $def['options'] ?? null,
                    'sort_order' => $index + 1,
                ]
            );
        }

        $defaults = [
            'auth_login_title' => 'Sign in',
            'auth_login_subtitle' => 'Enter your credentials to access the CMS dashboard',
            'auth_login_welcome_badge' => 'Sayo Bright Future CMS',
            'auth_login_welcome_title' => 'Welcome to Sayo Bright Future',
            'auth_login_welcome_description' => 'Manage pages, services, banners, FAQs, and client enquiries from one unified workspace.',
            'auth_register_title' => 'Adventure starts here',
            'auth_register_subtitle' => 'Create your account to get started with Sayo Bright Future CMS',
            'auth_register_welcome_badge' => 'Join Our Platform',
            'auth_register_welcome_title' => 'Create your CMS account',
            'auth_register_welcome_description' => 'Collaborate with your team to publish updates, manage services, and support clients.',
            'auth_forgot_title' => 'Forgot Password?',
            'auth_forgot_subtitle' => 'Enter your email address and we will send you a password reset link',
            'auth_forgot_welcome_badge' => 'Account Recovery',
            'auth_forgot_welcome_title' => 'Reset your password securely',
            'auth_forgot_welcome_description' => 'Follow the instructions sent to your registered email address to regain access.',
        ];

        foreach ($defaults as $fieldName => $defaultValue) {
            $field = $savedFields[$fieldName] ?? null;

            $existing = AcfFieldValue::where('entity_type', 'option')
                ->where('entity_id', 0)
                ->where('field_name', $fieldName)
                ->first();

            if ($existing) {
                if ($field && $existing->field_id !== $field->id) {
                    $existing->update(['field_id' => $field->id]);
                }
                if ($existing->value === null || $existing->value === '') {
                    $existing->update(['value' => $defaultValue]);
                }
                continue;
            }

            AcfFieldValue::create([
                'entity_type' => 'option',
                'entity_id' => 0,
                'field_name' => $fieldName,
                'field_id' => $field?->id,
                'value' => $defaultValue,
            ]);
        }
    }

    /**
     * Safely and idempotently sync Contact & FAQs section tabs, clean up leftover pages,
     * restore/create the 8 site pages with exact titles & templates, and seed all ACF values
     * for About Us, Our Approach, Contact, and FAQs without touching Home, Authentication, or General Settings.
     */
    public function seedInnerPagesAndData(): void
    {
        // 0. Sync newly added image fields for About Page Section & Our Approach Page Section
        $aboutGroup = AcfFieldGroup::withTrashed()->where('key', 'group_about_page_section')->first();
        if ($aboutGroup) {
            if ($aboutGroup->trashed()) {
                $aboutGroup->restore();
            }

            AcfField::updateOrCreate(
                ['key' => 'field_about_image_1'],
                [
                    'field_group_id' => $aboutGroup->id,
                    'parent_id' => null,
                    'label' => 'Primary Image',
                    'name' => 'about_image_1',
                    'type' => 'image',
                    'required' => false,
                    'options' => null,
                    'sort_order' => 5,
                ]
            );

            $aboutOrderMap = [
                'field_about_tab_intro' => 1,
                'field_about_intro_eyebrow' => 2,
                'field_about_intro_description' => 3,
                'field_about_tab_story' => 4,
                'field_about_image_1' => 5,
                'field_about_image_2' => 6,
                'field_about_section_heading' => 7,
                'field_about_section_body' => 8,
                'field_about_button' => 9,
                'field_about_tab_wwd' => 10,
                'field_about_services_heading' => 11,
                'field_about_services_description' => 12,
            ];
            foreach ($aboutOrderMap as $key => $order) {
                AcfField::where('key', $key)->update(['sort_order' => $order]);
            }
        }

        $approachGroup = AcfFieldGroup::withTrashed()->where('key', 'group_approach_page_section')->first();
        if ($approachGroup) {
            if ($approachGroup->trashed()) {
                $approachGroup->restore();
            }

            AcfField::updateOrCreate(
                ['key' => 'field_approach_details_image'],
                [
                    'field_group_id' => $approachGroup->id,
                    'parent_id' => null,
                    'label' => 'Section Image',
                    'name' => 'approach_details_image',
                    'type' => 'image',
                    'required' => false,
                    'options' => null,
                    'sort_order' => 6,
                ]
            );

            $approachOrderMap = [
                'field_approach_tab_intro' => 1,
                'field_approach_intro_eyebrow' => 2,
                'field_approach_intro_description' => 3,
                'field_approach_tab_details' => 4,
                'field_approach_details_heading' => 5,
                'field_approach_details_image' => 6,
                'field_approach_benefits' => 7,
                'field_approach_tab_process' => 8,
                'field_approach_process_heading' => 9,
                'field_approach_process_steps' => 10,
            ];
            foreach ($approachOrderMap as $key => $order) {
                AcfField::where('key', $key)->update(['sort_order' => $order]);
            }
        }

        // 1. Sync Contact Page Section tabs & fields
        $contactGroup = AcfFieldGroup::withTrashed()->updateOrCreate(
            ['key' => 'group_contact_page_section'],
            [
                'title' => 'Contact Page Section',
                'description' => 'Intro, contact details, and enquiry form headings for the Contact Us page.',
                'position' => 'normal',
                'style' => 'default',
                'is_active' => true,
                'sort_order' => 7,
                'location_rules' => [
                    [
                        ['param' => 'page', 'operator' => '==', 'value' => 'contact'],
                    ],
                ],
            ]
        );
        if ($contactGroup->trashed()) {
            $contactGroup->restore();
        }

        $contactFields = [
            ['label' => 'Intro', 'name' => 'tab_contact_intro', 'key' => 'field_contact_tab_intro', 'type' => 'tab'],
            ['label' => 'Intro Eyebrow', 'name' => 'contact_intro_eyebrow', 'key' => 'field_contact_intro_eyebrow', 'type' => 'text'],
            ['label' => 'Intro Description', 'name' => 'contact_intro_description', 'key' => 'field_contact_intro_description', 'type' => 'textarea', 'options' => ['rows' => 3]],
            ['label' => 'Contact Details', 'name' => 'tab_contact_details', 'key' => 'field_contact_tab_details', 'type' => 'tab'],
            ['label' => 'Contact Info Heading', 'name' => 'contact_talk_heading', 'key' => 'field_contact_talk_heading', 'type' => 'text'],
            ['label' => 'Contact Info Description', 'name' => 'contact_talk_description', 'key' => 'field_contact_talk_description', 'type' => 'textarea', 'options' => ['rows' => 2]],
            ['label' => 'Enquiry Form', 'name' => 'tab_contact_form', 'key' => 'field_contact_tab_form', 'type' => 'tab'],
            ['label' => 'Enquiry Form Heading', 'name' => 'contact_form_heading', 'key' => 'field_contact_form_heading', 'type' => 'text'],
            ['label' => 'Enquiry Form Note', 'name' => 'contact_form_note', 'key' => 'field_contact_form_note', 'type' => 'textarea', 'options' => ['rows' => 2]],
        ];

        foreach ($contactFields as $idx => $def) {
            AcfField::updateOrCreate(
                ['key' => $def['key']],
                [
                    'field_group_id' => $contactGroup->id,
                    'parent_id' => null,
                    'label' => $def['label'],
                    'name' => $def['name'],
                    'type' => $def['type'],
                    'required' => false,
                    'options' => $def['options'] ?? null,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 2. Sync FAQs Page Section Intro tab & fields
        $faqsGroup = AcfFieldGroup::withTrashed()->updateOrCreate(
            ['key' => 'group_faqs_page_section'],
            [
                'title' => 'FAQs Page Section',
                'description' => 'Intro and sidebar copy for the FAQs page.',
                'position' => 'normal',
                'style' => 'default',
                'is_active' => true,
                'sort_order' => 8,
                'location_rules' => [
                    [
                        ['param' => 'page', 'operator' => '==', 'value' => 'faqs'],
                    ],
                ],
            ]
        );
        if ($faqsGroup->trashed()) {
            $faqsGroup->restore();
        }

        $faqsFields = [
            ['label' => 'Intro', 'name' => 'tab_faqs_intro', 'key' => 'field_faqs_tab_intro', 'type' => 'tab'],
            ['label' => 'Intro Eyebrow', 'name' => 'faqs_intro_eyebrow', 'key' => 'field_faqs_intro_eyebrow', 'type' => 'text'],
            ['label' => 'Intro Description', 'name' => 'faqs_intro_description', 'key' => 'field_faqs_intro_description', 'type' => 'textarea', 'options' => ['rows' => 3]],
            ['label' => 'Sidebar Heading', 'name' => 'faqs_sidebar_heading', 'key' => 'field_faqs_sidebar_heading', 'type' => 'text'],
            ['label' => 'Sidebar Description', 'name' => 'faqs_sidebar_description', 'key' => 'field_faqs_sidebar_description', 'type' => 'textarea', 'options' => ['rows' => 2]],
            ['label' => 'Sidebar Button', 'name' => 'faqs_sidebar_button', 'key' => 'field_faqs_sidebar_button', 'type' => 'link'],
        ];

        foreach ($faqsFields as $idx => $def) {
            AcfField::updateOrCreate(
                ['key' => $def['key']],
                [
                    'field_group_id' => $faqsGroup->id,
                    'parent_id' => null,
                    'label' => $def['label'],
                    'name' => $def['name'],
                    'type' => $def['type'],
                    'required' => false,
                    'options' => $def['options'] ?? null,
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 3. Permanently delete leftover test/duplicate pages
        Page::withTrashed()
            ->whereIn('slug', ['test-page', 'accommodation-support', 'cleaning-services'])
            ->forceDelete();

        // 4. Restore (if trashed) and update/create the 8 canonical site pages
        $privacyHtml = <<<'HTML'
<h2>1. Our Commitment to Privacy</h2>
<p>Sayo Bright Future Support respects your privacy and is committed to protecting the personal information you share with us in accordance with the Australian Privacy Principles (APPs) under the <em>Privacy Act 1988</em> (Cth).</p>
<h2>2. Information We Collect</h2>
<p>We only collect personal information that is reasonably necessary to deliver our accommodation support and cleaning services, respond to your enquiries, and coordinate scheduling. This may include:</p>
<ul>
  <li>Your name, phone number, and email address</li>
  <li>Your suburb, service address, and preferred support or cleaning schedule</li>
  <li>Enquiry notes and service preferences you choose to share with our team</li>
</ul>
<p>We ask that you avoid submitting sensitive medical or health records through our public website enquiry form.</p>
<h2>3. How We Use &amp; Store Information</h2>
<p>Your information is used strictly to communicate with you, assess service availability in Caroline Springs and Greater Melbourne Western Suburbs, and deliver agreed support or cleaning visits. We take reasonable technical and organisational steps to safeguard personal data against unauthorised access or disclosure.</p>
<h2>4. Disclosure to Third Parties</h2>
<p>We do not sell, rent, or trade your personal information. Information is only shared where required by law or with your explicit consent to coordinate support services.</p>
<h2>5. Access, Corrections &amp; Contact</h2>
<p>You may request access to or correction of the personal information we hold about you at any time by emailing <a href="mailto:info@sayobrightfuture.com.au">info@sayobrightfuture.com.au</a> or calling <a href="tel:+61402933561">0402 933 561</a>.</p>
HTML;

        $termsHtml = <<<'HTML'
<h2>1. Acceptance of Terms</h2>
<p>By accessing or using the Sayo Bright Future Support website and services, you agree to be bound by these Terms &amp; Conditions. If you do not agree, please discontinue use of this website.</p>
<h2>2. Scope of Services</h2>
<p>Sayo Bright Future Support provides accommodation support and residential cleaning services across Caroline Springs and Greater Melbourne Western Suburbs. Specific service schedules, deliverables, and pricing are confirmed in writing prior to service commencement.</p>
<h2>3. Bookings, Cancellations &amp; Rescheduling</h2>
<p>We strive to accommodate flexible scheduling. Where a scheduled visit needs to be rescheduled or cancelled, we kindly request reasonable advance notice so our support workers and cleaning staff can adjust rosters smoothly.</p>
<h2>4. Safe Working Environment</h2>
<p>To ensure the wellbeing of both clients and staff, we ask that service locations remain safe and accessible during scheduled visits, and that any relevant access instructions or household hazards are communicated in advance.</p>
<h2>5. Website Content &amp; Intellectual Property</h2>
<p>All content, branding, text, and visual materials on this website belong to Sayo Bright Future Support unless otherwise stated and may not be reproduced without prior written permission.</p>
<h2>6. Governing Law</h2>
<p>These Terms &amp; Conditions are governed by the laws of Victoria, Australia. For questions regarding these terms, contact us at <a href="mailto:info@sayobrightfuture.com.au">info@sayobrightfuture.com.au</a>.</p>
HTML;

        $disclaimerHtml = <<<'HTML'
<h2>1. General Information Only</h2>
<p>The information published on the Sayo Bright Future Support website is provided for general informational purposes only. While we endeavour to keep all service descriptions, availability details, and FAQs accurate and current, we make no representations or warranties of any kind regarding completeness or suitability for a particular circumstance.</p>
<h2>2. Not Medical, Legal, or Financial Advice</h2>
<p>Nothing on this website constitutes medical, clinical, legal, or NDIS plan-management advice. Individual support arrangements are discussed and tailored directly with participants, families, or authorised representatives prior to service delivery.</p>
<h2>3. Service Availability</h2>
<p>Accommodation support and cleaning services are subject to staff availability and location coverage within Caroline Springs and Greater Melbourne Western Suburbs.</p>
<h2>4. External Links</h2>
<p>This website may contain links to external resources or maps for convenience. Sayo Bright Future Support is not responsible for the content, accuracy, or privacy practices of third-party websites.</p>
<h2>5. Limitation of Liability</h2>
<p>To the maximum extent permitted by Australian law, Sayo Bright Future Support excludes liability for any indirect or consequential loss arising from the use of this website.</p>
HTML;

        $pagesSpec = [
            [
                'slug' => 'home',
                'title' => 'Home',
                'template' => 'home',
                'status' => 'published',
                'sort_order' => 1,
                'defaults' => [
                    'subtitle' => 'Support & cleaning in Victoria',
                    'meta_title' => 'Accommodation Support & Cleaning in Caroline Springs | Sayo Bright Future Support',
                    'meta_description' => 'Sayo Bright Future Support offers practical accommodation support and professional cleaning services from Caroline Springs, Victoria. Call 0402 933 561.',
                ],
            ],
            [
                'slug' => 'about',
                'title' => 'About Us',
                'template' => 'about',
                'status' => 'published',
                'sort_order' => 2,
                'clear_banner_image' => true,
                'defaults' => [
                    'subtitle' => 'Our Mission & Commitment',
                    'meta_title' => 'About Us | Sayo Bright Future Support',
                    'meta_description' => 'Learn more about Sayo Bright Future Support, our values, our local team, and our commitment to caring for participants and spaces in Victoria.',
                ],
            ],
            [
                'slug' => 'our-approach',
                'title' => 'Our Approach',
                'template' => 'approach',
                'status' => 'published',
                'sort_order' => 3,
                'clear_banner_image' => true,
                'defaults' => [
                    'subtitle' => 'Care Grounded in Respect',
                    'meta_title' => 'Our Approach | Sayo Bright Future Support',
                    'meta_description' => 'Discover our person-first approach to accommodation support, residential cleaning, and participant well-being.',
                ],
            ],
            [
                'slug' => 'faqs',
                'title' => 'FAQs',
                'template' => 'faqs',
                'status' => 'published',
                'sort_order' => 4,
                'defaults' => [
                    'subtitle' => 'Common Questions & Clear Answers',
                    'meta_title' => 'Frequently Asked Questions | Sayo Bright Future Support',
                    'meta_description' => 'Answers to common questions regarding our accommodation support and cleaning services in Caroline Springs and Western Melbourne.',
                ],
            ],
            [
                'slug' => 'contact',
                'title' => 'Contact',
                'template' => 'contact',
                'status' => 'published',
                'sort_order' => 5,
                'defaults' => [
                    'subtitle' => 'We Are Here to Help',
                    'meta_title' => 'Contact Us | Sayo Bright Future Support',
                    'meta_description' => 'Reach out to Sayo Bright Future Support in Caroline Springs, Victoria for enquiries and service bookings.',
                ],
            ],
            [
                'slug' => 'privacy',
                'title' => 'Privacy Policy',
                'template' => 'default',
                'status' => 'published',
                'sort_order' => 6,
                'content' => $privacyHtml,
                'defaults' => [
                    'subtitle' => 'How We Handle Your Information',
                    'meta_title' => 'Privacy Policy | Sayo Bright Future Support',
                    'meta_description' => 'Privacy Policy for Sayo Bright Future Support Pty Ltd.',
                ],
            ],
            [
                'slug' => 'terms-and-conditions',
                'title' => 'Terms & Conditions',
                'template' => 'default',
                'status' => 'published',
                'sort_order' => 7,
                'content' => $termsHtml,
                'defaults' => [
                    'subtitle' => 'Service Terms & Website Use',
                    'meta_title' => 'Terms & Conditions | Sayo Bright Future Support',
                    'meta_description' => 'Terms and Conditions governing the use of Sayo Bright Future Support website and services.',
                ],
            ],
            [
                'slug' => 'disclaimer',
                'title' => 'Disclaimer',
                'template' => 'default',
                'status' => 'published',
                'sort_order' => 8,
                'content' => $disclaimerHtml,
                'defaults' => [
                    'subtitle' => 'Important Information',
                    'meta_title' => 'Disclaimer | Sayo Bright Future Support',
                    'meta_description' => 'Website and service disclaimer for Sayo Bright Future Support.',
                ],
            ],
        ];

        $pagesBySlug = [];
        foreach ($pagesSpec as $spec) {
            $page = Page::withTrashed()->where('slug', $spec['slug'])->first();

            if ($page) {
                if ($page->trashed()) {
                    $page->restore();
                }

                $updates = [
                    'title' => $spec['title'],
                    'template' => $spec['template'],
                    'status' => $spec['status'],
                    'sort_order' => $spec['sort_order'],
                ];

                if (isset($spec['content'])) {
                    $updates['content'] = $spec['content'];
                }

                foreach ($spec['defaults'] as $col => $val) {
                    if ($page->{$col} === null || $page->{$col} === '') {
                        $updates[$col] = $val;
                    }
                }

                if (!empty($spec['clear_banner_image'])) {
                    $updates['banner_image'] = null;
                }

                $page->update($updates);
            } else {
                $page = Page::create(array_merge([
                    'slug' => $spec['slug'],
                    'title' => $spec['title'],
                    'template' => $spec['template'],
                    'status' => $spec['status'],
                    'sort_order' => $spec['sort_order'],
                    'content' => $spec['content'] ?? null,
                ], $spec['defaults']));
            }

            $pagesBySlug[$spec['slug']] = $page;
        }

        // 5. Seed ALL ACF field values for About Us, Our Approach, Contact, and FAQs
        $fieldsByName = AcfField::whereNull('parent_id')->get()->keyBy('name');

        $savePageValue = function (Page $page, string $fieldName, mixed $value) use ($fieldsByName): void {
            $field = $fieldsByName->get($fieldName);
            $encoded = is_array($value) ? json_encode($value) : (string) $value;

            $existing = AcfFieldValue::where('entity_type', Page::class)
                ->where('entity_id', (int) $page->id)
                ->where('field_name', $fieldName)
                ->first();

            if ($existing) {
                if ($field && $existing->field_id !== $field->id) {
                    $existing->update(['field_id' => $field->id]);
                }
                if ($existing->value === null || $existing->value === '' || $existing->value === '[]') {
                    $existing->update(['value' => $encoded]);
                }
                return;
            }

            AcfFieldValue::create([
                'entity_type' => Page::class,
                'entity_id' => (int) $page->id,
                'field_name' => $fieldName,
                'field_id' => $field?->id,
                'value' => $encoded,
            ]);
        };

        $innerAcfDefaults = [
            'about' => [
                'about_intro_eyebrow' => 'About Us',
                'about_intro_description' => 'Sayo Bright Future Support is a Caroline Springs-based support and cleaning service built around dignity, reliability, and genuine care.',
                'about_image_1' => 'frontend/assets/images/welcome.jpg',
                'about_image_2' => 'frontend/assets/images/detail.jpg',
                'about_section_heading' => 'Supportive care and clean spaces that feel like home.',
                'about_section_body' => "<p>We believe everyone deserves dependable everyday assistance and living environments that promote comfort, independence, and peace of mind. From practical accommodation support to thorough home cleaning, our local team shows up consistently and listens first.</p>\n<ul>\n  <li>Respectful, person-centred approach tailored to your routine</li>\n  <li>Consistent, vetted local support workers and cleaners</li>\n  <li>Clear communication with participants, families, and coordinators</li>\n</ul>",
                'about_button' => ['title' => 'See Our Approach', 'url' => '/our-approach', 'target' => '_self'],
                'about_services_heading' => 'What we do',
                'about_services_description' => 'Explore our two core areas of service across Caroline Springs and Greater Melbourne Western Suburbs.',
            ],
            'our-approach' => [
                'approach_intro_eyebrow' => 'Our Approach',
                'approach_intro_description' => 'Every home and individual is different. We take time to understand your routines, preferences, and goals before shaping support around them.',
                'approach_details_heading' => 'Care grounded in respect and consistency.',
                'approach_details_image' => 'frontend/assets/images/approach.jpg',
                'approach_benefits' => [
                    ['title' => 'Person-first listening', 'description' => 'We start by learning what matters most in your daily routine, home layout, and communication preferences.'],
                    ['title' => 'Calm, respectful presence', 'description' => 'Our team works thoughtfully in your space, upholding privacy, dignity, and clear boundaries at every visit.'],
                    ['title' => 'Reliable local continuity', 'description' => 'Familiar faces who know your preferences so you do not have to explain your routine twice.'],
                    ['title' => 'Flexible, practical support', 'description' => 'Adaptable visit times and checklists that evolve as your household or support needs change.'],
                ],
                'approach_process_heading' => 'How we work together',
                'approach_process_steps' => [
                    ['title' => 'Initial Enquiry', 'description' => 'Contact our team by phone or online form to share your suburb, goals, and preferred timing.'],
                    ['title' => 'Tailored Plan', 'description' => 'We confirm service scope, matching support workers or cleaners, and a schedule that fits your week.'],
                    ['title' => 'Consistent Delivery', 'description' => 'Dependable, respectful visits with open communication and regular check-ins.'],
                ],
            ],
            'contact' => [
                'contact_intro_eyebrow' => 'Contact Us',
                'contact_intro_description' => 'Have a question about accommodation support or home cleaning in Caroline Springs and Melbourne West? Reach out and our team will respond promptly.',
                'contact_talk_heading' => 'Talk directly with our team',
                'contact_talk_description' => 'Call us during business hours or send an enquiry online — we are happy to confirm availability in your suburb.',
                'contact_form_heading' => 'Send an Enquiry',
                'contact_form_note' => 'Fields marked required help us respond with accurate availability. We aim to reply within one business day.',
            ],
            'faqs' => [
                'faqs_intro_eyebrow' => 'Questions',
                'faqs_intro_description' => 'Clear, practical answers about our accommodation support, home cleaning services, service areas, and booking process.',
                'faqs_sidebar_heading' => 'Still have questions?',
                'faqs_sidebar_description' => 'Our team in Caroline Springs is happy to walk through service options, scheduling, or suburb availability.',
                'faqs_sidebar_button' => ['title' => 'Contact Our Team', 'url' => '/contact', 'target' => '_self'],
            ],
        ];

        foreach ($innerAcfDefaults as $slug => $fields) {
            if (!isset($pagesBySlug[$slug])) {
                continue;
            }
            foreach ($fields as $fieldName => $val) {
                $savePageValue($pagesBySlug[$slug], $fieldName, $val);
            }
        }
    }
}
