-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 29, 2026 at 08:20 PM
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
  `label` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `instructions` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `required` tinyint(1) NOT NULL DEFAULT '0',
  `default_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `options` json DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_fields_key_unique` (`key`),
  KEY `acf_fields_field_group_id_sort_order_index` (`field_group_id`,`sort_order`),
  KEY `acf_fields_parent_id_index` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3082 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(2324, 527, NULL, 'Banner Highlight Text', 'highlight_text', 'field_banner_highlight_text', 'text', NULL, 0, NULL, '{\"wrapper\": {\"id\": \"\", \"class\": \"\", \"width\": \"\"}, \"placeholder\": null, \"conditional_logic\": [], \"conditional_logic_enabled\": false}', 0, '2026-11-26 22:50:04', '2026-11-29 02:22:14'),
(2325, 527, NULL, 'Banner Primary Button', 'primary_button', 'field_banner_primary_button', 'link', NULL, 0, NULL, '{\"wrapper\": {\"id\": \"\", \"class\": \"\", \"width\": \"\"}, \"return_format\": \"array\", \"conditional_logic\": [], \"conditional_logic_enabled\": false}', 2, '2026-11-26 22:50:04', '2026-11-29 02:22:14'),
(2326, 527, NULL, 'Banner Secondary Button', 'secondary_button', 'field_banner_secondary_button', 'link', NULL, 0, NULL, '{\"wrapper\": {\"id\": \"\", \"class\": \"\", \"width\": \"\"}, \"return_format\": \"array\", \"conditional_logic\": [], \"conditional_logic_enabled\": false}', 3, '2026-11-26 22:50:04', '2026-11-29 02:22:14'),
(2327, 527, NULL, 'Banner Image Caption', 'banner_caption', 'field_banner_image_caption', 'text', NULL, 0, NULL, '{\"wrapper\": {\"id\": \"\", \"class\": \"\", \"width\": \"\"}, \"placeholder\": null, \"conditional_logic\": [], \"conditional_logic_enabled\": false}', 1, '2026-11-26 22:50:04', '2026-11-29 02:22:14'),
(2328, 528, NULL, 'Service Eyebrow', 'service_eyebrow', 'field_service_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:04', '2026-11-29 10:03:46'),
(2329, 528, NULL, 'Service Highlights', 'service_highlights', 'field_service_highlights', 'repeater', NULL, 0, NULL, NULL, 3, '2026-11-26 22:50:04', '2026-11-29 10:03:46'),
(2330, 528, 2329, 'Title', 'title', 'field_service_hl_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2331, 528, 2329, 'Description', 'description', 'field_service_hl_description', 'textarea', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:04', '2026-11-26 22:50:04'),
(2332, 529, NULL, 'Intro', 'tab_about_intro', 'field_about_tab_intro', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2333, 529, NULL, 'Intro Eyebrow', 'about_intro_eyebrow', 'field_about_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2334, 529, NULL, 'Intro Description', 'about_intro_description', 'field_about_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 3, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2335, 529, NULL, 'Story & Values', 'tab_about_story', 'field_about_tab_story', 'tab', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2336, 529, NULL, 'Secondary Image', 'about_image_2', 'field_about_image_2', 'image', NULL, 0, NULL, NULL, 6, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2337, 529, NULL, 'Section Heading', 'about_section_heading', 'field_about_section_heading', 'text', NULL, 0, NULL, NULL, 7, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2338, 529, NULL, 'Section Content', 'about_section_body', 'field_about_section_body', 'wysiwyg', NULL, 0, NULL, '{\"rows\": 8}', 8, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2339, 529, NULL, 'Section Button', 'about_button', 'field_about_button', 'link', NULL, 0, NULL, NULL, 9, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2340, 529, NULL, 'What We Do', 'tab_about_what_we_do', 'field_about_tab_wwd', 'tab', NULL, 0, NULL, NULL, 10, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2341, 529, NULL, 'Heading', 'about_services_heading', 'field_about_services_heading', 'text', NULL, 0, NULL, NULL, 11, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2342, 529, NULL, 'Description', 'about_services_description', 'field_about_services_description', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 12, '2026-11-26 22:50:04', '2026-11-29 03:55:41'),
(2343, 530, NULL, 'Intro', 'tab_approach_intro', 'field_approach_tab_intro', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-29 03:55:41'),
(2344, 530, NULL, 'Intro Eyebrow', 'approach_intro_eyebrow', 'field_approach_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-29 03:55:41'),
(2345, 530, NULL, 'Intro Description', 'approach_intro_description', 'field_approach_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 3, '2026-11-26 22:50:05', '2026-11-29 03:55:41'),
(2346, 530, NULL, 'Care Details', 'tab_approach_details', 'field_approach_tab_details', 'tab', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:05', '2026-11-29 03:55:41'),
(2347, 530, NULL, 'Details Heading', 'approach_details_heading', 'field_approach_details_heading', 'text', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:05', '2026-11-29 03:55:41'),
(2348, 530, NULL, 'Care Pillars', 'approach_benefits', 'field_approach_benefits', 'repeater', NULL, 0, NULL, '{\"button_label\": \"Add Pillar\"}', 7, '2026-11-26 22:50:05', '2026-11-29 03:55:41'),
(2349, 530, 2348, 'Title', 'title', 'field_ap_benefit_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2350, 530, 2348, 'Description', 'description', 'field_ap_benefit_desc', 'textarea', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2351, 530, NULL, 'Process Steps', 'tab_approach_process', 'field_approach_tab_process', 'tab', NULL, 0, NULL, NULL, 8, '2026-11-26 22:50:05', '2026-11-29 03:55:42'),
(2352, 530, NULL, 'Process Heading', 'approach_process_heading', 'field_approach_process_heading', 'text', NULL, 0, NULL, NULL, 9, '2026-11-26 22:50:05', '2026-11-29 03:55:42'),
(2353, 530, NULL, 'Steps', 'approach_process_steps', 'field_approach_process_steps', 'repeater', NULL, 0, NULL, '{\"button_label\": \"Add Step\"}', 10, '2026-11-26 22:50:05', '2026-11-29 03:55:42'),
(2354, 530, 2353, 'Title', 'title', 'field_ap_step_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2355, 530, 2353, 'Description', 'description', 'field_ap_step_desc', 'textarea', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2356, 531, NULL, 'Intro Eyebrow', 'contact_intro_eyebrow', 'field_contact_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-29 02:51:20'),
(2357, 531, NULL, 'Intro Description', 'contact_intro_description', 'field_contact_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 3, '2026-11-26 22:50:05', '2026-11-29 02:51:20'),
(2358, 531, NULL, 'Contact Info Heading', 'contact_talk_heading', 'field_contact_talk_heading', 'text', NULL, 0, NULL, NULL, 5, '2026-11-26 22:50:05', '2026-11-29 02:51:20'),
(2359, 531, NULL, 'Contact Info Description', 'contact_talk_description', 'field_contact_talk_description', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 6, '2026-11-26 22:50:05', '2026-11-29 02:51:20'),
(2360, 531, NULL, 'Enquiry Form Heading', 'contact_form_heading', 'field_contact_form_heading', 'text', NULL, 0, NULL, NULL, 8, '2026-11-26 22:50:05', '2026-11-29 02:51:20'),
(2361, 531, NULL, 'Enquiry Form Note', 'contact_form_note', 'field_contact_form_note', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 9, '2026-11-26 22:50:05', '2026-11-29 02:51:20'),
(2362, 532, NULL, 'Intro Eyebrow', 'faqs_intro_eyebrow', 'field_faqs_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-26 22:50:05', '2026-11-29 02:51:21'),
(2363, 532, NULL, 'Intro Description', 'faqs_intro_description', 'field_faqs_intro_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 3, '2026-11-26 22:50:05', '2026-11-29 02:51:21'),
(2364, 532, NULL, 'Sidebar Heading', 'faqs_sidebar_heading', 'field_faqs_sidebar_heading', 'text', NULL, 0, NULL, NULL, 4, '2026-11-26 22:50:05', '2026-11-29 02:51:21'),
(2365, 532, NULL, 'Sidebar Description', 'faqs_sidebar_description', 'field_faqs_sidebar_description', 'textarea', NULL, 0, NULL, '{\"rows\": 2}', 5, '2026-11-26 22:50:05', '2026-11-29 02:51:21'),
(2366, 532, NULL, 'Sidebar Button', 'faqs_sidebar_button', 'field_faqs_sidebar_button', 'link', NULL, 0, NULL, NULL, 6, '2026-11-26 22:50:05', '2026-11-29 02:51:21'),
(2367, 533, NULL, 'Search Console', 'search_console', 'field_seo_search_console', 'textarea', 'Meta tag or verification snippet placed inside the <head> tag on the frontend.', 0, NULL, '{\"rows\": 4}', 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2368, 533, NULL, 'Head Script', 'head_script', 'field_seo_head_script', 'textarea', 'Analytics or tracking scripts placed inside the <head> tag on the frontend.', 0, NULL, '{\"rows\": 5}', 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2369, 533, NULL, 'Body Script', 'body_script', 'field_seo_body_script', 'textarea', 'Noscript or tracking snippets placed immediately after the opening <body> tag.', 0, NULL, '{\"rows\": 5}', 3, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2370, 534, NULL, 'CSS', 'custom_css', 'field_fn_custom_css', 'textarea', 'Custom CSS injected inside <style> at the end of the <head> tag.', 0, NULL, '{\"rows\": 6}', 1, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2371, 534, NULL, 'JavaScript', 'custom_javascript', 'field_fn_custom_javascript', 'textarea', 'Custom JavaScript executed inside DOMContentLoaded at the end of the <body> tag.', 0, NULL, '{\"rows\": 6}', 2, '2026-11-26 22:50:05', '2026-11-26 22:50:05'),
(2801, 679, NULL, 'Login', 'tab_auth_login', 'field_auth_tab_login', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2802, 679, NULL, 'Login Title', 'auth_login_title', 'field_auth_login_title', 'text', NULL, 0, NULL, NULL, 2, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2803, 679, NULL, 'Login Subtitle', 'auth_login_subtitle', 'field_auth_login_subtitle', 'text', NULL, 0, NULL, NULL, 3, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2804, 679, NULL, 'Login Welcome Badge', 'auth_login_welcome_badge', 'field_auth_login_welcome_badge', 'text', NULL, 0, NULL, NULL, 4, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2805, 679, NULL, 'Login Welcome Title', 'auth_login_welcome_title', 'field_auth_login_welcome_title', 'text', NULL, 0, NULL, NULL, 5, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2806, 679, NULL, 'Login Welcome Description', 'auth_login_welcome_description', 'field_auth_login_welcome_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 6, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2807, 679, NULL, 'Login Background Image', 'auth_login_bg_image', 'field_auth_login_bg_image', 'image', NULL, 0, NULL, NULL, 7, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2808, 679, NULL, 'Register', 'tab_auth_register', 'field_auth_tab_register', 'tab', NULL, 0, NULL, NULL, 8, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2809, 679, NULL, 'Register Title', 'auth_register_title', 'field_auth_register_title', 'text', NULL, 0, NULL, NULL, 9, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2810, 679, NULL, 'Register Subtitle', 'auth_register_subtitle', 'field_auth_register_subtitle', 'text', NULL, 0, NULL, NULL, 10, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2811, 679, NULL, 'Register Welcome Badge', 'auth_register_welcome_badge', 'field_auth_register_welcome_badge', 'text', NULL, 0, NULL, NULL, 11, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2812, 679, NULL, 'Register Welcome Title', 'auth_register_welcome_title', 'field_auth_register_welcome_title', 'text', NULL, 0, NULL, NULL, 12, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2813, 679, NULL, 'Register Welcome Description', 'auth_register_welcome_description', 'field_auth_register_welcome_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 13, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2814, 679, NULL, 'Register Background Image', 'auth_register_bg_image', 'field_auth_register_bg_image', 'image', NULL, 0, NULL, NULL, 14, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2815, 679, NULL, 'Forgot Password', 'tab_auth_forgot', 'field_auth_tab_forgot', 'tab', NULL, 0, NULL, NULL, 15, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2816, 679, NULL, 'Forgot Password Title', 'auth_forgot_title', 'field_auth_forgot_title', 'text', NULL, 0, NULL, NULL, 16, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2817, 679, NULL, 'Forgot Password Subtitle', 'auth_forgot_subtitle', 'field_auth_forgot_subtitle', 'text', NULL, 0, NULL, NULL, 17, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2818, 679, NULL, 'Forgot Password Welcome Badge', 'auth_forgot_welcome_badge', 'field_auth_forgot_welcome_badge', 'text', NULL, 0, NULL, NULL, 18, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2819, 679, NULL, 'Forgot Password Welcome Title', 'auth_forgot_welcome_title', 'field_auth_forgot_welcome_title', 'text', NULL, 0, NULL, NULL, 19, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2820, 679, NULL, 'Forgot Password Welcome Description', 'auth_forgot_welcome_description', 'field_auth_forgot_welcome_description', 'textarea', NULL, 0, NULL, '{\"rows\": 3}', 20, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2821, 679, NULL, 'Forgot Password Background Image', 'auth_forgot_bg_image', 'field_auth_forgot_bg_image', 'image', NULL, 0, NULL, NULL, 21, '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(2828, 531, NULL, 'Intro', 'tab_contact_intro', 'field_contact_tab_intro', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-29 02:51:20', '2026-11-29 02:51:20'),
(2829, 531, NULL, 'Contact Details', 'tab_contact_details', 'field_contact_tab_details', 'tab', NULL, 0, NULL, NULL, 4, '2026-11-29 02:51:20', '2026-11-29 02:51:20'),
(2830, 531, NULL, 'Enquiry Form', 'tab_contact_form', 'field_contact_tab_form', 'tab', NULL, 0, NULL, NULL, 7, '2026-11-29 02:51:20', '2026-11-29 02:51:20'),
(2831, 532, NULL, 'Intro', 'tab_faqs_intro', 'field_faqs_tab_intro', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(2835, 529, NULL, 'Primary Image', 'about_image_1', 'field_about_image_1', 'image', NULL, 0, NULL, NULL, 5, '2026-11-29 03:55:41', '2026-11-29 03:55:41'),
(2836, 530, NULL, 'Section Image', 'approach_details_image', 'field_approach_details_image', 'image', NULL, 0, NULL, NULL, 6, '2026-11-29 03:55:41', '2026-11-29 03:55:41'),
(2873, 528, NULL, 'General', 'tab_service_general', 'field_sxvh0N3f77jQ', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-29 10:03:46', '2026-11-29 10:03:46'),
(2874, 528, NULL, 'Gallery', 'tab_service_gallery', 'field_yS6bxlHL4HjO', 'tab', NULL, 0, NULL, NULL, 4, '2026-11-29 10:03:46', '2026-11-29 10:03:46'),
(2875, 528, NULL, 'Gallery Images', 'service_gallery', 'field_hT7yqZUNP9dr', 'gallery', 'Upload or select gallery images for this service.', 0, NULL, NULL, 5, '2026-11-29 10:03:46', '2026-11-29 10:03:46'),
(2876, 725, NULL, 'Gallery', 'tab_blog_gallery', 'field_XAlwXEVSFFXZ', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-29 10:03:46', '2026-11-29 10:03:46'),
(2877, 725, NULL, 'Gallery Images', 'blog_gallery', 'field_tnOyoGtgdNm5', 'gallery', 'Upload or select gallery images for this article.', 0, NULL, NULL, 2, '2026-11-29 10:03:46', '2026-11-29 10:03:46'),
(2878, 525, NULL, 'Get In Touch Popup', 'tab_inquiry_popup', 'field_4uCo02wTEns7', 'tab', NULL, 0, NULL, NULL, 39, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2879, 525, NULL, 'Popup Brand Heading', 'inquiry_popup_heading', 'field_XqA0OFxOsOXg', 'text', NULL, 0, NULL, NULL, 40, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2880, 525, NULL, 'Popup Brand Description', 'inquiry_popup_description', 'field_RH2xY67F0Rez', 'textarea', NULL, 0, NULL, NULL, 41, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2881, 525, NULL, 'Popup Form Heading', 'inquiry_popup_form_title', 'field_QdBHAJ1Ch5W1', 'text', NULL, 0, NULL, NULL, 42, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2882, 525, NULL, 'Popup Form Subtitle', 'inquiry_popup_form_subtitle', 'field_H6Tsopc2e6mO', 'text', NULL, 0, NULL, NULL, 43, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2883, 525, NULL, 'Popup Highlights', 'inquiry_popup_highlights', 'field_v5HkDy7HN5fl', 'repeater', NULL, 0, NULL, NULL, 44, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2884, 525, 2883, 'Highlight Title', 'title', 'field_WVqXq7dH9Cza', 'text', NULL, 0, NULL, NULL, 1, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2885, 525, 2883, 'Highlight Description', 'description', 'field_m1WQrnMOe99L', 'text', NULL, 0, NULL, NULL, 2, '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(2886, 726, NULL, 'Gallery Intro & Photos', 'tab_gallery_intro', 'field_tab_gallery_intro', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-29 14:06:11', '2026-11-29 14:06:11'),
(2887, 726, NULL, 'Eyebrow', 'gallery_intro_eyebrow', 'field_gallery_intro_eyebrow', 'text', NULL, 0, NULL, NULL, 2, '2026-11-29 14:06:11', '2026-11-29 14:06:11'),
(2888, 726, NULL, 'Section Heading', 'gallery_intro_heading', 'field_gallery_intro_heading', 'text', NULL, 0, NULL, NULL, 3, '2026-11-29 14:06:11', '2026-11-29 14:06:11'),
(2889, 726, NULL, 'Intro Description', 'gallery_intro_description', 'field_gallery_intro_description', 'textarea', NULL, 0, NULL, NULL, 4, '2026-11-29 14:06:11', '2026-11-29 14:06:11'),
(2890, 726, NULL, 'Gallery Images (ACF Gallery)', 'gallery_images', 'field_gallery_images', 'gallery', NULL, 0, NULL, NULL, 5, '2026-11-29 14:06:11', '2026-11-29 14:06:11'),
(3066, 782, NULL, 'Confirmation Content', 'tab_thank_you_content', 'field_tab_thank_you_content', 'tab', NULL, 0, NULL, NULL, 1, '2026-11-29 14:32:08', '2026-11-29 14:32:08'),
(3067, 782, NULL, 'Status Badge Text', 'thank_you_badge_text', 'field_thank_you_badge_text', 'text', NULL, 0, NULL, NULL, 2, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3068, 782, NULL, 'Eyebrow Text', 'thank_you_eyebrow', 'field_thank_you_eyebrow', 'text', NULL, 0, NULL, NULL, 3, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3069, 782, NULL, 'Main Heading', 'thank_you_heading', 'field_thank_you_heading', 'text', NULL, 0, NULL, NULL, 4, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3070, 782, NULL, 'Italic Accent Heading', 'thank_you_heading_accent', 'field_thank_you_heading_accent', 'text', NULL, 0, NULL, NULL, 5, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3071, 782, NULL, 'Description', 'thank_you_description', 'field_thank_you_description', 'textarea', NULL, 0, NULL, NULL, 6, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3072, 782, NULL, 'Next Steps Box Title', 'thank_you_steps_title', 'field_thank_you_steps_title', 'text', NULL, 0, NULL, NULL, 7, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3073, 782, NULL, 'What Happens Next Steps', 'thank_you_steps', 'field_thank_you_steps', 'repeater', NULL, 0, NULL, NULL, 8, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3074, 782, NULL, 'Primary Button Label', 'thank_you_button_label', 'field_thank_you_button_label', 'text', NULL, 0, NULL, NULL, 9, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3075, 782, NULL, 'Primary Button URL', 'thank_you_button_url', 'field_thank_you_button_url', 'text', NULL, 0, NULL, NULL, 10, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3076, 782, NULL, 'Right Side Image Card', 'tab_thank_you_media', 'field_tab_thank_you_media', 'tab', NULL, 0, NULL, NULL, 11, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3077, 782, NULL, 'Card Image', 'thank_you_image', 'field_thank_you_image', 'image', NULL, 0, NULL, NULL, 12, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3078, 782, NULL, 'Image Overlay Title', 'thank_you_image_title', 'field_thank_you_image_title', 'text', NULL, 0, NULL, NULL, 13, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3079, 782, NULL, 'Image Overlay Subtitle', 'thank_you_image_subtitle', 'field_thank_you_image_subtitle', 'text', NULL, 0, NULL, NULL, 14, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3080, 782, 3073, 'Step Title', 'title', 'field_thank_you_step_title', 'text', NULL, 0, NULL, NULL, 1, '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(3081, 782, 3073, 'Step Description', 'description', 'field_thank_you_step_desc', 'text', NULL, 0, NULL, NULL, 2, '2026-11-29 14:32:09', '2026-11-29 14:32:09');

-- --------------------------------------------------------

--
-- Table structure for table `acf_field_groups`
--

DROP TABLE IF EXISTS `acf_field_groups`;
CREATE TABLE IF NOT EXISTS `acf_field_groups` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `location_rules` json DEFAULT NULL,
  `position` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `style` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_field_groups_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=783 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `acf_field_groups`
--

INSERT INTO `acf_field_groups` (`id`, `title`, `key`, `description`, `location_rules`, `position`, `style`, `is_active`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(525, 'General Settings', 'group_general_settings', 'Global site branding, company details, social links, and default SEO metadata.', '[[{\"param\": \"options_page\", \"value\": \"general_settings\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 1, '2026-11-26 22:50:01', '2026-11-26 22:50:01', NULL),
(526, 'Home Page Section', 'group_home_page_section', 'Hero, Welcome, and Services section fields for the Home page.', '[[{\"param\": \"page\", \"value\": \"home\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 2, '2026-11-26 22:50:03', '2026-11-26 22:50:03', NULL),
(527, 'Hero Banner Fields', 'group_hero_banner_fields', 'Highlight text, action buttons, and image caption for hero banners.', '[[{\"param\": \"post_type\", \"value\": \"banners\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 3, '2026-11-26 22:50:04', '2026-11-29 02:22:14', NULL),
(528, 'Service Details', 'group_service_details', 'Eyebrow and key highlights for individual services.', '[[{\"param\": \"post_type\", \"value\": \"services\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 4, '2026-11-26 22:50:04', '2026-11-26 22:50:04', NULL),
(529, 'About Page Section', 'group_about_page_section', 'All sections and values for the About Us page.', '[[{\"param\": \"page\", \"value\": \"about\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 5, '2026-11-26 22:50:04', '2026-11-26 22:50:04', NULL),
(530, 'Our Approach Page Section', 'group_approach_page_section', 'Sections and process steps for the Our Approach page.', '[[{\"param\": \"page\", \"value\": \"our-approach\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 6, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL),
(531, 'Contact Page Section', 'group_contact_page_section', 'Intro, contact details, and enquiry form headings for the Contact Us page.', '[[{\"param\": \"page\", \"value\": \"contact\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 7, '2026-11-26 22:50:05', '2026-11-29 03:55:42', NULL),
(532, 'FAQs Page Section', 'group_faqs_page_section', 'Intro and sidebar copy for the FAQs page.', '[[{\"param\": \"page\", \"value\": \"faqs\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 8, '2026-11-26 22:50:05', '2026-11-29 03:55:42', NULL),
(533, 'SEO Settings', 'group_seo_settings', 'Search console verification and tracking scripts for head & body.', '[[{\"param\": \"options_page\", \"value\": \"seo_settings\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 6, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL),
(534, 'Function Settings', 'group_function_settings', 'Custom CSS and JavaScript injected globally on the frontend.', '[[{\"param\": \"options_page\", \"value\": \"function_settings\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 7, '2026-11-26 22:50:05', '2026-11-26 22:50:05', NULL),
(679, 'Authentication Settings', 'group_authentication_settings', 'Customize Login, Register, and Forgot Password screen copy and background imagery.', '[[{\"param\": \"options_page\", \"value\": \"authentication\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 4, '2026-11-29 01:46:23', '2026-11-29 01:46:31', NULL),
(725, 'Article Details', 'group_blog_details', NULL, '[[{\"param\": \"post_type\", \"value\": \"blog\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 10, '2026-11-29 10:03:46', '2026-11-29 10:03:46', NULL),
(726, 'Gallery Page Section', 'group_gallery_page_section', NULL, '[[{\"param\": \"page\", \"value\": \"gallery\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 10, '2026-11-29 14:06:11', '2026-11-29 14:08:38', NULL),
(729, 'Comprehensive Test Suite Group', 'group_comprehensive_6b0c7f81a4cff', NULL, '[[{\"param\": \"page\", \"value\": \"test-acf-page\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 1, '2026-11-29 14:09:45', '2026-11-29 14:09:48', '2026-11-29 14:09:48'),
(782, 'Thank You Page Section', 'group_thank_you_page_section', NULL, '[[{\"param\": \"page\", \"value\": \"thank-you\", \"operator\": \"==\"}]]', 'normal', 'default', 1, 12, '2026-11-29 14:32:08', '2026-11-29 14:32:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `acf_field_values`
--

DROP TABLE IF EXISTS `acf_field_values`;
CREATE TABLE IF NOT EXISTS `acf_field_values` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint UNSIGNED NOT NULL,
  `field_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `field_id` bigint UNSIGNED DEFAULT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_entity_field_unique` (`entity_type`,`entity_id`,`field_name`),
  KEY `acf_field_values_field_id_foreign` (`field_id`),
  KEY `acf_field_values_entity_type_entity_id_index` (`entity_type`,`entity_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1134 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(236, 'App\\Models\\Page', 6, 'home_welcome_eyebrow', 2300, 'Welcome', '2026-11-25 03:46:47', '2026-11-29 02:39:52'),
(237, 'App\\Models\\Page', 6, 'welcome_title', 2301, 'Making everyday living feel <em>easier.</em>', '2026-11-25 03:46:47', '2026-11-26 22:50:06'),
(239, 'App\\Models\\Page', 6, 'welcome_image_1', 2303, 'uploads/2026/11/welcome.webp', '2026-11-25 03:46:47', '2026-11-29 06:52:18'),
(240, 'App\\Models\\Page', 6, 'welcome_image_2', 2304, 'uploads/2026/11/detail.webp', '2026-11-25 03:46:48', '2026-11-29 06:52:17'),
(241, 'App\\Models\\Page', 6, 'welcome_button', 2305, '{\"title\":\"Learn More About Us\",\"url\":\"/about\",\"target\":\"_self\"}', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(242, 'App\\Models\\Page', 6, 'home_services_eyebrow', 2307, 'Our Services', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(243, 'App\\Models\\Page', 6, 'services_title', 2308, 'Thoughtful services for better everyday living.', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(244, 'App\\Models\\Page', 6, 'services_description', 2309, 'Find out how we can help you or someone you care for live more comfortably and independently.', '2026-11-25 03:46:48', '2026-11-26 22:50:06'),
(245, 'App\\Models\\Page', 6, 'feature_image', 2311, 'uploads/2026/11/comfort.webp', '2026-11-25 03:46:48', '2026-11-29 06:52:17'),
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
(262, 'option', 0, 'header_logo', 2237, 'uploads/2026/11/sayo.svg', '2026-11-25 03:56:07', '2026-11-29 06:37:45'),
(263, 'option', 0, 'header_cta_button', 2240, '{\"title\":\"Get in Touch\",\"url\":\"/contact\",\"target\":\"_self\"}', '2026-11-25 03:56:07', '2026-11-27 07:12:06'),
(264, 'option', 0, 'header_announcement_bar', 2241, 'NDIS-friendly accommodation support & trusted home cleaning across Victoria.', '2026-11-25 03:56:07', '2026-11-26 22:50:05'),
(265, 'option', 0, 'company_information', 2243, '{\"email_address\":\"info@sayobrightfuture.com.au\",\"phone_number\":\"0402 933 561\",\"address\":\"Caroline Springs, VIC 3336, Australia 2\",\"office_address\":\"Serving Caroline Springs & Greater Melbourne Western Suburbs.\",\"abn\":\"95 688 625 845\",\"acn\":\"688 625 845\",\"google_map_embed\":\"https://www.google.com/maps?q=Caroline+Springs+VIC+3336+Australia&output=embed\",\"footer_tagline\":\"Supporting Better Living, Every Day.\",\"footer_intro\":\"Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.\",\"footer_copyright\":\"© Sayo Bright Future Support. All rights reserved.\"}', '2026-11-25 03:56:07', '2026-11-29 01:38:37'),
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
(282, 'option', 0, 'why_image', 2286, 'uploads/2026/11/approach-HPvs9TVu3CzJ.webp', '2026-11-25 03:56:08', '2026-11-29 06:25:35'),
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
(580, 'option', 0, 'site_favicon', 2238, 'uploads/2026/11/sayo.svg', '2026-11-27 07:12:05', '2026-11-29 06:37:45'),
(581, 'option', 0, 'common_banner', 2239, 'uploads/2026/11/banners/common-default-banner.webp', '2026-11-27 07:12:05', '2026-11-29 12:20:31'),
(582, 'option', 0, 'default_og_image', 2264, NULL, '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(583, 'option', 0, 'social_follow', 2258, '[{\"icon\":\"facebook\",\"links\":\"https:\\/\\/www.facebook.com\\/sayobrightfuture\"},{\"icon\":\"instagram\",\"links\":\"https:\\/\\/www.instagram.com\\/sayobrightfuture\"},{\"icon\":\"linkedin\",\"links\":\"https:\\/\\/www.linkedin.com\\/company\\/sayobrightfuture\"}]', '2026-11-27 07:12:07', '2026-11-29 14:43:02'),
(695, 'option', 0, 'auth_login_title', 2802, 'Sign in', '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(696, 'option', 0, 'auth_login_subtitle', 2803, 'Enter your credentials to access the CMS dashboard', '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(697, 'option', 0, 'auth_login_welcome_badge', 2804, 'Sayo Bright Future CMS', '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(698, 'option', 0, 'auth_login_welcome_title', 2805, 'Welcome to Sayo Bright Future', '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(699, 'option', 0, 'auth_login_welcome_description', 2806, 'Manage pages, services, banners, FAQs, and client enquiries from one unified workspace.', '2026-11-29 01:46:23', '2026-11-29 01:46:23'),
(700, 'option', 0, 'auth_register_title', 2809, 'Adventure starts here', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(701, 'option', 0, 'auth_register_subtitle', 2810, 'Create your account to get started with Sayo Bright Future CMS', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(702, 'option', 0, 'auth_register_welcome_badge', 2811, 'Join Our Platform', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(703, 'option', 0, 'auth_register_welcome_title', 2812, 'Create your CMS account', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(704, 'option', 0, 'auth_register_welcome_description', 2813, 'Collaborate with your team to publish updates, manage services, and support clients.', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(705, 'option', 0, 'auth_forgot_title', 2816, 'Forgot Password?', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(706, 'option', 0, 'auth_forgot_subtitle', 2817, 'Enter your email address and we will send you a password reset link', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(707, 'option', 0, 'auth_forgot_welcome_badge', 2818, 'Account Recovery', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(708, 'option', 0, 'auth_forgot_welcome_title', 2819, 'Reset your password securely', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(709, 'option', 0, 'auth_forgot_welcome_description', 2820, 'Follow the instructions sent to your registered email address to regain access.', '2026-11-29 01:46:24', '2026-11-29 14:09:54'),
(729, 'App\\Models\\Page', 7, 'about_intro_eyebrow', 2333, 'About Us', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(730, 'App\\Models\\Page', 7, 'about_intro_description', 2334, 'Sayo Bright Future Support is a Caroline Springs-based support and cleaning service built around dignity, reliability, and genuine care.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(731, 'App\\Models\\Page', 7, 'about_image_2', 2336, 'uploads/2026/11/detail.webp', '2026-11-29 02:51:21', '2026-11-29 06:52:17'),
(732, 'App\\Models\\Page', 7, 'about_section_heading', 2337, 'Supportive care and clean spaces that feel like home.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(733, 'App\\Models\\Page', 7, 'about_section_body', 2338, '<p>We believe everyone deserves dependable everyday assistance and living environments that promote comfort, independence, and peace of mind. From practical accommodation support to thorough home cleaning, our local team shows up consistently and listens first.</p>\r\n<ul>\r\n  <li>Respectful, person-centred approach tailored to your routine</li>\r\n  <li>Consistent, vetted local support workers and cleaners</li>\r\n  <li>Clear communication with participants, families, and coordinators</li>\r\n</ul>', '2026-11-29 02:51:21', '2026-11-29 04:30:12'),
(734, 'App\\Models\\Page', 7, 'about_button', 2339, '{\"title\":\"See Our Approach\",\"url\":\"/our-approach\",\"target\":\"_self\"}', '2026-11-29 02:51:21', '2026-11-29 04:30:12'),
(735, 'App\\Models\\Page', 7, 'about_services_heading', 2341, 'What we do', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(736, 'App\\Models\\Page', 7, 'about_services_description', 2342, 'Explore our two core areas of service across Caroline Springs and Greater Melbourne Western Suburbs.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(737, 'App\\Models\\Page', 10, 'approach_intro_eyebrow', 2344, 'Our Approach', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(738, 'App\\Models\\Page', 10, 'approach_intro_description', 2345, 'Every home and individual is different. We take time to understand your routines, preferences, and goals before shaping support around them.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(739, 'App\\Models\\Page', 10, 'approach_details_heading', 2347, 'Care grounded in respect and consistency.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(740, 'App\\Models\\Page', 10, 'approach_benefits', 2348, '[{\"title\":\"Person-first listening\",\"description\":\"We start by learning what matters most in your daily routine, home layout, and communication preferences.\"},{\"title\":\"Calm, respectful presence\",\"description\":\"Our team works thoughtfully in your space, upholding privacy, dignity, and clear boundaries at every visit.\"},{\"title\":\"Reliable local continuity\",\"description\":\"Familiar faces who know your preferences so you do not have to explain your routine twice.\"},{\"title\":\"Flexible, practical support\",\"description\":\"Adaptable visit times and checklists that evolve as your household or support needs change.\"}]', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(741, 'App\\Models\\Page', 10, 'approach_process_heading', 2352, 'How we work together', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(742, 'App\\Models\\Page', 10, 'approach_process_steps', 2353, '[{\"title\":\"Initial Enquiry\",\"description\":\"Contact our team by phone or online form to share your suburb, goals, and preferred timing.\"},{\"title\":\"Tailored Plan\",\"description\":\"We confirm service scope, matching support workers or cleaners, and a schedule that fits your week.\"},{\"title\":\"Consistent Delivery\",\"description\":\"Dependable, respectful visits with open communication and regular check-ins.\"}]', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(743, 'App\\Models\\Page', 12, 'contact_intro_eyebrow', 2356, 'Contact Us', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(744, 'App\\Models\\Page', 12, 'contact_intro_description', 2357, 'Have a question about accommodation support or home cleaning in Caroline Springs and Melbourne West? Reach out and our team will respond promptly.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(745, 'App\\Models\\Page', 12, 'contact_talk_heading', 2358, 'Talk directly with our team', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(746, 'App\\Models\\Page', 12, 'contact_talk_description', 2359, 'Call us during business hours or send an enquiry online — we are happy to confirm availability in your suburb.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(747, 'App\\Models\\Page', 12, 'contact_form_heading', 2360, 'Send an Enquiry', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(748, 'App\\Models\\Page', 12, 'contact_form_note', 2361, 'Fields marked required help us respond with accurate availability. We aim to reply within one business day.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(749, 'App\\Models\\Page', 11, 'faqs_intro_eyebrow', 2362, 'Questions', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(750, 'App\\Models\\Page', 11, 'faqs_intro_description', 2363, 'Clear, practical answers about our accommodation support, home cleaning services, service areas, and booking process.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(751, 'App\\Models\\Page', 11, 'faqs_sidebar_heading', 2364, 'Still have questions?', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(752, 'App\\Models\\Page', 11, 'faqs_sidebar_description', 2365, 'Our team in Caroline Springs is happy to walk through service options, scheduling, or suburb availability.', '2026-11-29 02:51:21', '2026-11-29 02:51:21'),
(753, 'App\\Models\\Page', 11, 'faqs_sidebar_button', 2366, '{\"title\":\"Contact Our Team\",\"url\":\"\\/contact\",\"target\":\"_self\"}', '2026-11-29 02:51:22', '2026-11-29 02:51:22'),
(770, 'App\\Models\\Page', 7, 'about_image_1', 2835, 'uploads/2026/11/welcome.webp', '2026-11-29 03:55:42', '2026-11-29 06:52:18'),
(771, 'App\\Models\\Page', 10, 'approach_details_image', 2836, 'uploads/2026/11/approach.jpg', '2026-11-29 03:55:42', '2026-11-29 06:37:44'),
(800, 'option', 0, 'auth_login_bg_image', 2807, 'uploads/2026/11/hero.webp', '2026-11-29 04:44:36', '2026-11-29 06:52:17'),
(801, 'option', 0, 'auth_register_bg_image', 2814, 'uploads/2026/11/hero.webp', '2026-11-29 04:44:37', '2026-11-29 14:09:54'),
(802, 'option', 0, 'auth_forgot_bg_image', 2821, 'uploads/2026/11/hero.webp', '2026-11-29 04:44:37', '2026-11-29 14:09:54'),
(939, 'App\\Models\\Service', 2, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/cleaning-services-gallery-1.webp\",\"uploads/2026/11/services/gallery/cleaning-services-gallery-2.webp\",\"uploads/2026/11/services/gallery/cleaning-services-gallery-3.webp\"]', '2026-11-29 10:03:46', '2026-11-29 12:20:34'),
(960, 'App\\Models\\Service', 1, 'service_eyebrow', 2328, 'Supported Living', '2026-11-29 12:20:32', '2026-11-29 12:20:32'),
(961, 'App\\Models\\Service', 1, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/accommodation-support-gallery-1.webp\",\"uploads/2026/11/services/gallery/accommodation-support-gallery-2.webp\",\"uploads/2026/11/services/gallery/accommodation-support-gallery-3.webp\"]', '2026-11-29 12:20:32', '2026-11-29 12:20:32'),
(962, 'App\\Models\\Service', 2, 'service_eyebrow', 2328, 'Home Care & Hygiene', '2026-11-29 12:20:34', '2026-11-29 12:20:34'),
(963, 'App\\Models\\Service', 29, 'service_eyebrow', 2328, 'Respite & Stays', '2026-11-29 12:20:35', '2026-11-29 12:20:35'),
(964, 'App\\Models\\Service', 29, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/short-term-accommodation-gallery-1.webp\",\"uploads/2026/11/services/gallery/short-term-accommodation-gallery-2.webp\",\"uploads/2026/11/services/gallery/short-term-accommodation-gallery-3.webp\"]', '2026-11-29 12:20:35', '2026-11-29 12:20:35'),
(965, 'App\\Models\\Service', 30, 'service_eyebrow', 2328, 'SIL Housing', '2026-11-29 12:20:37', '2026-11-29 12:20:37'),
(966, 'App\\Models\\Service', 30, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/supported-independent-living-gallery-1.webp\",\"uploads/2026/11/services/gallery/supported-independent-living-gallery-2.webp\",\"uploads/2026/11/services/gallery/supported-independent-living-gallery-3.webp\"]', '2026-11-29 12:20:37', '2026-11-29 12:20:37'),
(967, 'App\\Models\\Service', 31, 'service_eyebrow', 2328, 'Thorough Refresh', '2026-11-29 12:20:38', '2026-11-29 12:20:38'),
(968, 'App\\Models\\Service', 31, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/deep-spring-cleaning-gallery-1.webp\",\"uploads/2026/11/services/gallery/deep-spring-cleaning-gallery-2.webp\",\"uploads/2026/11/services/gallery/deep-spring-cleaning-gallery-3.webp\"]', '2026-11-29 12:20:38', '2026-11-29 12:20:38'),
(969, 'App\\Models\\Service', 32, 'service_eyebrow', 2328, 'Move-Out Ready', '2026-11-29 12:20:39', '2026-11-29 12:20:39'),
(970, 'App\\Models\\Service', 32, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/end-of-lease-cleaning-gallery-1.webp\",\"uploads/2026/11/services/gallery/end-of-lease-cleaning-gallery-2.webp\",\"uploads/2026/11/services/gallery/end-of-lease-cleaning-gallery-3.webp\"]', '2026-11-29 12:20:39', '2026-11-29 12:20:39'),
(971, 'App\\Models\\Service', 33, 'service_eyebrow', 2328, 'Everyday Independence', '2026-11-29 12:20:41', '2026-11-29 12:20:41'),
(972, 'App\\Models\\Service', 33, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/assistance-with-daily-life-gallery-1.webp\",\"uploads/2026/11/services/gallery/assistance-with-daily-life-gallery-2.webp\",\"uploads/2026/11/services/gallery/assistance-with-daily-life-gallery-3.webp\"]', '2026-11-29 12:20:41', '2026-11-29 12:20:41'),
(973, 'App\\Models\\Service', 34, 'service_eyebrow', 2328, 'Social Connection', '2026-11-29 12:20:42', '2026-11-29 12:20:42'),
(974, 'App\\Models\\Service', 34, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/community-participation-gallery-1.webp\",\"uploads/2026/11/services/gallery/community-participation-gallery-2.webp\",\"uploads/2026/11/services/gallery/community-participation-gallery-3.webp\"]', '2026-11-29 12:20:42', '2026-11-29 12:20:42'),
(975, 'App\\Models\\Service', 35, 'service_eyebrow', 2328, 'NDIS Navigation', '2026-11-29 12:20:44', '2026-11-29 12:20:44'),
(976, 'App\\Models\\Service', 35, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/support-coordination-gallery-1.webp\",\"uploads/2026/11/services/gallery/support-coordination-gallery-2.webp\",\"uploads/2026/11/services/gallery/support-coordination-gallery-3.webp\"]', '2026-11-29 12:20:44', '2026-11-29 12:20:44'),
(977, 'App\\Models\\Service', 36, 'service_eyebrow', 2328, 'Clinical Care at Home', '2026-11-29 12:20:45', '2026-11-29 12:20:45'),
(978, 'App\\Models\\Service', 36, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/community-nursing-care-gallery-1.webp\",\"uploads/2026/11/services/gallery/community-nursing-care-gallery-2.webp\",\"uploads/2026/11/services/gallery/community-nursing-care-gallery-3.webp\"]', '2026-11-29 12:20:45', '2026-11-29 12:20:45'),
(979, 'App\\Models\\Service', 37, 'service_eyebrow', 2328, 'Safe Mobility', '2026-11-29 12:20:47', '2026-11-29 12:20:47'),
(980, 'App\\Models\\Service', 37, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/transport-travel-training-gallery-1.webp\",\"uploads/2026/11/services/gallery/transport-travel-training-gallery-2.webp\",\"uploads/2026/11/services/gallery/transport-travel-training-gallery-3.webp\"]', '2026-11-29 12:20:47', '2026-11-29 12:20:47'),
(981, 'App\\Models\\Service', 38, 'service_eyebrow', 2328, 'Household Support', '2026-11-29 12:20:48', '2026-11-29 12:20:48'),
(982, 'App\\Models\\Service', 38, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/domestic-assistance-laundry-gallery-1.webp\",\"uploads/2026/11/services/gallery/domestic-assistance-laundry-gallery-2.webp\",\"uploads/2026/11/services/gallery/domestic-assistance-laundry-gallery-3.webp\"]', '2026-11-29 12:20:48', '2026-11-29 12:20:48'),
(983, 'App\\Models\\Service', 39, 'service_eyebrow', 2328, 'Capacity Building', '2026-11-29 12:20:49', '2026-11-29 12:20:49'),
(984, 'App\\Models\\Service', 39, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/life-skills-development-gallery-1.webp\",\"uploads/2026/11/services/gallery/life-skills-development-gallery-2.webp\",\"uploads/2026/11/services/gallery/life-skills-development-gallery-3.webp\"]', '2026-11-29 12:20:49', '2026-11-29 12:20:49'),
(985, 'App\\Models\\Service', 40, 'service_eyebrow', 2328, 'Outdoor Care', '2026-11-29 12:20:51', '2026-11-29 12:20:51'),
(986, 'App\\Models\\Service', 40, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/yard-garden-maintenance-gallery-1.webp\",\"uploads/2026/11/services/gallery/yard-garden-maintenance-gallery-2.webp\",\"uploads/2026/11/services/gallery/yard-garden-maintenance-gallery-3.webp\"]', '2026-11-29 12:20:51', '2026-11-29 12:20:51'),
(987, 'App\\Models\\Service', 41, 'service_eyebrow', 2328, 'Smooth Transitions', '2026-11-29 12:20:52', '2026-11-29 12:20:52'),
(988, 'App\\Models\\Service', 41, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/transitional-housing-support-gallery-1.webp\",\"uploads/2026/11/services/gallery/transitional-housing-support-gallery-2.webp\",\"uploads/2026/11/services/gallery/transitional-housing-support-gallery-3.webp\"]', '2026-11-29 12:20:52', '2026-11-29 12:20:52'),
(989, 'App\\Models\\Service', 42, 'service_eyebrow', 2328, 'Healthy Eating', '2026-11-29 12:20:53', '2026-11-29 12:20:53'),
(990, 'App\\Models\\Service', 42, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/meal-preparation-nutrition-gallery-1.webp\",\"uploads/2026/11/services/gallery/meal-preparation-nutrition-gallery-2.webp\",\"uploads/2026/11/services/gallery/meal-preparation-nutrition-gallery-3.webp\"]', '2026-11-29 12:20:53', '2026-11-29 12:20:53'),
(991, 'App\\Models\\Service', 43, 'service_eyebrow', 2328, 'Carer Support', '2026-11-29 12:20:55', '2026-11-29 12:20:55'),
(992, 'App\\Models\\Service', 43, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/in-home-respite-care-gallery-1.webp\",\"uploads/2026/11/services/gallery/in-home-respite-care-gallery-2.webp\",\"uploads/2026/11/services/gallery/in-home-respite-care-gallery-3.webp\"]', '2026-11-29 12:20:55', '2026-11-29 12:20:55'),
(993, 'App\\Models\\Service', 44, 'service_eyebrow', 2328, 'Health & Safety', '2026-11-29 12:20:56', '2026-11-29 12:20:56'),
(994, 'App\\Models\\Service', 44, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/medication-health-monitoring-gallery-1.webp\",\"uploads/2026/11/services/gallery/medication-health-monitoring-gallery-2.webp\",\"uploads/2026/11/services/gallery/medication-health-monitoring-gallery-3.webp\"]', '2026-11-29 12:20:56', '2026-11-29 12:20:56'),
(995, 'App\\Models\\Service', 45, 'service_eyebrow', 2328, 'Complex Support', '2026-11-29 12:20:57', '2026-11-29 12:20:57'),
(996, 'App\\Models\\Service', 45, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/specialist-support-coordination-gallery-1.webp\",\"uploads/2026/11/services/gallery/specialist-support-coordination-gallery-2.webp\",\"uploads/2026/11/services/gallery/specialist-support-coordination-gallery-3.webp\"]', '2026-11-29 12:20:57', '2026-11-29 12:20:57'),
(997, 'App\\Models\\Service', 46, 'service_eyebrow', 2328, 'Safe Living Spaces', '2026-11-29 12:20:59', '2026-11-29 12:20:59'),
(998, 'App\\Models\\Service', 46, 'service_gallery', 2875, '[\"uploads/2026/11/services/gallery/home-safety-modification-support-gallery-1.webp\",\"uploads/2026/11/services/gallery/home-safety-modification-support-gallery-2.webp\",\"uploads/2026/11/services/gallery/home-safety-modification-support-gallery-3.webp\"]', '2026-11-29 12:20:59', '2026-11-29 12:20:59'),
(999, 'option', 0, 'inquiry_popup_heading', 2879, 'Let\'s build a brighter future together.', '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(1000, 'option', 0, 'inquiry_popup_description', 2880, 'Tell us about your support needs and our friendly team will get back to you shortly.', '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(1001, 'option', 0, 'inquiry_popup_form_title', 2881, 'Let\'s Connect', '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(1002, 'option', 0, 'inquiry_popup_form_subtitle', 2882, 'Share a few details and we\'ll take it from there.', '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(1003, 'option', 0, 'inquiry_popup_highlights', 2883, '[{\"title\":\"Quick response\",\"description\":\"We value your time and reply within 24h.\"},{\"title\":\"Tailored consultation\",\"description\":\"Guidance matched to your goals & routine.\"},{\"title\":\"No obligation\",\"description\":\"Just a friendly, confidential conversation.\"}]', '2026-11-29 13:51:40', '2026-11-29 13:51:40'),
(1008, 'App\\Models\\Page', 21, 'gallery_intro_eyebrow', 2887, 'Our Gallery', '2026-11-29 14:08:39', '2026-11-29 14:08:39'),
(1009, 'App\\Models\\Page', 21, 'gallery_intro_heading', 2888, 'Spaces & Moments That Feel Like Home', '2026-11-29 14:08:39', '2026-11-29 14:08:39'),
(1010, 'App\\Models\\Page', 21, 'gallery_intro_description', 2889, 'Explore our welcoming accommodation spaces, daily living support, and community environments across Melbourne.', '2026-11-29 14:08:39', '2026-11-29 14:08:39'),
(1011, 'App\\Models\\Page', 21, 'gallery_images', 2890, '[\"uploads\\/2026\\/11\\/services\\/gallery\\/accommodation-support-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/accommodation-support-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/accommodation-support-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/assistance-with-daily-life-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/assistance-with-daily-life-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/assistance-with-daily-life-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/cleaning-services-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/cleaning-services-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/cleaning-services-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/community-nursing-care-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/community-nursing-care-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/community-nursing-care-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/community-participation-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/community-participation-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/community-participation-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/deep-spring-cleaning-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/deep-spring-cleaning-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/deep-spring-cleaning-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/domestic-assistance-laundry-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/domestic-assistance-laundry-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/domestic-assistance-laundry-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/end-of-lease-cleaning-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/end-of-lease-cleaning-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/end-of-lease-cleaning-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/home-safety-modification-support-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/home-safety-modification-support-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/home-safety-modification-support-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/in-home-respite-care-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/in-home-respite-care-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/in-home-respite-care-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/life-skills-development-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/life-skills-development-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/life-skills-development-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/meal-preparation-nutrition-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/meal-preparation-nutrition-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/meal-preparation-nutrition-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/medication-health-monitoring-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/medication-health-monitoring-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/medication-health-monitoring-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/short-term-accommodation-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/short-term-accommodation-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/short-term-accommodation-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/specialist-support-coordination-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/specialist-support-coordination-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/specialist-support-coordination-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/support-coordination-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/support-coordination-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/support-coordination-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/supported-independent-living-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/supported-independent-living-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/supported-independent-living-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/transitional-housing-support-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/transitional-housing-support-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/transitional-housing-support-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/transport-travel-training-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/transport-travel-training-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/transport-travel-training-gallery-3.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/yard-garden-maintenance-gallery-1.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/yard-garden-maintenance-gallery-2.webp\",\"uploads\\/2026\\/11\\/services\\/gallery\\/yard-garden-maintenance-gallery-3.webp\"]', '2026-11-29 14:08:39', '2026-11-29 14:08:39'),
(1122, 'App\\Models\\Page', 20, 'thank_you_badge_text', 3067, 'Enquiry received', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1123, 'App\\Models\\Page', 20, 'thank_you_eyebrow', 3068, 'YOU\'RE ONE STEP CLOSER', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1124, 'App\\Models\\Page', 20, 'thank_you_heading', 3069, 'Thank you', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1125, 'App\\Models\\Page', 20, 'thank_you_heading_accent', 3070, 'A brighter future awaits.', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1126, 'App\\Models\\Page', 20, 'thank_you_description', 3071, 'Your enquiry has been received. Our team will be in touch to help with your next steps.', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1127, 'App\\Models\\Page', 20, 'thank_you_steps_title', 3072, 'What happens next', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1128, 'App\\Models\\Page', 20, 'thank_you_steps', 3073, '[{\"title\":\"1. Enquiry review\",\"description\":\"Our Melbourne team reviews your support needs and preferred services.\"},{\"title\":\"2. Personalised consultation\",\"description\":\"We arrange a friendly phone or in-home discussion at a time that suits you.\"},{\"title\":\"3. Tailored support plan\",\"description\":\"Your support services are thoughtfully matched and scheduled around your goals.\"}]', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1129, 'App\\Models\\Page', 20, 'thank_you_button_label', 3074, 'Explore Services', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1130, 'App\\Models\\Page', 20, 'thank_you_button_url', 3075, '/services', '2026-11-29 14:32:09', '2026-11-29 14:32:09'),
(1131, 'App\\Models\\Page', 20, 'thank_you_image', 3077, 'uploads/2026/11/welcome.webp', '2026-11-29 14:32:10', '2026-11-29 14:32:10'),
(1132, 'App\\Models\\Page', 20, 'thank_you_image_title', 3078, 'Sayo Bright Future Support', '2026-11-29 14:32:10', '2026-11-29 14:32:10'),
(1133, 'App\\Models\\Page', 20, 'thank_you_image_subtitle', 3079, 'Thoughtful accommodation support & trusted home care across Melbourne', '2026-11-29 14:32:10', '2026-11-29 14:32:10');

-- --------------------------------------------------------

--
-- Table structure for table `acf_options_pages`
--

DROP TABLE IF EXISTS `acf_options_pages`;
CREATE TABLE IF NOT EXISTS `acf_options_pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `acf_options_pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `acf_options_pages`
--

INSERT INTO `acf_options_pages` (`id`, `title`, `slug`, `menu_title`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(49, 'General Settings', 'general_settings', 'General Settings', 'Header branding, company information, social links, and default SEO settings.', 1, 1, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(50, 'SEO Settings', 'seo_settings', 'SEO Settings', 'Global search engine optimization and metadata configuration.', 1, 2, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(51, 'Function Settings', 'function_settings', 'Function Settings', 'Functional site integrations and behavioral toggles.', 1, 3, '2026-11-26 22:50:01', '2026-11-26 22:50:01'),
(56, 'Authentication', 'authentication', 'Authentication', 'Customize Login, Register, and Forgot Password screen copy and background imagery.', 1, 4, '2026-11-29 01:46:22', '2026-11-29 01:46:22');

-- --------------------------------------------------------

--
-- Table structure for table `blog_categories`
--

DROP TABLE IF EXISTS `blog_categories`;
CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `banner_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_categories_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `parent_id`, `banner_image`, `thumbnail_image`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Accommodation Support', 'accommodation-support', 'Guidance and support solutions for assisted and independent living accommodations.', NULL, '/assets/hero.jpg', '/assets/hero.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28'),
(2, 'Home Cleaning', 'home-cleaning', 'Professional domestic and specialized sanitization services for tidy living spaces.', NULL, '/assets/about.jpg', '/assets/about.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28'),
(3, 'Independent Living', 'independent-living', 'Skill-building, home routines, and independence empowerment for participants.', NULL, '/assets/home.jpg', '/assets/home.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28'),
(4, 'Service Guides', 'service-guides', 'Clear practical resources, planning advice, and helpful care directories.', NULL, '/assets/hero.jpg', '/assets/hero.jpg', 0, '2026-11-24 22:40:28', '2026-11-24 22:40:28'),
(5, 'Independent Housing', 'independent-housing', 'Specialized disability accommodation and housing options.', NULL, '/frontend/assets/images/hero.jpg', '/frontend/assets/images/hero.jpg', 0, '2026-11-29 04:29:01', '2026-11-29 04:29:01'),
(6, 'Social Activities', 'social-activities', NULL, NULL, NULL, NULL, 0, '2026-11-29 04:29:01', '2026-11-29 04:29:01');

-- --------------------------------------------------------

--
-- Table structure for table `blog_tags`
--

DROP TABLE IF EXISTS `blog_tags`;
CREATE TABLE IF NOT EXISTS `blog_tags` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_tags_slug_unique` (`slug`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_tags`
--

INSERT INTO `blog_tags` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Wellness 6B0Bf765Ef37D', 'wellness-6b0bf765ef37d', NULL, '2026-11-29 04:29:01', '2026-11-29 04:29:01'),
(2, 'Daily Routine', 'daily-routine', NULL, '2026-11-29 04:29:02', '2026-11-29 04:29:02'),
(3, 'Home', 'home', NULL, '2026-11-29 14:09:55', '2026-11-29 14:09:55'),
(4, 'Guide', 'guide', NULL, '2026-11-29 14:09:55', '2026-11-29 14:09:55'),
(5, 'Wellness 6B0C7F8Dd780A', 'wellness-6b0c7f8dd780a', NULL, '2026-11-29 14:09:57', '2026-11-29 14:09:57');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `uuid` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `question` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `sort_order` int NOT NULL DEFAULT '0',
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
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
) ENGINE=MyISAM AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `sort_order`, `status`, `is_trending`, `created_at`, `updated_at`, `deleted_at`, `author_id`, `categories`, `published_at`) VALUES
(5, 'Where are your services based?', 'We are based in Caroline Springs, Victoria, and provide accommodation support and cleaning services throughout the western suburbs of Melbourne.', 'general', 1, 'published', 0, '2026-11-24 22:43:47', '2026-11-29 14:10:01', NULL, NULL, NULL, NULL),
(6, 'How do I get started with accommodation support?', 'You can reach out through our contact form or phone us directly on 0402 933 561. We will arrange an initial discussion to understand your requirements, preferences, and how we can best support you.', 'accommodation', 2, 'published', 0, '2026-11-24 22:43:47', '2026-11-29 14:10:01', NULL, NULL, NULL, NULL),
(7, 'Are your cleaning products safe for sensitive individuals?', 'Yes. We choose gentle, effective cleaning supplies and can work with specific product preferences or allergies requested by participants or families.', 'cleaning', 3, 'published', 0, '2026-11-24 22:43:47', '2026-11-29 14:10:01', NULL, NULL, NULL, NULL),
(8, 'Can we customize our service schedule?', 'Absolutely. We offer flexible scheduling ranging from regular weekly or fortnightly visits to specialized periodic sessions suited to your routine.', 'general', 4, 'published', 0, '2026-11-24 22:43:47', '2026-11-29 14:10:01', NULL, NULL, NULL, NULL),
(100, 'How does pricing work? (Updated)', 'We offer transparent, NDIS-compliant pricing.', 'general', 0, 'published', 0, '2026-11-29 14:10:01', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(99, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 14:10:01', '2026-11-29 14:10:01', NULL, 350, '[\"general\"]', NULL),
(97, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 14:09:59', '2026-11-29 14:10:01', NULL, 345, '[\"general\", \"cleaning\"]', NULL),
(98, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 1, '2026-11-29 14:10:01', '2026-11-29 14:10:01', NULL, 350, '[\"general\"]', NULL),
(95, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 06:47:02', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(96, 'How does the test work? (Updated)', 'It tests FAQ ACF integration thoroughly and updates cleanly.', 'general', 0, 'published', 0, '2026-11-29 14:09:48', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(94, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 06:47:02', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(28, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 01:53:00', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(29, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 02:44:07', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(30, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 03:57:12', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(31, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 03:59:07', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(32, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:00:21', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(33, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:03:27', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(34, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:23:39', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(35, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 04:52:25', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(36, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:19:19', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(37, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:23:16', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(38, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:37:53', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(39, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-25 05:37:58', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(40, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-25 05:37:58', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(41, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-25 05:38:28', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(42, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-25 05:38:47', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(43, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-25 05:38:47', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(44, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-26 22:50:28', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(45, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-26 22:50:36', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(46, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-26 22:50:36', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(47, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-26 22:59:07', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(48, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-26 22:59:07', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(49, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-26 22:59:41', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(50, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-26 22:59:50', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(51, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-26 22:59:50', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(52, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:16:05', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(53, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:16:18', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(54, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:16:18', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(56, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:36:49', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(55, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:36:41', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(57, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:36:49', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(58, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:37:54', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(59, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:37:59', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(60, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:37:59', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(61, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:45:40', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(62, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:45:48', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(63, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:45:48', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(64, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 07:46:20', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(65, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 07:46:25', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(66, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 07:46:25', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(67, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-27 08:04:10', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(68, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-27 08:04:15', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(69, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-27 08:04:15', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(70, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 02:53:04', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(71, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 02:53:11', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(72, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 02:53:11', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(73, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 02:54:43', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(74, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 02:54:52', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(75, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 02:54:52', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(76, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 02:55:47', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(77, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 02:55:54', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(78, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 02:55:54', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(79, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 03:57:17', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(80, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 03:57:23', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(81, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 03:57:23', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(82, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 04:28:08', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(83, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 04:28:14', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(84, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 04:28:14', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(85, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 04:36:48', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(86, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 04:36:54', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(87, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 04:36:54', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(89, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 05:45:02', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(88, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 05:44:53', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(90, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 05:45:02', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(91, 'Can I select two categories?', 'Yes.', 'general', 1, 'published', 0, '2026-11-29 05:47:52', '2026-11-29 14:10:01', NULL, 1, '[\"general\", \"cleaning\"]', NULL),
(92, 'Trending Home FAQ?', 'Yes, shown on home.', 'general', 1, 'published', 0, '2026-11-29 05:47:59', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL),
(93, 'Non-Trending FAQ?', 'Hidden from home.', 'general', 1, 'published', 0, '2026-11-29 05:47:59', '2026-11-29 14:10:01', NULL, 1, '[\"general\"]', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `form_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Contact Form',
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `form_name`, `name`, `email`, `phone`, `service`, `message`, `status`, `ip_address`, `admin_notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-24 23:27:51', '2026-11-24 23:27:51', NULL),
(2, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:41:44', '2026-11-25 00:41:44', NULL),
(3, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:42:16', '2026-11-25 00:42:16', NULL),
(4, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:43:15', '2026-11-25 00:43:15', NULL),
(5, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:44:30', '2026-11-25 00:44:30', NULL),
(6, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:45:23', '2026-11-25 00:45:23', NULL),
(7, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 00:46:06', '2026-11-25 00:46:06', NULL),
(8, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 01:52:56', '2026-11-25 01:52:56', NULL),
(9, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 02:07:31', '2026-11-25 02:07:31', NULL),
(10, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 02:08:42', '2026-11-25 02:08:42', NULL),
(11, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 02:43:00', '2026-11-25 02:43:00', NULL),
(12, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 03:56:56', '2026-11-25 03:56:56', NULL),
(13, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 03:58:51', '2026-11-25 03:58:51', NULL),
(14, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 04:00:06', '2026-11-25 04:00:06', NULL),
(15, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-25 06:50:39', '2026-11-25 06:50:39', NULL),
(16, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-26 23:05:38', '2026-11-26 23:05:38', NULL),
(17, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-26 23:05:52', '2026-11-26 23:05:52', NULL),
(18, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-26 23:09:44', '2026-11-26 23:09:44', NULL),
(19, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:18:16', '2026-11-27 07:18:16', NULL),
(20, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:19:45', '2026-11-27 07:19:45', NULL),
(21, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:23:20', '2026-11-27 07:23:20', NULL),
(22, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:31:20', '2026-11-27 07:31:20', NULL),
(23, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:36:31', '2026-11-27 07:36:31', NULL),
(24, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:37:41', '2026-11-27 07:37:41', NULL),
(25, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:39:39', '2026-11-27 07:39:39', NULL),
(26, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:43:33', '2026-11-27 07:43:33', NULL),
(27, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:45:27', '2026-11-27 07:45:27', NULL),
(28, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:49:27', '2026-11-27 07:49:27', NULL),
(29, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 07:57:59', '2026-11-27 07:57:59', NULL),
(30, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-27 08:03:56', '2026-11-27 08:03:56', NULL),
(31, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 02:53:16', '2026-11-29 02:53:16', NULL),
(32, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 02:54:56', '2026-11-29 02:54:56', NULL),
(33, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 03:57:27', '2026-11-29 03:57:27', NULL),
(34, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 04:21:04', '2026-11-29 04:21:04', NULL),
(35, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 04:28:18', '2026-11-29 04:28:18', NULL),
(36, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 04:29:42', '2026-11-29 04:29:42', NULL),
(37, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 04:36:59', '2026-11-29 04:36:59', NULL),
(38, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 04:58:01', '2026-11-29 04:58:01', NULL),
(39, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 04:59:18', '2026-11-29 04:59:18', NULL),
(40, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 05:00:33', '2026-11-29 05:00:33', NULL),
(41, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 06:10:02', '2026-11-29 06:10:02', NULL),
(42, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 06:38:54', '2026-11-29 06:38:54', NULL),
(43, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 06:52:22', '2026-11-29 06:52:22', NULL),
(44, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 07:09:08', '2026-11-29 07:09:08', NULL),
(45, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 07:14:08', '2026-11-29 07:14:08', NULL),
(46, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 07:39:45', '2026-11-29 07:39:45', NULL),
(47, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 07:54:03', '2026-11-29 07:54:03', NULL),
(48, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:03:50', '2026-11-29 08:03:50', NULL),
(49, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:07:50', '2026-11-29 08:07:50', NULL),
(50, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:11:33', '2026-11-29 08:11:33', NULL),
(51, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:23:22', '2026-11-29 08:23:22', NULL),
(52, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:29:00', '2026-11-29 08:29:00', NULL),
(53, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:31:30', '2026-11-29 08:31:30', NULL),
(54, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:43:57', '2026-11-29 08:43:57', NULL),
(55, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:48:27', '2026-11-29 08:48:27', NULL),
(56, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 08:55:56', '2026-11-29 08:55:56', NULL),
(57, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:05:01', '2026-11-29 09:05:01', NULL),
(58, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:10:45', '2026-11-29 09:10:45', NULL),
(59, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:14:01', '2026-11-29 09:14:01', NULL),
(60, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:17:36', '2026-11-29 09:17:36', NULL),
(61, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:19:21', '2026-11-29 09:19:21', NULL),
(62, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:24:50', '2026-11-29 09:24:50', NULL),
(63, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:30:44', '2026-11-29 09:30:44', NULL),
(64, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:40:51', '2026-11-29 09:40:51', NULL),
(65, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:43:18', '2026-11-29 09:43:18', NULL),
(66, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:47:03', '2026-11-29 09:47:03', NULL),
(67, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 09:50:13', '2026-11-29 09:50:13', NULL),
(68, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 10:03:52', '2026-11-29 10:03:52', NULL),
(69, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 10:07:05', '2026-11-29 10:07:05', NULL),
(70, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 10:15:14', '2026-11-29 10:15:14', NULL),
(71, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 10:27:01', '2026-11-29 10:27:01', NULL),
(72, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 10:39:34', '2026-11-29 10:39:34', NULL),
(73, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 10:48:11', '2026-11-29 10:48:11', NULL),
(74, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 10:52:32', '2026-11-29 10:52:32', NULL),
(75, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 11:11:57', '2026-11-29 11:11:57', NULL),
(76, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 11:17:35', '2026-11-29 11:17:35', NULL),
(77, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 11:38:27', '2026-11-29 11:38:27', NULL),
(78, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 11:41:38', '2026-11-29 11:41:38', NULL),
(79, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 11:42:51', '2026-11-29 11:42:51', NULL),
(80, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 12:04:23', '2026-11-29 12:04:23', NULL),
(81, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 12:09:31', '2026-11-29 12:09:31', NULL),
(82, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 12:21:20', '2026-11-29 12:21:20', NULL),
(83, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 12:50:22', '2026-11-29 12:50:22', NULL),
(84, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 12:54:40', '2026-11-29 12:54:40', NULL),
(85, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 12:59:20', '2026-11-29 12:59:20', NULL),
(86, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 13:07:46', '2026-11-29 13:07:46', NULL),
(87, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 13:12:07', '2026-11-29 13:12:07', NULL),
(88, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 13:34:02', '2026-11-29 13:34:02', NULL),
(89, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 13:45:06', '2026-11-29 13:45:06', NULL),
(90, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 13:53:08', '2026-11-29 13:53:08', NULL),
(91, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 13:56:59', '2026-11-29 13:56:59', NULL),
(92, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 13:58:25', '2026-11-29 13:58:25', NULL),
(93, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:07:53', '2026-11-29 14:07:53', NULL),
(94, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:09:58', '2026-11-29 14:09:58', NULL),
(95, 'Contact Form', 'Rajibul Seikh', 'rajibul@eclicksoftwares.in', '07431097594', 'home-safety-modification-support', 'test', 'new', '::1', NULL, '2026-11-29 14:11:56', '2026-11-29 14:11:56', NULL),
(96, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:13:38', '2026-11-29 14:13:38', NULL),
(97, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:14:34', '2026-11-29 14:14:34', NULL),
(98, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:16:41', '2026-11-29 14:16:41', NULL),
(99, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:22:18', '2026-11-29 14:22:18', NULL),
(100, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:28:49', '2026-11-29 14:28:49', NULL),
(101, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:31:03', '2026-11-29 14:31:03', NULL),
(102, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:33:17', '2026-11-29 14:33:17', NULL),
(103, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:37:40', '2026-11-29 14:37:40', NULL),
(104, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:41:04', '2026-11-29 14:41:04', NULL),
(105, 'Contact Form', 'Jane Smith', 'jane.smith@example.com', '0412 345 678', 'accommodation', 'Looking for accommodation support for my sister in Caroline Springs.', 'new', '127.0.0.1', NULL, '2026-11-29 14:44:06', '2026-11-29 14:44:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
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
  `filename` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `disk` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `mime_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` bigint UNSIGNED NOT NULL,
  `dimensions` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alt_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=187 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `filename`, `original_name`, `title`, `path`, `disk`, `mime_type`, `size`, `dimensions`, `alt_text`, `caption`, `user_id`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'sayo.svg', 'sayo.svg', 'Sayo logo and site icon', 'uploads/2026/11/sayo.svg', 'public', 'image/svg+xml', 1024, '48x48', 'Sayo Bright Future Support brand mark', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-29 06:37:45'),
(2, 'hero.webp', 'hero.jpg', 'Hero Banner Photo', 'uploads/2026/11/hero.webp', 'public', 'image/webp', 26380, '900x600', 'Bright living room', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-29 06:52:17'),
(3, 'welcome.webp', 'welcome.jpg', 'Welcome Living Room', 'uploads/2026/11/welcome.webp', 'public', 'image/webp', 25322, '600x900', 'Two women smiling together on a living room sofa', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-29 06:52:17'),
(4, 'detail.webp', 'detail.jpg', 'Detail Sofa & Leafy Plants', 'uploads/2026/11/detail.webp', 'public', 'image/webp', 46544, '600x900', 'A sunlit sofa with cushions beside leafy plants', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-29 06:52:17'),
(5, 'approach.jpg', 'approach.jpg', 'Support Care Interaction', 'uploads/2026/11/approach.jpg', 'public', 'image/jpeg', 165400, '900x600', 'A support worker offers a steadying hand to a woman at home', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-29 06:37:44'),
(6, 'comfort.webp', 'comfort.jpg', 'Comfort Living Space', 'uploads/2026/11/comfort.webp', 'public', 'image/webp', 47968, '900x600', 'Sunlight falls across a sofa beside a window overlooking Melbourne', NULL, 1, NULL, '2026-11-24 22:45:00', '2026-11-29 06:52:17'),
(90, 'cleaning-services-gallery-2.webp', 'cleaning-services-gallery-2.webp', 'Cleaning Services Gallery Image 2', 'uploads/2026/11/services/gallery/cleaning-services-gallery-2.webp', 'public', 'image/webp', 47274, '1000x750', 'Cleaning Services Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:33', '2026-11-29 12:20:33'),
(89, 'cleaning-services-gallery-1.webp', 'cleaning-services-gallery-1.webp', 'Cleaning Services Gallery Image 1', 'uploads/2026/11/services/gallery/cleaning-services-gallery-1.webp', 'public', 'image/webp', 62990, '1000x750', 'Cleaning Services Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:33', '2026-11-29 12:20:33'),
(10, 'cleaning.webp', 'cleaning.jpg', 'Home Cleaning', 'uploads/2026/11/cleaning.webp', 'public', 'image/webp', 39034, '900x600', 'A woman wipes a kitchen counter', NULL, NULL, NULL, '2026-11-25 03:56:00', '2026-11-29 06:52:16'),
(11, 'cropped-welcome-1795753202.webp', 'cropped-welcome.jpg', 'Welcome Living Room (Cropped)', 'uploads/2026/11/cropped-welcome-1795753202.webp', 'public', 'image/webp', 65482, '640x960', 'Two women smiling together on a living room sofa', NULL, 1, NULL, '2026-11-26 22:50:02', '2026-11-29 06:25:35'),
(12, 'approach-HPvs9TVu3CzJ.webp', 'approach.jpg', 'approach', 'uploads/2026/11/approach-HPvs9TVu3CzJ.webp', 'public', 'image/webp', 51132, '1000x667', 'approach', NULL, 1, NULL, '2026-11-27 07:12:01', '2026-11-29 06:25:35'),
(70, 'accommodation.webp', 'accommodation.jpg', 'Accommodation Support', 'uploads/2026/11/accommodation.webp', 'public', 'image/webp', 54420, '900x600', 'Accommodation Support', NULL, 1, NULL, '2026-11-29 06:37:45', '2026-11-29 06:52:16'),
(71, 'hero.jpg', 'hero.jpg', NULL, 'uploads/2026/11/hero.webp', 'public', 'image/jpeg', 12345, NULL, 'Bright living room', NULL, NULL, NULL, '2026-11-29 06:46:50', '2026-11-29 06:46:50'),
(72, 'page-about-banner.webp', 'page-about-banner.webp', 'About Us Page Banner (1920x480)', 'uploads/2026/11/banners/page-about-banner.webp', 'public', 'image/webp', 20832, '1920x480', 'About Us Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:12', '2026-11-29 12:20:12'),
(73, 'page-our-approach-banner.webp', 'page-our-approach-banner.webp', 'Our Approach Page Banner (1920x480)', 'uploads/2026/11/banners/page-our-approach-banner.webp', 'public', 'image/webp', 49294, '1920x480', 'Our Approach Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:13', '2026-11-29 12:20:13'),
(88, 'cleaning-services-banner.webp', 'cleaning-services-banner.webp', 'Cleaning Services Banner (1920x480)', 'uploads/2026/11/services/banners/cleaning-services-banner.webp', 'public', 'image/webp', 2548, '1920x480', 'Cleaning Services Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:33', '2026-11-29 12:20:33'),
(87, 'cleaning-services-thumb.webp', 'cleaning-services-thumb.webp', 'Cleaning Services Thumbnail', 'uploads/2026/11/services/thumbs/cleaning-services-thumb.webp', 'public', 'image/webp', 23552, '800x600', 'Cleaning Services Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:32', '2026-11-29 12:20:32'),
(86, 'accommodation-support-gallery-3.webp', 'accommodation-support-gallery-3.webp', 'Accommodation Support Gallery Image 3', 'uploads/2026/11/services/gallery/accommodation-support-gallery-3.webp', 'public', 'image/webp', 20152, '1000x750', 'Accommodation Support Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:32', '2026-11-29 12:20:32'),
(85, 'accommodation-support-gallery-2.webp', 'accommodation-support-gallery-2.webp', 'Accommodation Support Gallery Image 2', 'uploads/2026/11/services/gallery/accommodation-support-gallery-2.webp', 'public', 'image/webp', 35124, '1000x750', 'Accommodation Support Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:32', '2026-11-29 12:20:32'),
(84, 'accommodation-support-gallery-1.webp', 'accommodation-support-gallery-1.webp', 'Accommodation Support Gallery Image 1', 'uploads/2026/11/services/gallery/accommodation-support-gallery-1.webp', 'public', 'image/webp', 48446, '1000x750', 'Accommodation Support Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:31', '2026-11-29 12:20:31'),
(83, 'accommodation-support-banner.webp', 'accommodation-support-banner.webp', 'Accommodation Support Banner (1920x480)', 'uploads/2026/11/services/banners/accommodation-support-banner.webp', 'public', 'image/webp', 54948, '1920x480', 'Accommodation Support Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:31', '2026-11-29 12:20:31'),
(82, 'accommodation-support-thumb.webp', 'accommodation-support-thumb.webp', 'Accommodation Support Thumbnail', 'uploads/2026/11/services/thumbs/accommodation-support-thumb.webp', 'public', 'image/webp', 30668, '800x600', 'Accommodation Support Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:31', '2026-11-29 12:20:31'),
(81, 'common-default-banner.webp', 'common-default-banner.webp', 'Default Inner Page Banner (1920x480)', 'uploads/2026/11/banners/common-default-banner.webp', 'public', 'image/webp', 56686, '1920x480', 'Default Inner Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:15', '2026-11-29 12:20:15'),
(80, 'page-thank-you-banner.webp', 'page-thank-you-banner.webp', 'Thank You for Reaching Out Page Banner (1920x480)', 'uploads/2026/11/banners/page-thank-you-banner.webp', 'public', 'image/webp', 12262, '1920x480', 'Thank You for Reaching Out Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:15', '2026-11-29 12:20:15'),
(79, 'page-services-banner.webp', 'page-services-banner.webp', 'Our Services Page Banner (1920x480)', 'uploads/2026/11/banners/page-services-banner.webp', 'public', 'image/webp', 21892, '1920x480', 'Our Services Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:15', '2026-11-29 12:20:15'),
(78, 'page-disclaimer-banner.webp', 'page-disclaimer-banner.webp', 'Disclaimer Page Banner (1920x480)', 'uploads/2026/11/banners/page-disclaimer-banner.webp', 'public', 'image/webp', 22550, '1920x480', 'Disclaimer Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:14', '2026-11-29 12:20:14'),
(77, 'page-terms-and-conditions-banner.webp', 'page-terms-and-conditions-banner.webp', 'Terms & Conditions Page Banner (1920x480)', 'uploads/2026/11/banners/page-terms-and-conditions-banner.webp', 'public', 'image/webp', 30896, '1920x480', 'Terms & Conditions Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:14', '2026-11-29 12:20:14'),
(76, 'page-privacy-banner.webp', 'page-privacy-banner.webp', 'Privacy Policy Page Banner (1920x480)', 'uploads/2026/11/banners/page-privacy-banner.webp', 'public', 'image/webp', 33776, '1920x480', 'Privacy Policy Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:14', '2026-11-29 12:20:14'),
(75, 'page-contact-banner.webp', 'page-contact-banner.webp', 'Contact Page Banner (1920x480)', 'uploads/2026/11/banners/page-contact-banner.webp', 'public', 'image/webp', 47728, '1920x480', 'Contact Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:13', '2026-11-29 12:20:13'),
(74, 'page-faqs-banner.webp', 'page-faqs-banner.webp', 'FAQs Page Banner (1920x480)', 'uploads/2026/11/banners/page-faqs-banner.webp', 'public', 'image/webp', 47018, '1920x480', 'FAQs Page Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:13', '2026-11-29 12:20:13'),
(91, 'cleaning-services-gallery-3.webp', 'cleaning-services-gallery-3.webp', 'Cleaning Services Gallery Image 3', 'uploads/2026/11/services/gallery/cleaning-services-gallery-3.webp', 'public', 'image/webp', 57170, '1000x750', 'Cleaning Services Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:33', '2026-11-29 12:20:33'),
(92, 'short-term-accommodation-thumb.webp', 'short-term-accommodation-thumb.webp', 'Short-Term Accommodation Thumbnail', 'uploads/2026/11/services/thumbs/short-term-accommodation-thumb.webp', 'public', 'image/webp', 21642, '800x600', 'Short-Term Accommodation Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:34', '2026-11-29 12:20:34'),
(93, 'short-term-accommodation-banner.webp', 'short-term-accommodation-banner.webp', 'Short-Term Accommodation Banner (1920x480)', 'uploads/2026/11/services/banners/short-term-accommodation-banner.webp', 'public', 'image/webp', 25504, '1920x480', 'Short-Term Accommodation Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:34', '2026-11-29 12:20:34'),
(94, 'short-term-accommodation-gallery-1.webp', 'short-term-accommodation-gallery-1.webp', 'Short-Term Accommodation Gallery Image 1', 'uploads/2026/11/services/gallery/short-term-accommodation-gallery-1.webp', 'public', 'image/webp', 40594, '1000x750', 'Short-Term Accommodation Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:34', '2026-11-29 12:20:34'),
(95, 'short-term-accommodation-gallery-2.webp', 'short-term-accommodation-gallery-2.webp', 'Short-Term Accommodation Gallery Image 2', 'uploads/2026/11/services/gallery/short-term-accommodation-gallery-2.webp', 'public', 'image/webp', 33008, '1000x750', 'Short-Term Accommodation Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:35', '2026-11-29 12:20:35'),
(96, 'short-term-accommodation-gallery-3.webp', 'short-term-accommodation-gallery-3.webp', 'Short-Term Accommodation Gallery Image 3', 'uploads/2026/11/services/gallery/short-term-accommodation-gallery-3.webp', 'public', 'image/webp', 24888, '1000x750', 'Short-Term Accommodation Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:35', '2026-11-29 12:20:35'),
(97, 'supported-independent-living-thumb.webp', 'supported-independent-living-thumb.webp', 'Supported Independent Living Thumbnail', 'uploads/2026/11/services/thumbs/supported-independent-living-thumb.webp', 'public', 'image/webp', 47416, '800x600', 'Supported Independent Living Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:35', '2026-11-29 12:20:35'),
(98, 'supported-independent-living-banner.webp', 'supported-independent-living-banner.webp', 'Supported Independent Living Banner (1920x480)', 'uploads/2026/11/services/banners/supported-independent-living-banner.webp', 'public', 'image/webp', 42230, '1920x480', 'Supported Independent Living Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:36', '2026-11-29 12:20:36'),
(99, 'supported-independent-living-gallery-1.webp', 'supported-independent-living-gallery-1.webp', 'Supported Independent Living Gallery Image 1', 'uploads/2026/11/services/gallery/supported-independent-living-gallery-1.webp', 'public', 'image/webp', 55892, '1000x750', 'Supported Independent Living Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:36', '2026-11-29 12:20:36'),
(100, 'supported-independent-living-gallery-2.webp', 'supported-independent-living-gallery-2.webp', 'Supported Independent Living Gallery Image 2', 'uploads/2026/11/services/gallery/supported-independent-living-gallery-2.webp', 'public', 'image/webp', 26796, '1000x750', 'Supported Independent Living Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:36', '2026-11-29 12:20:36'),
(101, 'supported-independent-living-gallery-3.webp', 'supported-independent-living-gallery-3.webp', 'Supported Independent Living Gallery Image 3', 'uploads/2026/11/services/gallery/supported-independent-living-gallery-3.webp', 'public', 'image/webp', 32894, '1000x750', 'Supported Independent Living Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:36', '2026-11-29 12:20:36'),
(102, 'deep-spring-cleaning-thumb.webp', 'deep-spring-cleaning-thumb.webp', 'Deep & Spring Cleaning Thumbnail', 'uploads/2026/11/services/thumbs/deep-spring-cleaning-thumb.webp', 'public', 'image/webp', 28234, '800x600', 'Deep & Spring Cleaning Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:37', '2026-11-29 12:20:37'),
(103, 'deep-spring-cleaning-banner.webp', 'deep-spring-cleaning-banner.webp', 'Deep & Spring Cleaning Banner (1920x480)', 'uploads/2026/11/services/banners/deep-spring-cleaning-banner.webp', 'public', 'image/webp', 35142, '1920x480', 'Deep & Spring Cleaning Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:37', '2026-11-29 12:20:37'),
(104, 'deep-spring-cleaning-gallery-1.webp', 'deep-spring-cleaning-gallery-1.webp', 'Deep & Spring Cleaning Gallery Image 1', 'uploads/2026/11/services/gallery/deep-spring-cleaning-gallery-1.webp', 'public', 'image/webp', 27406, '1000x750', 'Deep & Spring Cleaning Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:37', '2026-11-29 12:20:37'),
(105, 'deep-spring-cleaning-gallery-2.webp', 'deep-spring-cleaning-gallery-2.webp', 'Deep & Spring Cleaning Gallery Image 2', 'uploads/2026/11/services/gallery/deep-spring-cleaning-gallery-2.webp', 'public', 'image/webp', 58864, '1000x750', 'Deep & Spring Cleaning Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:38', '2026-11-29 12:20:38'),
(106, 'deep-spring-cleaning-gallery-3.webp', 'deep-spring-cleaning-gallery-3.webp', 'Deep & Spring Cleaning Gallery Image 3', 'uploads/2026/11/services/gallery/deep-spring-cleaning-gallery-3.webp', 'public', 'image/webp', 43748, '1000x750', 'Deep & Spring Cleaning Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:38', '2026-11-29 12:20:38'),
(107, 'end-of-lease-cleaning-thumb.webp', 'end-of-lease-cleaning-thumb.webp', 'End of Lease Cleaning Thumbnail', 'uploads/2026/11/services/thumbs/end-of-lease-cleaning-thumb.webp', 'public', 'image/webp', 38910, '800x600', 'End of Lease Cleaning Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:38', '2026-11-29 12:20:38'),
(108, 'end-of-lease-cleaning-banner.webp', 'end-of-lease-cleaning-banner.webp', 'End of Lease Cleaning Banner (1920x480)', 'uploads/2026/11/services/banners/end-of-lease-cleaning-banner.webp', 'public', 'image/webp', 35782, '1920x480', 'End of Lease Cleaning Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:39', '2026-11-29 12:20:39'),
(109, 'end-of-lease-cleaning-gallery-1.webp', 'end-of-lease-cleaning-gallery-1.webp', 'End of Lease Cleaning Gallery Image 1', 'uploads/2026/11/services/gallery/end-of-lease-cleaning-gallery-1.webp', 'public', 'image/webp', 32402, '1000x750', 'End of Lease Cleaning Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:39', '2026-11-29 12:20:39'),
(110, 'end-of-lease-cleaning-gallery-2.webp', 'end-of-lease-cleaning-gallery-2.webp', 'End of Lease Cleaning Gallery Image 2', 'uploads/2026/11/services/gallery/end-of-lease-cleaning-gallery-2.webp', 'public', 'image/webp', 31066, '1000x750', 'End of Lease Cleaning Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:39', '2026-11-29 12:20:39'),
(111, 'end-of-lease-cleaning-gallery-3.webp', 'end-of-lease-cleaning-gallery-3.webp', 'End of Lease Cleaning Gallery Image 3', 'uploads/2026/11/services/gallery/end-of-lease-cleaning-gallery-3.webp', 'public', 'image/webp', 29512, '1000x750', 'End of Lease Cleaning Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:39', '2026-11-29 12:20:39'),
(112, 'assistance-with-daily-life-thumb.webp', 'assistance-with-daily-life-thumb.webp', 'Assistance with Daily Life Thumbnail', 'uploads/2026/11/services/thumbs/assistance-with-daily-life-thumb.webp', 'public', 'image/webp', 17100, '800x600', 'Assistance with Daily Life Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:40', '2026-11-29 12:20:40'),
(113, 'assistance-with-daily-life-banner.webp', 'assistance-with-daily-life-banner.webp', 'Assistance with Daily Life Banner (1920x480)', 'uploads/2026/11/services/banners/assistance-with-daily-life-banner.webp', 'public', 'image/webp', 53698, '1920x480', 'Assistance with Daily Life Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:40', '2026-11-29 12:20:40'),
(114, 'assistance-with-daily-life-gallery-1.webp', 'assistance-with-daily-life-gallery-1.webp', 'Assistance with Daily Life Gallery Image 1', 'uploads/2026/11/services/gallery/assistance-with-daily-life-gallery-1.webp', 'public', 'image/webp', 37530, '1000x750', 'Assistance with Daily Life Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:40', '2026-11-29 12:20:40'),
(115, 'assistance-with-daily-life-gallery-2.webp', 'assistance-with-daily-life-gallery-2.webp', 'Assistance with Daily Life Gallery Image 2', 'uploads/2026/11/services/gallery/assistance-with-daily-life-gallery-2.webp', 'public', 'image/webp', 54104, '1000x750', 'Assistance with Daily Life Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:40', '2026-11-29 12:20:40'),
(116, 'assistance-with-daily-life-gallery-3.webp', 'assistance-with-daily-life-gallery-3.webp', 'Assistance with Daily Life Gallery Image 3', 'uploads/2026/11/services/gallery/assistance-with-daily-life-gallery-3.webp', 'public', 'image/webp', 47158, '1000x750', 'Assistance with Daily Life Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:41', '2026-11-29 12:20:41'),
(117, 'community-participation-thumb.webp', 'community-participation-thumb.webp', 'Community Participation Thumbnail', 'uploads/2026/11/services/thumbs/community-participation-thumb.webp', 'public', 'image/webp', 25378, '800x600', 'Community Participation Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:41', '2026-11-29 12:20:41'),
(118, 'community-participation-banner.webp', 'community-participation-banner.webp', 'Community Participation Banner (1920x480)', 'uploads/2026/11/services/banners/community-participation-banner.webp', 'public', 'image/webp', 15306, '1920x480', 'Community Participation Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:41', '2026-11-29 12:20:41'),
(119, 'community-participation-gallery-1.webp', 'community-participation-gallery-1.webp', 'Community Participation Gallery Image 1', 'uploads/2026/11/services/gallery/community-participation-gallery-1.webp', 'public', 'image/webp', 31832, '1000x750', 'Community Participation Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:41', '2026-11-29 12:20:41'),
(120, 'community-participation-gallery-2.webp', 'community-participation-gallery-2.webp', 'Community Participation Gallery Image 2', 'uploads/2026/11/services/gallery/community-participation-gallery-2.webp', 'public', 'image/webp', 19990, '1000x750', 'Community Participation Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:42', '2026-11-29 12:20:42'),
(121, 'community-participation-gallery-3.webp', 'community-participation-gallery-3.webp', 'Community Participation Gallery Image 3', 'uploads/2026/11/services/gallery/community-participation-gallery-3.webp', 'public', 'image/webp', 59746, '1000x750', 'Community Participation Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:42', '2026-11-29 12:20:42'),
(122, 'support-coordination-thumb.webp', 'support-coordination-thumb.webp', 'Support Coordination Thumbnail', 'uploads/2026/11/services/thumbs/support-coordination-thumb.webp', 'public', 'image/webp', 32044, '800x600', 'Support Coordination Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:42', '2026-11-29 12:20:42'),
(123, 'support-coordination-banner.webp', 'support-coordination-banner.webp', 'Support Coordination Banner (1920x480)', 'uploads/2026/11/services/banners/support-coordination-banner.webp', 'public', 'image/webp', 54656, '1920x480', 'Support Coordination Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:42', '2026-11-29 12:20:42'),
(124, 'support-coordination-gallery-1.webp', 'support-coordination-gallery-1.webp', 'Support Coordination Gallery Image 1', 'uploads/2026/11/services/gallery/support-coordination-gallery-1.webp', 'public', 'image/webp', 29214, '1000x750', 'Support Coordination Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:43', '2026-11-29 12:20:43'),
(125, 'support-coordination-gallery-2.webp', 'support-coordination-gallery-2.webp', 'Support Coordination Gallery Image 2', 'uploads/2026/11/services/gallery/support-coordination-gallery-2.webp', 'public', 'image/webp', 41004, '1000x750', 'Support Coordination Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:43', '2026-11-29 12:20:43'),
(126, 'support-coordination-gallery-3.webp', 'support-coordination-gallery-3.webp', 'Support Coordination Gallery Image 3', 'uploads/2026/11/services/gallery/support-coordination-gallery-3.webp', 'public', 'image/webp', 36968, '1000x750', 'Support Coordination Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:44', '2026-11-29 12:20:44'),
(127, 'community-nursing-care-thumb.webp', 'community-nursing-care-thumb.webp', 'Community Nursing Care Thumbnail', 'uploads/2026/11/services/thumbs/community-nursing-care-thumb.webp', 'public', 'image/webp', 25096, '800x600', 'Community Nursing Care Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:44', '2026-11-29 12:20:44'),
(128, 'community-nursing-care-banner.webp', 'community-nursing-care-banner.webp', 'Community Nursing Care Banner (1920x480)', 'uploads/2026/11/services/banners/community-nursing-care-banner.webp', 'public', 'image/webp', 24888, '1920x480', 'Community Nursing Care Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:44', '2026-11-29 12:20:44'),
(129, 'community-nursing-care-gallery-1.webp', 'community-nursing-care-gallery-1.webp', 'Community Nursing Care Gallery Image 1', 'uploads/2026/11/services/gallery/community-nursing-care-gallery-1.webp', 'public', 'image/webp', 63626, '1000x750', 'Community Nursing Care Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:45', '2026-11-29 12:20:45'),
(130, 'community-nursing-care-gallery-2.webp', 'community-nursing-care-gallery-2.webp', 'Community Nursing Care Gallery Image 2', 'uploads/2026/11/services/gallery/community-nursing-care-gallery-2.webp', 'public', 'image/webp', 43960, '1000x750', 'Community Nursing Care Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:45', '2026-11-29 12:20:45'),
(131, 'community-nursing-care-gallery-3.webp', 'community-nursing-care-gallery-3.webp', 'Community Nursing Care Gallery Image 3', 'uploads/2026/11/services/gallery/community-nursing-care-gallery-3.webp', 'public', 'image/webp', 55378, '1000x750', 'Community Nursing Care Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:45', '2026-11-29 12:20:45'),
(132, 'transport-travel-training-thumb.webp', 'transport-travel-training-thumb.webp', 'Transport & Travel Training Thumbnail', 'uploads/2026/11/services/thumbs/transport-travel-training-thumb.webp', 'public', 'image/webp', 19020, '800x600', 'Transport & Travel Training Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:46', '2026-11-29 12:20:46'),
(133, 'transport-travel-training-banner.webp', 'transport-travel-training-banner.webp', 'Transport & Travel Training Banner (1920x480)', 'uploads/2026/11/services/banners/transport-travel-training-banner.webp', 'public', 'image/webp', 31058, '1920x480', 'Transport & Travel Training Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:46', '2026-11-29 12:20:46'),
(134, 'transport-travel-training-gallery-1.webp', 'transport-travel-training-gallery-1.webp', 'Transport & Travel Training Gallery Image 1', 'uploads/2026/11/services/gallery/transport-travel-training-gallery-1.webp', 'public', 'image/webp', 39016, '1000x750', 'Transport & Travel Training Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:46', '2026-11-29 12:20:46'),
(135, 'transport-travel-training-gallery-2.webp', 'transport-travel-training-gallery-2.webp', 'Transport & Travel Training Gallery Image 2', 'uploads/2026/11/services/gallery/transport-travel-training-gallery-2.webp', 'public', 'image/webp', 33574, '1000x750', 'Transport & Travel Training Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:46', '2026-11-29 12:20:46'),
(136, 'transport-travel-training-gallery-3.webp', 'transport-travel-training-gallery-3.webp', 'Transport & Travel Training Gallery Image 3', 'uploads/2026/11/services/gallery/transport-travel-training-gallery-3.webp', 'public', 'image/webp', 25492, '1000x750', 'Transport & Travel Training Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:47', '2026-11-29 12:20:47'),
(137, 'domestic-assistance-laundry-thumb.webp', 'domestic-assistance-laundry-thumb.webp', 'Domestic Assistance & Laundry Thumbnail', 'uploads/2026/11/services/thumbs/domestic-assistance-laundry-thumb.webp', 'public', 'image/webp', 46666, '800x600', 'Domestic Assistance & Laundry Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:47', '2026-11-29 12:20:47'),
(138, 'domestic-assistance-laundry-banner.webp', 'domestic-assistance-laundry-banner.webp', 'Domestic Assistance & Laundry Banner (1920x480)', 'uploads/2026/11/services/banners/domestic-assistance-laundry-banner.webp', 'public', 'image/webp', 45600, '1920x480', 'Domestic Assistance & Laundry Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:47', '2026-11-29 12:20:47'),
(139, 'domestic-assistance-laundry-gallery-1.webp', 'domestic-assistance-laundry-gallery-1.webp', 'Domestic Assistance & Laundry Gallery Image 1', 'uploads/2026/11/services/gallery/domestic-assistance-laundry-gallery-1.webp', 'public', 'image/webp', 49972, '1000x750', 'Domestic Assistance & Laundry Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:48', '2026-11-29 12:20:48'),
(140, 'domestic-assistance-laundry-gallery-2.webp', 'domestic-assistance-laundry-gallery-2.webp', 'Domestic Assistance & Laundry Gallery Image 2', 'uploads/2026/11/services/gallery/domestic-assistance-laundry-gallery-2.webp', 'public', 'image/webp', 34782, '1000x750', 'Domestic Assistance & Laundry Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:48', '2026-11-29 12:20:48'),
(141, 'domestic-assistance-laundry-gallery-3.webp', 'domestic-assistance-laundry-gallery-3.webp', 'Domestic Assistance & Laundry Gallery Image 3', 'uploads/2026/11/services/gallery/domestic-assistance-laundry-gallery-3.webp', 'public', 'image/webp', 42396, '1000x750', 'Domestic Assistance & Laundry Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:48', '2026-11-29 12:20:48'),
(142, 'life-skills-development-thumb.webp', 'life-skills-development-thumb.webp', 'Life Skills Development Thumbnail', 'uploads/2026/11/services/thumbs/life-skills-development-thumb.webp', 'public', 'image/webp', 22308, '800x600', 'Life Skills Development Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:48', '2026-11-29 12:20:48'),
(143, 'life-skills-development-banner.webp', 'life-skills-development-banner.webp', 'Life Skills Development Banner (1920x480)', 'uploads/2026/11/services/banners/life-skills-development-banner.webp', 'public', 'image/webp', 19998, '1920x480', 'Life Skills Development Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:49', '2026-11-29 12:20:49'),
(144, 'life-skills-development-gallery-1.webp', 'life-skills-development-gallery-1.webp', 'Life Skills Development Gallery Image 1', 'uploads/2026/11/services/gallery/life-skills-development-gallery-1.webp', 'public', 'image/webp', 22304, '1000x750', 'Life Skills Development Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:49', '2026-11-29 12:20:49'),
(145, 'life-skills-development-gallery-2.webp', 'life-skills-development-gallery-2.webp', 'Life Skills Development Gallery Image 2', 'uploads/2026/11/services/gallery/life-skills-development-gallery-2.webp', 'public', 'image/webp', 62108, '1000x750', 'Life Skills Development Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:49', '2026-11-29 12:20:49'),
(146, 'life-skills-development-gallery-3.webp', 'life-skills-development-gallery-3.webp', 'Life Skills Development Gallery Image 3', 'uploads/2026/11/services/gallery/life-skills-development-gallery-3.webp', 'public', 'image/webp', 39592, '1000x750', 'Life Skills Development Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:49', '2026-11-29 12:20:49'),
(147, 'yard-garden-maintenance-thumb.webp', 'yard-garden-maintenance-thumb.webp', 'Yard & Garden Maintenance Thumbnail', 'uploads/2026/11/services/thumbs/yard-garden-maintenance-thumb.webp', 'public', 'image/webp', 37968, '800x600', 'Yard & Garden Maintenance Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:50', '2026-11-29 12:20:50'),
(148, 'yard-garden-maintenance-banner.webp', 'yard-garden-maintenance-banner.webp', 'Yard & Garden Maintenance Banner (1920x480)', 'uploads/2026/11/services/banners/yard-garden-maintenance-banner.webp', 'public', 'image/webp', 35724, '1920x480', 'Yard & Garden Maintenance Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:50', '2026-11-29 12:20:50'),
(149, 'yard-garden-maintenance-gallery-1.webp', 'yard-garden-maintenance-gallery-1.webp', 'Yard & Garden Maintenance Gallery Image 1', 'uploads/2026/11/services/gallery/yard-garden-maintenance-gallery-1.webp', 'public', 'image/webp', 41538, '1000x750', 'Yard & Garden Maintenance Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:50', '2026-11-29 12:20:50'),
(150, 'yard-garden-maintenance-gallery-2.webp', 'yard-garden-maintenance-gallery-2.webp', 'Yard & Garden Maintenance Gallery Image 2', 'uploads/2026/11/services/gallery/yard-garden-maintenance-gallery-2.webp', 'public', 'image/webp', 20970, '1000x750', 'Yard & Garden Maintenance Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:50', '2026-11-29 12:20:50'),
(151, 'yard-garden-maintenance-gallery-3.webp', 'yard-garden-maintenance-gallery-3.webp', 'Yard & Garden Maintenance Gallery Image 3', 'uploads/2026/11/services/gallery/yard-garden-maintenance-gallery-3.webp', 'public', 'image/webp', 31374, '1000x750', 'Yard & Garden Maintenance Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:51', '2026-11-29 12:20:51'),
(152, 'transitional-housing-support-thumb.webp', 'transitional-housing-support-thumb.webp', 'Transitional Housing Support Thumbnail', 'uploads/2026/11/services/thumbs/transitional-housing-support-thumb.webp', 'public', 'image/webp', 15996, '800x600', 'Transitional Housing Support Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:51', '2026-11-29 12:20:51'),
(153, 'transitional-housing-support-banner.webp', 'transitional-housing-support-banner.webp', 'Transitional Housing Support Banner (1920x480)', 'uploads/2026/11/services/banners/transitional-housing-support-banner.webp', 'public', 'image/webp', 55996, '1920x480', 'Transitional Housing Support Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:51', '2026-11-29 12:20:51'),
(154, 'transitional-housing-support-gallery-1.webp', 'transitional-housing-support-gallery-1.webp', 'Transitional Housing Support Gallery Image 1', 'uploads/2026/11/services/gallery/transitional-housing-support-gallery-1.webp', 'public', 'image/webp', 40244, '1000x750', 'Transitional Housing Support Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:51', '2026-11-29 12:20:51'),
(155, 'transitional-housing-support-gallery-2.webp', 'transitional-housing-support-gallery-2.webp', 'Transitional Housing Support Gallery Image 2', 'uploads/2026/11/services/gallery/transitional-housing-support-gallery-2.webp', 'public', 'image/webp', 52860, '1000x750', 'Transitional Housing Support Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:52', '2026-11-29 12:20:52'),
(156, 'transitional-housing-support-gallery-3.webp', 'transitional-housing-support-gallery-3.webp', 'Transitional Housing Support Gallery Image 3', 'uploads/2026/11/services/gallery/transitional-housing-support-gallery-3.webp', 'public', 'image/webp', 29342, '1000x750', 'Transitional Housing Support Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:52', '2026-11-29 12:20:52'),
(157, 'meal-preparation-nutrition-thumb.webp', 'meal-preparation-nutrition-thumb.webp', 'Meal Preparation & Nutrition Thumbnail', 'uploads/2026/11/services/thumbs/meal-preparation-nutrition-thumb.webp', 'public', 'image/webp', 27654, '800x600', 'Meal Preparation & Nutrition Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:52', '2026-11-29 12:20:52'),
(158, 'meal-preparation-nutrition-banner.webp', 'meal-preparation-nutrition-banner.webp', 'Meal Preparation & Nutrition Banner (1920x480)', 'uploads/2026/11/services/banners/meal-preparation-nutrition-banner.webp', 'public', 'image/webp', 27310, '1920x480', 'Meal Preparation & Nutrition Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:53', '2026-11-29 12:20:53'),
(159, 'meal-preparation-nutrition-gallery-1.webp', 'meal-preparation-nutrition-gallery-1.webp', 'Meal Preparation & Nutrition Gallery Image 1', 'uploads/2026/11/services/gallery/meal-preparation-nutrition-gallery-1.webp', 'public', 'image/webp', 32892, '1000x750', 'Meal Preparation & Nutrition Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:53', '2026-11-29 12:20:53'),
(160, 'meal-preparation-nutrition-gallery-2.webp', 'meal-preparation-nutrition-gallery-2.webp', 'Meal Preparation & Nutrition Gallery Image 2', 'uploads/2026/11/services/gallery/meal-preparation-nutrition-gallery-2.webp', 'public', 'image/webp', 29200, '1000x750', 'Meal Preparation & Nutrition Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:53', '2026-11-29 12:20:53'),
(161, 'meal-preparation-nutrition-gallery-3.webp', 'meal-preparation-nutrition-gallery-3.webp', 'Meal Preparation & Nutrition Gallery Image 3', 'uploads/2026/11/services/gallery/meal-preparation-nutrition-gallery-3.webp', 'public', 'image/webp', 60480, '1000x750', 'Meal Preparation & Nutrition Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:53', '2026-11-29 12:20:53'),
(162, 'in-home-respite-care-thumb.webp', 'in-home-respite-care-thumb.webp', 'In-Home Respite Care Thumbnail', 'uploads/2026/11/services/thumbs/in-home-respite-care-thumb.webp', 'public', 'image/webp', 34630, '800x600', 'In-Home Respite Care Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:54', '2026-11-29 12:20:54'),
(163, 'in-home-respite-care-banner.webp', 'in-home-respite-care-banner.webp', 'In-Home Respite Care Banner (1920x480)', 'uploads/2026/11/services/banners/in-home-respite-care-banner.webp', 'public', 'image/webp', 43416, '1920x480', 'In-Home Respite Care Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:54', '2026-11-29 12:20:54'),
(164, 'in-home-respite-care-gallery-1.webp', 'in-home-respite-care-gallery-1.webp', 'In-Home Respite Care Gallery Image 1', 'uploads/2026/11/services/gallery/in-home-respite-care-gallery-1.webp', 'public', 'image/webp', 23270, '1000x750', 'In-Home Respite Care Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:54', '2026-11-29 12:20:54'),
(165, 'in-home-respite-care-gallery-2.webp', 'in-home-respite-care-gallery-2.webp', 'In-Home Respite Care Gallery Image 2', 'uploads/2026/11/services/gallery/in-home-respite-care-gallery-2.webp', 'public', 'image/webp', 38170, '1000x750', 'In-Home Respite Care Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:54', '2026-11-29 12:20:54'),
(166, 'in-home-respite-care-gallery-3.webp', 'in-home-respite-care-gallery-3.webp', 'In-Home Respite Care Gallery Image 3', 'uploads/2026/11/services/gallery/in-home-respite-care-gallery-3.webp', 'public', 'image/webp', 35874, '1000x750', 'In-Home Respite Care Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:55', '2026-11-29 12:20:55'),
(167, 'medication-health-monitoring-thumb.webp', 'medication-health-monitoring-thumb.webp', 'Medication & Health Monitoring Thumbnail', 'uploads/2026/11/services/thumbs/medication-health-monitoring-thumb.webp', 'public', 'image/webp', 25804, '800x600', 'Medication & Health Monitoring Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:55', '2026-11-29 12:20:55'),
(168, 'medication-health-monitoring-banner.webp', 'medication-health-monitoring-banner.webp', 'Medication & Health Monitoring Banner (1920x480)', 'uploads/2026/11/services/banners/medication-health-monitoring-banner.webp', 'public', 'image/webp', 30118, '1920x480', 'Medication & Health Monitoring Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:55', '2026-11-29 12:20:55'),
(169, 'medication-health-monitoring-gallery-1.webp', 'medication-health-monitoring-gallery-1.webp', 'Medication & Health Monitoring Gallery Image 1', 'uploads/2026/11/services/gallery/medication-health-monitoring-gallery-1.webp', 'public', 'image/webp', 62636, '1000x750', 'Medication & Health Monitoring Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:55', '2026-11-29 12:20:55'),
(170, 'medication-health-monitoring-gallery-2.webp', 'medication-health-monitoring-gallery-2.webp', 'Medication & Health Monitoring Gallery Image 2', 'uploads/2026/11/services/gallery/medication-health-monitoring-gallery-2.webp', 'public', 'image/webp', 44244, '1000x750', 'Medication & Health Monitoring Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:56', '2026-11-29 12:20:56'),
(171, 'medication-health-monitoring-gallery-3.webp', 'medication-health-monitoring-gallery-3.webp', 'Medication & Health Monitoring Gallery Image 3', 'uploads/2026/11/services/gallery/medication-health-monitoring-gallery-3.webp', 'public', 'image/webp', 48196, '1000x750', 'Medication & Health Monitoring Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:56', '2026-11-29 12:20:56'),
(172, 'specialist-support-coordination-thumb.webp', 'specialist-support-coordination-thumb.webp', 'Specialist Support Coordination Thumbnail', 'uploads/2026/11/services/thumbs/specialist-support-coordination-thumb.webp', 'public', 'image/webp', 25922, '800x600', 'Specialist Support Coordination Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:56', '2026-11-29 12:20:56'),
(173, 'specialist-support-coordination-banner.webp', 'specialist-support-coordination-banner.webp', 'Specialist Support Coordination Banner (1920x480)', 'uploads/2026/11/services/banners/specialist-support-coordination-banner.webp', 'public', 'image/webp', 33008, '1920x480', 'Specialist Support Coordination Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:56', '2026-11-29 12:20:56'),
(174, 'specialist-support-coordination-gallery-1.webp', 'specialist-support-coordination-gallery-1.webp', 'Specialist Support Coordination Gallery Image 1', 'uploads/2026/11/services/gallery/specialist-support-coordination-gallery-1.webp', 'public', 'image/webp', 32858, '1000x750', 'Specialist Support Coordination Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:57', '2026-11-29 12:20:57'),
(175, 'specialist-support-coordination-gallery-2.webp', 'specialist-support-coordination-gallery-2.webp', 'Specialist Support Coordination Gallery Image 2', 'uploads/2026/11/services/gallery/specialist-support-coordination-gallery-2.webp', 'public', 'image/webp', 29142, '1000x750', 'Specialist Support Coordination Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:57', '2026-11-29 12:20:57'),
(176, 'specialist-support-coordination-gallery-3.webp', 'specialist-support-coordination-gallery-3.webp', 'Specialist Support Coordination Gallery Image 3', 'uploads/2026/11/services/gallery/specialist-support-coordination-gallery-3.webp', 'public', 'image/webp', 24976, '1000x750', 'Specialist Support Coordination Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:57', '2026-11-29 12:20:57'),
(177, 'home-safety-modification-support-thumb.webp', 'home-safety-modification-support-thumb.webp', 'Home Safety & Setup Support Thumbnail', 'uploads/2026/11/services/thumbs/home-safety-modification-support-thumb.webp', 'public', 'image/webp', 43406, '800x600', 'Home Safety & Setup Support Thumbnail', NULL, 1, NULL, '2026-11-29 12:20:58', '2026-11-29 12:20:58'),
(178, 'home-safety-modification-support-banner.webp', 'home-safety-modification-support-banner.webp', 'Home Safety & Setup Support Banner (1920x480)', 'uploads/2026/11/services/banners/home-safety-modification-support-banner.webp', 'public', 'image/webp', 40142, '1920x480', 'Home Safety & Setup Support Banner (1920x480)', NULL, 1, NULL, '2026-11-29 12:20:58', '2026-11-29 12:20:58'),
(179, 'home-safety-modification-support-gallery-1.webp', 'home-safety-modification-support-gallery-1.webp', 'Home Safety & Setup Support Gallery Image 1', 'uploads/2026/11/services/gallery/home-safety-modification-support-gallery-1.webp', 'public', 'image/webp', 56580, '1000x750', 'Home Safety & Setup Support Gallery Image 1', NULL, 1, NULL, '2026-11-29 12:20:58', '2026-11-29 12:20:58'),
(180, 'home-safety-modification-support-gallery-2.webp', 'home-safety-modification-support-gallery-2.webp', 'Home Safety & Setup Support Gallery Image 2', 'uploads/2026/11/services/gallery/home-safety-modification-support-gallery-2.webp', 'public', 'image/webp', 46492, '1000x750', 'Home Safety & Setup Support Gallery Image 2', NULL, 1, NULL, '2026-11-29 12:20:58', '2026-11-29 12:20:58'),
(181, 'home-safety-modification-support-gallery-3.webp', 'home-safety-modification-support-gallery-3.webp', 'Home Safety & Setup Support Gallery Image 3', 'uploads/2026/11/services/gallery/home-safety-modification-support-gallery-3.webp', 'public', 'image/webp', 40386, '1000x750', 'Home Safety & Setup Support Gallery Image 3', NULL, 1, NULL, '2026-11-29 12:20:59', '2026-11-29 12:20:59'),
(182, 'hero.jpg', 'hero.jpg', NULL, 'frontend/assets/images/hero.jpg', 'public', 'image/jpeg', 12345, NULL, 'Bright living room', NULL, NULL, NULL, '2026-11-29 14:09:58', '2026-11-29 14:09:58'),
(183, 'profile-NnB8Xztw30rI.webp', 'profile.png', 'profile', 'uploads/2026/11/profile-NnB8Xztw30rI.webp', 'public', 'image/webp', 44, '16x16', 'profile', NULL, 356, NULL, '2026-11-29 14:10:07', '2026-11-29 14:10:07'),
(184, 'bulk-1.pdf', 'bulk-1.pdf', 'Bulk test file 1', 'uploads/bulk-1.pdf', 'public', 'application/pdf', 128, NULL, NULL, NULL, 357, '2026-11-29 14:10:07', '2026-11-29 14:10:07', '2026-11-29 14:10:07'),
(185, 'bulk-2.pdf', 'bulk-2.pdf', 'Bulk test file 2', 'uploads/bulk-2.pdf', 'public', 'application/pdf', 128, NULL, NULL, NULL, 357, '2026-11-29 14:10:07', '2026-11-29 14:10:07', '2026-11-29 14:10:07'),
(186, 'bulk-3.pdf', 'bulk-3.pdf', 'Bulk test file 3', 'uploads/bulk-3.pdf', 'public', 'application/pdf', 128, NULL, NULL, NULL, 357, NULL, '2026-11-29 14:10:07', '2026-11-29 14:10:07');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
CREATE TABLE IF NOT EXISTS `menus` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menus_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `name`, `slug`, `location`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Main Navigation', 'main-navigation', 'header', 1, '2026-11-24 22:45:00', '2026-11-27 07:59:26', NULL),
(2, 'Quick Links', 'footer-quick-links', 'footer_quick', 1, '2026-11-24 22:45:00', '2026-11-29 04:46:33', NULL),
(3, 'Services', 'footer-services', 'footer_services', 1, '2026-11-24 22:45:00', '2026-11-29 04:46:48', NULL),
(11, 'Copyright', 'footer-copyright', 'footer_copyright', 1, '2026-11-29 13:33:27', '2026-11-29 14:35:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

DROP TABLE IF EXISTS `menu_items`;
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `css_class` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'custom',
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint UNSIGNED DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `menu_items_menu_id_foreign` (`menu_id`),
  KEY `menu_items_parent_id_index` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `menu_id`, `parent_id`, `title`, `url`, `target`, `css_class`, `type`, `model_type`, `model_id`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Home', '/', '_self', 'home-1', 'page', 'Page', 6, 1, '2026-11-24 22:45:00', '2026-11-29 08:12:53'),
(2, 1, NULL, 'About Us', '/about', '_self', NULL, 'page', 'Page', 7, 2, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(3, 1, NULL, 'Our Services', '/services', '_self', NULL, 'page', 'Page', 19, 3, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(4, 1, 3, 'Accommodation Support', '/services/accommodation-support', '_self', NULL, 'service', 'Service', 1, 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(5, 1, 3, 'Cleaning Services', '/services/cleaning', '_self', NULL, 'service', 'Service', NULL, 2, '2026-11-24 22:45:00', '2026-11-29 08:45:10'),
(6, 1, NULL, 'Our Approach', '/our-approach', '_self', NULL, 'page', 'Page', 10, 4, '2026-11-24 22:45:00', '2026-11-29 08:45:10'),
(7, 1, NULL, 'FAQs', '/faqs', '_self', NULL, 'page', 'Page', 11, 5, '2026-11-24 22:45:00', '2026-11-29 08:45:10'),
(8, 1, NULL, 'Contact', '/contact', '_self', NULL, 'page', 'Page', 12, 6, '2026-11-24 22:45:00', '2026-11-29 08:45:10'),
(9, 2, NULL, 'Home', '/', '_self', NULL, 'page', 'Page', 6, 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(10, 2, NULL, 'About Us', '/about', '_self', NULL, 'page', 'Page', 7, 2, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(11, 2, NULL, 'Our Approach', '/our-approach', '_self', NULL, 'page', 'Page', 10, 3, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(12, 2, NULL, 'FAQs', '/faqs', '_self', NULL, 'page', 'Page', 11, 4, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(13, 2, NULL, 'Contact', '/contact', '_self', NULL, 'page', 'Page', 12, 5, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(14, 2, NULL, 'Privacy Policy', '/privacy', '_self', NULL, 'page', 'Page', 13, 6, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(15, 3, NULL, 'Accommodation Support', '/services/accommodation-support', '_self', NULL, 'service', 'Service', 1, 1, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(16, 3, NULL, 'Cleaning Services', '/services/cleaning', '_self', NULL, 'service', 'Service', NULL, 2, '2026-11-24 22:45:00', '2026-11-24 22:45:00'),
(33, 11, NULL, 'Privacy Policy', NULL, '_self', NULL, 'page', NULL, NULL, 1, '2026-11-29 13:33:27', '2026-11-29 13:33:27'),
(34, 11, NULL, 'Blog', '/blog', '_self', NULL, 'custom', NULL, NULL, 2, '2026-11-29 13:33:27', '2026-11-29 13:33:27'),
(35, 11, NULL, 'Staff Portal', '/admin', '_self', NULL, 'custom', NULL, NULL, 3, '2026-11-29 13:33:27', '2026-11-29 13:33:27'),
(43, 3, NULL, 'Assistance with Daily Life', 'http://localhost/saybrightfuture/services/assistance-with-daily-life', '_self', NULL, 'service', 'Service', 33, 3, '2026-11-29 14:36:26', '2026-11-29 14:36:26'),
(44, 3, NULL, 'Community Nursing Care', 'http://localhost/saybrightfuture/services/community-nursing-care', '_self', NULL, 'service', 'Service', 36, 4, '2026-11-29 14:36:26', '2026-11-29 14:36:26'),
(45, 3, NULL, 'Community Participation', 'http://localhost/saybrightfuture/services/community-participation', '_self', NULL, 'service', 'Service', 34, 5, '2026-11-29 14:36:26', '2026-11-29 14:36:26'),
(46, 3, NULL, 'Domestic Assistance & Laundry', 'http://localhost/saybrightfuture/services/domestic-assistance-laundry', '_self', NULL, 'service', 'Service', 38, 6, '2026-11-29 14:36:43', '2026-11-29 14:36:43');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(22, '2026_11_25_170000_add_is_trending_to_content_tables', 3),
(23, '2026_11_29_000001_add_css_class_to_menu_items_table', 4),
(24, '2026_11_29_000002_add_banner_image_to_section_posts_table', 5),
(25, '2026_11_29_000003_add_permissions_to_users_table', 6),
(26, '2026_11_29_235800_add_banner_content_to_pages_table', 7),
(27, '2026_11_30_003000_add_form_name_to_inquiries_table', 8),
(28, '2026_11_30_003100_create_smtp_settings_table', 8),
(29, '2026_11_30_004500_add_gallery_to_pages_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
CREATE TABLE IF NOT EXISTS `pages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sections` json DEFAULT NULL,
  `template` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `meta_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `canonical_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_card` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'summary_large_image',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `twitter_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `twitter_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_content` text COLLATE utf8mb4_unicode_ci,
  `gallery` json DEFAULT NULL,
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `original_slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`),
  KEY `pages_original_slug_index` (`original_slug`),
  KEY `pages_published_at_index` (`published_at`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `subtitle`, `content`, `sections`, `template`, `status`, `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `canonical_url`, `og_image`, `twitter_card`, `sort_order`, `created_at`, `updated_at`, `deleted_at`, `twitter_title`, `twitter_description`, `twitter_image`, `banner_image`, `banner_content`, `gallery`, `author_id`, `original_slug`, `published_at`) VALUES
(17, 'terms-and-conditions', 'Updated Title Back To List', 'Service Terms & Website Use', '<h2>1. Acceptance of Terms</h2>\n<p>By accessing or using the Sayo Bright Future Support website and services, you agree to be bound by these Terms &amp; Conditions. If you do not agree, please discontinue use of this website.</p>\n<h2>2. Scope of Services</h2>\n<p>Sayo Bright Future Support provides accommodation support and residential cleaning services across Caroline Springs and Greater Melbourne Western Suburbs. Specific service schedules, deliverables, and pricing are confirmed in writing prior to service commencement.</p>\n<h2>3. Bookings, Cancellations &amp; Rescheduling</h2>\n<p>We strive to accommodate flexible scheduling. Where a scheduled visit needs to be rescheduled or cancelled, we kindly request reasonable advance notice so our support workers and cleaning staff can adjust rosters smoothly.</p>\n<h2>4. Safe Working Environment</h2>\n<p>To ensure the wellbeing of both clients and staff, we ask that service locations remain safe and accessible during scheduled visits, and that any relevant access instructions or household hazards are communicated in advance.</p>\n<h2>5. Website Content &amp; Intellectual Property</h2>\n<p>All content, branding, text, and visual materials on this website belong to Sayo Bright Future Support unless otherwise stated and may not be reproduced without prior written permission.</p>\n<h2>6. Governing Law</h2>\n<p>These Terms &amp; Conditions are governed by the laws of Victoria, Australia. For questions regarding these terms, contact us at <a href=\"mailto:info@sayobrightfuture.com.au\">info@sayobrightfuture.com.au</a>.</p>', NULL, 'default', 'published', 'Terms & Conditions | Sayo Bright Future Support', 'Terms and Conditions governing the use of Sayo Bright Future Support website and services.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 9, '2026-11-29 02:51:21', '2026-11-29 14:10:11', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-terms-and-conditions-banner.webp', 'Clear terms governing the use of our website and support enquiry services.', NULL, NULL, NULL, NULL),
(6, 'home', 'Home', 'Support & cleaning in Victoria', 'Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.', NULL, 'home', 'published', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 1, '2026-11-24 22:43:47', '2026-11-29 11:02:26', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-25 04:13:00'),
(19, 'services', 'Our Services', 'Our Services', 'Thoughtful accommodation support and reliable home cleaning tailored to your routines, comfort, and everyday independence.', NULL, 'services', 'published', 'Our Services | Sayo Bright Future Support', 'Explore NDIS-friendly accommodation support and reliable residential cleaning services across Caroline Springs and Melbourne.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 2, '2026-11-29 08:43:46', '2026-11-29 12:20:15', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-services-banner.webp', NULL, NULL, NULL, 'services', NULL),
(7, 'about', 'Our care team', 'Our Mission & Commitment', 'We believe everyone deserves thoughtful, dependable care and living environments that uplift everyday life.', NULL, 'about', 'published', 'About Us | Sayo Bright Future Support', 'Learn more about Sayo Bright Future Support, our values, our team, and our commitment to caring for participants and spaces in Victoria.', NULL, 'Shared social headline', 'Shared social description', NULL, 'uploads/2026/11/hero.webp', 'summary_large_image', 4, '2026-11-24 22:43:47', '2026-11-29 14:14:32', NULL, 'Existing custom title', NULL, NULL, 'uploads/2026/11/banners/page-about-banner.webp', NULL, NULL, NULL, 'about', '2026-11-25 04:13:00'),
(10, 'our-approach', 'Our Approach', 'Care Grounded in Respect', 'We listen first, collaborate openly, and shape every service around genuine personal preferences.', NULL, 'approach', 'published', 'Our Approach | Sayo Bright Future Support', 'Discover our person-first approach to support, cleaning, and participant well-being.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 5, '2026-11-24 22:43:47', '2026-11-29 12:20:13', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-our-approach-banner.webp', NULL, NULL, NULL, NULL, NULL),
(11, 'faqs', 'FAQs', 'Common Questions & Clear Answers', 'Find clear information about our service areas, booking, scheduling, and tailored support.', NULL, 'faqs', 'published', 'Frequently Asked Questions | Sayo Bright Future Support', 'Answers to common questions regarding our accommodation support and cleaning services.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 6, '2026-11-24 22:43:47', '2026-11-29 12:20:13', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-faqs-banner.webp', NULL, NULL, NULL, NULL, NULL),
(12, 'contact', 'Contact', 'We Are Here to Help', 'Send us an enquiry or call 0402 933 561 to discuss how we can support you.', NULL, 'contact', 'published', 'Contact Us | Sayo Bright Future Support', 'Reach out to Sayo Bright Future Support in Caroline Springs, Victoria for enquiries and service bookings.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 7, '2026-11-24 22:43:47', '2026-11-29 12:20:13', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-contact-banner.webp', NULL, NULL, NULL, NULL, NULL),
(13, 'privacy', 'Privacy Policy', 'How We Handle Your Information', '<h2>1. Our Commitment to Privacy</h2>\n<p>Sayo Bright Future Support respects your privacy and is committed to protecting the personal information you share with us in accordance with the Australian Privacy Principles (APPs) under the <em>Privacy Act 1988</em> (Cth).</p>\n<h2>2. Information We Collect</h2>\n<p>We only collect personal information that is reasonably necessary to deliver our accommodation support and cleaning services, respond to your enquiries, and coordinate scheduling. This may include:</p>\n<ul>\n  <li>Your name, phone number, and email address</li>\n  <li>Your suburb, service address, and preferred support or cleaning schedule</li>\n  <li>Enquiry notes and service preferences you choose to share with our team</li>\n</ul>\n<p>We ask that you avoid submitting sensitive medical or health records through our public website enquiry form.</p>\n<h2>3. How We Use &amp; Store Information</h2>\n<p>Your information is used strictly to communicate with you, assess service availability in Caroline Springs and Greater Melbourne Western Suburbs, and deliver agreed support or cleaning visits. We take reasonable technical and organisational steps to safeguard personal data against unauthorised access or disclosure.</p>\n<h2>4. Disclosure to Third Parties</h2>\n<p>We do not sell, rent, or trade your personal information. Information is only shared where required by law or with your explicit consent to coordinate support services.</p>\n<h2>5. Access, Corrections &amp; Contact</h2>\n<p>You may request access to or correction of the personal information we hold about you at any time by emailing <a href=\"mailto:info@sayobrightfuture.com.au\">info@sayobrightfuture.com.au</a> or calling <a href=\"tel:+61402933561\">0402 933 561</a>.</p>', NULL, 'default', 'published', 'Privacy Policy | Sayo Bright Future Support', 'Privacy Policy for Sayo Bright Future Support Pty Ltd.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 8, '2026-11-24 22:43:47', '2026-11-29 12:59:43', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-privacy-banner.webp', 'Privacy information for website visitors and people making an enquiry.', NULL, NULL, NULL, NULL),
(18, 'disclaimer', 'Disclaimer', 'Important Information', '<h2>1. General Information Only</h2>\n<p>The information published on the Sayo Bright Future Support website is provided for general informational purposes only. While we endeavour to keep all service descriptions, availability details, and FAQs accurate and current, we make no representations or warranties of any kind regarding completeness or suitability for a particular circumstance.</p>\n<h2>2. Not Medical, Legal, or Financial Advice</h2>\n<p>Nothing on this website constitutes medical, clinical, legal, or NDIS plan-management advice. Individual support arrangements are discussed and tailored directly with participants, families, or authorised representatives prior to service delivery.</p>\n<h2>3. Service Availability</h2>\n<p>Accommodation support and cleaning services are subject to staff availability and location coverage within Caroline Springs and Greater Melbourne Western Suburbs.</p>\n<h2>4. External Links</h2>\n<p>This website may contain links to external resources or maps for convenience. Sayo Bright Future Support is not responsible for the content, accuracy, or privacy practices of third-party websites.</p>\n<h2>5. Limitation of Liability</h2>\n<p>To the maximum extent permitted by Australian law, Sayo Bright Future Support excludes liability for any indirect or consequential loss arising from the use of this website.</p>', NULL, 'default', 'published', 'Disclaimer | Sayo Bright Future Support', 'Website and service disclaimer for Sayo Bright Future Support.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 10, '2026-11-29 02:51:21', '2026-11-29 12:59:43', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-disclaimer-banner.webp', 'Important general information regarding the content and resources on this website.', NULL, NULL, NULL, NULL),
(20, 'thank-you', 'Thank You for Reaching Out', 'Enquiry Received', 'We have received your message and a member of our team will get back to you shortly to discuss how we can help.', NULL, 'thank-you', 'published', 'Thank You | Sayo Bright Future Support', 'Thank you for contacting Sayo Bright Future Support. We have received your enquiry.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 3, '2026-11-29 10:06:55', '2026-11-29 12:20:15', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/page-thank-you-banner.webp', NULL, NULL, NULL, 'thank-you', NULL),
(21, 'gallery', 'Gallery', 'Our Spaces & Support in Action', '<p>Explore our welcoming accommodation spaces, community support activities, and home care environments across Melbourne.</p>', NULL, 'default', 'published', 'Gallery | Sayo Bright Future Support', 'Explore photos of our accommodation support, cleaning, and community living spaces.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 0, '2026-11-29 13:33:27', '2026-11-29 13:39:03', NULL, NULL, NULL, NULL, 'uploads/2026/11/banners/common-default-banner.webp', 'Explore our welcoming accommodation spaces, community support activities, and home care environments across Melbourne.', NULL, NULL, 'gallery', NULL),
(22, 'test-page-slashes', 'Test Page Slashes', NULL, NULL, NULL, 'default', 'published', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 0, '2026-11-29 14:09:44', '2026-11-29 14:09:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 'test-page-scalars', 'Test Page Scalars', NULL, NULL, NULL, 'default', 'published', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 0, '2026-11-29 14:09:44', '2026-11-29 14:09:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(24, 'test-page-sync', 'Test Page Sync', NULL, NULL, NULL, 'default', 'published', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 0, '2026-11-29 14:09:44', '2026-11-29 14:09:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 'test-page', 'Test Page', NULL, NULL, NULL, 'default', 'published', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 0, '2026-11-29 14:10:10', '2026-11-29 14:10:10', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `kind` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `eyebrow` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_label` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `is_trending` tinyint(1) NOT NULL DEFAULT '0',
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `categories` json DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `image_alt` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_label` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `highlight_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `section_posts_kind_slug_unique` (`kind`,`slug`),
  KEY `section_posts_kind_status_sort_order_index` (`kind`,`status`,`sort_order`),
  KEY `section_posts_published_at_index` (`published_at`),
  KEY `section_posts_is_trending_index` (`is_trending`)
) ENGINE=InnoDB AUTO_INCREMENT=197 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `section_posts`
--

INSERT INTO `section_posts` (`id`, `kind`, `title`, `eyebrow`, `content`, `image`, `banner_image`, `button_label`, `button_url`, `sort_order`, `status`, `is_trending`, `author_id`, `created_at`, `updated_at`, `deleted_at`, `slug`, `excerpt`, `categories`, `tags`, `image_alt`, `mobile_image`, `caption`, `secondary_label`, `secondary_url`, `published_at`, `highlight_text`) VALUES
(2, 'blog', 'Preparing for an Accommodation Support Conversation', NULL, '<p>Start by writing down what a typical week looks like. Note the activities you already manage comfortably and the tasks where you would welcome practical support.</p><h2>What to bring</h2><ul><li>Any access requirements or communication preferences</li><li>The tasks you want to prioritise</li><li>Questions about availability and next steps</li></ul>', NULL, 'uploads/2026/11/banners/common-default-banner.webp', NULL, NULL, 1, 'published', 0, NULL, '2026-11-24 22:43:47', '2026-11-29 14:40:10', NULL, 'preparing-for-an-accommodation-support-conversation', 'Make a short list of the routines, household tasks, and supports you want to discuss.', '[\"accommodation-support\"]', '[\"appointments\", \"planning\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'blog', 'A Room-by-Room Cleaning Checklist', NULL, '<p>Start with the rooms you use most. In the kitchen, list benches, the stovetop, and floors. In the bathroom, note showers, sinks, and mirrors. In living areas, list dusting, vacuuming, and high-touch surfaces.</p><p>Tell your cleaner about access, pets, and any products or fragrances you prefer to avoid.</p>', NULL, 'uploads/2026/11/banners/page-about-banner.webp', NULL, NULL, 2, 'published', 0, NULL, '2026-11-24 22:43:47', '2026-11-29 14:40:11', NULL, 'a-room-by-room-cleaning-checklist', 'Use a simple checklist to decide which rooms and tasks need attention first.', '[\"home-cleaning\"]', '[\"checklists\", \"cleaning\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 'blog', 'Building an Everyday Home Routine', NULL, '<p>Pick a task that already fits your day, such as putting keys by the door after you get home. Add one nearby task when that routine feels familiar.</p><h2>Review what works</h2><p>Keep the steps that make your day easier and change any that feel unnecessary. A paper checklist or reminder can help if you prefer one.</p>', NULL, 'uploads/2026/11/banners/page-contact-banner.webp', NULL, NULL, 3, 'published', 0, NULL, '2026-11-24 22:43:48', '2026-11-29 14:40:11', NULL, 'building-an-everyday-home-routine', 'Choose a few small tasks to make a routine easier to follow.', '[\"independent-living\"]', '[\"routines\", \"home\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 'blog', 'What to Include in a Service Enquiry', NULL, '<p>Include your suburb, the type of service you are looking for, and your preferred dates or times. Mention any access information that is necessary to explain the request.</p><p>Use your preferred contact method so the team can follow up. Share only the personal information needed for the enquiry.</p>', NULL, 'uploads/2026/11/banners/page-disclaimer-banner.webp', NULL, NULL, 4, 'published', 0, NULL, '2026-11-24 22:43:48', '2026-11-29 14:40:11', NULL, 'what-to-include-in-a-service-enquiry', 'A clear enquiry helps the team understand what you need and how to respond.', '[\"service-guides\"]', '[\"enquiries\", \"planning\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 'banners', 'Supporting Better Living,', 'Accommodation support', 'Tell us what matters at home. We’ll talk through your routines, preferences and the practical support you’re looking for.', 'uploads/2026/11/hero.webp', NULL, NULL, NULL, 1, 'published', 0, NULL, '2026-11-25 03:56:00', '2026-11-29 06:52:17', NULL, 'support-at-home', NULL, NULL, NULL, 'A support worker greets a woman at home', NULL, NULL, NULL, NULL, '2026-11-25 09:26:00', NULL),
(27, 'banners', 'A clean home on your terms', 'Professional cleaning', 'From regular cleaning to help with specific rooms, let us know which tasks you want to prioritise and when you need them done.', 'uploads/2026/11/cleaning.webp', NULL, NULL, NULL, 2, 'published', 0, NULL, '2026-11-25 03:56:00', '2026-11-29 06:52:16', NULL, 'home-cleaning', NULL, NULL, NULL, 'A woman wipes a kitchen counter', NULL, NULL, NULL, NULL, NULL, NULL),
(28, 'banners', 'Make your space feel like home', 'Our approach', 'We start by listening. Share what would make your home more comfortable, and we’ll discuss the options and next steps.', 'uploads/2026/11/comfort.webp', NULL, NULL, NULL, 3, 'published', 0, NULL, '2026-11-25 03:56:00', '2026-11-29 06:52:17', NULL, 'comfortable-living', NULL, NULL, NULL, 'Sunlight falls across a living room sofa', NULL, NULL, NULL, NULL, NULL, NULL),
(155, 'testimonials', 'Sarah Mitchell', 'Accommodation Support • Caroline Springs', 'The team made my transition into supported accommodation calm, respectful, and effortless from day one.', NULL, NULL, NULL, NULL, 1, 'published', 1, 1, '2026-11-29 06:06:55', '2026-11-29 06:25:35', NULL, 'testimonial-1-sarah-mitchell', NULL, NULL, NULL, 'Sarah Mitchell', NULL, NULL, NULL, NULL, '2026-11-29 11:06:55', NULL),
(156, 'testimonials', 'David Nguyen', 'Home Cleaning • Taylors Lakes', 'Dependable, thorough, and always punctual. Our home feels fresh and welcoming after every single visit.', NULL, NULL, NULL, NULL, 2, 'published', 1, 1, '2026-11-29 06:06:55', '2026-11-29 06:25:35', NULL, 'testimonial-2-david-nguyen', NULL, NULL, NULL, 'David Nguyen', NULL, NULL, NULL, NULL, '2026-11-29 11:07:55', NULL),
(157, 'testimonials', 'Rebecca Thompson', 'Support Coordinator • Burnside', 'Clear communication and genuine care for participants. Sayo Bright Future is always a pleasure to work with.', NULL, NULL, NULL, NULL, 3, 'published', 1, 1, '2026-11-29 06:06:55', '2026-11-29 06:25:35', NULL, 'testimonial-3-rebecca-thompson', NULL, NULL, NULL, 'Rebecca Thompson', NULL, NULL, NULL, NULL, '2026-11-29 11:08:55', NULL),
(158, 'testimonials', 'Mark Patel', 'Deep Cleaning • Melton', 'They handled an end-of-lease deep clean with incredible attention to detail. Every corner was spotless.', NULL, NULL, NULL, NULL, 4, 'published', 1, 1, '2026-11-29 06:06:55', '2026-11-29 06:25:35', NULL, 'testimonial-4-mark-patel', NULL, NULL, NULL, 'Mark Patel', NULL, NULL, NULL, NULL, '2026-11-29 11:09:55', NULL),
(159, 'testimonials', 'Elena Georgiou', 'Accommodation Support • Sunshine', 'Having consistent, familiar support workers has made a huge difference to my daily comfort and routine.', NULL, NULL, NULL, NULL, 5, 'published', 1, 1, '2026-11-29 06:06:55', '2026-11-29 06:25:35', NULL, 'testimonial-5-elena-georgiou', NULL, NULL, NULL, 'Elena Georgiou', NULL, NULL, NULL, NULL, '2026-11-29 11:10:55', NULL),
(160, 'testimonials', 'James O’Connor', 'Home Cleaning • Werribee', 'Respectful of personal space and preferences while keeping the entire house organised and sparkling clean.', NULL, NULL, NULL, NULL, 6, 'published', 1, 1, '2026-11-29 06:06:55', '2026-11-29 06:25:35', NULL, 'testimonial-6-james-oconnor', NULL, NULL, NULL, 'James O’Connor', NULL, NULL, NULL, NULL, '2026-11-29 11:11:55', NULL),
(161, 'testimonials', 'Priya Sharma', 'Family Carer • Deer Park', 'Knowing my brother is supported by such patient, trustworthy people gives our whole family peace of mind.', NULL, NULL, NULL, NULL, 7, 'published', 0, 1, '2026-11-29 06:06:55', '2026-11-29 06:25:35', NULL, 'testimonial-7-priya-sharma', NULL, NULL, NULL, 'Priya Sharma', NULL, NULL, NULL, NULL, '2026-11-29 11:12:55', NULL),
(162, 'testimonials', 'Liam Henderson', 'Accommodation Support • Point Cook', 'They listen carefully to what matters most and tailor every visit around real everyday needs.', NULL, NULL, NULL, NULL, 8, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-8-liam-henderson', NULL, NULL, NULL, 'Liam Henderson', NULL, NULL, NULL, NULL, '2026-11-29 11:13:56', NULL),
(163, 'testimonials', 'Chloe Bennett', 'Home Cleaning • St Albans', 'Friendly, reliable, and never rushed. Easily the most thoughtful cleaning service we have used in Melbourne’s west.', NULL, NULL, NULL, NULL, 9, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-9-chloe-bennett', NULL, NULL, NULL, 'Chloe Bennett', NULL, NULL, NULL, NULL, '2026-11-29 11:14:56', NULL),
(164, 'testimonials', 'Hassan Al-Mansoor', 'Support Coordinator • Keilor', 'Prompt responses, transparent scheduling, and participants consistently speak highly of their team.', NULL, NULL, NULL, NULL, 10, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-10-hassan-al-mansoor', NULL, NULL, NULL, 'Hassan Al-Mansoor', NULL, NULL, NULL, NULL, '2026-11-29 11:15:56', NULL),
(165, 'testimonials', 'Grace Williams', 'Accommodation Support • Tarneit', 'Every visit feels calm and supportive. They encourage independence while always being there when needed.', NULL, NULL, NULL, NULL, 11, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-11-grace-williams', NULL, NULL, NULL, 'Grace Williams', NULL, NULL, NULL, NULL, '2026-11-29 11:16:56', NULL),
(166, 'testimonials', 'Daniel Kim', 'Deep Cleaning • Truganina', 'Outstanding kitchen and bathroom detailing. Safe products, zero harsh fumes, and great results.', NULL, NULL, NULL, NULL, 12, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-12-daniel-kim', NULL, NULL, NULL, 'Daniel Kim', NULL, NULL, NULL, NULL, '2026-11-29 11:17:56', NULL),
(167, 'testimonials', 'Natalie Brooks', 'Family Carer • Hillside', 'Reliable week after week. We never have to repeat instructions because they genuinely pay attention.', NULL, NULL, NULL, NULL, 13, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-13-natalie-brooks', NULL, NULL, NULL, 'Natalie Brooks', NULL, NULL, NULL, NULL, '2026-11-29 11:18:56', NULL),
(168, 'testimonials', 'Tomislav Kovac', 'Home Cleaning • Sydenham', 'Consistent quality and a warm, respectful attitude every fortnight. Highly recommended for busy households.', NULL, NULL, NULL, NULL, 14, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-14-tomislav-kovac', NULL, NULL, NULL, 'Tomislav Kovac', NULL, NULL, NULL, NULL, '2026-11-29 11:19:56', NULL),
(169, 'testimonials', 'Amina Yusuf', 'Accommodation Support • Footscray', 'They helped set up a comfortable, practical home routine that actually fits my energy and schedule.', NULL, NULL, NULL, NULL, 15, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-15-amina-yusuf', NULL, NULL, NULL, 'Amina Yusuf', NULL, NULL, NULL, NULL, '2026-11-29 11:20:56', NULL),
(170, 'testimonials', 'Benjamin Clarke', 'Home Cleaning • Altona Meadows', 'Spotless floors, tidy living areas, and zero stress. Booking and rescheduling is always straightforward.', NULL, NULL, NULL, NULL, 16, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-16-benjamin-clarke', NULL, NULL, NULL, 'Benjamin Clarke', NULL, NULL, NULL, NULL, '2026-11-29 11:21:56', NULL),
(171, 'testimonials', 'Mei-Ling Zhou', 'Support Coordinator • Braybrook', 'A dependable local provider in Western Melbourne that delivers on what they promise without any fuss.', NULL, NULL, NULL, NULL, 17, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-17-mei-ling-zhou', NULL, NULL, NULL, 'Mei-Ling Zhou', NULL, NULL, NULL, NULL, '2026-11-29 11:22:56', NULL),
(172, 'testimonials', 'Joshua Taylor', 'Accommodation Support • Delahey', 'Polite, patient, and genuinely caring. They treat my home with complete respect at every visit.', NULL, NULL, NULL, NULL, 18, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-18-joshua-taylor', NULL, NULL, NULL, 'Joshua Taylor', NULL, NULL, NULL, NULL, '2026-11-29 11:23:56', NULL),
(173, 'testimonials', 'Hannah Edwards', 'Deep Cleaning • Hoppers Crossing', 'They transformed our living space before family visited. Thorough, gentle, and very easy to communicate with.', NULL, NULL, NULL, NULL, 19, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-19-hannah-edwards', NULL, NULL, NULL, 'Hannah Edwards', NULL, NULL, NULL, NULL, '2026-11-29 11:24:56', NULL),
(174, 'testimonials', 'Samir Verma', 'Home Cleaning • Rockbank', 'Always on time, great attention to detail, and very fair pricing for the level of care provided.', NULL, NULL, NULL, NULL, 20, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-20-samir-verma', NULL, NULL, NULL, 'Samir Verma', NULL, NULL, NULL, NULL, '2026-11-29 11:25:56', NULL),
(175, 'testimonials', 'Olivia Martin', 'Family Carer • Fraser Rise', 'Mum feels completely comfortable having the team in her home, which means everything to us.', NULL, NULL, NULL, NULL, 21, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-21-olivia-martin', NULL, NULL, NULL, 'Olivia Martin', NULL, NULL, NULL, NULL, '2026-11-29 11:26:56', NULL),
(176, 'testimonials', 'Lucas Fernandez', 'Accommodation Support • Cairnlea', 'Practical help with daily living and home organisation that makes each week run so much smoother.', NULL, NULL, NULL, NULL, 22, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-22-lucas-fernandez', NULL, NULL, NULL, 'Lucas Fernandez', NULL, NULL, NULL, NULL, '2026-11-29 11:27:56', NULL),
(177, 'testimonials', 'Zoe Papadopoulos', 'Home Cleaning • Avondale Heights', 'Thoughtful, quiet, and super thorough. Coming home after their visit is the best part of my week.', NULL, NULL, NULL, NULL, 23, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-23-zoe-papadopoulos', NULL, NULL, NULL, 'Zoe Papadopoulos', NULL, NULL, NULL, NULL, '2026-11-29 11:28:56', NULL),
(178, 'testimonials', 'Noah Campbell', 'Support Coordinator • Derrimut', 'Great documentation, reliable attendance, and participants feel genuinely heard and respected.', NULL, NULL, NULL, NULL, 24, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-24-noah-campbell', NULL, NULL, NULL, 'Noah Campbell', NULL, NULL, NULL, NULL, '2026-11-29 11:29:56', NULL),
(179, 'testimonials', 'Fatima Zahra', 'Accommodation Support • Laverton', 'They take the time to understand cultural and personal preferences in the home. Truly person-first care.', NULL, NULL, NULL, NULL, 25, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-25-fatima-zahra', NULL, NULL, NULL, 'Fatima Zahra', NULL, NULL, NULL, NULL, '2026-11-29 11:30:56', NULL),
(180, 'testimonials', 'Ethan White', 'Home Cleaning • Kurunjang', 'Consistent, friendly team who never cut corners. Our windows, kitchen, and bathrooms look brand new.', NULL, NULL, NULL, NULL, 26, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-26-ethan-white', NULL, NULL, NULL, 'Ethan White', NULL, NULL, NULL, NULL, '2026-11-29 11:31:56', NULL),
(181, 'testimonials', 'Sophie Anderson', 'Family Carer • Plumpton', 'Easy to deal with from the very first phone call. Practical, kind, and completely reliable.', NULL, NULL, NULL, NULL, 27, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-27-sophie-anderson', NULL, NULL, NULL, 'Sophie Anderson', NULL, NULL, NULL, NULL, '2026-11-29 11:32:56', NULL),
(182, 'testimonials', 'Rajesh Nair', 'Home Cleaning • Albion', 'Safe, eco-conscious cleaning that leaves the whole house fresh without overpowering chemical smells.', NULL, NULL, NULL, NULL, 28, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-28-rajesh-nair', NULL, NULL, NULL, 'Rajesh Nair', NULL, NULL, NULL, NULL, '2026-11-29 11:33:56', NULL),
(183, 'testimonials', 'Isabella Rossi', 'Accommodation Support • Keilor Downs', 'Warm, encouraging support that helps maintain a clean, comfortable, and independent living space.', NULL, NULL, NULL, NULL, 29, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-29-isabella-rossi', NULL, NULL, NULL, 'Isabella Rossi', NULL, NULL, NULL, NULL, '2026-11-29 11:34:56', NULL),
(184, 'testimonials', 'Caleb Murphy', 'Deep Cleaning • Wyndham Vale', 'Booked a full spring clean and could not be happier. Professional from start to finish.', NULL, NULL, NULL, NULL, 30, 'published', 0, 1, '2026-11-29 06:06:56', '2026-11-29 06:25:35', NULL, 'testimonial-30-caleb-murphy', NULL, NULL, NULL, 'Caleb Murphy', NULL, NULL, NULL, NULL, '2026-11-29 11:35:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
CREATE TABLE IF NOT EXISTS `services` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `short_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `full_description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `features` json DEFAULT NULL,
  `icon` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_card` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'summary_large_image',
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `is_trending` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `twitter_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `twitter_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `categories` json DEFAULT NULL,
  `banner_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `original_slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_original_slug_index` (`original_slug`),
  KEY `services_published_at_index` (`published_at`),
  KEY `services_is_trending_index` (`is_trending`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `slug`, `title`, `category`, `short_description`, `full_description`, `features`, `icon`, `image`, `meta_title`, `meta_description`, `meta_keywords`, `og_title`, `og_description`, `og_image`, `canonical_url`, `twitter_card`, `status`, `is_trending`, `sort_order`, `created_at`, `updated_at`, `deleted_at`, `twitter_title`, `twitter_description`, `twitter_image`, `author_id`, `categories`, `banner_image`, `gallery`, `original_slug`, `published_at`) VALUES
(1, 'accommodation-support', 'Accommodation Support', 'accommodation', 'Practical assistance with accommodation-related enquiries, guided by your needs, preferences and what helps you feel comfortable.', '<p>Practical assistance with accommodation-related enquiries, guided by your needs, preferences and what helps you feel comfortable.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Accommodation Support that respects your routines, privacy, and personal goals.</p>', '[\"Individualised housing suitability guidance\", \"Support with daily living routines in your home\", \"Coordination with family and support coordinators\", \"Respectful transition and move-in planning\"]', 'home', 'uploads/2026/11/services/thumbs/accommodation-support-thumb.webp', 'Accommodation Support | Sayo Bright Future', 'Practical assistance with accommodation-related enquiries, guided by your needs, preferences and what helps you feel comfortable.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 1, 1, '2026-11-24 22:43:47', '2026-11-29 12:20:32', NULL, NULL, NULL, NULL, NULL, '[\"accommodation\"]', 'uploads/2026/11/services/banners/accommodation-support-banner.webp', NULL, 'accommodation-support', NULL),
(2, 'cleaning-services', 'Cleaning Services', 'cleaning', 'Professional residential cleaning to help keep everyday living spaces fresh, hygienic, tidy, and welcoming.', '<p>Professional residential cleaning to help keep everyday living spaces fresh, hygienic, tidy, and welcoming.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Cleaning Services that respects your routines, privacy, and personal goals.</p>', '[\"Routine weekly or fortnightly home cleans\", \"Kitchen, bathroom, and living area sanitisation\", \"Flexible scheduling around your household routine\", \"Safe, non-intrusive support workers\"]', 'sparkles', 'uploads/2026/11/services/thumbs/cleaning-services-thumb.webp', 'Cleaning Services | Sayo Bright Future', 'Professional residential cleaning to help keep everyday living spaces fresh, hygienic, tidy, and welcoming.', NULL, 'Social card headline', 'Social card description', 'assets/hero.jpg', NULL, 'summary', 'published', 1, 2, '2026-11-24 22:43:47', '2026-11-29 12:20:33', NULL, 'X card headline', NULL, NULL, NULL, '[\"cleaning\"]', 'uploads/2026/11/services/banners/cleaning-services-banner.webp', '[\"uploads/2026/11/welcome.webp\", \"uploads/2026/11/detail.webp\"]', 'cleaning-services', NULL),
(29, 'short-term-accommodation', 'Short-Term Accommodation', 'accommodation', 'Comfortable short-term respite stays designed to give participants and carers a supportive, refreshing break.', '<p>Comfortable short-term respite stays designed to give participants and carers a supportive, refreshing break.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Short-Term Accommodation that respects your routines, privacy, and personal goals.</p>', '[\"Warm, home-like respite environments\", \"24/7 tailored personal and meal support\", \"Engaging community and leisure activities\", \"Flexible stay durations to suit your plan\"]', NULL, 'uploads/2026/11/services/thumbs/short-term-accommodation-thumb.webp', 'Short-Term Accommodation | Sayo Bright Future', 'Comfortable short-term respite stays designed to give participants and carers a supportive, refreshing break.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 1, 3, '2026-11-29 12:20:35', '2026-11-29 12:20:35', NULL, NULL, NULL, NULL, NULL, '[\"accommodation\"]', 'uploads/2026/11/services/banners/short-term-accommodation-banner.webp', NULL, 'short-term-accommodation', NULL),
(30, 'supported-independent-living', 'Supported Independent Living', 'accommodation', 'Structured daily living assistance in shared or individual homes so you can live with greater confidence and autonomy.', '<p>Structured daily living assistance in shared or individual homes so you can live with greater confidence and autonomy.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Supported Independent Living that respects your routines, privacy, and personal goals.</p>', '[\"Daily personal care and household skill building\", \"Compatible housemate matching and shared routines\", \"Medication prompts and health appointment support\", \"Consistent, dedicated support roster\"]', NULL, 'uploads/2026/11/services/thumbs/supported-independent-living-thumb.webp', 'Supported Independent Living | Sayo Bright Future', 'Structured daily living assistance in shared or individual homes so you can live with greater confidence and autonomy.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 1, 4, '2026-11-29 12:20:36', '2026-11-29 12:20:36', NULL, NULL, NULL, NULL, NULL, '[\"accommodation\"]', 'uploads/2026/11/services/banners/supported-independent-living-banner.webp', NULL, 'supported-independent-living', NULL),
(31, 'deep-spring-cleaning', 'Deep & Spring Cleaning', 'cleaning', 'Detailed top-to-bottom cleaning for kitchens, bathrooms, windows, and hard-to-reach areas that need extra care.', '<p>Detailed top-to-bottom cleaning for kitchens, bathrooms, windows, and hard-to-reach areas that need extra care.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Deep & Spring Cleaning that respects your routines, privacy, and personal goals.</p>', '[\"Oven, rangehood, and cupboard detailing\", \"Skirting boards, sills, and interior glass\", \"Bathroom descaling and grout refresh\", \"Ideal for seasonal resets or inspections\"]', NULL, 'uploads/2026/11/services/thumbs/deep-spring-cleaning-thumb.webp', 'Deep & Spring Cleaning | Sayo Bright Future', 'Detailed top-to-bottom cleaning for kitchens, bathrooms, windows, and hard-to-reach areas that need extra care.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 1, 5, '2026-11-29 12:20:38', '2026-11-29 12:20:38', NULL, NULL, NULL, NULL, NULL, '[\"cleaning\"]', 'uploads/2026/11/services/banners/deep-spring-cleaning-banner.webp', NULL, 'deep-spring-cleaning', NULL),
(32, 'end-of-lease-cleaning', 'End of Lease Cleaning', 'cleaning', 'Checklist-driven vacate cleaning to help ensure a smooth, stress-free handover when moving to a new home.', '<p>Checklist-driven vacate cleaning to help ensure a smooth, stress-free handover when moving to a new home.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver End of Lease Cleaning that respects your routines, privacy, and personal goals.</p>', '[\"Real-estate standard room-by-room checklist\", \"Carpet vacuuming and hard-floor mopping\", \"Cupboard, wall spot, and fixture cleaning\", \"Reliable timing aligned with moving day\"]', NULL, 'uploads/2026/11/services/thumbs/end-of-lease-cleaning-thumb.webp', 'End of Lease Cleaning | Sayo Bright Future', 'Checklist-driven vacate cleaning to help ensure a smooth, stress-free handover when moving to a new home.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 1, 6, '2026-11-29 12:20:39', '2026-11-29 12:20:39', NULL, NULL, NULL, NULL, NULL, '[\"cleaning\"]', 'uploads/2026/11/services/banners/end-of-lease-cleaning-banner.webp', NULL, 'end-of-lease-cleaning', NULL),
(33, 'assistance-with-daily-life', 'Assistance with Daily Life', 'daily-living', 'Respectful, hands-on support with morning and evening routines, meal preparation, and everyday household tasks.', '<p>Respectful, hands-on support with morning and evening routines, meal preparation, and everyday household tasks.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Assistance with Daily Life that respects your routines, privacy, and personal goals.</p>', '[\"Dignified personal hygiene and grooming support\", \"Nutritious meal planning and cooking together\", \"Laundry, bed-making, and light home upkeep\", \"Support paced to your comfort and goals\"]', NULL, 'uploads/2026/11/services/thumbs/assistance-with-daily-life-thumb.webp', 'Assistance with Daily Life | Sayo Bright Future', 'Respectful, hands-on support with morning and evening routines, meal preparation, and everyday household tasks.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 7, '2026-11-29 12:20:41', '2026-11-29 12:20:41', NULL, NULL, NULL, NULL, NULL, '[\"daily-living\"]', 'uploads/2026/11/services/banners/assistance-with-daily-life-banner.webp', NULL, 'assistance-with-daily-life', NULL),
(34, 'community-participation', 'Community Participation', 'general-support', 'Encouraging one-on-one support to join local groups, pursue hobbies, attend events, and build lasting friendships.', '<p>Encouraging one-on-one support to join local groups, pursue hobbies, attend events, and build lasting friendships.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Community Participation that respects your routines, privacy, and personal goals.</p>', '[\"Transport and accompaniment to local activities\", \"Support to join clubs, classes, or volunteering\", \"Confidence building in social settings\", \"Tailored outings matched to your interests\"]', NULL, 'uploads/2026/11/services/thumbs/community-participation-thumb.webp', 'Community Participation | Sayo Bright Future', 'Encouraging one-on-one support to join local groups, pursue hobbies, attend events, and build lasting friendships.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 8, '2026-11-29 12:20:42', '2026-11-29 12:20:42', NULL, NULL, NULL, NULL, NULL, '[\"general-support\"]', 'uploads/2026/11/services/banners/community-participation-banner.webp', NULL, 'community-participation', NULL),
(35, 'support-coordination', 'Support Coordination', 'support-coordination', 'Clear, practical guidance to help you understand your NDIS plan, connect with providers, and coordinate supports.', '<p>Clear, practical guidance to help you understand your NDIS plan, connect with providers, and coordinate supports.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Support Coordination that respects your routines, privacy, and personal goals.</p>', '[\"Step-by-step NDIS plan implementation\", \"Provider sourcing and service agreement setup\", \"Budget tracking and plan review preparation\", \"Advocacy and crisis-planning support\"]', NULL, 'uploads/2026/11/services/thumbs/support-coordination-thumb.webp', 'Support Coordination | Sayo Bright Future', 'Clear, practical guidance to help you understand your NDIS plan, connect with providers, and coordinate supports.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 9, '2026-11-29 12:20:44', '2026-11-29 12:20:44', NULL, NULL, NULL, NULL, NULL, '[\"support-coordination\"]', 'uploads/2026/11/services/banners/support-coordination-banner.webp', NULL, 'support-coordination', NULL),
(36, 'community-nursing-care', 'Community Nursing Care', 'community-nursing', 'Qualified nursing care delivered in the comfort of your home, covering wound care, medication, and health monitoring.', '<p>Qualified nursing care delivered in the comfort of your home, covering wound care, medication, and health monitoring.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Community Nursing Care that respects your routines, privacy, and personal goals.</p>', '[\"Registered nurse health assessments\", \"Wound dressing and post-hospital care\", \"Medication management and education\", \"Collaboration with your GP and specialists\"]', NULL, 'uploads/2026/11/services/thumbs/community-nursing-care-thumb.webp', 'Community Nursing Care | Sayo Bright Future', 'Qualified nursing care delivered in the comfort of your home, covering wound care, medication, and health monitoring.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 10, '2026-11-29 12:20:45', '2026-11-29 12:20:45', NULL, NULL, NULL, NULL, NULL, '[\"community-nursing\"]', 'uploads/2026/11/services/banners/community-nursing-care-banner.webp', NULL, 'community-nursing-care', NULL),
(37, 'transport-travel-training', 'Transport & Travel Training', 'daily-living', 'Reliable door-to-door transport and practical travel training so you can get to appointments, work, and study safely.', '<p>Reliable door-to-door transport and practical travel training so you can get to appointments, work, and study safely.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Transport & Travel Training that respects your routines, privacy, and personal goals.</p>', '[\"Safe, punctual rides to medical appointments\", \"Public transport confidence and route practice\", \"Support with grocery trips and errands\", \"Friendly, vetted support drivers\"]', NULL, 'uploads/2026/11/services/thumbs/transport-travel-training-thumb.webp', 'Transport & Travel Training | Sayo Bright Future', 'Reliable door-to-door transport and practical travel training so you can get to appointments, work, and study safely.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 11, '2026-11-29 12:20:47', '2026-11-29 12:20:47', NULL, NULL, NULL, NULL, NULL, '[\"daily-living\"]', 'uploads/2026/11/services/banners/transport-travel-training-banner.webp', NULL, 'transport-travel-training', NULL),
(38, 'domestic-assistance-laundry', 'Domestic Assistance & Laundry', 'cleaning', 'Consistent help with washing, ironing, linen changes, and keeping everyday household chores manageable.', '<p>Consistent help with washing, ironing, linen changes, and keeping everyday household chores manageable.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Domestic Assistance & Laundry that respects your routines, privacy, and personal goals.</p>', '[\"Sorting, washing, drying, and folding laundry\", \"Fresh bed linen changes and towel rotation\", \"Dishwashing and pantry organisation\", \"Tailored weekly household checklists\"]', NULL, 'uploads/2026/11/services/thumbs/domestic-assistance-laundry-thumb.webp', 'Domestic Assistance & Laundry | Sayo Bright Future', 'Consistent help with washing, ironing, linen changes, and keeping everyday household chores manageable.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 12, '2026-11-29 12:20:48', '2026-11-29 12:20:48', NULL, NULL, NULL, NULL, NULL, '[\"cleaning\"]', 'uploads/2026/11/services/banners/domestic-assistance-laundry-banner.webp', NULL, 'domestic-assistance-laundry', NULL),
(39, 'life-skills-development', 'Life Skills Development', 'daily-living', 'Practical coaching in budgeting, cooking, digital literacy, and time management to grow your everyday independence.', '<p>Practical coaching in budgeting, cooking, digital literacy, and time management to grow your everyday independence.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Life Skills Development that respects your routines, privacy, and personal goals.</p>', '[\"Hands-on kitchen and meal-prep coaching\", \"Simple weekly budgeting and bill routines\", \"Digital safety and online appointment booking\", \"Goal-focused progress at your own pace\"]', NULL, 'uploads/2026/11/services/thumbs/life-skills-development-thumb.webp', 'Life Skills Development | Sayo Bright Future', 'Practical coaching in budgeting, cooking, digital literacy, and time management to grow your everyday independence.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 13, '2026-11-29 12:20:49', '2026-11-29 12:20:49', NULL, NULL, NULL, NULL, NULL, '[\"daily-living\"]', 'uploads/2026/11/services/banners/life-skills-development-banner.webp', NULL, 'life-skills-development', NULL),
(40, 'yard-garden-maintenance', 'Yard & Garden Maintenance', 'general-support', 'Keep pathways clear, lawns neat, and outdoor spaces safe and enjoyable all year round.', '<p>Keep pathways clear, lawns neat, and outdoor spaces safe and enjoyable all year round.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Yard & Garden Maintenance that respects your routines, privacy, and personal goals.</p>', '[\"Lawn mowing, edging, and green-waste removal\", \"Weeding, pruning, and pathway clearing\", \"Safe outdoor access for mobility aids\", \"Scheduled seasonal garden upkeep\"]', NULL, 'uploads/2026/11/services/thumbs/yard-garden-maintenance-thumb.webp', 'Yard & Garden Maintenance | Sayo Bright Future', 'Keep pathways clear, lawns neat, and outdoor spaces safe and enjoyable all year round.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 14, '2026-11-29 12:20:51', '2026-11-29 12:20:51', NULL, NULL, NULL, NULL, NULL, '[\"general-support\"]', 'uploads/2026/11/services/banners/yard-garden-maintenance-banner.webp', NULL, 'yard-garden-maintenance', NULL),
(41, 'transitional-housing-support', 'Transitional Housing Support', 'accommodation', 'Dedicated support when moving from hospital, family care, or temporary housing into a stable, longer-term home.', '<p>Dedicated support when moving from hospital, family care, or temporary housing into a stable, longer-term home.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Transitional Housing Support that respects your routines, privacy, and personal goals.</p>', '[\"Coordinated discharge and move-in planning\", \"Home setup and essential living readiness\", \"Establishing new local support networks\", \"Regular check-ins during your first months\"]', NULL, 'uploads/2026/11/services/thumbs/transitional-housing-support-thumb.webp', 'Transitional Housing Support | Sayo Bright Future', 'Dedicated support when moving from hospital, family care, or temporary housing into a stable, longer-term home.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 15, '2026-11-29 12:20:52', '2026-11-29 12:20:52', NULL, NULL, NULL, NULL, NULL, '[\"accommodation\"]', 'uploads/2026/11/services/banners/transitional-housing-support-banner.webp', NULL, 'transitional-housing-support', NULL),
(42, 'meal-preparation-nutrition', 'Meal Preparation & Nutrition', 'daily-living', 'Support with menu planning, grocery shopping, and preparing fresh, dietary-aware meals in your own kitchen.', '<p>Support with menu planning, grocery shopping, and preparing fresh, dietary-aware meals in your own kitchen.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Meal Preparation & Nutrition that respects your routines, privacy, and personal goals.</p>', '[\"Culturally respectful and dietary-safe menus\", \"Fresh batch cooking for busy weeks\", \"Safe food handling and kitchen hygiene\", \"Shopping list planning within your budget\"]', NULL, 'uploads/2026/11/services/thumbs/meal-preparation-nutrition-thumb.webp', 'Meal Preparation & Nutrition | Sayo Bright Future', 'Support with menu planning, grocery shopping, and preparing fresh, dietary-aware meals in your own kitchen.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 16, '2026-11-29 12:20:53', '2026-11-29 12:20:53', NULL, NULL, NULL, NULL, NULL, '[\"daily-living\"]', 'uploads/2026/11/services/banners/meal-preparation-nutrition-banner.webp', NULL, 'meal-preparation-nutrition', NULL),
(43, 'in-home-respite-care', 'In-Home Respite Care', 'general-support', 'Trusted, compassionate in-home support so family carers can rest, attend appointments, or recharge with peace of mind.', '<p>Trusted, compassionate in-home support so family carers can rest, attend appointments, or recharge with peace of mind.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver In-Home Respite Care that respects your routines, privacy, and personal goals.</p>', '[\"Familiar, calm care inside your own home\", \"Continuity with existing daily routines\", \"Daytime, evening, or weekend coverage\", \"Clear communication with family carers\"]', NULL, 'uploads/2026/11/services/thumbs/in-home-respite-care-thumb.webp', 'In-Home Respite Care | Sayo Bright Future', 'Trusted, compassionate in-home support so family carers can rest, attend appointments, or recharge with peace of mind.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 17, '2026-11-29 12:20:55', '2026-11-29 12:20:55', NULL, NULL, NULL, NULL, NULL, '[\"general-support\"]', 'uploads/2026/11/services/banners/in-home-respite-care-banner.webp', NULL, 'in-home-respite-care', NULL),
(44, 'medication-health-monitoring', 'Medication & Health Monitoring', 'community-nursing', 'Structured clinical oversight and timely prompts to support safe medication routines and ongoing wellbeing.', '<p>Structured clinical oversight and timely prompts to support safe medication routines and ongoing wellbeing.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Medication & Health Monitoring that respects your routines, privacy, and personal goals.</p>', '[\"Vital signs and chronic-condition monitoring\", \"Webster-pak and medication schedule checks\", \"Clear documentation for your care team\", \"Early escalation if health needs change\"]', NULL, 'uploads/2026/11/services/thumbs/medication-health-monitoring-thumb.webp', 'Medication & Health Monitoring | Sayo Bright Future', 'Structured clinical oversight and timely prompts to support safe medication routines and ongoing wellbeing.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 18, '2026-11-29 12:20:56', '2026-11-29 12:20:56', NULL, NULL, NULL, NULL, NULL, '[\"community-nursing\"]', 'uploads/2026/11/services/banners/medication-health-monitoring-banner.webp', NULL, 'medication-health-monitoring', NULL),
(45, 'specialist-support-coordination', 'Specialist Support Coordination', 'support-coordination', 'Experienced coordination for participants with complex needs, helping align clinical, housing, and community services.', '<p>Experienced coordination for participants with complex needs, helping align clinical, housing, and community services.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Specialist Support Coordination that respects your routines, privacy, and personal goals.</p>', '[\"Multi-agency care team alignment\", \"Risk mitigation and crisis response planning\", \"Detailed NDIS reporting and evidence gathering\", \"Consistent single point of contact\"]', NULL, 'uploads/2026/11/services/thumbs/specialist-support-coordination-thumb.webp', 'Specialist Support Coordination | Sayo Bright Future', 'Experienced coordination for participants with complex needs, helping align clinical, housing, and community services.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 19, '2026-11-29 12:20:57', '2026-11-29 12:20:57', NULL, NULL, NULL, NULL, NULL, '[\"support-coordination\"]', 'uploads/2026/11/services/banners/specialist-support-coordination-banner.webp', NULL, 'specialist-support-coordination', NULL),
(46, 'home-safety-modification-support', 'Home Safety & Setup Support', 'general-support', 'Practical assistance organising living spaces, reducing trip hazards, and coordinating everyday home accessibility.', '<p>Practical assistance organising living spaces, reducing trip hazards, and coordinating everyday home accessibility.</p><p>At Sayo Bright Future, our team works closely with you, your family, and your support network to deliver Home Safety & Setup Support that respects your routines, privacy, and personal goals.</p>', '[\"Room layout and clutter-reduction support\", \"Coordination with occupational therapists\", \"Smoke alarm, lighting, and access checks\", \"Tailored setup for comfort and safety\"]', NULL, 'uploads/2026/11/services/thumbs/home-safety-modification-support-thumb.webp', 'Home Safety & Setup Support | Sayo Bright Future', 'Practical assistance organising living spaces, reducing trip hazards, and coordinating everyday home accessibility.', NULL, NULL, NULL, NULL, NULL, 'summary_large_image', 'published', 0, 20, '2026-11-29 12:20:59', '2026-11-29 12:20:59', NULL, NULL, NULL, NULL, NULL, '[\"general-support\"]', 'uploads/2026/11/services/banners/home-safety-modification-support-banner.webp', NULL, 'home-safety-modification-support', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('DHNF7VPeVoEhpaOUJGgoxmjU4WtQ9TNf1A6i1kJY', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTFc0ZHg3YkFoMkRGNkl5a2x2cVFZVGg1bmlXTzV2N1VnSmNuaUhrMyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9wYWdlcy8yMS9lZGl0Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1795979521),
('L0MEEBnhQQE4AqfPR2HC9Y4t96AjiJcqZDY761ay', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWnJadDNob0hPMXQ0VE9EeXlvQmtRTXlrcjVGNEtvWld6a1JJMTVOZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795982967),
('4wGAOI1u3pZt7Pfzs82RirdX8BKV2y9tDxqxwryB', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR0F3ZWxpbG55ZlpibDNZR21vc0RSUW9IUjNmV0R1QnBlUmhyYVdLTiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795981472),
('tF3MiPHcX7nmHTwmZv4tSn7xr2y6iPkheGUppP2h', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiclVOYmJsWEJ4RnRXVzl0VXVSb0xkTWVydkQwUTNzcVd0eVB0d21qNCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTU6Imh0dHA6Ly9sb2NhbGhvc3QvYmxvZy9hY2NvbW1vZGF0aW9uLXN1cHBvcnQvcHJlcGFyaW5nLWZvci1hbi1hY2NvbW1vZGF0aW9uLXN1cHBvcnQtY29udmVyc2F0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795982325),
('335AS7EHM2DA1uijGoLqOHCvetPoLto34TSQ9N1x', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmE3cVl2OUxvcUg4ZTUxMkxBYnRpTEFRTFZEQ0dtWHNzeGY0M3Q5QSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795980080),
('ho9RXBy3wn2T91VkUOeR0fgt60RQAUc6Ke4YKM6k', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYUhrbnhBV0pPRDJ6ZU1uY3RoS204bWR2dnNheWRvQ29JMm5INEJOQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795980100),
('AM8v5K3r79sETeTDwAEO8t5ONBHw6A08YfDICrwV', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRHI3UGpUYTRxNGZvcGEzR25jUDlOMkNoVzNMV0xFckxyWFoyS21ZTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795981450),
('W1qWqD5jPsvsanMPUGuKzOAzh8q2hGVtvi9an0xo', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0dXMnFobjlzbWJkbDlmSWR1ZXhUYmhsRk9JOXJwWnF5UkFKZ1gxOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795980950),
('W9kZm7rJA0dJBoHUDx4D1bjOXfgCZfvMFqXz8vq5', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicjZwNUZTZ0JIUDRpTkhPVko4cEdkbktvdXZadWo1SDlXd0dJekpwTiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795980971),
('KN6yj6GubcFVtoOkZzrY3K0N1uCC7TkiOoPGS8OZ', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYkgzZzluQzNBcjNRZ1pvVVNYVlJ0TmxJdWZmNmNzOEg1M0dPbmczZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHA6Ly9sb2NhbGhvc3QvZ2FsbGVyeSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795981068),
('1RSCeuBwB7ONznStlPohTWJdoVkJgMLRsxIK2D1n', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV292Vm5lNVlUZ2h5blNQUFNOR0J6b2o1amdLTHBJV1FoN2FZQlU1MCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795981118),
('OPPtIYlYT66Qq1BwGuOwiQ3jOUaxiGBMZkqco93K', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQWFUMHFEWmtHU3p2ckN2ZzE3WVFlbDN1ZmNyY3pRMXZMY1JRRUI3cyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHA6Ly9sb2NhbGhvc3QvZ2FsbGVyeSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795981119),
('IHjYJQmuEkupPXLQtBWOoCcxD5nqel8VmxNOhs5F', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTlk2aDJ2SnRVN3NxZkY3NTZVcGtOY0N3ZU0wT3FHNGZWU2dFaWdsMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795982528),
('gDEHPDH8YnifzJPrZlEIOYVY7LhpSpSW0m5IuHjU', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWDlhSGVTREhoUVRBOEN4YTU4YlNHNmhIOVRpYXVvNzdWdURhU0RBVCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795983125),
('Mg5NKG1gHhSicRnsL8BVYIFOZPqlZnRVXCfENuA2', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoielpyWVZ2MllmVDB3eTR5T0hNYnhZd3NaMTltTHUwd3RraFZyeWVHVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795983149),
('zcYhglCiLkRxkYj7mDOwT800RqUp9nKXnk5Nh9bl', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMzNVVmo0VkhxcHFEMEZNZEpCaTdiNkpQRUFDUW4yQm5tdWx4dDZQbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795983182),
('zgDM98E2niL0UUTjPmpzEnH5p9JaKdAc1Wn3Ujti', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaDNtaGROVkpleG1zTHVsempDa1A1WW91VWZLb0o2MnRYR01pOFFZRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795982989),
('RmB9zEXVpLkE0ph1qZHS8fsqatQUHSmuQ6RloIub', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiekh0ckJXN1F2VFFJNkJRR1dLM0NIWmFISklRVjFlV2g0OUJnaW0yVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795983010),
('FtACS6KY5JBUaxHnihpuB7fDXeIjjprZ7EYOZryS', 327, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:156.0) Gecko/20100101 Firefox/156.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVlN5MkFGa3U5MnhxbTdwVFROaHFHTVlXbkFtNk9HZWVhUGpFUGNrbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kb2N1bWVudGF0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MzI3O30=', 1795981722),
('gAOGM2yr5P9pBzsyGRGu8Vd3W0SJAuWyZPjxz2un', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSEt4UHZKNzJkSnc1dnpwNjhxM2k1T3BaUmxDNlh0Y0R5WDY4aVNMaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTU6Imh0dHA6Ly9sb2NhbGhvc3QvYmxvZy9hY2NvbW1vZGF0aW9uLXN1cHBvcnQvcHJlcGFyaW5nLWZvci1hbi1hY2NvbW1vZGF0aW9uLXN1cHBvcnQtY29udmVyc2F0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795982461),
('Y9eYYRVdt4VLP4y1NoFCkawRZmrSXAhlBMTzUMTC', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNlEzMVgwNkxadTBkTU9hUEkyMXR6MDBIcUR1enVMMjVvR2ZuQkpEQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6OTU6Imh0dHA6Ly9sb2NhbGhvc3QvYmxvZy9hY2NvbW1vZGF0aW9uLXN1cHBvcnQvcHJlcGFyaW5nLWZvci1hbi1hY2NvbW1vZGF0aW9uLXN1cHBvcnQtY29udmVyc2F0aW9uIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1795982417),
('hje4zLCnxe8I67o2oS9sUOFYlAL5UbFQVk7FDOHh', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOXVRV0dXOTZPM3kwV3RQdlJ6eHFlSGEwUUhrUXhiSUpRNTNzQmxLOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795979816),
('kogUQxdyzc12UmDxT5HhtD7XeyrDuTBBaMKFfkuv', 1, '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZlp1cWYzMlJCWkk4TnRpY2FsU282SnltWVdFM0RON0V0VkZoSndvbCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly9sb2NhbGhvc3Qvc2F5YnJpZ2h0ZnV0dXJlL2NvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTg6ImFkbWluX2xhc3RfbWVudV9pZCI7aTozO30=', 1795983579),
('DrxlMVO8pLAONNRmNjrDH7O6BfmB6uIYZ4MPGsXa', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWmttOGRYUnRoRHFqOWNzYzhxUm5ua0dmbUJwd1RWZ1ZiOEl0U1FabyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795979768),
('aku1tUBjSUiYkXSYnolQaP35L6vp3jIPalvkIed2', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR1hnWWdGMW51Y0s3VmNVcE1qRXoyU3luTTk0S2prdFROSTJEQk9JdCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795979342),
('cwM677fme2m2Dop4Ese64HG8bmP4aX67QhFWFH46', 1, '127.0.0.1', 'Symfony', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoid1N6c0IzSkZzcjFlRDVLSW53WXdGR0RmdjhGeXdjZ2xJU2lCaGV5UCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3QvYWRtaW4vc210cCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1795979073),
('l2mTtdDgeR6IKiPKfp2Lsi4TKrIQsPpZnV2VOJIl', NULL, '127.0.0.1', 'Symfony', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoid1N6c0IzSkZzcjFlRDVLSW53WXdGR0RmdjhGeXdjZ2xJU2lCaGV5UCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHA6Ly9sb2NhbGhvc3QvZ2FsbGVyeSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1795979073),
('v9GzabnANI20CHBBJb8EiWo3uAKZULwWwJevPWH6', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR0hqR3k0VVhXcWo1UUg1amlXdFFFT2lnRkhFZWNES3Z2UktnSzVxYiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795977224),
('oZ5sxivMFsPqjGb1ESGex8JIGzuK6Fhoi8zH7wWe', NULL, NULL, '', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYTJ2S084dkQ1ZENxcUtBR2p1d3JxS3FId1RnSjR3cmhPNTdGRm4xcyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6ODoiaHR0cDovLzoiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1795979006);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `group` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=134 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(69, 'header_logo', 'uploads/2026/11/sayo.svg', 'options', 'text', '2026-11-27 07:12:05', '2026-11-29 06:37:45'),
(70, 'site_favicon', 'uploads/2026/11/sayo.svg', 'options', 'text', '2026-11-27 07:12:05', '2026-11-29 06:37:45'),
(71, 'common_banner', '', 'options', 'text', '2026-11-27 07:12:05', '2026-11-29 04:43:35'),
(72, 'header_cta_button', '{\"title\":\"Get in Touch\",\"url\":\"/contact\",\"target\":\"_self\"}', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(73, 'header_announcement_bar', 'NDIS-friendly accommodation support & trusted home cleaning across Victoria.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(74, 'company_information', '{\"email_address\":\"info@sayobrightfuture.com.au\",\"phone_number\":\"0402 933 561\",\"address\":\"Caroline Springs, VIC 3336, Australia 2\",\"office_address\":\"Serving Caroline Springs & Greater Melbourne Western Suburbs.\",\"abn\":\"95 688 625 845\",\"acn\":\"688 625 845\",\"google_map_embed\":\"https://www.google.com/maps?q=Caroline+Springs+VIC+3336+Australia&output=embed\",\"footer_tagline\":\"Supporting Better Living, Every Day.\",\"footer_intro\":\"Thoughtful accommodation support and professional cleaning services to help create comfortable, welcoming spaces.\",\"footer_copyright\":\"© Sayo Bright Future Support. All rights reserved.\"}', 'options', 'text', '2026-11-27 07:12:06', '2026-11-29 01:38:38'),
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
(92, 'why_image', 'uploads/2026/11/approach-HPvs9TVu3CzJ.webp', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(93, 'cta_eyebrow', 'Get Started', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(94, 'cta_title', 'Ready for practical support you can rely on?', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(95, 'cta_content', 'Reach out to discuss accommodation support or home cleaning in Caroline Springs and surrounding suburbs.', 'options', 'text', '2026-11-27 07:12:06', '2026-11-27 07:12:06'),
(96, 'cta_button_label', 'Contact Our Team', 'options', 'text', '2026-11-27 07:12:07', '2026-11-27 07:12:07'),
(97, 'cta_button_url', '/contact', 'options', 'text', '2026-11-27 07:12:07', '2026-11-27 07:12:07'),
(98, 'social_follow', '', 'options', 'text', '2026-11-27 07:12:07', '2026-11-27 07:12:07'),
(105, 'auth_register_title', 'Dynamic Register Heading', 'options', 'text', '2026-11-29 01:47:18', '2026-11-29 04:46:35'),
(106, 'auth_register_subtitle', 'Dynamic Register Subheading', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:35'),
(107, 'auth_register_welcome_badge', 'Dynamic Register Badge', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(108, 'auth_register_welcome_title', 'Welcome to Dynamic Register', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(109, 'auth_register_welcome_description', 'Dynamic Register Description Copy', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(110, 'auth_register_bg_image', 'uploads/dynamic-register-bg.jpg', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 14:09:54'),
(111, 'auth_forgot_title', 'Dynamic Forgot Heading', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(112, 'auth_forgot_subtitle', 'Dynamic Forgot Subheading', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(113, 'auth_forgot_welcome_badge', 'Dynamic Forgot Badge', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(114, 'auth_forgot_welcome_title', 'Dynamic Forgot Welcome Title', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(115, 'auth_forgot_welcome_description', 'Dynamic Forgot Description Copy', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 04:46:36'),
(116, 'auth_forgot_bg_image', 'uploads/dynamic-forgot-bg.jpg', 'options', 'text', '2026-11-29 01:47:19', '2026-11-29 14:09:54'),
(123, 'auth_login_title', 'Sign in', 'options', 'text', '2026-11-29 04:44:36', '2026-11-29 04:44:36'),
(124, 'auth_login_subtitle', 'Enter your credentials to access the CMS dashboard', 'options', 'text', '2026-11-29 04:44:36', '2026-11-29 04:44:36'),
(125, 'auth_login_welcome_badge', 'Sayo Bright Future CMS', 'options', 'text', '2026-11-29 04:44:36', '2026-11-29 04:44:36'),
(126, 'auth_login_welcome_title', 'Welcome to Sayo Bright Future', 'options', 'text', '2026-11-29 04:44:36', '2026-11-29 04:44:36'),
(127, 'auth_login_welcome_description', 'Manage pages, services, banners, FAQs, and client enquiries from one unified workspace.', 'options', 'text', '2026-11-29 04:44:36', '2026-11-29 04:44:36'),
(128, 'auth_login_bg_image', 'uploads/2026/11/hero.webp', 'options', 'text', '2026-11-29 04:44:36', '2026-11-29 06:37:44'),
(132, 'module_settings', '{\"services\":true,\"services.categories\":false,\"services.featured_image\":true,\"services.banner_image\":true,\"services.gallery\":true,\"services.seo\":true,\"blog\":true,\"blog.categories\":true,\"blog.tags\":true,\"blog.featured_image\":true,\"blog.banner_image\":true,\"pages\":true,\"pages.banner_image\":true,\"pages.seo\":true,\"banners\":true,\"testimonials\":true,\"faqs\":true,\"media\":true,\"menus\":true,\"acf\":true,\"inquiries\":true}', 'system', 'text', '2026-11-29 09:49:14', '2026-11-29 10:12:50');

-- --------------------------------------------------------

--
-- Table structure for table `smtp_settings`
--

DROP TABLE IF EXISTS `smtp_settings`;
CREATE TABLE IF NOT EXISTS `smtp_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `mailer` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'smtp',
  `host` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `port` smallint UNSIGNED NOT NULL DEFAULT '587',
  `encryption` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'tls',
  `username` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` text COLLATE utf8mb4_unicode_ci,
  `from_address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reply_to_address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_notification_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

DROP TABLE IF EXISTS `terms`;
CREATE TABLE IF NOT EXISTS `terms` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `taxonomy` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'category',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `terms_slug_index` (`slug`),
  KEY `terms_taxonomy_index` (`taxonomy`),
  KEY `terms_parent_id_index` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(16, 'Support Coordination', 'support-coordination-6b066027ac612', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:42:23', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(17, 'Support Coordination', 'support-coordination-6b06603ff31b5', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:42:47', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(18, 'Support Coordination', 'support-coordination-6b06605189352', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:43:05', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(19, 'Community Nursing', 'community-nursing', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-24 22:43:06', '2026-11-24 22:43:06', NULL),
(20, 'Test Blog Category', 'test-blog-cat', 'blog_category', NULL, NULL, 0, '2026-11-24 22:43:06', '2026-11-24 22:43:06', NULL),
(21, 'Test Blog Tag', 'test-blog-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:43:06', '2026-11-24 22:43:06', NULL),
(22, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:43:07', '2026-11-24 22:43:07', '2026-11-24 22:43:07'),
(23, 'Support Coordination', 'support-coordination-6b0660d06015b', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:45:12', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(24, 'Community Nursing', 'community-nursing-1', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-24 22:45:13', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(25, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:45:14', '2026-11-24 22:45:14', '2026-11-24 22:45:14'),
(26, 'Support Coordination', 'support-coordination-6b0661037dd63', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 22:46:03', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(27, 'Community Nursing', 'community-nursing-2', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-24 22:46:04', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(28, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-24 22:46:05', '2026-11-24 22:46:05', '2026-11-24 22:46:05'),
(29, 'Support Coordination', 'support-coordination-6b066ad1e12f9', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-24 23:27:53', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(30, 'Support Coordination', 'support-coordination-6b0679ad2cd21', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:31:17', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(31, 'Community Nursing', 'community-nursing-3', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:31:20', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(32, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:31:21', '2026-11-25 00:31:21', '2026-11-25 00:31:21'),
(33, 'Support Coordination', 'support-coordination-6b067a067ce85', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:32:46', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(34, 'Community Nursing', 'community-nursing-4', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:32:49', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(35, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:32:50', '2026-11-25 00:32:50', '2026-11-25 00:32:50'),
(36, 'Support Coordination', 'support-coordination-6b067a4640624', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:33:50', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(37, 'Community Nursing', 'community-nursing-5', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:33:52', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(38, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:33:53', '2026-11-25 00:33:53', '2026-11-25 00:33:53'),
(39, 'Support Coordination', 'support-coordination-6b067c7e16ae9', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:43:18', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(40, 'Community Nursing', 'community-nursing-6', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:43:23', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(41, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:43:24', '2026-11-25 00:43:24', '2026-11-25 00:43:24'),
(42, 'Support Coordination', 'support-coordination-6b067cc80217d', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:44:32', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(43, 'Community Nursing', 'community-nursing-7', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:44:34', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(44, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:44:35', '2026-11-25 00:44:35', '2026-11-25 00:44:35'),
(45, 'Support Coordination', 'support-coordination-6b067cfd90c41', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:45:25', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(46, 'Community Nursing', 'community-nursing-8', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:45:27', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(47, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:45:28', '2026-11-25 00:45:28', '2026-11-25 00:45:28'),
(48, 'Support Coordination', 'support-coordination-6b067d2892a0a', 'service_category', 'Dedicated NDIS support coordination services.', NULL, 0, '2026-11-25 00:46:08', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(49, 'Community Nursing', 'community-nursing-9', 'service_category', 'Clinical and in-home nursing support services.', NULL, 0, '2026-11-25 00:46:12', '2026-11-29 12:19:51', '2026-11-29 12:19:51'),
(50, 'Temporary Tag', 'temporary-tag', 'blog_tag', NULL, NULL, 0, '2026-11-25 00:46:13', '2026-11-25 00:46:13', '2026-11-25 00:46:13'),
(61, 'Support Coordination', 'support-coordination', 'service_category', NULL, NULL, 0, '2026-11-29 12:19:51', '2026-11-29 12:19:51', NULL),
(62, 'Daily Living', 'daily-living', 'service_category', NULL, NULL, 0, '2026-11-29 12:19:51', '2026-11-29 12:19:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'subscriber',
  `permissions` json DEFAULT NULL,
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `bio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme_preference` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `display_mode` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'light',
  `custom_admin_colors` json DEFAULT NULL,
  `notify_inquiries` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=365 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `first_name`, `last_name`, `display_name`, `job_title`, `email`, `email_verified_at`, `password`, `role`, `permissions`, `status`, `phone`, `website`, `country`, `address`, `bio`, `avatar`, `theme_preference`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `display_mode`, `custom_admin_colors`, `notify_inquiries`) VALUES
(1, 'Naomi Hammes', NULL, NULL, NULL, NULL, 'rajibul@example.in', '2026-11-24 22:40:29', '$2y$12$x2lEu2aM0Z0PJEQbEBWFhOI8Q0jgCCDW1a8zPmGk6ofyZcHO89Mhq', 'superadmin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'deep-ocean', '2026-11-29 13:47:26', '38PPu5LIvZ1x1ZAOwfGFySaTFTZT6h1t2DxJoU01pIGeY7K4QGC9lVcRJXam', '2026-11-24 22:40:29', '2026-11-29 13:58:02', 'light', '{\"body\": \"#ece9f7\", \"text\": \"#0f172a\", \"button\": \"#90347f\", \"surface\": \"#ffffff\"}', 1),
(332, 'Julien Thiel', NULL, NULL, NULL, NULL, 'eulah35@example.net', '2026-11-29 14:09:51', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'OM0XIwfiTQ', '2026-11-29 14:09:51', '2026-11-29 14:09:51', 'light', NULL, 1),
(335, 'Coleman Stoltenberg', NULL, NULL, NULL, NULL, 'davion66@example.com', '2026-11-29 14:09:55', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'editor', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'hquflQgvXQ', '2026-11-29 14:09:55', '2026-11-29 14:09:55', 'light', NULL, 1),
(336, 'Marcelino Russel', NULL, NULL, NULL, NULL, 'shanie.boehm@example.net', '2026-11-29 14:09:56', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'GhBIzSAPbV', '2026-11-29 14:09:56', '2026-11-29 14:09:56', 'light', NULL, 1),
(337, 'Mr. Dwight Stroman MD', NULL, NULL, NULL, NULL, 'schowalter.lea@example.net', '2026-11-29 14:09:56', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'YBowmbrE20', '2026-11-29 14:09:56', '2026-11-29 14:09:56', 'light', NULL, 1),
(338, 'Kathryne Becker', NULL, NULL, NULL, NULL, 'ephraim.bergstrom@example.com', '2026-11-29 14:09:56', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '4BYYNfEPre', '2026-11-29 14:09:56', '2026-11-29 14:09:56', 'light', NULL, 1),
(339, 'Hailee Cremin V', NULL, NULL, NULL, NULL, 'mylene.murphy@example.com', '2026-11-29 14:09:56', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'wjzwq6J0EK', '2026-11-29 14:09:56', '2026-11-29 14:09:56', 'light', NULL, 1),
(340, 'Mr. Jaylen Jast', NULL, NULL, NULL, NULL, 'ova.upton@example.org', '2026-11-29 14:09:57', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'iHleKfCDGk', '2026-11-29 14:09:57', '2026-11-29 14:09:57', 'light', NULL, 1),
(341, 'Dr. Adrien Gorczany', NULL, NULL, NULL, NULL, 'carter.mabelle@example.com', '2026-11-29 14:09:57', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'N4OZUPKNhK', '2026-11-29 14:09:57', '2026-11-29 14:09:57', 'light', NULL, 1),
(342, 'Prof. Myriam Weissnat', NULL, NULL, NULL, NULL, 'claud.franecki@example.org', '2026-11-29 14:09:57', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'mM2F1rM2dI', '2026-11-29 14:09:57', '2026-11-29 14:09:57', 'light', NULL, 1),
(343, 'Prof. Rozella Powlowski Sr.', NULL, NULL, NULL, NULL, 'melody.friesen@example.net', '2026-11-29 14:09:58', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'xd4bFkN7jX', '2026-11-29 14:09:58', '2026-11-29 14:09:58', 'light', NULL, 1),
(344, 'Vada Mayert', NULL, NULL, NULL, NULL, 'wyman08@example.net', '2026-11-29 14:09:58', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'tVVGxkANGP', '2026-11-29 14:09:58', '2026-11-29 14:09:58', 'light', NULL, 1),
(345, 'Bernice Haag', NULL, NULL, NULL, NULL, 'emery.schmitt@example.net', '2026-11-29 14:09:59', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'nFkM92uCjN', '2026-11-29 14:09:59', '2026-11-29 14:09:59', 'light', NULL, 1),
(346, 'Miss Amy Waelchi', NULL, NULL, NULL, NULL, 'kaycee.dicki@example.org', '2026-11-29 14:09:59', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'xS5U68qNVr', '2026-11-29 14:09:59', '2026-11-29 14:09:59', 'light', NULL, 1),
(347, 'Tyreek Ebert', NULL, NULL, NULL, NULL, 'blake11@example.com', '2026-11-29 14:10:00', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'vyFQzqHZQU', '2026-11-29 14:10:00', '2026-11-29 14:10:00', 'light', NULL, 1),
(348, 'Benedict Monahan', NULL, NULL, NULL, NULL, 'humberto12@example.com', '2026-11-29 14:10:00', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'akLhZiXyyO', '2026-11-29 14:10:00', '2026-11-29 14:10:00', 'light', NULL, 1),
(349, 'Prof. Kim Lakin PhD', NULL, NULL, NULL, NULL, 'douglas04@example.com', '2026-11-29 14:10:00', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '5f5dnfzNz1', '2026-11-29 14:10:00', '2026-11-29 14:10:00', 'light', NULL, 1),
(350, 'Rahul Reichel', NULL, NULL, NULL, NULL, 'lakin.kathleen@example.com', '2026-11-29 14:10:01', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'U65N6FaV6g', '2026-11-29 14:10:01', '2026-11-29 14:10:01', 'light', NULL, 1),
(352, 'Adonis Hintz III', NULL, NULL, NULL, NULL, 'wraynor@example.net', '2026-11-29 14:10:05', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'tfqs7K5KNA', '2026-11-29 14:10:05', '2026-11-29 14:10:05', 'light', NULL, 1),
(353, 'Dr. Gennaro Steuber', NULL, NULL, NULL, NULL, 'edubuque@example.net', '2026-11-29 14:10:05', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'custom', NULL, 'IoC9UZI4ar', '2026-11-29 14:10:05', '2026-11-29 14:10:06', 'light', '{\"body\": \"#eeeeee\", \"text\": \"#222222\", \"button\": \"#123456\", \"surface\": \"#ffffff\"}', 1),
(354, 'Dr. Ed Williamson DDS', NULL, NULL, NULL, NULL, 'okuneva.keshaun@example.net', '2026-11-29 14:10:06', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'editor', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'TaQvkan1az', '2026-11-29 14:10:06', '2026-11-29 14:10:06', 'light', NULL, 1),
(355, 'Mrs. Shawna Rau', NULL, NULL, NULL, NULL, 'ybotsford@example.net', '2026-11-29 14:10:06', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '73Zjn90w0m', '2026-11-29 14:10:06', '2026-11-29 14:10:06', 'light', NULL, 1),
(356, 'Maximilian Little DDS', NULL, NULL, NULL, NULL, 'lindsey.champlin@example.net', '2026-11-29 14:10:06', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'HLzdMi1iuO', '2026-11-29 14:10:06', '2026-11-29 14:10:07', 'light', NULL, 1),
(357, 'Lane Auer', NULL, NULL, NULL, NULL, 'valentine14@example.net', '2026-11-29 14:10:07', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'LuUl7szDST', '2026-11-29 14:10:07', '2026-11-29 14:10:07', 'light', NULL, 1),
(358, 'Nannie Hyatt', NULL, NULL, NULL, NULL, 'batz.hallie@example.org', '2026-11-29 14:10:08', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'zDpc8xQriR', '2026-11-29 14:10:08', '2026-11-29 14:10:08', 'light', NULL, 0),
(359, 'Development Superadmin', NULL, NULL, 'Superadmin', NULL, 'esanford@example.net', '2026-11-29 14:10:08', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'superadmin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'FhmZ6K7nog', '2026-11-29 14:10:08', '2026-11-29 14:10:08', 'light', NULL, 1),
(360, 'Ashlynn Grant', NULL, NULL, NULL, NULL, 'xmonahan@example.org', '2026-11-29 13:30:00', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, '0ZJk5NUEma', '2026-11-29 13:30:00', '2026-11-29 13:30:00', 'light', NULL, 1),
(361, 'Dr. Jarret Cartwright PhD', NULL, NULL, NULL, NULL, 'hbrekke@example.org', '2026-11-29 14:10:09', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'EmKdP35dBO', '2026-11-29 14:10:09', '2026-11-29 14:10:09', 'light', NULL, 1),
(362, 'Abel Weber DDS', NULL, NULL, NULL, NULL, 'pnicolas@example.com', '2026-11-29 14:10:09', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'su6Db3Pm1H', '2026-11-29 14:10:09', '2026-11-29 14:10:09', 'light', NULL, 1),
(363, 'Erich Auer', NULL, NULL, NULL, NULL, 'abagail82@example.com', '2026-11-29 14:10:10', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'hQhQLaWdas', '2026-11-29 14:10:10', '2026-11-29 14:10:10', 'light', NULL, 1),
(364, 'Vuexy Tester', NULL, NULL, 'Vuexy Tester', NULL, 'vuexytest1795981211@example.com', NULL, '$2y$04$RZf9ecqEs8PvQmBHORoP8.59vvWILceFQ0MYrO2Y6fdht8sxio1Tq', 'editor', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', '2026-11-29 14:10:11', NULL, '2026-11-29 14:10:11', '2026-11-29 14:10:11', 'light', NULL, 1),
(330, 'Mr. Lawson Johnston Sr.', NULL, NULL, NULL, NULL, 'fritz54@example.org', '2026-11-29 11:42:51', '$2y$04$wQBvvKtIuJrR62fqg62cHO37QyKg/PDIeOot44hQYYuiJtMNSEQQS', 'subscriber', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'fEUdeuy7WF7Tz3heZ8fQpDnHxMGzeQQu6AkOBOWhQRkUOaonp1XtZhVuEocT', NULL, NULL, 'light', NULL, 1),
(329, 'Author Two', NULL, NULL, 'Author Two', 'Content Author', 'author2@saybrightfuture.test', NULL, '$2y$12$RRm4PJ2O.FR3uWdglYIIPeS58nNqGzYBYfG2FpeDEjqos7lml4g1K', 'author', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-29 11:42:49', '2026-11-29 11:42:49', 'light', NULL, 1),
(328, 'Author One', NULL, NULL, 'Author One', 'Content Author', 'author1@saybrightfuture.test', NULL, '$2y$12$RRm4PJ2O.FR3uWdglYIIPeS58nNqGzYBYfG2FpeDEjqos7lml4g1K', 'author', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-29 11:42:49', '2026-11-29 11:42:49', 'light', NULL, 1),
(331, 'Molly Zulauf DVM', NULL, NULL, NULL, NULL, 'ffahey@example.com', '2026-11-29 14:09:45', '$2y$04$ka0mAGFZgs9XuJQVFM.Eq.k8wFdAwYa1it9ov2TSW5n0N/d6RZTSu', 'superadmin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, 'CDBk93WsiN', '2026-11-29 14:09:45', '2026-11-29 14:09:45', 'light', NULL, 1),
(327, 'SEO Author', NULL, NULL, 'SEO Author', 'SEO Author', 'seo.author@saybrightfuture.test', NULL, '$2y$12$RRm4PJ2O.FR3uWdglYIIPeS58nNqGzYBYfG2FpeDEjqos7lml4g1K', 'author', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', '2026-11-29 12:06:12', 'crRpuKuix5eWBgAVK6pSzSXmaULhPFmMgMmPMXQm4C3LIYZcwrlTTwYusy5l', '2026-11-29 11:42:49', '2026-11-29 12:06:12', 'light', NULL, 1),
(325, 'Client Admin', NULL, NULL, 'Client Admin', 'Client Administrator', 'client.admin@saybrightfuture.test', NULL, '$2y$12$RRm4PJ2O.FR3uWdglYIIPeS58nNqGzYBYfG2FpeDEjqos7lml4g1K', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', NULL, NULL, '2026-11-29 11:42:49', '2026-11-29 11:42:49', 'light', NULL, 1),
(326, 'SEO Admin', NULL, NULL, 'SEO Admin', 'SEO Administrator', 'seo.admin@saybrightfuture.test', NULL, '$2y$12$RRm4PJ2O.FR3uWdglYIIPeS58nNqGzYBYfG2FpeDEjqos7lml4g1K', 'admin', NULL, 'active', NULL, NULL, NULL, NULL, NULL, NULL, 'default', '2026-11-29 11:48:01', 'BZwn9eoR2ZONoZwua8AKqvYYmqG326vRFoKjpmlmZ206IvEBca92nOQA1oiK', '2026-11-29 11:42:49', '2026-11-29 11:48:01', 'light', NULL, 1);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
