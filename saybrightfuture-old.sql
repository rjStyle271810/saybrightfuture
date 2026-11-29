-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 27, 2026 at 01:34 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `saybrightfuture`
--

-- --------------------------------------------------------

--
-- Table structure for table `acf_fields`
--

DROP TABLE IF EXISTS `acf_fields`;
CREATE TABLE IF NOT EXISTS `acf_fields` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `field_group_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `label` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `instructions` text COLLATE utf8mb4_unicode_ci,
  `required` tinyint(1) NOT NULL DEFAULT '0',
  `default_value` text COLLATE utf8mb4_unicode_ci,
  `options` json DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_fields_key_unique` (`key`),
  KEY `acf_fields_field_group_id_sort_order_index` (`field_group_id`,`sort_order`),
  KEY `acf_fields_parent_id_index` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2777 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `acf_fields`
--

INSERT INTO `acf_fields` (`id`, `field_group_id`, `parent_id`, `label`, `name`, `key`, `type`, `instructions`, `required`, `default_value`, `options`, `sort_order`, `created_at`, `updated_at`) VALUES
(2236, 525, NULL, 'Header', 'tab_header', 'field_gs_tab_header', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(2237, 525, NULL, 'Header Logo', 'header_logo', 'field_gs_header_logo', 'image', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(2238, 525, NULL, 'Site Favicon', 'site_favicon', 'field_gs_site_favicon', 'image', NULL, 0, NULL, NULL, 3, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(2239, 525, NULL, 'Common Banner', 'common_banner', 'field_gs_common_banner', 'image', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2240, 525, NULL, 'Header CTA Button', 'header_cta_button', 'field_gs_header_cta_button', 'link', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2241, 525, NULL, 'Header Announcement Bar', 'header_announcement_bar', 'field_gs_header_announcement_bar', 'text', NULL, 0, NULL, NULL, 6, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2242, 525, NULL, 'Information', 'tab_information', 'field_gs_tab_information', 'tab', NULL, 0, NULL, NULL, 7, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2243, 525, NULL, 'Company Information', 'company_information', 'field_gs_company_information', 'group', NULL, 0, NULL, NULL, 8, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2244, 525, 2243, 'Info', 'tab_company_info', 'field_gs_ci_tab_info', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2245, 525, 2243, 'Email Address', 'email_address', 'field_gs_ci_email_address', 'email', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2246, 525, 2243, 'Phone Number', 'phone_number', 'field_gs_ci_phone_number', 'text', NULL, 0, NULL, NULL, 3, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2247, 525, 2243, 'Address', 'address', 'field_gs_ci_address', 'textarea', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2248, 525, 2243, 'Office Address', 'office_address', 'field_gs_ci_office_address', 'textarea', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2249, 525, 2243, 'ABN', 'abn', 'field_gs_ci_abn', 'text', NULL, 0, NULL, NULL, 6, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2250, 525, 2243, 'ACN', 'acn', 'field_gs_ci_acn', 'text', NULL, 0, NULL, NULL, 7, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2251, 525, 2243, 'Map', 'tab_company_map', 'field_gs_ci_tab_map', 'tab', NULL, 0, NULL, NULL, 8, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2252, 525, 2243, 'Google Map Embed', 'google_map_embed', 'field_gs_ci_google_map_embed', 'textarea', NULL, 0, NULL, NULL, 9, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2253, 525, 2243, 'Footer', 'tab_company_footer', 'field_gs_ci_tab_footer', 'tab', NULL, 0, NULL, NULL, 10, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2254, 525, 2243, 'Footer Tagline', 'footer_tagline', 'field_gs_ci_footer_tagline', 'text', NULL, 0, NULL, NULL, 11, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2255, 525, 2243, 'Footer Intro', 'footer_intro', 'field_gs_ci_footer_intro', 'textarea', NULL, 0, NULL, NULL, 12, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2256, 525, 2243, 'Footer Copyright', 'footer_copyright', 'field_gs_ci_footer_copyright', 'text', NULL, 0, NULL, NULL, 13, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2257, 525, NULL, 'Social', 'tab_social', 'field_gs_tab_social', 'tab', NULL, 0, NULL, NULL, 9, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2258, 525, NULL, 'Social Follow', 'social_follow', 'field_gs_social_follow', 'repeater', NULL, 0, NULL, NULL, 10, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2259, 525, 2258, 'Links', 'links', 'field_gs_sf_links', 'url', NULL, 1, NULL, NULL, 1, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2260, 525, 2258, 'Icon', 'icon', 'field_gs_sf_icon', 'select', NULL, 0, NULL, '{\"choices\": \"facebook : Facebook\\ninstagram : Instagram\\nyoutube : Youtube\\nx_twitter : X Twitter\\nlinkedin : LinkedIn\\nwhatsapp : WhatsApp\\ngoogle_business : Google Business\", \"allow_null\": true, \"unique_choices\": true}', 2, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2261, 525, NULL, 'Default SEO', 'tab_default_seo', 'field_gs_tab_default_seo', 'tab', NULL, 0, NULL, NULL, 11, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2262, 525, NULL, 'Default Meta Title', 'default_meta_title', 'field_gs_default_meta_title', 'text', NULL, 0, NULL, NULL, 12, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2263, 525, NULL, 'Default Meta Description', 'default_meta_description', 'field_gs_default_meta_description', 'textarea', NULL, 0, NULL, NULL, 13, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2264, 525, NULL, 'Default OG Image', 'default_og_image', 'field_gs_default_og_image', 'image', NULL, 0, NULL, NULL, 14, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2265, 525, NULL, 'Default Twitter Card', 'default_twitter_card', 'field_gs_default_twitter_card', 'select', NULL, 0, NULL, '{\"choices\": \"summary_large_image : Summary Large Image\\nsummary : Summary\"}', 15, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2266, 525, NULL, 'FAQ', 'tab_faq_section', 'field_gs_tab_faq_section', 'tab', NULL, 0, NULL, NULL, 16, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2267, 525, NULL, 'FAQ Eyebrow', 'faq_eyebrow', 'field_gs_faq_eyebrow', 'text', NULL, 0, NULL, NULL, 17, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2268, 525, NULL, 'FAQ Title', 'faq_title', 'field_gs_faq_title', 'text', NULL, 0, NULL, NULL, 18, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2269, 525, NULL, 'FAQ Content', 'faq_content', 'field_gs_faq_content', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 19, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2270, 525, NULL, 'FAQ Button Text', 'faq_button_label', 'field_gs_faq_button_label', 'text', NULL, 0, NULL, NULL, 20, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2271, 525, NULL, 'FAQ Button Destination', 'faq_button_url', 'field_gs_faq_button_url', 'text', NULL, 0, NULL, NULL, 21, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2272, 525, NULL, 'Our Process', 'tab_process_section', 'field_gs_tab_process_section', 'tab', NULL, 0, NULL, NULL, 22, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2273, 525, NULL, 'Process Eyebrow', 'process_eyebrow', 'field_gs_process_eyebrow', 'text', NULL, 0, NULL, NULL, 23, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2274, 525, NULL, 'Process Title', 'process_title', 'field_gs_process_title', 'text', NULL, 0, NULL, NULL, 24, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(2275, 525, NULL, 'Process Button Text', 'process_button_label', 'field_gs_process_button_label', 'text', NULL, 0, NULL, NULL, 25, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2276, 525, NULL, 'Process Button Destination', 'process_button_url', 'field_gs_process_button_url', 'text', NULL, 0, NULL, NULL, 26, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2277, 525, NULL, 'Process Steps', 'process_steps', 'field_gs_process_steps', 'repeater', NULL, 0, NULL, '{\"button_label\": \"Add Step\"}', 27, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2278, 525, 2277, 'Title', 'title', 'field_gs_process_step_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2279, 525, 2277, 'Content', 'content', 'field_gs_process_step_content', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 2, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2280, 525, NULL, 'Why Choose Us', 'tab_why_section', 'field_gs_tab_why_section', 'tab', NULL, 0, NULL, NULL, 28, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2281, 525, NULL, 'Why Choose Us Eyebrow', 'why_eyebrow', 'field_gs_why_eyebrow', 'text', NULL, 0, NULL, NULL, 29, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2282, 525, NULL, 'Why Choose Us Title', 'why_title', 'field_gs_why_title', 'text', NULL, 0, NULL, NULL, 30, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2283, 525, NULL, 'Why Choose Us Highlights', 'why_highlights', 'field_gs_why_highlights', 'repeater', NULL, 0, NULL, '{\"button_label\": \"Add Highlight\"}', 31, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2284, 525, 2283, 'Title', 'title', 'field_gs_why_hl_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2285, 525, 2283, 'Description', 'description', 'field_gs_why_hl_desc', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 2, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2286, 525, NULL, 'Section Image', 'why_image', 'field_gs_why_image', 'image', NULL, 0, NULL, NULL, 32, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2287, 525, NULL, 'Call to Action', 'tab_cta_section', 'field_gs_tab_cta_section', 'tab', NULL, 0, NULL, NULL, 33, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2288, 525, NULL, 'CTA Eyebrow', 'cta_eyebrow', 'field_gs_cta_eyebrow', 'text', NULL, 0, NULL, NULL, 34, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2289, 525, NULL, 'CTA Title', 'cta_title', 'field_gs_cta_title', 'text', NULL, 0, NULL, NULL, 35, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2290, 525, NULL, 'CTA Content', 'cta_content', 'field_gs_cta_content', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 36, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2291, 525, NULL, 'CTA Button Text', 'cta_button_label', 'field_gs_cta_button_label', 'text', NULL, 0, NULL, NULL, 37, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2292, 525, NULL, 'CTA Button Destination', 'cta_button_url', 'field_gs_cta_button_url', 'text', NULL, 0, NULL, NULL, 38, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2293, 526, NULL, 'Hero', 'tab_home_hero', 'field_home_tab_hero', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2294, 526, NULL, 'Hero Banners Managed in Banners Module', 'hero_banner_notice', 'field_home_hero_banner_notice', 'message', 'All homepage hero banner slides, titles, highlight text, buttons, and images are managed in the Banners module (Content Architecture -> Banners).', 0, NULL, NULL, 2, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2295, 526, NULL, 'Quick Strip', 'tab_home_quick_strip', 'field_home_tab_quick_strip', 'tab', NULL, 0, NULL, NULL, 3, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2296, 526, NULL, 'Quick Strip Items', 'quick_strip_items', 'field_home_quick_strip_items', 'repeater', NULL, 0, NULL, '{\"button_label\": \"Add Strip Item\"}', 4, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2297, 526, 2296, 'Label', 'label', 'field_home_qs_label', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2298, 526, 2296, 'URL', 'url', 'field_home_qs_url', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2299, 526, NULL, 'Welcome', 'tab_home_welcome', 'field_home_tab_welcome', 'tab', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2300, 526, NULL, 'Welcome Eyebrow', 'home_welcome_eyebrow', 'field_home_welcome_eyebrow', 'text', NULL, 0, NULL, NULL, 6, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2301, 526, NULL, 'Welcome Title', 'welcome_title', 'field_home_welcome_title', 'text', NULL, 0, NULL, NULL, 7, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2302, 526, NULL, 'Welcome Content', 'welcome_content', 'field_home_welcome_content', 'wysiwyg', NULL, 0, NULL, '{\"rows\": 8}', 8, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2303, 526, NULL, 'Welcome Image 1', 'welcome_image_1', 'field_home_welcome_image_1', 'image', NULL, 0, NULL, NULL, 9, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2304, 526, NULL, 'Welcome Image 2', 'welcome_image_2', 'field_home_welcome_image_2', 'image', NULL, 0, NULL, NULL, 10, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2305, 526, NULL, 'Welcome Button', 'welcome_button', 'field_home_welcome_button', 'link', NULL, 0, NULL, NULL, 11, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2306, 526, NULL, 'Services', 'tab_home_services', 'field_home_tab_services', 'tab', NULL, 0, NULL, NULL, 12, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2307, 526, NULL, 'Services Eyebrow', 'home_services_eyebrow', 'field_home_services_eyebrow', 'text', NULL, 0, NULL, NULL, 13, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2308, 526, NULL, 'Services Title', 'services_title', 'field_home_services_title', 'text', NULL, 0, NULL, NULL, 14, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2309, 526, NULL, 'Services Description', 'services_description', 'field_home_services_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 15, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2310, 526, NULL, 'Feature Banner', 'tab_home_feature', 'field_home_tab_feature', 'tab', NULL, 0, NULL, NULL, 16, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2311, 526, NULL, 'Feature Background Image', 'feature_image', 'field_home_feature_image', 'image', NULL, 0, NULL, NULL, 17, '2026-11-26 22:50:03', '2026-11-26 22:50:03'),
(2312, 526, NULL, 'Feature Title', 'feature_title', 'field_home_feature_title', 'text', NULL, 0, NULL, NULL, 18, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2313, 526, NULL, 'Feature Description', 'feature_description', 'field_home_feature_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 19, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2314, 526, NULL, 'Feature Button', 'feature_button', 'field_home_feature_button', 'link', NULL, 0, NULL, NULL, 20, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2315, 526, NULL, 'Service Area', 'tab_home_service_area', 'field_home_tab_service_area', 'tab', NULL, 0, NULL, NULL, 21, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2316, 526, NULL, 'Service Area Eyebrow', 'home_service_area_eyebrow', 'field_home_service_area_eyebrow', 'text', NULL, 0, NULL, NULL, 22, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2317, 526, NULL, 'Service Area Title', 'service_area_title', 'field_home_service_area_title', 'text', NULL, 0, NULL, NULL, 23, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2318, 526, NULL, 'Service Area Description', 'service_area_description', 'field_home_service_area_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 24, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2319, 526, NULL, 'Service Area Button', 'service_area_button', 'field_home_service_area_button', 'link', NULL, 0, NULL, NULL, 25, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2320, 526, NULL, 'Why Choose Us', 'tab_home_why', 'field_home_tab_why', 'tab', NULL, 0, NULL, NULL, 26, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2321, 526, NULL, 'Why Choose Us Managed in General Settings', 'why_choose_us_notice', 'field_home_why_notice', 'message', 'The Why Choose Us section heading, eyebrow, image, and highlights are managed globally in General Settings -> Why Choose Us.', 0, NULL, NULL, 27, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2322, 526, NULL, 'FAQ', 'tab_home_faq', 'field_home_tab_faq', 'tab', NULL, 0, NULL, NULL, 28, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2323, 526, NULL, 'FAQ Section Managed in General Settings', 'home_faq_notice', 'field_home_faq_notice', 'message', 'The FAQ section heading, description, and button are managed globally in General Settings -> FAQ, and individual Q&As come from the FAQs module (items marked Trending appear on the homepage).', 0, NULL, NULL, 29, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2324, 527, NULL, 'Banner Highlight Text', 'highlight_text', 'field_banner_highlight_text', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2325, 527, NULL, 'Banner Primary Button', 'primary_button', 'field_banner_primary_button', 'link', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2326, 527, NULL, 'Banner Secondary Button', 'secondary_button', 'field_banner_secondary_button', 'link', NULL, 0, NULL, NULL, 3, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2327, 527, NULL, 'Banner Image Caption', 'banner_caption', 'field_banner_image_caption', 'text', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2328, 528, NULL, 'Service Eyebrow', 'service_eyebrow', 'field_service_eyebrow', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2329, 528, NULL, 'Service Highlights', 'service_highlights', 'field_service_highlights', 'repeater', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2330, 528, 2329, 'Title', 'title', 'field_service_hl_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2331, 528, 2329, 'Description', 'description', 'field_service_hl_description', 'textarea', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2332, 529, NULL, 'Intro', 'tab_about_intro', 'field_about_tab_intro', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2333, 529, NULL, 'Intro Eyebrow', 'about_intro_eyebrow', 'field_about_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2334, 529, NULL, 'Intro Description', 'about_intro_description', 'field_about_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 3, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2335, 529, NULL, 'Story & Values', 'tab_about_story', 'field_about_tab_story', 'tab', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2336, 529, NULL, 'Secondary Image', 'about_image_2', 'field_about_image_2', 'image', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2337, 529, NULL, 'Section Heading', 'about_section_heading', 'field_about_section_heading', 'text', NULL, 0, NULL, NULL, 6, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2338, 529, NULL, 'Section Content', 'about_section_body', 'field_about_section_body', 'wysiwyg', NULL, 0, NULL, '{\"rows\": 8}', 7, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2339, 529, NULL, 'Section Button', 'about_button', 'field_about_button', 'link', NULL, 0, NULL, NULL, 8, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2340, 529, NULL, 'What We Do', 'tab_about_what_we_do', 'field_about_tab_wwd', 'tab', NULL, 0, NULL, NULL, 9, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2341, 529, NULL, 'Heading', 'about_services_heading', 'field_about_services_heading', 'text', NULL, 0, NULL, NULL, 10, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2342, 529, NULL, 'Description', 'about_services_description', 'field_about_services_description', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 11, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2343, 530, NULL, 'Intro', 'tab_approach_intro', 'field_approach_tab_intro', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2344, 530, NULL, 'Intro Eyebrow', 'approach_intro_eyebrow', 'field_approach_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2345, 530, NULL, 'Intro Description', 'approach_intro_description', 'field_approach_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 3, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2346, 530, NULL, 'Care Details', 'tab_approach_details', 'field_approach_tab_details', 'tab', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2347, 530, NULL, 'Details Heading', 'approach_details_heading', 'field_approach_details_heading', 'text', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2348, 530, NULL, 'Care Pillars', 'approach_benefits', 'field_approach_benefits', 'repeater', NULL, 0, NULL, '{\"button_label\": \"Add Pillar\"}', 6, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2349, 530, 2348, 'Title', 'title', 'field_ap_benefit_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2350, 530, 2348, 'Description', 'description', 'field_ap_benefit_desc', 'textarea', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2351, 530, NULL, 'Process Steps', 'tab_approach_process', 'field_approach_tab_process', 'tab', NULL, 0, NULL, NULL, 7, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2352, 530, NULL, 'Process Heading', 'approach_process_heading', 'field_approach_process_heading', 'text', NULL, 0, NULL, NULL, 8, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2353, 530, NULL, 'Steps', 'approach_process_steps', 'field_approach_process_steps', 'repeater', NULL, 0, NULL, '{\"button_label\": \"Add Step\"}', 9, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2354, 530, 2353, 'Title', 'title', 'field_ap_step_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2355, 530, 2353, 'Description', 'description', 'field_ap_step_desc', 'textarea', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2356, 531, NULL, 'Intro Eyebrow', 'contact_intro_eyebrow', 'field_contact_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2357, 531, NULL, 'Intro Description', 'contact_intro_description', 'field_contact_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2358, 531, NULL, 'Contact Info Heading', 'contact_talk_heading', 'field_contact_talk_heading', 'text', NULL, 0, NULL, NULL, 3, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2359, 531, NULL, 'Contact Info Description', 'contact_talk_description', 'field_contact_talk_description', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 4, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2360, 531, NULL, 'Enquiry Form Heading', 'contact_form_heading', 'field_contact_form_heading', 'text', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2361, 531, NULL, 'Enquiry Form Note', 'contact_form_note', 'field_contact_form_note', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 6, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2362, 532, NULL, 'Intro Eyebrow', 'faqs_intro_eyebrow', 'field_faqs_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2363, 532, NULL, 'Intro Description', 'faqs_intro_description', 'field_faqs_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2364, 532, NULL, 'Sidebar Heading', 'faqs_sidebar_heading', 'field_faqs_sidebar_heading', 'text', NULL, 0, NULL, NULL, 3, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2365, 532, NULL, 'Sidebar Description', 'faqs_sidebar_description', 'field_faqs_sidebar_description', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 4, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2366, 532, NULL, 'Sidebar Button', 'faqs_sidebar_button', 'field_faqs_sidebar_button', 'link', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2367, 533, NULL, 'Search Console', 'search_console', 'field_seo_search_console', 'textarea', 'Meta tag or verification snippet placed inside the <head> tag on the frontend.', 0, NULL, '{\"rows\": 4}', 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2368, 533, NULL, 'Head Script', 'head_script', 'field_seo_head_script', 'textarea', 'Analytics or tracking scripts placed inside the <head> tag on the frontend.', 0, NULL, '{\"rows\": 5}', 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2369, 533, NULL, 'Body Script', 'body_script', 'field_seo_body_script', 'textarea', 'Noscript or tracking snippets placed immediately after the opening <body> tag.', 0, NULL, '{\"rows\": 5}', 3, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2370, 534, NULL, 'CSS', 'custom_css', 'field_fn_custom_css', 'textarea', 'Custom CSS injected inside <style> at the end of the <head> tag.', 0, NULL, '{\"rows\": 6}', 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2371, 534, NULL, 'JavaScript', 'custom_javascript', 'field_fn_custom_javascript', 'textarea', 'Custom JavaScript executed inside DOMContentLoaded at the end of the <body> tag.', 0, NULL, '{\"rows\": 6}', 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05');

-- --------------------------------------------------------

--
-- Table structure for table `acf_field_groups`
--

DROP TABLE IF EXISTS `acf_field_groups`;
CREATE TABLE IF NOT EXISTS `acf_field_groups` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `location_rules` json DEFAULT NULL,
  `position` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `style` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_field_groups_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=655 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `acf_field_groups`
--

INSERT INTO `acf_field_groups` (`id`, `title`, `key`, `description`, `location_rules`, `position`, `style`, `is_active`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(525, 'General Settings', 'group_general_settings', 'Global site branding, company details, social links, and default SEO metadata.', '[[{\"param\": \"options_page\", \"value\": \"general_settings\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 1, '2026-11-26 22:50:01', '2026-11-26 22:50:01', NULL),
(526, 'Home Page Section', 'group_home_page_section', 'Hero, Welcome, and Services section fields for the Home page.', '[[{\"param\": \"page\", \"value\": \"home\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 2, '2026-11-26 22:50:03', '2026-11-26 22:50:03', NULL),
(527, 'Hero Banner Fields', 'group_hero_banner_fields', 'Highlight text, action buttons, and image caption for hero banners.', '[[{\"param\": \"post_type\", \"value\": \"banners\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 3, '2026-11-26 22:50:04', '2026-11-26 22:50:04', NULL),
(528, 'Service Details', 'group_service_details', 'Eyebrow and key highlights for individual services.', '[[{\"param\": \"post_type\", \"value\": \"services\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 4, '2026-11-26 22:50:04', '2026-11-26 22:50:04', NULL),
(529, 'About Page Section', 'group_about_page_section', 'All sections and values for the About Us page.', '[[{\"param\": \"page\", \"value\": \"about\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 5, '2026-11-26 22:50:04', '2026-11-26 22:50:04', NULL),
(530, 'Our Approach Page Section', 'group_approach_page_section', 'Sections and process steps for the Our Approach page.', '[[{\"param\": \"page\", \"value\": \"our-approach\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 6, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL),
(531, 'Contact Page Section', 'group_contact_page_section', 'Intro and enquiry form headings for the Contact Us page.', '[[{\"param\": \"page\", \"value\": \"contact\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 7, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL),
(532, 'FAQs Page Section', 'group_faqs_page_section', 'Intro and sidebar copy for the FAQs page.', '[[{\"param\": \"page\", \"value\": \"faqs\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 8, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL),
(533, 'SEO Settings', 'group_seo_settings', 'Search console verification and tracking scripts for head & body.', '[[{\"param\": \"options_page\", \"value\": \"seo_settings\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 6, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL),
(534, 'Function Settings', 'group_function_settings', 'Custom CSS and JavaScript injected globally on the frontend.', '[[{\"param\": \"options_page\", \"value\": \"function_settings\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 7, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `acf_field_values`
--

DROP TABLE IF EXISTS `acf_field_values`;
CREATE TABLE IF NOT EXISTS `acf_field_values` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint UNSIGNED NOT NULL,
  `field_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `field_id` bigint UNSIGNED DEFAULT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_entity_field_unique` (`entity_type`,`entity_id`,`field_name`),
  KEY `acf_field_values_field_id_foreign` (`field_id`),
  KEY `acf_field_values_entity_type_entity_id_index` (`entity_type`,`entity_id`)
) ENGINE=InnoDB AUTO_INCREMENT=641 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `acf_field_values`
--

INSERT INTO `acf_field_values` (`id`, `entity_type`, `entity_id`, `field_name`, `field_id`, `value`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\Faq', 1, 'faq_audience_target', 15, 'All Care Partners', '2026-11-24 22:42:23', '2026-11-24 22:42:23'),
(2, 'App\\Models\\Term', 16, 'cat_color_code', 16, '#143e38', '2026-11-24 22:42:23', '2026-11-24 22:42:23'),
(4, 'App\\Models\\Faq', 2, 'faq_audience_target', 18, 'All Care Partners', '2026-11-24 22:42:47', '2026-11-24 22:42:47'),
(5, 'App\\Models\\Term', 17, 'cat_color_code', 19, '#143e38', '2026-11-24 22:42:48', '2026-11-24 22:42:48'),
(6, 'App\\Models\\Page', 1, 'test_links', NULL, '[{\"url\":\"https://example.com/path/to/page\",\"label\":\"English & Español (日本語)\"},{\"url\":\"/about/services\",\"label\":\"Local Link\"}]', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(7, 'App\\Models\\Page', 2, 'plain_str', NULL, 'Simple Plain Text', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(8, 'App\\Models\\Page', 2, 'is_featured', 21, '0', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(9, 'App\\Models\\Page', 2, 'total_count', 22, '42', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(10, 'App\\Models\\Page', 2, 'rating', 23, '9.5', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(11, 'App\\Models\\Page', 2, 'zip_code', 24, '08021', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(12, 'App\\Models\\Page', 3, 'page_highlights', 25, '[]', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(13, 'App\\Models\\Page', 3, 'other_field', NULL, 'Value', '2026-11-24 22:42:59', '2026-11-24 22:42:59'),
(35, 'App\\Models\\Faq', 3, 'helpful_article_link', 47, 'https://example.com/updated-article', '2026-11-24 22:43:02', '2026-11-24 22:43:02'),
(40, 'App\\Models\\Faq', 4, 'faq_audience_target', 59, 'All Care Partners', '2026-11-24 22:43:05', '2026-11-24 22:43:05'),
(41, 'App\\Models\\Term', 18, 'cat_color_code', 60, '#143e38', '2026-11-24 22:43:05', '2026-11-24 22:43:05'),
(42, 'App\\Models\\Term', 1, 'badge_color_code', 258, '#143e38', '2026-11-24 22:43:07', '2026-11-25 00:46:13'),
(49, 'App\\Models\\Faq', 9, 'helpful_article_link', 64, 'https://example.com/updated-article', '2026-11-24 22:45:08', '2026-11-24 22:45:09'),
(54, 'App\\Models\\Faq', 10, 'faq_audience_target', 72, 'All Care Partners', '2026-11-24 22:45:11', '2026-11-24 22:45:12'),
(55, 'App\\Models\\Term', 23, 'cat_color_code', 73, '#143e38', '2026-11-24 22:45:12', '2026-11-24 22:45:12'),
(56, 'App\\Models\\Faq', 11, 'helpful_article_link', 75, 'https://example.com/updated-article', '2026-11-24 22:46:00', '2026-11-24 22:46:00'),
(61, 'App\\Models\\Faq', 12, 'faq_audience_target', 83, 'All Care Partners', '2026-11-24 22:46:02', '2026-11-24 22:46:03'),
(62, 'App\\Models\\Term', 26, 'cat_color_code', 84, '#143e38', '2026-11-24 22:46:03', '2026-11-24 22:46:03'),
(63, 'App\\Models\\Faq', 13, 'faq_audience_target', 83, 'All Care Partners', '2026-11-24 23:27:53', '2026-11-24 23:27:53'),
(64, 'App\\Models\\Term', 29, 'cat_color_code', 89, '#143e38', '2026-11-24 23:27:54', '2026-11-24 23:27:54'),
(65, 'App\\Models\\Faq', 14, 'helpful_article_link', 91, 'https://example.com/updated-article', '2026-11-25 00:31:12', '2026-11-25 00:31:12'),
(70, 'App\\Models\\Faq', 15, 'faq_audience_target', 94, 'All Care Partners', '2026-11-25 00:31:16', '2026-11-25 00:31:16'),
(71, 'App\\Models\\Term', 30, 'cat_color_code', 95, '#143e38', '2026-11-25 00:31:17', '2026-11-25 00:31:17'),
(72, 'App\\Models\\Faq', 16, 'helpful_article_link', 103, 'https://example.com/updated-article', '2026-11-25 00:32:41', '2026-11-25 00:32:42'),
(77, 'App\\Models\\Faq', 17, 'faq_audience_target', 106, 'All Care Partners', '2026-11-25 00:32:45', '2026-11-25 00:32:46'),
(78, 'App\\Models\\Term', 33, 'cat_color_code', 107, '#143e38', '2026-11-25 00:32:46', '2026-11-25 00:32:46'),
(79, 'App\\Models\\Faq', 18, 'helpful_article_link', 115, 'https://example.com/updated-article', '2026-11-25 00:33:46', '2026-11-25 00:33:46'),
(84, 'App\\Models\\Faq', 19, 'faq_audience_target', 123, 'All Care Partners', '2026-11-25 00:33:49', '2026-11-25 00:33:50'),
(85, 'App\\Models\\Term', 36, 'cat_color_code', 124, '#143e38', '2026-11-25 00:33:50', '2026-11-25 00:33:50'),
(97, 'App\\Models\\Faq', 20, 'helpful_article_link', 184, 'https://example.com/updated-article', '2026-11-25 00:43:11', '2026-11-25 00:43:11'),
(102, 'App\\Models\\Faq', 21, 'faq_audience_target', 200, 'All Care Partners', '2026-11-25 00:43:17', '2026-11-25 00:43:17'),
(103, 'App\\Models\\Term', 39, 'cat_color_code', 201, '#143e38', '2026-11-25 00:43:18', '2026-11-25 00:43:18'),
(104, 'App\\Models\\Faq', 22, 'helpful_article_link', 210, 'https://example.com/updated-article', '2026-11-25 00:44:26', '2026-11-25 00:44:26'),
(109, 'App\\Models\\Faq', 23, 'faq_audience_target', 218, 'All Care Partners', '2026-11-25 00:44:31', '2026-11-25 00:44:31'),
(110, 'App\\Models\\Term', 42, 'cat_color_code', 219, '#143e38', '2026-11-25 00:44:32', '2026-11-25 00:44:32'),
(122, 'App\\Models\\Faq', 24, 'helpful_article_link', 228, 'https://example.com/updated-article', '2026-11-25 00:45:18', '2026-11-25 00:45:19'),
(127, 'App\\Models\\Faq', 25, 'faq_audience_target', 236, 'All Care Partners', '2026-11-25 00:45:24', '2026-11-25 00:45:25'),
(128, 'App\\Models\\Term', 45, 'cat_color_code', 237, '#143e38', '2026-11-25 00:45:25', '2026-11-25 00:45:25'),
(129, 'App\\Models\\Faq', 26, 'helpful_article_link', 246, 'https://example.com/updated-article', '2026-11-25 00:46:02', '2026-11-25 00:46:03'),
(134, 'App\\Models\\Faq', 27, 'faq_audience_target', 254, 'All Care Partners', '2026-11-25 00:46:08', '2026-11-25 00:46:08'),
(135, 'App\\Models\\Term', 48, 'cat_color_code', 255, '#143e38', '2026-11-25 00:46:08', '2026-11-25 00:46:08'),
(236, 'App\\Models\\Page', 6, 'home_welcome_eyebrow', 2300, 'Welcome', '2026-11-25 03:46:47', '2026-11-26 22:50:06'),
(237, 'App\\Models\\Page', 6, 'welcome_title', 2301, 'Making everyday living feel <em>easier.</em>', '2026-11-25 03:46:47', '2026-11-26 22:50:06'),
(239, 'App\\Models\\Page', 6, 'welcome_image_1', 2303, 'assets/welcome.jpg', '2026-11-25 03:46:47', '2026-11-26 22:50:06'),
(240, 'App\\Models\\Page', 6, 'welcome_image_2', 2304, 'assets/detail.jpg', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(241, 'App\\Models\\Page', 6, 'welcome_button', 2305, '{\"title\":\"Learn More About Us\",\"url\":\"/about\",\"target\":\"_self\"}', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(242, 'App\\Models\\Page', 6, 'home_services_eyebrow', 2307, 'Our Services', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(243, 'App\\Models\\Page', 6, 'services_title', 2308, 'Thoughtful services for better everyday living.', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(244, 'App\\Models\\Page', 6, 'services_description', 2309, 'Find out how we can help you or someone you care for live more comfortably and independently.', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(245, 'App\\Models\\Page', 6, 'feature_image', 2311, 'assets/comfort.jpg', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(246, 'App\\Models\\Page', 6, 'feature_title', 2312, 'Creating spaces where comfort comes first.', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(247, 'App\\Models\\Page', 6, 'feature_description', 2313, 'From accommodation-related support to spotless home upkeep, our team focuses on detail, warmth, and reliability.', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(248, 'App\\Models\\Page', 6, 'feature_button', 2314, '{\"title\":\"Talk to Our Team\",\"url\":\"/contact\",\"target\":\"_self\"}', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(249, 'App\\Models\\Page', 6, 'home_service_area_eyebrow', 2316, 'Service Area', '2026-11-25 03:46:48', '2026-11-26 22:50:07'),
(250, 'App\\Models\\Page', 6, 'service_area_title', 2317, 'Caroline Springs & Greater Melbourne Western Suburbs', '2026-11-25 03:46:48', '2026-11-26 22:50:07'),
(251, 'App\\Models\\Page', 6, 'service_area_description', 2318, 'Tell us your suburb or postcode and we will confirm availability and support options in your area.', '2026-11-25 03:46:48', '2026-11-26 22:50:07'),
(252, 'App\\Models\\Page', 6, 'service_area_button', 2319, '{\"title\":\"Enquire About Availability\",\"url\":\"/contact\",\"target\":\"_self\"}', '2026-11-25 03:46:48', '2026-11-26 22:50:07'),
(254, 'App\\Models\\Page', 6, 'quick_strip_items', 2296, '[{\"label\":\"Accommodation Support\",\"url\":\"/services\"},{\"label\":\"Home Cleaning\",\"url\":\"/services\"},{\"label\":\"Caroline Springs & surrounds\",\"url\":\"/contact\"}]', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(256, 'App\\Models\\SectionPost', 28, 'primary_button', 2325, '{\"title\":\"See how we work\",\"url\":\"/our-approach\"}', '2026-11-25 03:56:01', '2026-11-26 22:50:07'),
(257, 'App\\Models\\SectionPost', 28, 'banner_caption', 2327, 'Comfort comes first', '2026-11-25 03:56:01', '2026-11-26 22:50:07'),
(258, 'App\\Models\\SectionPost', 27, 'primary_button', 2325, '{\"title\":\"Explore cleaning services\",\"url\":\"/services/cleaning\"}', '2026-11-25 03:56:02', '2026-11-26 22:50:07'),
(259, 'App\\Models\\SectionPost', 27, 'banner_caption', 2327, 'Care in the details', '2026-11-25 03:56:02', '2026-11-26 22:50:07'),
(260, 'App\\Models\\SectionPost', 26, 'primary_button', 2325, '{\"title\":\"Explore accommodation support\",\"url\":\"/services/accommodation-support\",\"target\":\"_self\"}', '2026-11-25 03:56:02', '2026-11-26 22:50:07'),
(261, 'App\\Models\\SectionPost', 26, 'banner_caption', 2327, 'Support that starts with you', '2026-11-25 03:56:02', '2026-11-26 22:50:07'),
(262, 'option', 0, 'header_logo', 2237, 'assets/sayo.svg', '2026-11-25 03:56:07', '2026-11-26 22:50:05'),
(263, 'option', 0, 'header_cta_button', 2240, '{\"title\":\"Get in Touch\",\"url\":\"/contact\",\"target\":\"_self\"}', '2026-11-25 03:56:07', '2026-11-27 07:12:06'),
(264, 'option', 0, 'header_announcement_bar', 2241, 'NDIS-friendly accommodation support & trusted home cleaning across Victoria.', '2026-11-25 03:56:07', '2026-11-26 22:50:05'),
(265, 'option', 0, 'company_information', 2243, '{\"address\":\"Caroline Springs, VIC 3336, Australia\",\"lat\":null,\"lng\":null,\"zoom\":14}', '2026-11-25 03:56:07', '2026-11-27 07:12:06'),
(266, 'option', 0, 'default_meta_title', 2262, 'Sayo Bright Future Support — Accommodation Support & Cleaning Services', '2026-11-25 03:56:07', '2026-11-26 22:50:05'),
(267, 'option', 0, 'default_meta_description', 2263, 'Thoughtful accommodation support and professional cleaning services in Caroline Springs and Greater Melbourne Western Suburbs.', '2026-11-25 03:56:07', '2026-11-26 22:50:05'),
(268, 'option', 0, 'default_twitter_card', 2265, 'summary_large_image', '2026-11-25 03:56:07', '2026-11-26 22:50:05'),
(269, 'option', 0, 'faq_eyebrow', 2267, 'Questions', '2026-11-25 03:56:07', '2026-11-26 22:50:05'),
(270, 'option', 0, 'faq_title', 2268, 'Common questions, clear answers.', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(271, 'option', 0, 'faq_content', 2269, 'Practical information about our accommodation support, home cleaning, and service availability.', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(272, 'option', 0, 'faq_button_label', 2270, 'View All FAQs', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(273, 'option', 0, 'faq_button_url', 2271, '/faqs', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(274, 'option', 0, 'process_eyebrow', 2273, 'Our Process', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(275, 'option', 0, 'process_title', 2274, 'A simple, supportive process from start to finish.', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(276, 'option', 0, 'process_button_label', 2275, 'See Our Approach', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(277, 'option', 0, 'process_button_url', 2276, '/our-approach', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(278, 'option', 0, 'process_steps', 2277, '[{\"title\":\"Initial Enquiry\",\"content\":\"Share your needs, preferred timing, and suburb with our friendly team.\"},{\"title\":\"Tailored Plan\",\"content\":\"We match the right support and cleaning schedule to your household or property.\"},{\"title\":\"Reliable Delivery\",\"content\":\"Consistent, respectful visits delivered with care and attention to detail.\"}]', '2026-11-25 03:56:07', '2026-11-26 22:50:06'),
(279, 'option', 0, 'why_eyebrow', 2281, 'Why Choose Us', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(280, 'option', 0, 'why_title', 2282, 'Care that feels dependable, respectful, and tailored.', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(281, 'option', 0, 'why_highlights', 2283, '[{\"title\":\"Consistent local team\",\"description\":\"Familiar, vetted support workers and cleaners across Caroline Springs and Melbourne West.\"},{\"title\":\"Respectful in-home care\",\"description\":\"Calm, person-centred support tailored around your daily routines and privacy.\"},{\"title\":\"Flexible scheduling\",\"description\":\"Regular weekly visits, short-term assistance, or one-off deep cleans.\"}]', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(282, 'option', 0, 'why_image', 2286, 'uploads/approach-HPvs9TVu3CzJ.webp', '2026-11-25 03:56:08', '2026-11-27 07:12:06'),
(283, 'option', 0, 'cta_eyebrow', 2288, 'Get Started', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(284, 'option', 0, 'cta_title', 2289, 'Ready for practical support you can rely on?', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(285, 'option', 0, 'cta_content', 2290, 'Reach out to discuss accommodation support or home cleaning in Caroline Springs and surrounding suburbs.', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(286, 'option', 0, 'cta_button_label', 2291, 'Contact Our Team', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(287, 'option', 0, 'cta_button_url', 2292, '/contact', '2026-11-25 03:56:08', '2026-11-26 22:50:06'),
(341, 'App\\Models\\SectionPost', 26, 'highlight_text', 2324, 'Every Day.', '2026-11-25 04:23:07', '2026-11-26 22:50:07'),
(342, 'App\\Models\\SectionPost', 26, 'secondary_button', 2326, '{\"title\":\"Contact Our Team\",\"url\":\"/contact\",\"target\":\"_self\"}', '2026-11-25 04:23:07', '2026-11-26 22:50:07'),
(343, 'App\\Models\\SectionPost', 27, 'highlight_text', 2324, 'Clean & Fresh.', '2026-11-25 04:23:08', '2026-11-26 22:50:07'),
(344, 'App\\Models\\SectionPost', 27, 'secondary_button', 2326, '{\"title\":\"Contact Our Team\",\"url\":\"\\/contact\",\"target\":\"_self\"}', '2026-11-25 04:23:08', '2026-11-26 22:50:07'),
(345, 'App\\Models\\SectionPost', 28, 'highlight_text', 2324, 'Comfort First.', '2026-11-25 04:23:08', '2026-11-26 22:50:07'),
(346, 'App\\Models\\SectionPost', 28, 'secondary_button', 2326, '{\"title\":\"Contact Our Team\",\"url\":\"\\/contact\",\"target\":\"_self\"}', '2026-11-25 04:23:08', '2026-11-26 22:50:07'),
(463, 'App\\Models\\Page', 6, 'welcome_content', 2302, '<p>Sayo Bright Future Support is based in Caroline Springs and provides accommodation support and dependable cleaning services designed around comfort, dignity, and consistency.</p>\r\n<ul>\r\n  <li>Person-centred, respectful support</li>\r\n  <li>Reliable residential &amp; deep cleaning</li>\r\n  <li>Clear communication &amp; local care</li>\r\n</ul>', '2026-11-26 22:50:06', '2026-11-26 23:23:28'),
(580, 'option', 0, 'site_favicon', 2238, NULL, '2026-11-27 07:12:05', '2026-11-27 07:12:05'),
(581, 'option', 0, 'common_banner', 2239, NULL, '2026-11-27 07:12:05', '2026-11-27 07:12:05'),
(582, 'option', 0, 'default_og_image', 2264, NULL, '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(583, 'option', 0, 'social_follow', 2258, '[]', '2026-11-27 07:12:07', '2026-11-27 07:12:07');

-- --------------------------------------------------------

--
-- Table structure for table `acf_options_pages`
--

DROP TABLE IF EXISTS `acf_options_pages`;
CREATE TABLE IF NOT EXISTS `acf_options_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_options_pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `acf_options_pages`
--

INSERT INTO `acf_options_pages` (`id`, `title`, `slug`, `menu_title`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(49, 'General Settings', 'general_settings', 'General Settings', 'Header branding, company information, social links, and default SEO settings.', 1, 1, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(50, 'SEO Settings', 'seo_settings', 'SEO Settings', 'Global search engine optimization and metadata configuration.', 1, 2, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(51, 'Function Settings', 'function_settings', 'Function Settings', 'Functional site integrations and behavioral toggles.', 1, 3, '2026-11-26 22:50:01', '2026-11-26 22:50:01');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

DROP TABLE IF EXISTS `blog_categories`;
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `banner_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_categories_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `parent_id`, `banner_image`, `thumbnail_image`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Accommodation Support', 'accommodation-support', 'Guidance and support solutions for assisted and independent living accommodations.', NULL, '/assets/hero.jpg', '/assets/hero.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28'),
(2, 'Home Cleaning', 'home-cleaning', 'Professional domestic and specialized sanitization services for tidy living spaces.', NULL, '/assets/about.jpg', '/assets/about.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28'),
(3, 'Independent Living', 'independent-living', 'Skill-building, home routines, and independence empowerment for participants.', NULL, '/assets/home.jpg', '/assets/home.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28'),
(4, 'Service Guides', 'service-guides', 'Clear practical resources, planning advice, and helpful care directories.', NULL, '/assets/hero.jpg', '/assets/hero.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28');

-- --------------------------------------------------------

--
-- Table structure for table `blog_tags`
--

DROP TABLE IF EXISTS `blog_tags`;
CREATE TABLE IF NOT EXISTS `blog_tags` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_tags_slug_unique` (`slug`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `sort_order` int NOT NULL DEFAULT '0',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `is_trending` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `categories` json DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `faqs_published_at_index` (`published_at`),
  KEY `faqs_is_trending_index` (`is_trending`)
) ENGINE=MyISAM AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `status`, `is_trending`, `created_at`, `updated_at`, `deleted_at`, `author_id`, `categories`, `published_at`) VALUES
(1, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 1, '2026-11-24 22:42:23', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', '2026-11-25 04:12:00'),
(2, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 1, '2026-11-24 22:42:47', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', '2026-11-25 04:12:00'),
(3, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 1, '2026-11-24 22:43:02', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(4, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 1, '2026-11-24 22:43:05', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(5, 'Where are your services based?', 'We are based in Caroline Springs, Victoria, and provide accommodation support and cleaning services throughout the western suburbs of Melbourne.', 'general', 1, 'published', 0, '2026-11-24 22:43:47', '2026-11-27 08:04:15', NULL, NULL, NULL, NULL),
(6, 'How do I get started with accommodation support?', 'You can reach out through our contact form or phone us directly on 0402 933 561. We will arrange an initial discussion to understand your requirements, preferences, and how we can best support you.', 'accommodation', 2, 'published', 0, '2026-11-24 22:43:47', '2026-11-27 08:04:15', NULL, NULL, NULL, NULL),
(7, 'Are your cleaning products safe for sensitive individuals?', 'Yes. We choose gentle, effective cleaning supplies and can work with specific product preferences or allergies requested by participants or families.', 'cleaning', 3, 'published', 0, '2026-11-24 22:43:47', '2026-11-27 08:04:15', NULL, NULL, NULL, NULL),
(8, 'Can we customize our service schedule?', 'Absolutely. We offer flexible scheduling ranging from regular weekly or fortnightly visits to specialized periodic sessions suited to your routine.', 'general', 4, 'published', 0, '2026-11-24 22:43:47', '2026-11-27 08:04:15', NULL, NULL, NULL, NULL),
(9, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-24 22:45:08', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(10, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-24 22:45:11', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(11, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-24 22:46:00', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(12, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-24 22:46:02', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(13, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-24 23:27:53', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(14, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-25 00:31:12', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(15, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-25 00:31:16', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(16, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-25 00:32:41', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(17, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-25 00:32:45', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(18, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-25 00:33:45', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(19, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-25 00:33:49', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(20, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-25 00:43:11', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(21, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-25 00:43:17', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(22, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-25 00:44:26', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(23, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-25 00:44:31', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(24, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 1, '2026-11-25 00:45:18', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(25, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 1, '2026-11-25 00:45:24', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(26, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-25 00:46:02', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(27, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-25 00:46:08', '2026-11-27 07:24:19', '2026-11-27 07:24:19', 1, '[\"general\"]', NULL),
(28, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 01:53:00', '2026-11-27 08:04:15', NULL, 24, '[\"general\", \"cleaning\"]', NULL),
(29, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 02:44:07', '2026-11-27 08:04:15', NULL, 45, '[\"general\", \"cleaning\"]', NULL),
(30, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 03:57:12', '2026-11-27 08:04:15', NULL, 51, '[\"general\", \"cleaning\"]', NULL),
(31, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 03:59:07', '2026-11-27 08:04:15', NULL, 59, '[\"general\", \"cleaning\"]', NULL),
(32, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:00:21', '2026-11-27 08:04:15', NULL, 66, '[\"general\", \"cleaning\"]', NULL),
(33, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:03:27', '2026-11-27 08:04:15', NULL, 72, '[\"general\", \"cleaning\"]', NULL),
(34, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:23:39', '2026-11-27 08:04:15', NULL, 79, '[\"general\", \"cleaning\"]', NULL),
(35, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:52:25', '2026-11-27 08:04:15', NULL, 86, '[\"general\", \"cleaning\"]', NULL),
(36, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:19:19', '2026-11-27 08:04:15', NULL, 93, '[\"general\", \"cleaning\"]', NULL),
(37, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:23:16', '2026-11-27 08:04:15', NULL, 106, '[\"general\", \"cleaning\"]', NULL),
(38, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:37:53', '2026-11-27 08:04:15', NULL, 113, '[\"general\", \"cleaning\"]', NULL),
(39, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-25 05:37:58', '2026-11-27 08:04:15', NULL, 118, '[\"general\"]', NULL),
(40, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-25 05:37:58', '2026-11-27 08:04:15', NULL, 118, '[\"general\"]', NULL),
(41, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:38:28', '2026-11-27 08:04:15', NULL, 120, '[\"general\", \"cleaning\"]', NULL),
(42, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-25 05:38:47', '2026-11-27 08:04:15', NULL, 125, '[\"general\"]', NULL),
(43, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-25 05:38:47', '2026-11-27 08:04:15', NULL, 125, '[\"general\"]', NULL),
(44, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-26 22:50:28', '2026-11-27 08:04:15', NULL, 128, '[\"general\", \"cleaning\"]', NULL),
(45, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-26 22:50:36', '2026-11-27 08:04:15', NULL, 133, '[\"general\"]', NULL),
(46, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-26 22:50:36', '2026-11-27 08:04:15', NULL, 133, '[\"general\"]', NULL),
(47, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-26 22:59:07', '2026-11-27 08:04:15', NULL, 141, '[\"general\"]', NULL),
(48, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-26 22:59:07', '2026-11-27 08:04:15', NULL, 141, '[\"general\"]', NULL),
(49, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-26 22:59:41', '2026-11-27 08:04:15', NULL, 144, '[\"general\", \"cleaning\"]', NULL),
(50, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-26 22:59:50', '2026-11-27 08:04:15', NULL, 149, '[\"general\"]', NULL),
(51, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-26 22:59:50', '2026-11-27 08:04:15', NULL, 149, '[\"general\"]', NULL),
(52, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:16:05', '2026-11-27 08:04:15', NULL, 153, '[\"general\", \"cleaning\"]', NULL),
(53, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:16:18', '2026-11-27 08:04:15', NULL, 158, '[\"general\"]', NULL),
(54, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:16:18', '2026-11-27 08:04:15', NULL, 158, '[\"general\"]', NULL),
(56, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:36:49', '2026-11-27 08:04:15', NULL, 165, '[\"general\"]', NULL),
(55, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:36:41', '2026-11-27 08:04:15', NULL, 160, '[\"general\", \"cleaning\"]', NULL),
(57, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:36:49', '2026-11-27 08:04:15', NULL, 165, '[\"general\"]', NULL),
(58, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:37:54', '2026-11-27 08:04:15', NULL, 167, '[\"general\", \"cleaning\"]', NULL),
(59, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:37:59', '2026-11-27 08:04:15', NULL, 172, '[\"general\"]', NULL),
(60, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:37:59', '2026-11-27 08:04:15', NULL, 172, '[\"general\"]', NULL),
(61, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:45:40', '2026-11-27 08:04:15', NULL, 174, '[\"general\", \"cleaning\"]', NULL),
(62, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:45:48', '2026-11-27 08:04:15', NULL, 179, '[\"general\"]', NULL),
(63, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:45:48', '2026-11-27 08:04:15', NULL, 179, '[\"general\"]', NULL),
(64, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:46:20', '2026-11-27 08:04:15', NULL, 181, '[\"general\", \"cleaning\"]', NULL),
(65, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:46:25', '2026-11-27 08:04:15', NULL, 186, '[\"general\"]', NULL),
(66, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:46:25', '2026-11-27 08:04:15', NULL, 186, '[\"general\"]', NULL),
(67, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 08:04:10', '2026-11-27 08:04:15', NULL, 196, '[\"general\", \"cleaning\"]', NULL),
(68, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 1, '2026-11-27 08:04:15', '2026-11-27 08:04:15', NULL, 201, '[\"general\"]', NULL),
(69, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 08:04:15', '2026-11-27 08:04:15', NULL, 201, '[\"general\"]', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `name`, `email`, `phone`, `service`, `message`, `status`, `ip_address`, `admin_notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-24 23:27:51', '2026-11-24 23:27:51', NULL),
(2, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:41:44', '2026-11-25 00:41:44', NULL),
(3, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:42:16', '2026-11-25 00:42:16', NULL),
(4, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:43:15', '2026-11-25 00:43:15', NULL),
(5, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:44:30', '2026-11-25 00:44:30', NULL),
(6, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:45:23', '2026-11-25 00:45:23', NULL),
(7, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:46:06', '2026-11-25 00:46:06', NULL),
(8, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 01:52:56', '2026-11-25 01:52:56', NULL),
(9, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 02:07:31', '2026-11-25 02:07:31', NULL),
(10, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 02:08:42', '2026-11-25 02:08:42', NULL),
(11, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 02:43:00', '2026-11-25 02:43:00', NULL),
(12, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 03:56:56', '2026-11-25 03:56:56', NULL),
(13, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 03:58:51', '2026-11-25 03:58:51', NULL),
(14, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 04:00:06', '2026-11-25 04:00:06', NULL),
(15, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 06:50:39', '2026-11-25 06:50:39', NULL),
(16, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-26 23:05:38', '2026-11-26 23:05:38', NULL),
(17, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-26 23:05:52', '2026-11-26 23:05:52', NULL),
(18, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-26 23:09:44', '2026-11-26 23:09:44', NULL),
(19, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:18:16', '2026-11-27 07:18:16', NULL),
(20, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:19:45', '2026-11-27 07:19:45', NULL),
(21, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:23:20', '2026-11-27 07:23:20', NULL),
(22, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:31:20', '2026-11-27 07:31:20', NULL),
(23, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:36:31', '2026-11-27 07:36:31', NULL),
(24, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:37:41', '2026-11-27 07:37:41', NULL),
(25, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:39:39', '2026-11-27 07:39:39', NULL),
(26, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:43:33', '2026-11-27 07:43:33', NULL),
(27, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:45:27', '2026-11-27 07:45:27', NULL),
(28, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:49:27', '2026-11-27 07:49:27', NULL),
(29, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:57:59', '2026-11-27 07:57:59', NULL),
(30, 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 08:03:56', '2026-11-27 08:03:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
CREATE TABLE IF NOT EXISTS `media` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `filename` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `disk` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `mime_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` bigint UNSIGNED NOT NULL,
  `dimensions` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alt_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `filename`, `original_name`, `title`, `path`, `disk`, `mime_type`, `size`, `dimensions`, `alt_text`, `caption`, `user_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'sayo.svg', 'sayo.svg', 'Sayo logo and site icon', 'assets/sayo.svg', 'public', 'image/svg+xml', 1024, '48x48', 'Sayo Bright Future Support brand mark', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(2, 'hero.jpg', 'hero.jpg', 'Hero Banner Photo', 'assets/hero.jpg', 'public', 'image/jpeg', 12345, '1200x800', 'Bright living room', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-25 01:52:58'),
(3, 'welcome.jpg', 'welcome.jpg', 'Welcome Living Room', 'assets/welcome.jpg', 'public', 'image/jpeg', 198420, '1000x667', 'Two women smiling together on a living room sofa', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(4, 'detail.jpg', 'detail.jpg', 'Detail Sofa & Leafy Plants', 'assets/detail.jpg', 'public', 'image/jpeg', 125300, '800x600', 'A sunlit sofa with cushions beside leafy plants', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(5, 'approach.jpg', 'approach.jpg', 'Support Care Interaction', 'assets/approach.jpg', 'public', 'image/jpeg', 165400, '900x600', 'A support worker offers a steadying hand to a woman at home', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(6, 'comfort.jpg', 'comfort.jpg', 'Comfort Living Space', 'assets/comfort.jpg', 'public', 'image/jpeg', 184300, '1200x700', 'Sunlight falls across a sofa beside a window overlooking Melbourne', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(7, 'test-asset.webp', 'test-asset.png', 'Updated Media Title', 'uploads/test-asset.webp', 'public', 'image/webp', 1024, '100x100', 'Updated Alt Text Accessibility Description', NULL, 4, NULL, '2026-11-24 23:27:56', '2026-11-24 23:27:56'),
(8, 'ajax-test-asset.webp', 'ajax-test-asset.png', 'AJAX Title After', 'uploads/ajax-test-asset.webp', 'public', 'image/webp', 2048, '200x200', 'AJAX Alt After Description', NULL, 4, NULL, '2026-11-24 23:27:56', '2026-11-24 23:27:56'),
(9, 'preselect-test.webp', 'preselect-test.png', 'Preselect Target', 'uploads/preselect-test.webp', 'public', 'image/webp', 512, '50x50', 'Preselected Alt Text', NULL, 4, NULL, '2026-11-24 23:27:56', '2026-11-24 23:27:56'),
(10, 'cleaning.jpg', 'cleaning.jpg', 'Home Cleaning', 'assets/cleaning.jpg', 'public', 'image/jpeg', 94751, '1050x700', 'A woman wipes a kitchen counter', NULL, NULL, NULL, '2026-11-25 03:56:00', '2026-11-25 03:56:00'),
(11, 'cropped-welcome-1795753202.webp', 'cropped-welcome.jpg', 'Welcome Living Room (Cropped)', 'uploads/cropped-welcome-1795753202.webp', 'public', 'image/webp', 65482, '640x960', 'Two women smiling together on a living room sofa', NULL, 4, NULL, '2026-11-26 22:50:02', '2026-11-26 22:50:02'),
(12, 'approach-HPvs9TVu3CzJ.webp', 'approach.jpg', 'approach', 'uploads/approach-HPvs9TVu3CzJ.webp', 'public', 'image/webp', 51132, '1000x667', 'approach', NULL, 4, NULL, '2026-11-27 07:12:01', '2026-11-27 07:12:01');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
CREATE TABLE IF NOT EXISTS `menus` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menus_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `name`, `slug`, `location`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Main Navigation', 'main-navigation', 'header', 1, '2026-11-24 22:45:00', '2026-11-27 07:59:26', NULL),
(2, 'Footer Quick Links', 'footer-quick-links', 'footer_quick', 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00', NULL),
(3, 'Footer Services', 'footer-services', 'footer_services', 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'custom',
  `model_type` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint UNSIGNED DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_menu_id_foreign` (`menu_id`),
  KEY `menu_items_parent_id_index` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `menu_id`, `parent_id`, `title`, `url`, `target`, `type`, `model_type`, `model_id`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Home', '/', '_self', 'page', 'Page', 6, 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(2, 1, NULL, 'About Us', '/about', '_self', 'page', 'Page', 7, 2, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(3, 1, NULL, 'Our Services', '#services', '_self', 'custom', NULL, NULL, 3, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(4, 1, 3, 'Accommodation Support', '/services/accommodation-support', '_self', 'service', 'Service', 1, 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(5, 1, 4, 'Cleaning Services', '/services/cleaning', '_self', 'service', 'Service', NULL, 1, '2026-11-24 22:45:00', '2026-11-27 07:25:23'),
(6, 1, NULL, 'Our Approach', '/our-approach', '_self', 'page', 'Page', 10, 4, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(7, 1, NULL, 'FAQs', '/faqs', '_self', 'page', 'Page', 11, 5, '2026-11-24 22:45:00', '2026-11-27 07:15:18'),
(8, 1, NULL, 'Contact', '/contact', '_self', 'page', 'Page', 12, 6, '2026-11-24 22:45:00', '2026-11-27 07:15:18'),
(9, 2, NULL, 'Home', '/', '_self', 'page', 'Page', 6, 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(10, 2, NULL, 'About Us', '/about', '_self', 'page', 'Page', 7, 2, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(11, 2, NULL, 'Our Approach', '/our-approach', '_self', 'page', 'Page', 10, 3, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(12, 2, NULL, 'FAQs', '/faqs', '_self', 'page', 'Page', 11, 4, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(13, 2, NULL, 'Contact', '/contact', '_self', 'page', 'Page', 12, 5, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(14, 2, NULL, 'Privacy Policy', '/privacy', '_self', 'page', 'Page', 13, 6, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(15, 3, NULL, 'Accommodation Support', '/services/accommodation-support', '_self', 'service', 'Service', 1, 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(16, 3, NULL, 'Cleaning Services', '/services/cleaning', '_self', 'service', 'Service', NULL, 2, '2026-11-24 22:45:00', '2026-11-24 22:45:00');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_23_000001_create_cms_tables', 1),
(5, '2026_11_23_000002_create_acf_tables', 1),
(6, '2026_11_23_093548_add_soft_deletes_to_cms_tables', 1),
(7, '2026_11_23_100303_create_navigation_menus_and_profile_fields', 1),
(8, '2026_11_23_101106_add_seo_social_fields_to_pages_and_services', 1),
(9, '2026_11_24_110000_add_admin_appearance_to_users', 1),
(10, '2026_11_24_120000_add_x_share_fields', 1),
(11, '2026_11_24_130000_create_homepage_section_posts', 1),
(12, '2026_11_24_131000_add_cms_author_fields', 1),
(13, '2026_11_24_132000_add_service_media_fields', 1),
(14, '2026_11_24_140000_add_blog_banner_and_permalink_fields', 1),
(15, '2026_11_24_150000_add_inquiry_notification_preference', 1),
(16, '2026_11_24_151000_add_scheduled_publication', 1),
(17, '2026_11_24_152000_add_section_eyebrow_fields', 1),
(18, '2026_11_24_235000_add_highlight_text_to_section_posts', 1),
(19, '2026_11_24_236000_create_blog_categories_and_tags_tables', 1),
(20, '2026_11_24_237000_create_terms_table', 1),
(21, '2026_11_25_000001_create_acf_options_pages_table', 2),
(22, '2026_11_25_170000_add_is_trending_to_content_tables', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
CREATE TABLE IF NOT EXISTS `pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `sections` json DEFAULT NULL,
  `template` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `canonical_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_card` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'summary_large_image',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `twitter_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_description` text COLLATE utf8mb4_unicode_ci,
  `twitter_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `original_slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`),
  KEY `pages_original_slug_index` (`original_slug`),
  KEY `pages_published_at_index` (`published_at`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `subtitle`, `content`, `sections`, `template`, `status`, `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `canonical_url`, `og_image`, `twitter_card`, `sort_order`, `created_at`, `updated_at`, `deleted_at`, `twitter_title`, `twitter_description`, `twitter_image`, `banner_image`, `author_id`, `original_slug`, `published_at`) VALUES
(16, 'test-page', 'Test Page', NULL, NULL, NULL, 'default', 'published', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 0, '2026-11-27 07:40:26', '2026-11-27 07:56:43', '2026-11-27 07:56:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 'home', 'Home', 'Support & cleaning in Victoria', 'Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.', NULL, 'home', 'published', 'Accommodation Support & Cleaning in Caroline Springs | Sayo Bright Future Support', 'Sayo Bright Future Support offers practical accommodation support and professional cleaning services from Caroline Springs, Victoria. Call 0402 933 561.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 1, '2026-11-24 22:43:47', '2026-11-25 03:46:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-25 04:13:00'),
(7, 'about', 'About Sayo Bright Future Support', 'Our Mission & Commitment', 'We believe everyone deserves thoughtful, dependable care and living environments that uplift everyday life.', NULL, 'about', 'published', 'About Us | Sayo Bright Future Support', 'Learn more about Sayo Bright Future Support, our values, our team, and our commitment to caring for participants and spaces in Victoria.', NULL, 'Shared social headline', 'Shared social description', NULL, 'assets/hero.jpg', 'summary_large_image', 2, '2026-11-24 22:43:47', '2026-11-25 03:49:51', '2026-11-25 03:49:51', 'Existing custom title', NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'accommodation-support', 'Accommodation Support', 'Empowering Daily Living', 'Practical and compassionate assistance that supports independence and comforts at home.', NULL, 'service', 'published', 'Accommodation Support Services | Sayo Bright Future Support', 'Personalized accommodation support designed to build independence, confidence, and peace of mind at home.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 3, '2026-11-24 22:43:47', '2026-11-25 03:49:55', '2026-11-25 03:49:55', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'cleaning-services', 'Professional Cleaning Services', 'Hygienic, Fresh & Respectful Care', 'Detailed residential and participant-focused cleaning that leaves every corner shining.', NULL, 'service', 'published', 'Professional Cleaning Services | Sayo Bright Future Support', 'High quality residential and participant cleaning services in Caroline Springs and Western Melbourne.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 4, '2026-11-24 22:43:47', '2026-11-25 03:51:30', '2026-11-25 03:51:30', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'our-approach', 'Our Thoughtful Approach', 'Care Grounded in Respect', 'We listen first, collaborate openly, and shape every service around genuine personal preferences.', NULL, 'approach', 'published', 'Our Approach | Sayo Bright Future Support', 'Discover our person-first approach to support, cleaning, and participant well-being.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 5, '2026-11-24 22:43:47', '2026-11-25 03:51:28', '2026-11-25 03:51:28', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 'faqs', 'Frequently Asked Questions', 'Common Questions & Clear Answers', 'Find clear information about our service areas, booking, scheduling, and tailored support.', NULL, 'faqs', 'published', 'Frequently Asked Questions | Sayo Bright Future Support', 'Answers to common questions regarding our accommodation support and cleaning services.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 6, '2026-11-24 22:43:47', '2026-11-25 03:51:26', '2026-11-25 03:51:26', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 'contact', 'Get in Touch with Our Team', 'We Are Here to Help', 'Send us an enquiry or call 0402 933 561 to discuss how we can support you.', NULL, 'contact', 'published', 'Contact Us | Sayo Bright Future Support', 'Reach out to Sayo Bright Future Support in Caroline Springs, Victoria for enquiries and service bookings.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 7, '2026-11-24 22:43:47', '2026-11-25 03:51:23', '2026-11-25 03:51:23', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'privacy', 'Privacy Policy', 'How We Handle Your Information', 'Your privacy and data security are central to how we conduct our services.', NULL, 'privacy', 'published', 'Privacy Policy | Sayo Bright Future Support', 'Privacy Policy for Sayo Bright Future Support Pty Ltd.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 8, '2026-11-24 22:43:47', '2026-11-24 22:43:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `section_posts`
--

DROP TABLE IF EXISTS `section_posts`;
CREATE TABLE IF NOT EXISTS `section_posts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `kind` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `eyebrow` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_label` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_trending` tinyint(1) NOT NULL DEFAULT '0',
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `categories` json DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `image_alt` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_label` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `highlight_text` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `section_posts_kind_slug_unique` (`kind`,`slug`),
  KEY `section_posts_kind_status_sort_order_index` (`kind`,`status`,`sort_order`),
  KEY `section_posts_published_at_index` (`published_at`),
  KEY `section_posts_is_trending_index` (`is_trending`)
) ENGINE=InnoDB AUTO_INCREMENT=122 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `section_posts`
--

INSERT INTO `section_posts` (`id`, `kind`, `title`, `eyebrow`, `content`, `image`, `button_label`, `button_url`, `sort_order`, `status`, `is_trending`, `author_id`, `created_at`, `updated_at`, `deleted_at`, `slug`, `excerpt`, `categories`, `tags`, `image_alt`, `mobile_image`, `caption`, `secondary_label`, `secondary_url`, `published_at`, `highlight_text`) VALUES
(2, 'blog', 'Preparing for an Accommodation Support Conversation', NULL, '<p>Start by writing down what a typical week looks like. Note the activities you already manage comfortably and the tasks where you would welcome practical support.</p><h2>What to bring</h2><ul><li>Any access requirements or communication preferences</li><li>The tasks you want to prioritise</li><li>Questions about availability and next steps</li></ul>', NULL, NULL, NULL, 0, 'published', 0, NULL, '2026-11-24 22:43:47', '2026-11-27 07:19:00', NULL, 'preparing-for-an-accommodation-support-conversation', 'Make a short list of the routines, household tasks, and supports you want to discuss.', '[\"accommodation-support\"]', '[\"appointments\", \"planning\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'blog', 'A Room-by-Room Cleaning Checklist', NULL, '<p>Start with the rooms you use most. In the kitchen, list benches, the stovetop, and floors. In the bathroom, note showers, sinks, and mirrors. In living areas, list dusting, vacuuming, and high-touch surfaces.</p><p>Tell your cleaner about access, pets, and any products or fragrances you prefer to avoid.</p>', NULL, NULL, NULL, 1, 'published', 0, NULL, '2026-11-24 22:43:47', '2026-11-24 22:43:47', NULL, 'a-room-by-room-cleaning-checklist', 'Use a simple checklist to decide which rooms and tasks need attention first.', '[\"home-cleaning\"]', '[\"checklists\", \"cleaning\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'blog', 'Building an Everyday Home Routine', NULL, '<p>Pick a task that already fits your day, such as putting keys by the door after you get home. Add one nearby task when that routine feels familiar.</p><h2>Review what works</h2><p>Keep the steps that make your day easier and change any that feel unnecessary. A paper checklist or reminder can help if you prefer one.</p>', NULL, NULL, NULL, 2, 'published', 0, NULL, '2026-11-24 22:43:48', '2026-11-24 22:43:48', NULL, 'building-an-everyday-home-routine', 'Choose a few small tasks to make a routine easier to follow.', '[\"independent-living\"]', '[\"routines\", \"home\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'blog', 'What to Include in a Service Enquiry', NULL, '<p>Include your suburb, the type of service you are looking for, and your preferred dates or times. Mention any access information that is necessary to explain the request.</p><p>Use your preferred contact method so the team can follow up. Share only the personal information needed for the enquiry.</p>', NULL, NULL, NULL, 3, 'published', 0, NULL, '2026-11-24 22:43:48', '2026-11-24 22:43:48', NULL, 'what-to-include-in-a-service-enquiry', 'A clear enquiry helps the team understand what you need and how to respond.', '[\"service-guides\"]', '[\"enquiries\", \"planning\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 'banners', 'Supporting Better Living,', 'Accommodation support', 'Tell us what matters at home. We’ll talk through your routines, preferences and the practical support you’re looking for.', 'assets/hero.jpg', NULL, NULL, 1, 'published', 0, NULL, '2026-11-25 03:56:00', '2026-11-26 22:42:42', NULL, 'support-at-home', NULL, NULL, NULL, 'A support worker greets a woman at home', NULL, NULL, NULL, NULL, '2026-11-25 09:26:00', NULL),
(27, 'banners', 'A clean home on your terms', 'Professional cleaning', 'From regular cleaning to help with specific rooms, let us know which tasks you want to prioritise and when you need them done.', 'assets/cleaning.jpg', NULL, NULL, 2, 'published', 0, NULL, '2026-11-25 03:56:00', '2026-11-25 03:56:02', NULL, 'home-cleaning', NULL, NULL, NULL, 'A woman wipes a kitchen counter', NULL, NULL, NULL, NULL, NULL, NULL),
(28, 'banners', 'Make your space feel like home', 'Our approach', 'We start by listening. Share what would make your home more comfortable, and we’ll discuss the options and next steps.', 'assets/comfort.jpg', NULL, NULL, 3, 'published', 0, NULL, '2026-11-25 03:56:00', '2026-11-25 03:56:01', NULL, 'comfortable-living', NULL, NULL, NULL, 'Sunlight falls across a living room sofa', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `full_description` longtext COLLATE utf8mb4_unicode_ci,
  `features` json DEFAULT NULL,
  `icon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_card` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'summary_large_image',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `is_trending` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `twitter_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_description` text COLLATE utf8mb4_unicode_ci,
  `twitter_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `categories` json DEFAULT NULL,
  `banner_image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `original_slug` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_original_slug_index` (`original_slug`),
  KEY `services_published_at_index` (`published_at`),
  KEY `services_is_trending_index` (`is_trending`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `slug`, `title`, `category`, `short_description`, `full_description`, `features`, `icon`, `image`, `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `og_image`, `canonical_url`, `twitter_card`, `status`, `is_trending`, `sort_order`, `created_at`, `updated_at`, `deleted_at`, `twitter_title`, `twitter_description`, `twitter_image`, `author_id`, `categories`, `banner_image`, `gallery`, `original_slug`, `published_at`) VALUES
(1, 'accommodation-support', 'Accommodation Support', 'accommodation', 'Reliable, respectful support for participants and families navigating daily living and home environments.', 'Our accommodation support is designed around individual needs, routines, and personal goals. We assist with daily personal activities, building life skills, establishing comfortable household rhythms, and creating safe, empowering environments where participants feel truly at home.', '[\"Personalized daily living assistance\", \"Skill development and independence encouragement\", \"Safe and welcoming home environment support\", \"Flexible scheduling and attentive support workers\"]', 'home', 'assets/accommodation.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 1, 1, '2026-11-24 22:43:47', '2026-11-24 22:43:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'cleaning-services', 'Updated service', 'cleaning', 'Thorough, respectful residential and specialised cleaning to keep living spaces hygienic and fresh.', 'A clean home fosters well-being and peace of mind. We provide meticulous routine cleaning, deep kitchen and bathroom sanitization, floor care, and tailored cleaning sessions that adapt seamlessly to participants and client preferences.', '[\"Detailed surface cleaning and sanitization\", \"Kitchen, bathroom, and living area care\", \"Eco-friendly and participant-safe cleaning products\", \"Consistent and trustworthy cleaning staff\"]', 'sparkles', 'assets/cleaning.jpg', 'Cleaning & support', NULL, NULL, 'Social card headline', 'Social card description', 'assets/hero.jpg', NULL, 'summary', 'published', 0, 2, '2026-11-24 22:43:47', '2026-11-25 05:37:53', NULL, 'X card headline', NULL, NULL, NULL, '[\"cleaning\", \"general\"]', 'assets/cleaning.jpg', '[\"assets/welcome.jpg\", \"assets/detail.jpg\"]', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('jbQ09FW8nz9G1AvLKoVXc2ajz2QLQk90fl4k4oQO', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiY3BVQzg3NmlBN3lUUzkyZGVCdDdwT24yQkhEOHQySHZjMGhtakNjNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wcm9maWxlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDtzOjE0OiJhZG1pbl9wZXJfcGFnZSI7YToxOntzOjU6InBhZ2VzIjtpOjIwO319', 1795786310);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `group` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `group`, `type`, `created_at`, `updated_at`) VALUES
(2, 'site_name', 'Sayo Bright Future Support', 'general', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(3, 'site_tagline', 'Supporting Better Living, Every Day.', 'general', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(4, 'site_intro', 'Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.', 'general', 'textarea', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(5, 'contact_phone', '0402 933 561', 'contact', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(6, 'contact_phone_raw', '+61402933561', 'contact', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(7, 'contact_email', 'info@sayobrightfuture.com.au', 'contact', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(8, 'contact_address', 'Caroline Springs, VIC 3336, Australia', 'contact', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(9, 'abn', '95 688 625 845', 'business', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(10, 'acn', '688 625 845', 'business', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(11, 'service_area', 'Caroline Springs & Greater Melbourne Western Suburbs', 'business', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(12, 'operating_hours', 'Monday - Friday: 8:00 AM - 6:00 PM', 'business', 'text', '2026-11-24 22:43:47', '2026-11-24 22:43:47'),
(15, 'top_banner_notice', 'Welcome to Sayo Bright Future Support Services!', 'options', 'text', '2026-11-25 00:46:09', '2026-11-25 00:46:09'),
(16, 'default_meta_suffix', '| Sayo Bright Future', 'options', 'text', '2026-11-25 00:46:14', '2026-11-25 00:46:14'),
(69, 'header_logo', 'assets/sayo.svg', 'options', 'text', '2026-11-27 07:12:05', '2026-11-27 07:12:05'),
(70, 'site_favicon', '', 'options', 'text', '2026-11-27 07:12:05', '2026-11-27 07:12:05'),
(71, 'common_banner', '', 'options', 'text', '2026-11-27 07:12:05', '2026-11-27 07:12:05'),
(72, 'header_cta_button', '{\"title\":\"Get in Touch\",\"url\":\"/contact\",\"target\":\"_self\"}', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(73, 'header_announcement_bar', 'NDIS-friendly accommodation support & trusted home cleaning across Victoria.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(74, 'company_information', '{\"address\":\"Caroline Springs, VIC 3336, Australia\",\"lat\":null,\"lng\":null,\"zoom\":14}', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(75, 'default_meta_title', 'Sayo Bright Future Support — Accommodation Support & Cleaning Services', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(76, 'default_meta_description', 'Thoughtful accommodation support and professional cleaning services in Caroline Springs and Greater Melbourne Western Suburbs.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(77, 'default_og_image', '', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(78, 'default_twitter_card', 'summary_large_image', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(79, 'faq_eyebrow', 'Questions', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(80, 'faq_title', 'Common questions, clear answers.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(81, 'faq_content', 'Practical information about our accommodation support, home cleaning, and service availability.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(82, 'faq_button_label', 'View All FAQs', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(83, 'faq_button_url', '/faqs', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(84, 'process_eyebrow', 'Our Process', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(85, 'process_title', 'A simple, supportive process from start to finish.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(86, 'process_button_label', 'See Our Approach', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(87, 'process_button_url', '/our-approach', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(88, 'process_steps', '[{\"title\":\"Initial Enquiry\",\"content\":\"Share your needs, preferred timing, and suburb with our friendly team.\"},{\"title\":\"Tailored Plan\",\"content\":\"We match the right support and cleaning schedule to your household or property.\"},{\"title\":\"Reliable Delivery\",\"content\":\"Consistent, respectful visits delivered with care and attention to detail.\"}]', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(89, 'why_eyebrow', 'Why Choose Us', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(90, 'why_title', 'Care that feels dependable, respectful, and tailored.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(91, 'why_highlights', '[{\"title\":\"Consistent local team\",\"description\":\"Familiar, vetted support workers and cleaners across Caroline Springs and Melbourne West.\"},{\"title\":\"Respectful in-home care\",\"description\":\"Calm, person-centred support tailored around your daily routines and privacy.\"},{\"title\":\"Flexible scheduling\",\"description\":\"Regular weekly visits, short-term assistance, or one-off deep cleans.\"}]', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(92, 'why_image', 'uploads/approach-HPvs9TVu3CzJ.webp', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(93, 'cta_eyebrow', 'Get Started', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(94, 'cta_title', 'Ready for practical support you can rely on?', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(95, 'cta_content', 'Reach out to discuss accommodation support or home cleaning in Caroline Springs and surrounding suburbs.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(96, 'cta_button_label', 'Contact Our Team', 'options', 'text', '2026-11-27 07:12:07', '2026-11-27 07:12:07'),
(97, 'cta_button_url', '/contact', 'options', 'text', '2026-11-27 07:12:07', '2026-11-27 07:12:07'),
(98, 'social_follow', '', 'options', 'text', '2026-11-27 07:12:07', '2026-11-27 07:12:07');

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

DROP TABLE IF EXISTS `terms`;
CREATE TABLE IF NOT EXISTS `terms` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `taxonomy` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'category',
  `description` text COLLATE utf8mb4_unicode_ci,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `terms_slug_index` (`slug`),
  KEY `terms_taxonomy_index` (`taxonomy`),
  KEY `terms_parent_id_index` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `name`, `slug`, `taxonomy`, `description`, `parent_id`, `count`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Accommodation Support', 'accommodation-support', 'blog_category', 'Updated description with custom field testing.', NULL, 1, '2026-11-24 22:40:29', '2026-11-24 22:43:07', NULL),
(2, 'Home Cleaning', 'home-cleaning', 'blog_category', 'Professional domestic and specialized sanitization services for tidy living spaces.', NULL, 1, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(3, 'Independent Living', 'independent-living', 'blog_category', 'Skill-building, home routines, and independence empowerment for participants.', NULL, 1, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(4, 'Service Guides', 'service-guides', 'blog_category', 'Clear practical resources, planning advice, and helpful care directories.', NULL, 1, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(5, 'Accommodation', 'accommodation', 'service_category', 'Assisted and specialized living arrangements, respite, and SIL services.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(6, 'Cleaning', 'cleaning', 'service_category', 'Domestic cleaning, sanitization, and living area hygiene management.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(7, 'General Support', 'general-support', 'service_category', 'Core day-to-day personal support, community access, and care coordination.', NULL, 1, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(8, 'General', 'general', 'faq_category', 'General inquiries regarding intake, care models, and pricing.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(9, 'Accommodation', 'faq-accommodation', 'faq_category', 'Common questions regarding accommodation support and eligibility.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(10, 'Cleaning', 'faq-cleaning', 'faq_category', 'Questions on domestic cleaning scheduling, supplies, and scope.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(11, 'NDIS', 'ndis', 'blog_tag', 'National Disability Insurance Scheme guidelines, plans, and funding.', NULL, 3, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(12, 'Disability Support', 'disability-support', 'blog_tag', 'Dedicated participant assistance, care plans, and community accessibility.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(13, 'Wellbeing', 'wellbeing', 'blog_tag', 'Physical, mental, and social wellness strategies.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(14, 'Care Guide', 'care-guide', 'blog_tag', 'Practical advice and tips for families, carers, and individuals.', NULL, 1, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(15, 'Independent Living', 'tag-independent-living', 'blog_tag', 'Tips, skill-building, and routines for independent life.', NULL, 2, '2026-11-24 22:40:29', '2026-11-24 22:40:29', NULL),
(16, 'Support Coordination', 'support-coordination-6b066027ac612', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:42:23', '2026-11-24 22:42:23', NULL),
(17, 'Support Coordination', 'support-coordination-6b06603ff31b5', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:42:47', '2026-11-24 22:42:47', NULL),
(18, 'Support Coordination', 'support-coordination-6b06605189352', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:43:05', '2026-11-24 22:43:05', NULL),
(19, 'Community Nursing', 'community-nursing', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-24 22:43:06', '2026-11-24 22:43:06', NULL),
(20, 'Test Blog Category', 'test-blog-cat', 'blog_category', NULL, NULL, 0, '2026-11-24 22:43:06', '2026-11-24 22:43:06', NULL),
(21, 'Test Blog Tag', 'test-blog-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:43:06', '2026-11-24 22:43:06', NULL),
(22, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:43:07', '2026-11-24 22:43:07', '2026-11-24 22:43:07'),
(23, 'Support Coordination', 'support-coordination-6b0660d06015b', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:45:12', '2026-11-24 22:45:12', NULL),
(24, 'Community Nursing', 'community-nursing-1', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-24 22:45:13', '2026-11-24 22:45:13', NULL),
(25, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:45:14', '2026-11-24 22:45:14', '2026-11-24 22:45:14'),
(26, 'Support Coordination', 'support-coordination-6b0661037dd63', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:46:03', '2026-11-24 22:46:03', NULL),
(27, 'Community Nursing', 'community-nursing-2', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-24 22:46:04', '2026-11-24 22:46:04', NULL),
(28, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:46:05', '2026-11-24 22:46:05', '2026-11-24 22:46:05'),
(29, 'Support Coordination', 'support-coordination-6b066ad1e12f9', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 23:27:53', '2026-11-24 23:27:53', NULL),
(30, 'Support Coordination', 'support-coordination-6b0679ad2cd21', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:31:17', '2026-11-25 00:31:17', NULL),
(31, 'Community Nursing', 'community-nursing-3', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:31:20', '2026-11-25 00:31:20', NULL),
(32, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:31:21', '2026-11-25 00:31:21', '2026-11-25 00:31:21'),
(33, 'Support Coordination', 'support-coordination-6b067a067ce85', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:32:46', '2026-11-25 00:32:46', NULL),
(34, 'Community Nursing', 'community-nursing-4', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:32:49', '2026-11-25 00:32:49', NULL),
(35, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:32:50', '2026-11-25 00:32:50', '2026-11-25 00:32:50'),
(36, 'Support Coordination', 'support-coordination-6b067a4640624', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:33:50', '2026-11-25 00:33:50', NULL),
(37, 'Community Nursing', 'community-nursing-5', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:33:52', '2026-11-25 00:33:52', NULL),
(38, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:33:53', '2026-11-25 00:33:53', '2026-11-25 00:33:53'),
(39, 'Support Coordination', 'support-coordination-6b067c7e16ae9', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:43:18', '2026-11-25 00:43:18', NULL),
(40, 'Community Nursing', 'community-nursing-6', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:43:23', '2026-11-25 00:43:23', NULL),
(41, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:43:24', '2026-11-25 00:43:24', '2026-11-25 00:43:24'),
(42, 'Support Coordination', 'support-coordination-6b067cc80217d', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:44:32', '2026-11-25 00:44:32', NULL),
(43, 'Community Nursing', 'community-nursing-7', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:44:34', '2026-11-25 00:44:34', NULL),
(44, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:44:35', '2026-11-25 00:44:35', '2026-11-25 00:44:35'),
(45, 'Support Coordination', 'support-coordination-6b067cfd90c41', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:45:25', '2026-11-25 00:45:25', NULL),
(46, 'Community Nursing', 'community-nursing-8', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:45:27', '2026-11-25 00:45:27', NULL),
(47, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:45:28', '2026-11-25 00:45:28', '2026-11-25 00:45:28'),
(48, 'Support Coordination', 'support-coordination-6b067d2892a0a', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:46:08', '2026-11-25 00:46:08', NULL),
(49, 'Community Nursing', 'community-nursing-9', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:46:12', '2026-11-25 00:46:12', NULL),
(50, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:46:13', '2026-11-25 00:46:13', '2026-11-25 00:46:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'subscriber',
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme_preference` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `display_mode` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light',
  `custom_admin_colors` json DEFAULT NULL,
  `notify_inquiries` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=202 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `display_name`, `job_title`, `email`, `email_verified_at`, `password`, `role`, `status`, `phone`, `website`, `country`, `address`, `bio`, `avatar`, `theme_preference`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `display_mode`, `custom_admin_colors`, `notify_inquiries`) VALUES
(1, 'Naomi Hammes', NULL, NULL, NULL, NULL, 'superadmin@example.com', '2026-11-24 22:40:29', '$2y$04$X.8UWICeeavRg3MJsWAsduW8IpL7W5pHIXEVBoRh0xWtmswcJzoMe', 'superadmin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'o57k3GAv5uFaOGYYaLBFL3qw2aZzPzq1BbVQfkdH17cG7E5Yup0PIK88WXQz', '2026-11-24 22:40:29', '2026-11-24 22:40:29', 'light', NULL, 1),
(2, 'Ariel Feest', NULL, NULL, NULL, NULL, 'ukeebler@example.org', '2026-11-24 22:43:00', '$2y$04$XlBRATz/PBs9ZmmP8GNvq.3HSUH6ZftTp3d/0eJhaCt.wwpwzANEu', 'superadmin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'uYucQA78tB', '2026-11-24 22:43:00', '2026-11-24 22:43:00', 'light', NULL, 1),
(3, 'Demetrius Fisher', NULL, NULL, NULL, NULL, 'quitzon.lyric@example.org', '2026-11-24 22:43:03', '$2y$04$XlBRATz/PBs9ZmmP8GNvq.3HSUH6ZftTp3d/0eJhaCt.wwpwzANEu', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'Nkx0eqKPWU', '2026-11-24 22:43:03', '2026-11-24 22:43:03', 'light', NULL, 1),
(4, 'Development Superadmin', NULL, NULL, 'Superadmin', NULL, 'superadmin@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'superadmin', 'active', NULL, NULL, 'Australia', NULL, NULL, 'assets/sayo.svg', 'deep-ocean', '2026-11-27 06:53:02', NULL, '2026-11-24 22:43:47', '2026-11-27 08:01:50', 'light', '{\"body\": \"#ece9f7\", \"text\": \"#0f172a\", \"button\": \"#90347f\", \"surface\": \"#ffffff\"}', 1),
(5, 'Development Admin', NULL, NULL, NULL, NULL, 'admin@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(6, 'Development Editor One', NULL, NULL, NULL, NULL, 'editor1@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'editor', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(7, 'Development Editor Two', NULL, NULL, NULL, NULL, 'editor2@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'editor', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(8, 'Development Author One', NULL, NULL, NULL, NULL, 'author1@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'author', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(9, 'Development Author Two', NULL, NULL, NULL, NULL, 'author2@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'author', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(10, 'Development Subscriber One', NULL, NULL, NULL, NULL, 'subscriber1@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'subscriber', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(11, 'Development Subscriber Two', NULL, NULL, NULL, NULL, 'subscriber2@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'subscriber', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(12, 'Development Subscriber Three', NULL, NULL, NULL, NULL, 'subscriber3@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'subscriber', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(13, 'Development Subscriber Four', NULL, NULL, NULL, NULL, 'subscriber4@saybrightfuture.test', '2026-11-24 22:44:59', '$2y$12$t/w3nD91TK4YW5ptDrj0t.dbgZxw1HpCrTgQQb3aAH7fyi9iZqb5a', 'subscriber', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-24 22:43:47', '2026-11-24 22:44:59', 'light', NULL, 1),
(14, 'Miss Gladyce Hill MD', NULL, NULL, NULL, NULL, 'dominique01@example.net', '2026-11-24 22:45:10', '$2y$04$rODV4QaJ3Ss53VHT8LCIOe69o3uBepL0p/JjIgEXdTjF4al3/ywma', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'fAOM4IlIVN', '2026-11-24 22:45:10', '2026-11-24 22:45:10', 'light', NULL, 1),
(15, 'Mrs. Kimberly Haley III', NULL, NULL, NULL, NULL, 'lweimann@example.org', '2026-11-24 22:46:01', '$2y$04$YMGpOD8ceDeaemqNgulF0eJ/.8l3TBKIyEkP5nZdRnCCfOTlemkm2', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'D5HQfOWFMq', '2026-11-24 22:46:01', '2026-11-24 22:46:01', 'light', NULL, 1),
(16, 'Ms. Delta Durgan MD', NULL, NULL, NULL, NULL, 'weissnat.queen@example.net', '2026-11-25 00:31:14', '$2y$04$o5PvK0ZvepwLMH0WAgQGLuOuTFOlf/HYbbE8UuPQDNeyTc53/2EFu', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'B44GCeY9t8', '2026-11-25 00:31:14', '2026-11-25 00:31:14', 'light', NULL, 1),
(17, 'Prof. Gabe Stanton', NULL, NULL, NULL, NULL, 'napoleon.koss@example.org', '2026-11-25 00:32:43', '$2y$04$D5sxXKZp8D/JAxSnz.4xPewCaveoDSC9iVvi1eyuA3IHajEKa0pp6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'YT2X9MwXWT', '2026-11-25 00:32:43', '2026-11-25 00:32:43', 'light', NULL, 1),
(18, 'Gabe Hettinger', NULL, NULL, NULL, NULL, 'ydurgan@example.org', '2026-11-25 00:33:48', '$2y$04$j.zzgMVS1Z.OVQCir1ymmupP8ENocwh55ziCPeQBRyffrq6LHRjFW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'WpX9vJEmGz', '2026-11-25 00:33:48', '2026-11-25 00:33:48', 'light', NULL, 1),
(19, 'Devonte Labadie', NULL, NULL, NULL, NULL, 'mosciski.carissa@example.org', '2026-11-25 00:43:13', '$2y$04$vCnL6RnJ1OwBxZBTHHYKDu4VmzTKFgQHAt1/FecqXzal/Whu8xAgW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'VZajJtZ0P1', '2026-11-25 00:43:13', '2026-11-25 00:43:13', 'light', NULL, 1),
(20, 'Dr. Shany Barton DVM', NULL, NULL, NULL, NULL, 'immanuel.rau@example.net', '2026-11-25 00:44:28', '$2y$04$p5PgkIAKQPJsFwuTEVVmVu9lr1QHhQJjJJ728C.ueGkfjAclQdr5m', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'hm2axvVAnt', '2026-11-25 00:44:28', '2026-11-25 00:44:28', 'light', NULL, 1),
(21, 'Mr. Maxwell Herman', NULL, NULL, NULL, NULL, 'dturner@example.org', '2026-11-25 00:45:20', '$2y$04$m6WxsufOHJM138gm9KkFke5Q1iEQqHmBk/.ecU9pE4/bAchgBCgDm', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'c4vdcgJsm6', '2026-11-25 00:45:20', '2026-11-25 00:45:20', 'light', NULL, 1),
(22, 'Juana Kutch', NULL, NULL, NULL, NULL, 'gfunk@example.com', '2026-11-25 00:46:04', '$2y$04$uE79MUrvNsAt0Pm6pRtoMOjduzUQ918r1SoQzrdNEiofjeE9zO0CO', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'NjbPhRMMam', '2026-11-25 00:46:04', '2026-11-25 00:46:04', 'light', NULL, 1),
(23, 'Catharine Adams II', NULL, NULL, NULL, NULL, 'emard.tristin@example.org', '2026-11-25 01:52:57', '$2y$04$he/XHADv4ixjibxGqElZRO9SQCCbFfFKtq2MJ/5I9WgSpJ5ilg9Ji', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'UYemE46Lix', '2026-11-25 01:52:57', '2026-11-25 01:52:57', 'light', NULL, 1),
(24, 'Dr. Kurt Okuneva', NULL, NULL, NULL, NULL, 'izabella85@example.net', '2026-11-25 01:52:59', '$2y$04$he/XHADv4ixjibxGqElZRO9SQCCbFfFKtq2MJ/5I9WgSpJ5ilg9Ji', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'kwcFysJh7F', '2026-11-25 01:52:59', '2026-11-25 01:52:59', 'light', NULL, 1),
(25, 'Mr. Gregg Little', NULL, NULL, NULL, NULL, 'cwaelchi@example.org', '2026-11-25 01:53:01', '$2y$04$he/XHADv4ixjibxGqElZRO9SQCCbFfFKtq2MJ/5I9WgSpJ5ilg9Ji', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'JosEO5GcDz', '2026-11-25 01:53:01', '2026-11-25 01:53:01', 'light', NULL, 1),
(26, 'Mr. Riley Wilkinson', NULL, NULL, NULL, NULL, 'zelma85@example.org', '2026-11-25 01:53:01', '$2y$04$he/XHADv4ixjibxGqElZRO9SQCCbFfFKtq2MJ/5I9WgSpJ5ilg9Ji', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'w0bx6Xe4kK', '2026-11-25 01:53:01', '2026-11-25 01:53:01', 'light', NULL, 1),
(27, 'Juliana McLaughlin', NULL, NULL, NULL, NULL, 'tracey92@example.net', '2026-11-25 01:53:01', '$2y$04$he/XHADv4ixjibxGqElZRO9SQCCbFfFKtq2MJ/5I9WgSpJ5ilg9Ji', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '3WSZAE9LmM', '2026-11-25 01:53:01', '2026-11-25 01:53:01', 'light', NULL, 1),
(28, 'Izabella Thiel', NULL, NULL, NULL, NULL, 'fbarton@example.net', '2026-11-25 02:07:29', '$2y$04$dsdxiMYLS4frXkZeb.0cluzzoCH7MbEX4/0YLd3nx//9VvP9lDiCS', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'pVLuNY9YiQ', '2026-11-25 02:07:29', '2026-11-25 02:07:29', 'light', NULL, 1),
(29, 'Prof. Adelbert Kulas', NULL, NULL, NULL, NULL, 'rhaag@example.org', '2026-11-25 02:08:39', '$2y$04$AH9XIQ/EKyeolqID33ip8ubjF.dwAGHeUhZjs43vOangv8K.KnBFO', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'jU6TQwpBPX', '2026-11-25 02:08:39', '2026-11-25 02:08:39', 'light', NULL, 1),
(30, 'Yasmeen Effertz', NULL, NULL, NULL, NULL, 'owehner@example.net', '2026-11-25 02:42:57', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'FfkLEWLzFY', '2026-11-25 02:42:57', '2026-11-25 02:42:57', 'light', NULL, 1),
(31, 'Isaiah Von', NULL, NULL, NULL, NULL, 'jarrod.haag@example.com', '2026-11-25 02:43:02', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'H9szikVO3K', '2026-11-25 02:43:02', '2026-11-25 02:43:02', 'light', NULL, 1),
(32, 'Sarina Dare', NULL, NULL, NULL, NULL, 'mbradtke@example.com', '2026-11-25 02:43:04', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'GG5KGPqkx7', '2026-11-25 02:43:04', '2026-11-25 02:43:04', 'light', NULL, 1),
(33, 'Lizzie Altenwerth', NULL, NULL, NULL, NULL, 'oluettgen@example.net', '2026-11-25 02:43:05', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4Ka4A8QgQ6', '2026-11-25 02:43:05', '2026-11-25 02:43:05', 'light', NULL, 1),
(34, 'Kameron Walter DDS', NULL, NULL, NULL, NULL, 'runolfsson.emelia@example.net', '2026-11-25 02:43:05', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '3IY1txf0Fm', '2026-11-25 02:43:05', '2026-11-25 02:43:05', 'light', NULL, 1),
(35, 'Mrs. Anissa Marvin', NULL, NULL, NULL, NULL, 'rebeka.lind@example.net', '2026-11-25 02:43:06', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'aScnghtn4q', '2026-11-25 02:43:06', '2026-11-25 02:43:06', 'light', NULL, 1),
(36, 'Oscar Fisher MD', NULL, NULL, NULL, NULL, 'katrine04@example.com', '2026-11-25 02:43:10', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'nlyFqAXYjg', '2026-11-25 02:43:10', '2026-11-25 02:43:10', 'light', NULL, 1),
(37, 'Prof. Marc Koelpin IV', NULL, NULL, NULL, NULL, 'adella.franecki@example.org', '2026-11-25 02:43:11', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'ivjCx7Ah0l', '2026-11-25 02:43:11', '2026-11-25 02:43:11', 'light', NULL, 1),
(38, 'Mr. Monserrate Gulgowski', NULL, NULL, NULL, NULL, 'bashirian.zack@example.net', '2026-11-25 02:43:12', '$2y$04$xNRl80e8cvL9O.YapparSONyPlTNcAgue7BSOPCkaQqWlOBQZf2xW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '7073Giy42D', '2026-11-25 02:43:12', '2026-11-25 02:43:12', 'light', NULL, 1),
(39, 'Korbin Auer', NULL, NULL, NULL, NULL, 'mkrajcik@example.com', '2026-11-25 02:43:40', '$2y$04$Fa/mjJ0afd2UAZqZ5z3nyOgeE1sgCoxwyYY.Un05KGgWhQze5LAOa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'rtwQhiVJ2c', '2026-11-25 02:43:40', '2026-11-25 02:43:40', 'light', NULL, 1),
(40, 'Loma Cartwright PhD', NULL, NULL, NULL, NULL, 'franecki.brielle@example.com', '2026-11-25 02:43:41', '$2y$04$Fa/mjJ0afd2UAZqZ5z3nyOgeE1sgCoxwyYY.Un05KGgWhQze5LAOa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'qnl1it7YJ5', '2026-11-25 02:43:41', '2026-11-25 02:43:41', 'light', NULL, 1),
(41, 'Maggie Stamm', NULL, NULL, NULL, NULL, 'fconn@example.com', '2026-11-25 02:43:43', '$2y$04$Fa/mjJ0afd2UAZqZ5z3nyOgeE1sgCoxwyYY.Un05KGgWhQze5LAOa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'KectdsdhaG', '2026-11-25 02:43:43', '2026-11-25 02:43:43', 'light', NULL, 1),
(42, 'Hudson Sporer', NULL, NULL, NULL, NULL, 'auer.shirley@example.org', '2026-11-25 02:43:43', '$2y$04$Fa/mjJ0afd2UAZqZ5z3nyOgeE1sgCoxwyYY.Un05KGgWhQze5LAOa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'RZHoYkKo8z', '2026-11-25 02:43:43', '2026-11-25 02:43:43', 'light', NULL, 1),
(43, 'Prof. Charity Dibbert MD', NULL, NULL, NULL, NULL, 'princess38@example.org', '2026-11-25 02:43:44', '$2y$04$Fa/mjJ0afd2UAZqZ5z3nyOgeE1sgCoxwyYY.Un05KGgWhQze5LAOa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'q1GgqVm1ym', '2026-11-25 02:43:44', '2026-11-25 02:43:44', 'light', NULL, 1),
(44, 'Frederick Paucek', NULL, NULL, NULL, NULL, 'prince.hammes@example.org', '2026-11-25 02:44:03', '$2y$04$UUk3Qs6snXDZJw4IRFG3UuZjFJIgX0zOZejx0MLn0mgKLfln9VluG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'pgHqeLXiMY', '2026-11-25 02:44:03', '2026-11-25 02:44:03', 'light', NULL, 1),
(45, 'Rosalyn Reichel', NULL, NULL, NULL, NULL, 'ukling@example.com', '2026-11-25 02:44:05', '$2y$04$UUk3Qs6snXDZJw4IRFG3UuZjFJIgX0zOZejx0MLn0mgKLfln9VluG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'r1K4zJ6mSs', '2026-11-25 02:44:05', '2026-11-25 02:44:05', 'light', NULL, 1),
(46, 'Brennon Oberbrunner', NULL, NULL, NULL, NULL, 'kaylie04@example.com', '2026-11-25 02:44:07', '$2y$04$UUk3Qs6snXDZJw4IRFG3UuZjFJIgX0zOZejx0MLn0mgKLfln9VluG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'CXbIYN4FeI', '2026-11-25 02:44:07', '2026-11-25 02:44:07', 'light', NULL, 1),
(47, 'Weldon White', NULL, NULL, NULL, NULL, 'homenick.royce@example.com', '2026-11-25 02:44:07', '$2y$04$UUk3Qs6snXDZJw4IRFG3UuZjFJIgX0zOZejx0MLn0mgKLfln9VluG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'K861KfcOwD', '2026-11-25 02:44:07', '2026-11-25 02:44:07', 'light', NULL, 1),
(48, 'Mr. Leonard Hermann MD', NULL, NULL, NULL, NULL, 'angelita.larkin@example.net', '2026-11-25 02:44:08', '$2y$04$UUk3Qs6snXDZJw4IRFG3UuZjFJIgX0zOZejx0MLn0mgKLfln9VluG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'xzRjjVmsZm', '2026-11-25 02:44:08', '2026-11-25 02:44:08', 'light', NULL, 1),
(49, 'Mr. Dameon Quitzon DVM', NULL, NULL, NULL, NULL, 'liza.white@example.net', '2026-11-25 03:56:47', '$2y$04$DLQ.WY794/XQL5ClYxFHyeqfIcjfSNLA6snWH339tMibrAbxBc32O', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'HP44UeLcpk', '2026-11-25 03:56:47', '2026-11-25 03:56:47', 'light', NULL, 1),
(50, 'Julianne Keebler', NULL, NULL, NULL, NULL, 'beverly50@example.net', '2026-11-25 03:57:02', '$2y$04$DLQ.WY794/XQL5ClYxFHyeqfIcjfSNLA6snWH339tMibrAbxBc32O', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'tel5Jrg8tT', '2026-11-25 03:57:02', '2026-11-25 03:57:02', 'light', NULL, 1),
(51, 'Peyton Stracke', NULL, NULL, NULL, NULL, 'eulah.padberg@example.org', '2026-11-25 03:57:07', '$2y$04$DLQ.WY794/XQL5ClYxFHyeqfIcjfSNLA6snWH339tMibrAbxBc32O', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'f0xISFaVzq', '2026-11-25 03:57:07', '2026-11-25 03:57:07', 'light', NULL, 1),
(52, 'Prof. Aubree Schumm IV', NULL, NULL, NULL, NULL, 'juston23@example.com', '2026-11-25 03:57:13', '$2y$04$DLQ.WY794/XQL5ClYxFHyeqfIcjfSNLA6snWH339tMibrAbxBc32O', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'ancOHYyB8g', '2026-11-25 03:57:13', '2026-11-25 03:57:13', 'light', NULL, 1),
(53, 'Hattie Leannon', NULL, NULL, NULL, NULL, 'natalia20@example.org', '2026-11-25 03:57:14', '$2y$04$DLQ.WY794/XQL5ClYxFHyeqfIcjfSNLA6snWH339tMibrAbxBc32O', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'geweBSjd8g', '2026-11-25 03:57:14', '2026-11-25 03:57:14', 'light', NULL, 1),
(54, 'Ms. Jaquelin Marvin III', NULL, NULL, NULL, NULL, 'sgislason@example.org', '2026-11-25 03:57:15', '$2y$04$DLQ.WY794/XQL5ClYxFHyeqfIcjfSNLA6snWH339tMibrAbxBc32O', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'uKth8h6eT5', '2026-11-25 03:57:15', '2026-11-25 03:57:15', 'light', NULL, 1),
(55, 'Mr. Albin Morar', NULL, NULL, NULL, NULL, 'senger.jalyn@example.com', '2026-11-25 03:57:17', '$2y$04$DLQ.WY794/XQL5ClYxFHyeqfIcjfSNLA6snWH339tMibrAbxBc32O', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'XzZLTLGiu4', '2026-11-25 03:57:17', '2026-11-25 03:57:17', 'light', NULL, 1),
(56, 'Alex Kling', NULL, NULL, NULL, NULL, 'sheila36@example.net', '2026-11-25 03:57:37', '$2y$04$cPu9lOBd2eYv3tFjX4O2QOMdzHiebgDxhAgCn81O5qvB4r3UDxOYG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'yanvHrsvtl', '2026-11-25 03:57:37', '2026-11-25 03:57:37', 'light', NULL, 1),
(57, 'Dr. Davonte Effertz IV', NULL, NULL, NULL, NULL, 'keeling.kirk@example.org', '2026-11-25 03:58:40', '$2y$04$mkb6/yHkafbVwTnow99AC.P.YAQuwlOaVEwYWeaLwrqnFYaC9a7qG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'zTS9TAVVsr', '2026-11-25 03:58:40', '2026-11-25 03:58:40', 'light', NULL, 1),
(58, 'Mrs. Kacie Bauch DDS', NULL, NULL, NULL, NULL, 'grant.winnifred@example.com', '2026-11-25 03:58:56', '$2y$04$mkb6/yHkafbVwTnow99AC.P.YAQuwlOaVEwYWeaLwrqnFYaC9a7qG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'WRP2ylx06C', '2026-11-25 03:58:56', '2026-11-25 03:58:56', 'light', NULL, 1),
(59, 'Taurean Hackett', NULL, NULL, NULL, NULL, 'mmaggio@example.com', '2026-11-25 03:59:03', '$2y$04$mkb6/yHkafbVwTnow99AC.P.YAQuwlOaVEwYWeaLwrqnFYaC9a7qG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4Q8m0SvQdF', '2026-11-25 03:59:03', '2026-11-25 03:59:03', 'light', NULL, 1),
(60, 'Prof. Otho Langosh III', NULL, NULL, NULL, NULL, 'altenwerth.joseph@example.com', '2026-11-25 03:59:08', '$2y$04$mkb6/yHkafbVwTnow99AC.P.YAQuwlOaVEwYWeaLwrqnFYaC9a7qG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'bMo4SUZnPC', '2026-11-25 03:59:08', '2026-11-25 03:59:08', 'light', NULL, 1),
(61, 'Javon Kris', NULL, NULL, NULL, NULL, 'mclaughlin.kirsten@example.com', '2026-11-25 03:59:09', '$2y$04$mkb6/yHkafbVwTnow99AC.P.YAQuwlOaVEwYWeaLwrqnFYaC9a7qG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'pc6LALlSqZ', '2026-11-25 03:59:09', '2026-11-25 03:59:09', 'light', NULL, 1),
(62, 'Rey Schuster', NULL, NULL, NULL, NULL, 'ibrahim08@example.com', '2026-11-25 03:59:10', '$2y$04$mkb6/yHkafbVwTnow99AC.P.YAQuwlOaVEwYWeaLwrqnFYaC9a7qG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'SEPRK08N7W', '2026-11-25 03:59:10', '2026-11-25 03:59:10', 'light', NULL, 1),
(63, 'Roberta Stanton', NULL, NULL, NULL, NULL, 'corwin.ludwig@example.org', '2026-11-25 03:59:11', '$2y$04$mkb6/yHkafbVwTnow99AC.P.YAQuwlOaVEwYWeaLwrqnFYaC9a7qG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'GC7oo9GByu', '2026-11-25 03:59:11', '2026-11-25 03:59:11', 'light', NULL, 1),
(64, 'Nayeli Kunze', NULL, NULL, NULL, NULL, 'gaylord.greta@example.com', '2026-11-25 03:59:58', '$2y$04$3MvwfsLt1fBJafLVBXq23ORa07O03HRyM2bsD0hT7DH3UYalIWU7i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'otKuiUnLKx', '2026-11-25 03:59:58', '2026-11-25 03:59:58', 'light', NULL, 1),
(65, 'Macey Simonis', NULL, NULL, NULL, NULL, 'lisandro.zboncak@example.org', '2026-11-25 04:00:10', '$2y$04$3MvwfsLt1fBJafLVBXq23ORa07O03HRyM2bsD0hT7DH3UYalIWU7i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'WjVWkWvci0', '2026-11-25 04:00:10', '2026-11-25 04:00:10', 'light', NULL, 1),
(66, 'Prof. Sammie Frami', NULL, NULL, NULL, NULL, 'gladyce.streich@example.net', '2026-11-25 04:00:16', '$2y$04$3MvwfsLt1fBJafLVBXq23ORa07O03HRyM2bsD0hT7DH3UYalIWU7i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'gw10XxUSeX', '2026-11-25 04:00:16', '2026-11-25 04:00:16', 'light', NULL, 1),
(67, 'Shyanne Dooley', NULL, NULL, NULL, NULL, 'kilback.marcella@example.net', '2026-11-25 04:00:22', '$2y$04$3MvwfsLt1fBJafLVBXq23ORa07O03HRyM2bsD0hT7DH3UYalIWU7i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '67hXuFbizx', '2026-11-25 04:00:22', '2026-11-25 04:00:22', 'light', NULL, 1),
(68, 'Burley Raynor', NULL, NULL, NULL, NULL, 'katlyn.ruecker@example.net', '2026-11-25 04:00:23', '$2y$04$3MvwfsLt1fBJafLVBXq23ORa07O03HRyM2bsD0hT7DH3UYalIWU7i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '11Dlj2Gykd', '2026-11-25 04:00:23', '2026-11-25 04:00:23', 'light', NULL, 1),
(69, 'Magali Runte', NULL, NULL, NULL, NULL, 'emelie07@example.com', '2026-11-25 04:00:25', '$2y$04$3MvwfsLt1fBJafLVBXq23ORa07O03HRyM2bsD0hT7DH3UYalIWU7i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'fhnNINobbU', '2026-11-25 04:00:25', '2026-11-25 04:00:25', 'light', NULL, 1),
(70, 'Andreane Williamson', NULL, NULL, NULL, NULL, 'koepp.justen@example.net', '2026-11-25 04:00:26', '$2y$04$3MvwfsLt1fBJafLVBXq23ORa07O03HRyM2bsD0hT7DH3UYalIWU7i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'UAHJrM6kd0', '2026-11-25 04:00:26', '2026-11-25 04:00:26', 'light', NULL, 1),
(71, 'Johnnie Sanford', NULL, NULL, NULL, NULL, 'terrell21@example.com', '2026-11-25 04:03:16', '$2y$04$UFNGGJ8tz/Dg8THuqSUgFe3kqdgXxUXkB.ID0GiPjZZL9nQttcB8K', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '3dfa5Fcni3', '2026-11-25 04:03:16', '2026-11-25 04:03:16', 'light', NULL, 1),
(72, 'Monte Kozey', NULL, NULL, NULL, NULL, 'harber.sylvia@example.net', '2026-11-25 04:03:22', '$2y$04$UFNGGJ8tz/Dg8THuqSUgFe3kqdgXxUXkB.ID0GiPjZZL9nQttcB8K', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4O6djzOugu', '2026-11-25 04:03:22', '2026-11-25 04:03:22', 'light', NULL, 1),
(73, 'Quinn Treutel I', NULL, NULL, NULL, NULL, 'elizabeth.smitham@example.org', '2026-11-25 04:03:27', '$2y$04$UFNGGJ8tz/Dg8THuqSUgFe3kqdgXxUXkB.ID0GiPjZZL9nQttcB8K', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'lQZHZHR70h', '2026-11-25 04:03:27', '2026-11-25 04:03:27', 'light', NULL, 1),
(74, 'Prof. Karlie Hayes', NULL, NULL, NULL, NULL, 'herta.padberg@example.com', '2026-11-25 04:03:29', '$2y$04$UFNGGJ8tz/Dg8THuqSUgFe3kqdgXxUXkB.ID0GiPjZZL9nQttcB8K', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'm5JJCHH3W5', '2026-11-25 04:03:29', '2026-11-25 04:03:29', 'light', NULL, 1),
(75, 'Prof. Emiliano Kuhn', NULL, NULL, NULL, NULL, 'ushanahan@example.org', '2026-11-25 04:03:31', '$2y$04$UFNGGJ8tz/Dg8THuqSUgFe3kqdgXxUXkB.ID0GiPjZZL9nQttcB8K', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '9HS4UdPKZG', '2026-11-25 04:03:31', '2026-11-25 04:03:31', 'light', NULL, 1),
(76, 'Chet Goldner', NULL, NULL, NULL, NULL, 'yrempel@example.com', '2026-11-25 04:03:32', '$2y$04$UFNGGJ8tz/Dg8THuqSUgFe3kqdgXxUXkB.ID0GiPjZZL9nQttcB8K', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'zCa1p1dNPZ', '2026-11-25 04:03:32', '2026-11-25 04:03:32', 'light', NULL, 1),
(77, 'Mr. Abner Hayes PhD', NULL, NULL, NULL, NULL, 'halvorson.jayme@example.org', '2026-11-25 04:23:22', '$2y$04$phGJ.NzDekIwxjUbrshwhu6QxnJJm48bUiK1Bkt1cyIpnyjwezXEW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'VX27fsllDx', '2026-11-25 04:23:22', '2026-11-25 04:23:22', 'light', NULL, 1),
(78, 'Judson Kemmer', NULL, NULL, NULL, NULL, 'odell.kuhic@example.net', '2026-11-25 04:23:26', '$2y$04$phGJ.NzDekIwxjUbrshwhu6QxnJJm48bUiK1Bkt1cyIpnyjwezXEW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'UYiSfygPHA', '2026-11-25 04:23:26', '2026-11-25 04:23:26', 'light', NULL, 1),
(79, 'Irving Dickens', NULL, NULL, NULL, NULL, 'nziemann@example.org', '2026-11-25 04:23:33', '$2y$04$phGJ.NzDekIwxjUbrshwhu6QxnJJm48bUiK1Bkt1cyIpnyjwezXEW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '8RKtpF7Ibk', '2026-11-25 04:23:33', '2026-11-25 04:23:33', 'light', NULL, 1),
(80, 'Dr. Freddy Weissnat I', NULL, NULL, NULL, NULL, 'susan12@example.com', '2026-11-25 04:23:40', '$2y$04$phGJ.NzDekIwxjUbrshwhu6QxnJJm48bUiK1Bkt1cyIpnyjwezXEW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'qKjV4yAr0g', '2026-11-25 04:23:40', '2026-11-25 04:23:40', 'light', NULL, 1),
(81, 'Carissa Reynolds PhD', NULL, NULL, NULL, NULL, 'shintz@example.net', '2026-11-25 04:23:42', '$2y$04$phGJ.NzDekIwxjUbrshwhu6QxnJJm48bUiK1Bkt1cyIpnyjwezXEW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'wLzZ0W40w7', '2026-11-25 04:23:42', '2026-11-25 04:23:42', 'light', NULL, 1),
(82, 'Sabryna Hessel', NULL, NULL, NULL, NULL, 'noble.towne@example.net', '2026-11-25 04:23:45', '$2y$04$phGJ.NzDekIwxjUbrshwhu6QxnJJm48bUiK1Bkt1cyIpnyjwezXEW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'YIU3mPxTmV', '2026-11-25 04:23:45', '2026-11-25 04:23:45', 'light', NULL, 1),
(83, 'Jairo Watsica', NULL, NULL, NULL, NULL, 'wharris@example.com', '2026-11-25 04:23:46', '$2y$04$phGJ.NzDekIwxjUbrshwhu6QxnJJm48bUiK1Bkt1cyIpnyjwezXEW', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '8wQh5zV5CV', '2026-11-25 04:23:46', '2026-11-25 04:23:46', 'light', NULL, 1),
(84, 'Nikita Ziemann', NULL, NULL, NULL, NULL, 'jacynthe.mohr@example.com', '2026-11-25 04:52:11', '$2y$04$kfIREPN.3J7p1gLuudV.2.nEBtQ1ITIRqyDeBSVaZ8Qkz0KMhMvV.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '7Z5EP4JeL3', '2026-11-25 04:52:11', '2026-11-25 04:52:11', 'light', NULL, 1),
(85, 'Kennith Little', NULL, NULL, NULL, NULL, 'janice.ledner@example.net', '2026-11-25 04:52:15', '$2y$04$kfIREPN.3J7p1gLuudV.2.nEBtQ1ITIRqyDeBSVaZ8Qkz0KMhMvV.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '6RjjBHYcFM', '2026-11-25 04:52:15', '2026-11-25 04:52:15', 'light', NULL, 1),
(86, 'Kevin Thompson', NULL, NULL, NULL, NULL, 'isporer@example.org', '2026-11-25 04:52:20', '$2y$04$kfIREPN.3J7p1gLuudV.2.nEBtQ1ITIRqyDeBSVaZ8Qkz0KMhMvV.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'vIbyYVIczl', '2026-11-25 04:52:20', '2026-11-25 04:52:20', 'light', NULL, 1),
(87, 'Otho Hartmann DDS', NULL, NULL, NULL, NULL, 'winifred62@example.com', '2026-11-25 04:52:26', '$2y$04$kfIREPN.3J7p1gLuudV.2.nEBtQ1ITIRqyDeBSVaZ8Qkz0KMhMvV.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'j32insAGOz', '2026-11-25 04:52:26', '2026-11-25 04:52:26', 'light', NULL, 1),
(88, 'Meaghan Nader', NULL, NULL, NULL, NULL, 'joan86@example.com', '2026-11-25 04:52:27', '$2y$04$kfIREPN.3J7p1gLuudV.2.nEBtQ1ITIRqyDeBSVaZ8Qkz0KMhMvV.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'wq321fpGcL', '2026-11-25 04:52:27', '2026-11-25 04:52:27', 'light', NULL, 1),
(89, 'Jamir Weimann', NULL, NULL, NULL, NULL, 'quincy10@example.com', '2026-11-25 04:52:28', '$2y$04$kfIREPN.3J7p1gLuudV.2.nEBtQ1ITIRqyDeBSVaZ8Qkz0KMhMvV.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'VzMvQmyXbo', '2026-11-25 04:52:28', '2026-11-25 04:52:28', 'light', NULL, 1),
(90, 'Skyla Luettgen', NULL, NULL, NULL, NULL, 'prosacco.charlotte@example.org', '2026-11-25 04:52:29', '$2y$04$kfIREPN.3J7p1gLuudV.2.nEBtQ1ITIRqyDeBSVaZ8Qkz0KMhMvV.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'iNVSvcBUSE', '2026-11-25 04:52:29', '2026-11-25 04:52:29', 'light', NULL, 1),
(91, 'Ms. Margaret Jast MD', NULL, NULL, NULL, NULL, 'jacobi.alexandro@example.net', '2026-11-25 05:19:02', '$2y$04$YlKuYEmCMpjtbzkZobFZ5Ot7xRPNlB9NgX6PlgAwFl1r5B.vj8/Xa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'xVzzxX1jKU', '2026-11-25 05:19:02', '2026-11-25 05:19:02', 'light', NULL, 1),
(92, 'Delbert Upton', NULL, NULL, NULL, NULL, 'senger.nigel@example.org', '2026-11-25 05:19:07', '$2y$04$YlKuYEmCMpjtbzkZobFZ5Ot7xRPNlB9NgX6PlgAwFl1r5B.vj8/Xa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'PGByXE58yL', '2026-11-25 05:19:07', '2026-11-25 05:19:07', 'light', NULL, 1),
(93, 'Seamus Schuppe', NULL, NULL, NULL, NULL, 'fpurdy@example.net', '2026-11-25 05:19:13', '$2y$04$YlKuYEmCMpjtbzkZobFZ5Ot7xRPNlB9NgX6PlgAwFl1r5B.vj8/Xa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'KKI1Iibevm', '2026-11-25 05:19:13', '2026-11-25 05:19:13', 'light', NULL, 1),
(94, 'Prof. Jaime Nikolaus V', NULL, NULL, NULL, NULL, 'oberbrunner.otha@example.net', '2026-11-25 05:19:19', '$2y$04$YlKuYEmCMpjtbzkZobFZ5Ot7xRPNlB9NgX6PlgAwFl1r5B.vj8/Xa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'TmpcrEp06X', '2026-11-25 05:19:19', '2026-11-25 05:19:19', 'light', NULL, 1),
(95, 'Percy Bergstrom', NULL, NULL, NULL, NULL, 'mellie.christiansen@example.com', '2026-11-25 05:19:21', '$2y$04$YlKuYEmCMpjtbzkZobFZ5Ot7xRPNlB9NgX6PlgAwFl1r5B.vj8/Xa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'qoPP4mKotV', '2026-11-25 05:19:21', '2026-11-25 05:19:21', 'light', NULL, 1),
(96, 'Melyna McKenzie', NULL, NULL, NULL, NULL, 'florida.lueilwitz@example.net', '2026-11-25 05:19:23', '$2y$04$YlKuYEmCMpjtbzkZobFZ5Ot7xRPNlB9NgX6PlgAwFl1r5B.vj8/Xa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'sXd0FiMLju', '2026-11-25 05:19:23', '2026-11-25 05:19:23', 'light', NULL, 1),
(97, 'Korbin Herman', NULL, NULL, NULL, NULL, 'jnienow@example.org', '2026-11-25 05:19:24', '$2y$04$YlKuYEmCMpjtbzkZobFZ5Ot7xRPNlB9NgX6PlgAwFl1r5B.vj8/Xa', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'Ia5ZCO16xD', '2026-11-25 05:19:24', '2026-11-25 05:19:24', 'light', NULL, 1),
(98, 'Mackenzie Gottlieb', NULL, NULL, NULL, NULL, 'maximillian69@example.com', '2026-11-25 05:22:13', '$2y$04$D6y8KG0UCdzLhVoUcxv8WOLNKyO7HdRuhUXtLgFciwZfBhrX.rD7e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'REQH2GpTgQ', '2026-11-25 05:22:13', '2026-11-25 05:22:13', 'light', NULL, 1),
(99, 'Dr. Tomas Schimmel Jr.', NULL, NULL, NULL, NULL, 'raegan.langworth@example.org', '2026-11-25 05:22:18', '$2y$04$D6y8KG0UCdzLhVoUcxv8WOLNKyO7HdRuhUXtLgFciwZfBhrX.rD7e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'bhjTwzRdWx', '2026-11-25 05:22:18', '2026-11-25 05:22:18', 'light', NULL, 1),
(100, 'Brooklyn Ebert', NULL, NULL, NULL, NULL, 'ibraun@example.com', '2026-11-25 05:22:25', '$2y$04$D6y8KG0UCdzLhVoUcxv8WOLNKyO7HdRuhUXtLgFciwZfBhrX.rD7e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '8pmSblf18y', '2026-11-25 05:22:25', '2026-11-25 05:22:25', 'light', NULL, 1),
(101, 'Ms. Rubie Schmitt II', NULL, NULL, NULL, NULL, 'yziemann@example.net', '2026-11-25 05:22:32', '$2y$04$D6y8KG0UCdzLhVoUcxv8WOLNKyO7HdRuhUXtLgFciwZfBhrX.rD7e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'liblIjBOLz', '2026-11-25 05:22:32', '2026-11-25 05:22:32', 'light', NULL, 1),
(102, 'Mariela Hamill', NULL, NULL, NULL, NULL, 'alayna.nitzsche@example.com', '2026-11-25 05:22:33', '$2y$04$D6y8KG0UCdzLhVoUcxv8WOLNKyO7HdRuhUXtLgFciwZfBhrX.rD7e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'YyTiZEvzln', '2026-11-25 05:22:33', '2026-11-25 05:22:33', 'light', NULL, 1),
(103, 'Prof. Joesph Turner DDS', NULL, NULL, NULL, NULL, 'maeve66@example.com', '2026-11-25 05:22:35', '$2y$04$D6y8KG0UCdzLhVoUcxv8WOLNKyO7HdRuhUXtLgFciwZfBhrX.rD7e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'FWycEPDf4D', '2026-11-25 05:22:35', '2026-11-25 05:22:35', 'light', NULL, 1),
(104, 'Prof. Lenny Okuneva', NULL, NULL, NULL, NULL, 'brooke23@example.org', '2026-11-25 05:22:35', '$2y$04$D6y8KG0UCdzLhVoUcxv8WOLNKyO7HdRuhUXtLgFciwZfBhrX.rD7e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'wQjp7dT4bP', '2026-11-25 05:22:35', '2026-11-25 05:22:35', 'light', NULL, 1),
(105, 'Cloyd Sporer', NULL, NULL, NULL, NULL, 'zbashirian@example.org', '2026-11-25 05:23:04', '$2y$04$SA4e4IVSggKtv9/EPi5R7eZV48N3W1nM7zOGSAZQEwR68ICHleDbS', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'Hpqbij6aOO', '2026-11-25 05:23:04', '2026-11-25 05:23:04', 'light', NULL, 1),
(106, 'Caleb Wiza', NULL, NULL, NULL, NULL, 'margie.simonis@example.net', '2026-11-25 05:23:11', '$2y$04$SA4e4IVSggKtv9/EPi5R7eZV48N3W1nM7zOGSAZQEwR68ICHleDbS', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4Xebd7FmzY', '2026-11-25 05:23:11', '2026-11-25 05:23:11', 'light', NULL, 1),
(107, 'Mossie Abshire I', NULL, NULL, NULL, NULL, 'erin21@example.org', '2026-11-25 05:23:17', '$2y$04$SA4e4IVSggKtv9/EPi5R7eZV48N3W1nM7zOGSAZQEwR68ICHleDbS', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '2wto7uxYNn', '2026-11-25 05:23:17', '2026-11-25 05:23:17', 'light', NULL, 1),
(108, 'Ilene Stracke I', NULL, NULL, NULL, NULL, 'carrie84@example.net', '2026-11-25 05:23:18', '$2y$04$SA4e4IVSggKtv9/EPi5R7eZV48N3W1nM7zOGSAZQEwR68ICHleDbS', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'ApCXfrY6YJ', '2026-11-25 05:23:18', '2026-11-25 05:23:18', 'light', NULL, 1),
(109, 'Miss Michelle Gibson II', NULL, NULL, NULL, NULL, 'courtney.padberg@example.org', '2026-11-25 05:23:20', '$2y$04$SA4e4IVSggKtv9/EPi5R7eZV48N3W1nM7zOGSAZQEwR68ICHleDbS', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'FKAxa0OFG7', '2026-11-25 05:23:20', '2026-11-25 05:23:20', 'light', NULL, 1),
(110, 'Demarco Terry', NULL, NULL, NULL, NULL, 'morar.cindy@example.net', '2026-11-25 05:23:21', '$2y$04$SA4e4IVSggKtv9/EPi5R7eZV48N3W1nM7zOGSAZQEwR68ICHleDbS', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'hqdocBjhYY', '2026-11-25 05:23:21', '2026-11-25 05:23:21', 'light', NULL, 1),
(111, 'Immanuel Jacobs', NULL, NULL, NULL, NULL, 'serena80@example.org', '2026-11-25 05:37:38', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'Z58XeJVhts', '2026-11-25 05:37:38', '2026-11-25 05:37:38', 'light', NULL, 1),
(112, 'Janiya Bashirian', NULL, NULL, NULL, NULL, 'otho31@example.com', '2026-11-25 05:37:43', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'dYkRFpPX7C', '2026-11-25 05:37:43', '2026-11-25 05:37:43', 'light', NULL, 1),
(113, 'Kayla Bernier V', NULL, NULL, NULL, NULL, 'tad.yundt@example.net', '2026-11-25 05:37:48', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'IQdbgLnog7', '2026-11-25 05:37:48', '2026-11-25 05:37:48', 'light', NULL, 1),
(114, 'Kattie Price MD', NULL, NULL, NULL, NULL, 'deion21@example.net', '2026-11-25 05:37:53', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '0Tn7xv0fLj', '2026-11-25 05:37:53', '2026-11-25 05:37:53', 'light', NULL, 1),
(115, 'Angelina VonRueden', NULL, NULL, NULL, NULL, 'liliana67@example.com', '2026-11-25 05:37:54', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'ho0xeJf8Rd', '2026-11-25 05:37:54', '2026-11-25 05:37:54', 'light', NULL, 1),
(116, 'Bella Murazik', NULL, NULL, NULL, NULL, 'cummerata.daisy@example.org', '2026-11-25 05:37:56', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'MyOSDDCKDF', '2026-11-25 05:37:56', '2026-11-25 05:37:56', 'light', NULL, 1),
(117, 'Orie Crooks', NULL, NULL, NULL, NULL, 'ztreutel@example.com', '2026-11-25 05:37:57', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'dDbsojHpjd', '2026-11-25 05:37:57', '2026-11-25 05:37:57', 'light', NULL, 1),
(118, 'Lauriane Klocko', NULL, NULL, NULL, NULL, 'shyanne86@example.net', '2026-11-25 05:37:58', '$2y$04$URlU9fyXEwLc6HqGYV8z5exQpWOq1lm2szDSsKgkrTtas5SHAoNU6', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '9ubxbpeuBs', '2026-11-25 05:37:58', '2026-11-25 05:37:58', 'light', NULL, 1),
(119, 'Prof. Mollie Lockman', NULL, NULL, NULL, NULL, 'elenora.littel@example.com', '2026-11-25 05:38:15', '$2y$04$5uXe3lREvFq3eEvbWnrM/uOTTP9YXc7Ci6PRwlnwc7u.Odl3k7eCi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'bQJZO7MAHs', '2026-11-25 05:38:15', '2026-11-25 05:38:15', 'light', NULL, 1),
(120, 'Mr. Adrien Hauck', NULL, NULL, NULL, NULL, 'witting.casey@example.net', '2026-11-25 05:38:24', '$2y$04$5uXe3lREvFq3eEvbWnrM/uOTTP9YXc7Ci6PRwlnwc7u.Odl3k7eCi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4wV7KT8I53', '2026-11-25 05:38:24', '2026-11-25 05:38:24', 'light', NULL, 1),
(121, 'Mr. Samir O\'Kon MD', NULL, NULL, NULL, NULL, 'bweimann@example.com', '2026-11-25 05:38:29', '$2y$04$5uXe3lREvFq3eEvbWnrM/uOTTP9YXc7Ci6PRwlnwc7u.Odl3k7eCi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'av2Hy6ZtIs', '2026-11-25 05:38:29', '2026-11-25 05:38:29', 'light', NULL, 1),
(122, 'Tad Dickinson', NULL, NULL, NULL, NULL, 'kris.morton@example.org', '2026-11-25 05:38:30', '$2y$04$5uXe3lREvFq3eEvbWnrM/uOTTP9YXc7Ci6PRwlnwc7u.Odl3k7eCi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'AW4EiUVgU2', '2026-11-25 05:38:30', '2026-11-25 05:38:30', 'light', NULL, 1),
(123, 'Dudley Yost', NULL, NULL, NULL, NULL, 'mueller.edmund@example.org', '2026-11-25 05:38:33', '$2y$04$5uXe3lREvFq3eEvbWnrM/uOTTP9YXc7Ci6PRwlnwc7u.Odl3k7eCi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '7fk502lNNT', '2026-11-25 05:38:33', '2026-11-25 05:38:33', 'light', NULL, 1),
(124, 'Gracie Hansen I', NULL, NULL, NULL, NULL, 'iparisian@example.net', '2026-11-25 05:38:33', '$2y$04$5uXe3lREvFq3eEvbWnrM/uOTTP9YXc7Ci6PRwlnwc7u.Odl3k7eCi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'OuGyw9KMUX', '2026-11-25 05:38:33', '2026-11-25 05:38:33', 'light', NULL, 1),
(125, 'Reva Witting', NULL, NULL, NULL, NULL, 'quitzon.billy@example.com', '2026-11-25 05:38:34', '$2y$04$5uXe3lREvFq3eEvbWnrM/uOTTP9YXc7Ci6PRwlnwc7u.Odl3k7eCi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '27rL4x7Ow9', '2026-11-25 05:38:34', '2026-11-25 05:38:34', 'light', NULL, 1),
(126, 'Miss Alexane Gaylord', NULL, NULL, NULL, NULL, 'rempel.verona@example.com', '2026-11-26 22:50:15', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'cGggWS4LIC', '2026-11-26 22:50:15', '2026-11-26 22:50:15', 'light', NULL, 1),
(127, 'Herta Miller', NULL, NULL, NULL, NULL, 'fay.stuart@example.com', '2026-11-26 22:50:20', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'HySSi2EUfk', '2026-11-26 22:50:20', '2026-11-26 22:50:20', 'light', NULL, 1),
(128, 'Everardo Glover', NULL, NULL, NULL, NULL, 'howe.eva@example.org', '2026-11-26 22:50:24', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'KDYbgf4FZx', '2026-11-26 22:50:24', '2026-11-26 22:50:24', 'light', NULL, 1),
(129, 'Irma Zulauf', NULL, NULL, NULL, NULL, 'emard.jermey@example.net', '2026-11-26 22:50:28', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4IO2cUyIun', '2026-11-26 22:50:28', '2026-11-26 22:50:28', 'light', NULL, 1),
(130, 'Mr. Tyrique Herman', NULL, NULL, NULL, NULL, 'farrell.alda@example.com', '2026-11-26 22:50:29', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'YQ9PttvN0R', '2026-11-26 22:50:29', '2026-11-26 22:50:29', 'light', NULL, 1),
(131, 'Miss Tania Crooks Sr.', NULL, NULL, NULL, NULL, 'lesch.monique@example.net', '2026-11-26 22:50:31', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'nZTB9GHXWI', '2026-11-26 22:50:31', '2026-11-26 22:50:31', 'light', NULL, 1),
(132, 'Sandrine Wisoky', NULL, NULL, NULL, NULL, 'qkirlin@example.com', '2026-11-26 22:50:31', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'qu5L8i20gt', '2026-11-26 22:50:31', '2026-11-26 22:50:31', 'light', NULL, 1),
(133, 'Vicenta Koepp', NULL, NULL, NULL, NULL, 'vallie.boyle@example.org', '2026-11-26 22:50:32', '$2y$04$R0GAO0zohhRNKI.4kQjURuLWTLoWmBi6Lps.JYdQ5BkOitwVGIBj.', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'mfpDheReEv', '2026-11-26 22:50:32', '2026-11-26 22:50:32', 'light', NULL, 1),
(134, 'Ms. Veda Schuster', NULL, NULL, NULL, NULL, 'skyla99@example.com', '2026-11-26 22:58:50', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'R7LDxXbqtr', '2026-11-26 22:58:50', '2026-11-26 22:58:50', 'light', NULL, 1),
(135, 'Benton D\'Amore PhD', NULL, NULL, NULL, NULL, 'lilyan.waelchi@example.com', '2026-11-26 22:58:54', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'qCnbX6XzLI', '2026-11-26 22:58:54', '2026-11-26 22:58:54', 'light', NULL, 1),
(136, 'Prof. Lavada Rolfson Sr.', NULL, NULL, NULL, NULL, 'runolfsson.ashleigh@example.org', '2026-11-26 22:58:58', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'aSWt3L0x5i', '2026-11-26 22:58:58', '2026-11-26 22:58:58', 'light', NULL, 1),
(137, 'Remington Treutel', NULL, NULL, NULL, NULL, 'chadrick60@example.net', '2026-11-26 22:59:01', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'tt9Rn7Vlei', '2026-11-26 22:59:01', '2026-11-26 22:59:01', 'light', NULL, 1),
(138, 'Megane Schimmel', NULL, NULL, NULL, NULL, 'cummerata.lexi@example.com', '2026-11-26 22:59:02', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '83bHaE1d9Z', '2026-11-26 22:59:02', '2026-11-26 22:59:02', 'light', NULL, 1),
(139, 'Mr. Sammy Walsh DVM', NULL, NULL, NULL, NULL, 'welch.jazlyn@example.org', '2026-11-26 22:59:04', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '2rkBlczZ49', '2026-11-26 22:59:04', '2026-11-26 22:59:04', 'light', NULL, 1),
(140, 'Ivy Marquardt Sr.', NULL, NULL, NULL, NULL, 'sid.ankunding@example.com', '2026-11-26 22:59:04', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'LkTHcMyVHc', '2026-11-26 22:59:04', '2026-11-26 22:59:04', 'light', NULL, 1),
(141, 'Maritza Hegmann', NULL, NULL, NULL, NULL, 'khalvorson@example.net', '2026-11-26 22:59:05', '$2y$04$hm1r0IKyV6cGmt5E/asZyeTO6cyG0sPxiWbe7O8.mw5NInlBFqHeG', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'NBzGhNjxAi', '2026-11-26 22:59:05', '2026-11-26 22:59:05', 'light', NULL, 1),
(142, 'Marshall Muller IV', NULL, NULL, NULL, NULL, 'eschimmel@example.net', '2026-11-26 22:59:28', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'xP401yS36L', '2026-11-26 22:59:28', '2026-11-26 22:59:28', 'light', NULL, 1),
(143, 'Jedidiah Williamson III', NULL, NULL, NULL, NULL, 'cleora.fay@example.com', '2026-11-26 22:59:32', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'EqtQINyji9', '2026-11-26 22:59:32', '2026-11-26 22:59:32', 'light', NULL, 1),
(144, 'Eugene Hayes', NULL, NULL, NULL, NULL, 'altenwerth.clementine@example.com', '2026-11-26 22:59:36', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'n80cWUWDrs', '2026-11-26 22:59:36', '2026-11-26 22:59:36', 'light', NULL, 1),
(145, 'Ali Braun', NULL, NULL, NULL, NULL, 'whaley@example.org', '2026-11-26 22:59:41', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'sgSl9ABhCD', '2026-11-26 22:59:41', '2026-11-26 22:59:41', 'light', NULL, 1),
(146, 'Freda Legros IV', NULL, NULL, NULL, NULL, 'dooley.lucas@example.net', '2026-11-26 22:59:42', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '6AKaEXsHqo', '2026-11-26 22:59:42', '2026-11-26 22:59:42', 'light', NULL, 1),
(147, 'Thomas Tillman', NULL, NULL, NULL, NULL, 'ideckow@example.net', '2026-11-26 22:59:44', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'f8rWKRq6qR', '2026-11-26 22:59:44', '2026-11-26 22:59:44', 'light', NULL, 1),
(148, 'Reagan Green Jr.', NULL, NULL, NULL, NULL, 'daugherty.rebeka@example.net', '2026-11-26 22:59:45', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'jxYkdpq3FG', '2026-11-26 22:59:45', '2026-11-26 22:59:45', 'light', NULL, 1),
(149, 'Isabell Kilback Sr.', NULL, NULL, NULL, NULL, 'geoffrey.hayes@example.net', '2026-11-26 22:59:46', '$2y$04$5tYnJEZ.6is/6bq06EYoRep1X2Wxs6mSpO0/69hqUykmmfez0c00a', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'GZGNoJdinI', '2026-11-26 22:59:46', '2026-11-26 22:59:46', 'light', NULL, 1),
(150, 'Sharon Turcotte', NULL, NULL, NULL, NULL, 'hortense51@example.net', '2026-11-26 23:05:31', '$2y$04$04wKUZuvSxb7k/F9SsUwo.pntZWAoKNaGHsMdBZQ6WHrjZY6NNX6G', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '3piaiainc1', '2026-11-26 23:05:31', '2026-11-26 23:05:31', 'light', NULL, 1),
(151, 'Laila Williamson Jr.', NULL, NULL, NULL, NULL, 'hagenes.napoleon@example.org', '2026-11-26 23:05:45', '$2y$04$OGjJM0P2PB/9/0vDbfsHwOQA5VY0Oz2iSKt7Zp1QfXXMHSGnc9m3u', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'yQt70cS0wk', '2026-11-26 23:05:45', '2026-11-26 23:05:45', 'light', NULL, 1),
(152, 'Dr. Ellen Lakin IV', NULL, NULL, NULL, NULL, 'koepp.corbin@example.com', '2026-11-27 07:15:53', '$2y$04$U1Yto5OWbtBpUiV/AQxQke.Ix1ahIJjhJMT02i0KpRdGInuWndrxi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '0bqJmKZFsk', '2026-11-27 07:15:53', '2026-11-27 07:15:53', 'light', NULL, 1),
(153, 'Esta Koelpin', NULL, NULL, NULL, NULL, 'funk.hans@example.com', '2026-11-27 07:16:01', '$2y$04$U1Yto5OWbtBpUiV/AQxQke.Ix1ahIJjhJMT02i0KpRdGInuWndrxi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'b8pKstg498', '2026-11-27 07:16:01', '2026-11-27 07:16:01', 'light', NULL, 1),
(154, 'Easton O\'Reilly', NULL, NULL, NULL, NULL, 'jena26@example.org', '2026-11-27 07:16:06', '$2y$04$U1Yto5OWbtBpUiV/AQxQke.Ix1ahIJjhJMT02i0KpRdGInuWndrxi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'xotzYXZXBS', '2026-11-27 07:16:06', '2026-11-27 07:16:06', 'light', NULL, 1),
(155, 'Miss Emely Murray', NULL, NULL, NULL, NULL, 'okozey@example.com', '2026-11-27 07:16:07', '$2y$04$U1Yto5OWbtBpUiV/AQxQke.Ix1ahIJjhJMT02i0KpRdGInuWndrxi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'BVcZNcriZh', '2026-11-27 07:16:07', '2026-11-27 07:16:07', 'light', NULL, 1),
(156, 'Mr. Elvis McGlynn IV', NULL, NULL, NULL, NULL, 'maximo56@example.net', '2026-11-27 07:16:09', '$2y$04$U1Yto5OWbtBpUiV/AQxQke.Ix1ahIJjhJMT02i0KpRdGInuWndrxi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'FizGZRKvNb', '2026-11-27 07:16:09', '2026-11-27 07:16:09', 'light', NULL, 1),
(157, 'Mr. Deonte Steuber Jr.', NULL, NULL, NULL, NULL, 'hermiston.chyna@example.com', '2026-11-27 07:16:10', '$2y$04$U1Yto5OWbtBpUiV/AQxQke.Ix1ahIJjhJMT02i0KpRdGInuWndrxi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'frd8KvY60P', '2026-11-27 07:16:10', '2026-11-27 07:16:10', 'light', NULL, 1);
INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `display_name`, `job_title`, `email`, `email_verified_at`, `password`, `role`, `status`, `phone`, `website`, `country`, `address`, `bio`, `avatar`, `theme_preference`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `display_mode`, `custom_admin_colors`, `notify_inquiries`) VALUES
(158, 'Taryn Ryan', NULL, NULL, NULL, NULL, 'welch.brock@example.com', '2026-11-27 07:16:11', '$2y$04$U1Yto5OWbtBpUiV/AQxQke.Ix1ahIJjhJMT02i0KpRdGInuWndrxi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'YDcn8LQ7S8', '2026-11-27 07:16:11', '2026-11-27 07:16:11', 'light', NULL, 1),
(159, 'Maida Abernathy', NULL, NULL, NULL, NULL, 'vkirlin@example.net', '2026-11-27 07:36:35', '$2y$04$GhPCxaZ..YEdyzR3RpK7fut/Sai88zc/h2r/qxfd7d9Q.d5GyMfOi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'ub7vzgOxJF', '2026-11-27 07:36:35', '2026-11-27 07:36:35', 'light', NULL, 1),
(160, 'Miss Millie Tillman', NULL, NULL, NULL, NULL, 'hirthe.ana@example.com', '2026-11-27 07:36:36', '$2y$04$GhPCxaZ..YEdyzR3RpK7fut/Sai88zc/h2r/qxfd7d9Q.d5GyMfOi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'HTdhES4Lsf', '2026-11-27 07:36:36', '2026-11-27 07:36:36', 'light', NULL, 1),
(161, 'Dashawn Pfannerstill', NULL, NULL, NULL, NULL, 'homenick.sheila@example.net', '2026-11-27 07:36:41', '$2y$04$GhPCxaZ..YEdyzR3RpK7fut/Sai88zc/h2r/qxfd7d9Q.d5GyMfOi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '0gWJLO2nM3', '2026-11-27 07:36:41', '2026-11-27 07:36:41', 'light', NULL, 1),
(162, 'Horace Runolfsdottir', NULL, NULL, NULL, NULL, 'dennis.dach@example.net', '2026-11-27 07:36:43', '$2y$04$GhPCxaZ..YEdyzR3RpK7fut/Sai88zc/h2r/qxfd7d9Q.d5GyMfOi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'R1dLLPcynX', '2026-11-27 07:36:43', '2026-11-27 07:36:43', 'light', NULL, 1),
(163, 'Idell Casper', NULL, NULL, NULL, NULL, 'lonnie.parisian@example.com', '2026-11-27 07:36:45', '$2y$04$GhPCxaZ..YEdyzR3RpK7fut/Sai88zc/h2r/qxfd7d9Q.d5GyMfOi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'XUGvZ3XtAN', '2026-11-27 07:36:45', '2026-11-27 07:36:45', 'light', NULL, 1),
(164, 'Orrin Bogisich', NULL, NULL, NULL, NULL, 'lueilwitz.shannon@example.net', '2026-11-27 07:36:45', '$2y$04$GhPCxaZ..YEdyzR3RpK7fut/Sai88zc/h2r/qxfd7d9Q.d5GyMfOi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'rr2o5VsZIc', '2026-11-27 07:36:45', '2026-11-27 07:36:45', 'light', NULL, 1),
(165, 'Marietta Gorczany', NULL, NULL, NULL, NULL, 'caterina.koss@example.net', '2026-11-27 07:36:47', '$2y$04$GhPCxaZ..YEdyzR3RpK7fut/Sai88zc/h2r/qxfd7d9Q.d5GyMfOi', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '5JwGBuJO9c', '2026-11-27 07:36:47', '2026-11-27 07:36:47', 'light', NULL, 1),
(166, 'Dr. Clifton King Sr.', NULL, NULL, NULL, NULL, 'effertz.sigmund@example.com', '2026-11-27 07:37:46', '$2y$04$4kGV1rdfTPyncb6FiplmGeA1/xiEXxFtGPb2RyFnpbyZhVUBUi9gy', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'yP0rgbtm6Z', '2026-11-27 07:37:46', '2026-11-27 07:37:46', 'light', NULL, 1),
(167, 'Jocelyn Vandervort', NULL, NULL, NULL, NULL, 'jast.vergie@example.org', '2026-11-27 07:37:50', '$2y$04$4kGV1rdfTPyncb6FiplmGeA1/xiEXxFtGPb2RyFnpbyZhVUBUi9gy', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'IvrJULPrYU', '2026-11-27 07:37:50', '2026-11-27 07:37:50', 'light', NULL, 1),
(168, 'Prof. Muriel Wehner I', NULL, NULL, NULL, NULL, 'klocko.ivory@example.net', '2026-11-27 07:37:55', '$2y$04$4kGV1rdfTPyncb6FiplmGeA1/xiEXxFtGPb2RyFnpbyZhVUBUi9gy', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'IvPuU5oIdf', '2026-11-27 07:37:55', '2026-11-27 07:37:55', 'light', NULL, 1),
(169, 'Nikolas Streich', NULL, NULL, NULL, NULL, 'hleffler@example.com', '2026-11-27 07:37:56', '$2y$04$4kGV1rdfTPyncb6FiplmGeA1/xiEXxFtGPb2RyFnpbyZhVUBUi9gy', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'BBENXDsKGb', '2026-11-27 07:37:56', '2026-11-27 07:37:56', 'light', NULL, 1),
(170, 'Elinor Cremin', NULL, NULL, NULL, NULL, 'kendra20@example.net', '2026-11-27 07:37:58', '$2y$04$4kGV1rdfTPyncb6FiplmGeA1/xiEXxFtGPb2RyFnpbyZhVUBUi9gy', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'BDWMTLJ6kh', '2026-11-27 07:37:58', '2026-11-27 07:37:58', 'light', NULL, 1),
(171, 'Dallin Schumm PhD', NULL, NULL, NULL, NULL, 'zhermann@example.com', '2026-11-27 07:37:58', '$2y$04$4kGV1rdfTPyncb6FiplmGeA1/xiEXxFtGPb2RyFnpbyZhVUBUi9gy', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'SuKvX4cfoL', '2026-11-27 07:37:58', '2026-11-27 07:37:58', 'light', NULL, 1),
(172, 'Cecelia Harber', NULL, NULL, NULL, NULL, 'acassin@example.net', '2026-11-27 07:37:59', '$2y$04$4kGV1rdfTPyncb6FiplmGeA1/xiEXxFtGPb2RyFnpbyZhVUBUi9gy', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'iYwHdSgXio', '2026-11-27 07:37:59', '2026-11-27 07:37:59', 'light', NULL, 1),
(173, 'Cooper Koepp', NULL, NULL, NULL, NULL, 'grimes.elmer@example.org', '2026-11-27 07:45:31', '$2y$04$Bau5CWHcSjLUJQKmndhA4.ebin7jZw3X89HQeKeGN.2/pWuF8ae5e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'PtXEyXnrL9', '2026-11-27 07:45:31', '2026-11-27 07:45:31', 'light', NULL, 1),
(174, 'Cary Carter', NULL, NULL, NULL, NULL, 'blaze.hodkiewicz@example.com', '2026-11-27 07:45:36', '$2y$04$Bau5CWHcSjLUJQKmndhA4.ebin7jZw3X89HQeKeGN.2/pWuF8ae5e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'wyfoBbZSDd', '2026-11-27 07:45:36', '2026-11-27 07:45:36', 'light', NULL, 1),
(175, 'Ms. Shanelle Rice III', NULL, NULL, NULL, NULL, 'wstoltenberg@example.org', '2026-11-27 07:45:41', '$2y$04$Bau5CWHcSjLUJQKmndhA4.ebin7jZw3X89HQeKeGN.2/pWuF8ae5e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'Yfxcpyvfop', '2026-11-27 07:45:41', '2026-11-27 07:45:41', 'light', NULL, 1),
(176, 'Delaney Grady', NULL, NULL, NULL, NULL, 'hettie.mills@example.com', '2026-11-27 07:45:42', '$2y$04$Bau5CWHcSjLUJQKmndhA4.ebin7jZw3X89HQeKeGN.2/pWuF8ae5e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'g6UHNEnMeg', '2026-11-27 07:45:42', '2026-11-27 07:45:42', 'light', NULL, 1),
(177, 'Maryam Stoltenberg', NULL, NULL, NULL, NULL, 'jones.elian@example.org', '2026-11-27 07:45:43', '$2y$04$Bau5CWHcSjLUJQKmndhA4.ebin7jZw3X89HQeKeGN.2/pWuF8ae5e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'OKq1GP5mGK', '2026-11-27 07:45:43', '2026-11-27 07:45:43', 'light', NULL, 1),
(178, 'Evelyn Bayer', NULL, NULL, NULL, NULL, 'tyundt@example.com', '2026-11-27 07:45:44', '$2y$04$Bau5CWHcSjLUJQKmndhA4.ebin7jZw3X89HQeKeGN.2/pWuF8ae5e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4K8pnvmH14', '2026-11-27 07:45:44', '2026-11-27 07:45:44', 'light', NULL, 1),
(179, 'Kyleigh Heaney', NULL, NULL, NULL, NULL, 'nikita72@example.net', '2026-11-27 07:45:45', '$2y$04$Bau5CWHcSjLUJQKmndhA4.ebin7jZw3X89HQeKeGN.2/pWuF8ae5e', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'DMB7yxk9Ht', '2026-11-27 07:45:45', '2026-11-27 07:45:45', 'light', NULL, 1),
(180, 'Brisa Boyer Jr.', NULL, NULL, NULL, NULL, 'mallie.johnson@example.com', '2026-11-27 07:46:12', '$2y$04$q1OSBSZbGl3VMEfCBP.ADeKqmuaLnjRYbV31bH9kKN0E89FEP0y2S', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'uPmQqaSJMr', '2026-11-27 07:46:12', '2026-11-27 07:46:12', 'light', NULL, 1),
(181, 'Dulce Lind', NULL, NULL, NULL, NULL, 'vidal.reinger@example.org', '2026-11-27 07:46:16', '$2y$04$q1OSBSZbGl3VMEfCBP.ADeKqmuaLnjRYbV31bH9kKN0E89FEP0y2S', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'Etp63l5vD2', '2026-11-27 07:46:16', '2026-11-27 07:46:16', 'light', NULL, 1),
(182, 'Reta O\'Conner', NULL, NULL, NULL, NULL, 'viola32@example.org', '2026-11-27 07:46:21', '$2y$04$q1OSBSZbGl3VMEfCBP.ADeKqmuaLnjRYbV31bH9kKN0E89FEP0y2S', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '0yTdvY31PO', '2026-11-27 07:46:21', '2026-11-27 07:46:21', 'light', NULL, 1),
(183, 'Gwendolyn Gutmann', NULL, NULL, NULL, NULL, 'zetta.rempel@example.net', '2026-11-27 07:46:22', '$2y$04$q1OSBSZbGl3VMEfCBP.ADeKqmuaLnjRYbV31bH9kKN0E89FEP0y2S', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '2Q3S6lMEY5', '2026-11-27 07:46:22', '2026-11-27 07:46:22', 'light', NULL, 1),
(184, 'Mr. Brain Sauer', NULL, NULL, NULL, NULL, 'tmacejkovic@example.com', '2026-11-27 07:46:23', '$2y$04$q1OSBSZbGl3VMEfCBP.ADeKqmuaLnjRYbV31bH9kKN0E89FEP0y2S', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'SoaA5LBwth', '2026-11-27 07:46:23', '2026-11-27 07:46:23', 'light', NULL, 1),
(185, 'Tod Zieme', NULL, NULL, NULL, NULL, 'daren64@example.net', '2026-11-27 07:46:24', '$2y$04$q1OSBSZbGl3VMEfCBP.ADeKqmuaLnjRYbV31bH9kKN0E89FEP0y2S', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'qV4l6P4dG4', '2026-11-27 07:46:24', '2026-11-27 07:46:24', 'light', NULL, 1),
(186, 'Prof. London Jaskolski', NULL, NULL, NULL, NULL, 'lbuckridge@example.org', '2026-11-27 07:46:25', '$2y$04$q1OSBSZbGl3VMEfCBP.ADeKqmuaLnjRYbV31bH9kKN0E89FEP0y2S', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'nFuWNS0iqO', '2026-11-27 07:46:25', '2026-11-27 07:46:25', 'light', NULL, 1),
(188, 'Elian Block', NULL, NULL, NULL, NULL, 'bchristiansen@example.org', '2026-11-27 07:58:36', '$2y$04$HIG5MFqNch6X2khxJGaIhO12eVUJSlKoc3O0nakOaQO40fLZDj97K', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'lUqASNZEy6', '2026-11-27 07:58:36', '2026-11-27 07:58:36', 'light', NULL, 1),
(190, 'Amira King III', NULL, NULL, NULL, NULL, 'jbrekke@example.com', '2026-11-27 07:59:26', '$2y$04$fd/vbaFHv15t4OE.HtjiiOz4W6mXFpJaX0nRmwhGd4zvGLPG/6Lim', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'PymudPjEKi', '2026-11-27 07:59:26', '2026-11-27 07:59:26', 'light', NULL, 1),
(192, 'Stanford Rohan', NULL, NULL, NULL, NULL, 'wunsch.urban@example.org', '2026-11-27 08:00:22', '$2y$04$W05QcBcGJW1XmqsyPEXjz.14BaiDwbAnicyYYIT0BsWeFGRBOpP..', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'iBrri5GpVz', '2026-11-27 08:00:22', '2026-11-27 08:00:22', 'light', NULL, 1),
(194, 'Nico Pagac', NULL, NULL, NULL, NULL, 'abigail25@example.net', '2026-11-27 08:01:08', '$2y$04$qU2PCcFz3SYTni1NVZgrou9UVptSnMaOPzBUyX9/o97or.7T//r1i', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '23LciJdtLR', '2026-11-27 08:01:08', '2026-11-27 08:01:08', 'light', NULL, 1),
(195, 'Theresia Dibbert I', NULL, NULL, NULL, NULL, 'jackeline58@example.net', '2026-11-27 08:04:00', '$2y$04$eSUTK9N0UiUFhTGOKow80ua9ynLxilGBI8onHhXi1OurgReruM6VK', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'mOg0Ft0z8l', '2026-11-27 08:04:00', '2026-11-27 08:04:00', 'light', NULL, 1),
(196, 'Prof. Kameron Harber III', NULL, NULL, NULL, NULL, 'apowlowski@example.net', '2026-11-27 08:04:05', '$2y$04$eSUTK9N0UiUFhTGOKow80ua9ynLxilGBI8onHhXi1OurgReruM6VK', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'yMUkRwFGB5', '2026-11-27 08:04:05', '2026-11-27 08:04:05', 'light', NULL, 1),
(197, 'Casey Beier', NULL, NULL, NULL, NULL, 'kory.sauer@example.net', '2026-11-27 08:04:10', '$2y$04$eSUTK9N0UiUFhTGOKow80ua9ynLxilGBI8onHhXi1OurgReruM6VK', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '486iPkCihE', '2026-11-27 08:04:10', '2026-11-27 08:04:10', 'light', NULL, 1),
(198, 'Barrett Streich', NULL, NULL, NULL, NULL, 'alyson.von@example.org', '2026-11-27 08:04:11', '$2y$04$eSUTK9N0UiUFhTGOKow80ua9ynLxilGBI8onHhXi1OurgReruM6VK', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'IdZQeFk9bI', '2026-11-27 08:04:11', '2026-11-27 08:04:11', 'light', NULL, 1),
(199, 'Deanna Flatley', NULL, NULL, NULL, NULL, 'mschinner@example.com', '2026-11-27 08:04:13', '$2y$04$eSUTK9N0UiUFhTGOKow80ua9ynLxilGBI8onHhXi1OurgReruM6VK', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '8a6Do6lwXt', '2026-11-27 08:04:13', '2026-11-27 08:04:13', 'light', NULL, 1),
(200, 'Freeman Marvin', NULL, NULL, NULL, NULL, 'koelpin.jacquelyn@example.org', '2026-11-27 08:04:14', '$2y$04$eSUTK9N0UiUFhTGOKow80ua9ynLxilGBI8onHhXi1OurgReruM6VK', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '3UyBXrOVoH', '2026-11-27 08:04:14', '2026-11-27 08:04:14', 'light', NULL, 1),
(201, 'Santino Kohler', NULL, NULL, NULL, NULL, 'rau.rosanna@example.net', '2026-11-27 08:04:15', '$2y$04$eSUTK9N0UiUFhTGOKow80ua9ynLxilGBI8onHhXi1OurgReruM6VK', 'admin', 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'aXG5uB6wIH', '2026-11-27 08:04:15', '2026-11-27 08:04:15', 'light', NULL, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
