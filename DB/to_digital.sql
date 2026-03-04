-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 03, 2026 at 07:38 PM
-- Server version: 9.1.0
-- PHP Version: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `to_digital`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `inquiry_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `budget_range` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timeline` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `services_interested` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `how_found_us` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `newsletter_subscribe` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('new','read','replied','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `is_read` tinyint(1) NOT NULL,
  `priority` enum('low','medium','high','urgent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `replied_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contacts_user_id_foreign` (`user_id`)
) ;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `company`, `subject`, `message`, `inquiry_type`, `budget_range`, `timeline`, `services_interested`, `how_found_us`, `newsletter_subscribe`, `status`, `is_read`, `priority`, `admin_notes`, `replied_at`, `ip_address`, `user_agent`, `created_at`, `updated_at`, `user_id`) VALUES
(7, 'mahmoud', 'mahmoud@example.com', '01012345678', 'اسم الشركة (اختياري)', 'عنوان الرسالة (اختياري)', 'نص الرسالة هنا (مطلوب)', 'general', NULL, NULL, '[\"web development\",\"mobile app\"]', NULL, 1, 'new', 1, 'medium', NULL, NULL, '197.54.179.104', 'PostmanRuntime/7.51.1', '2026-02-13 02:30:39', '2026-02-13 02:31:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=130 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(90, '2014_10_12_000000_create_users_table', 1),
(91, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(92, '2019_08_19_000000_create_failed_jobs_table', 1),
(93, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(94, '2025_06_22_124353_create_contacts_table', 1),
(95, '2025_06_22_124353_create_education_table', 1),
(96, '2025_06_22_124353_create_experiences_table', 1),
(97, '2025_06_22_125650_create_profiles_table', 1),
(98, '2025_06_22_125650_create_projects_table', 1),
(99, '2025_06_22_125650_create_skills_table', 1),
(100, '2025_06_22_125652_create_project_views_table', 1),
(101, '2025_06_22_125652_create_skill_categories_table', 1),
(102, '2025_06_22_125653_add_category_id_to_skills_table', 1),
(103, '2025_06_22_125653_create_services_table', 1),
(104, '2025_06_22_125653_create_testimonials_table', 1),
(105, '2025_06_22_125654_add_indexes_to_experiences_table', 1),
(106, '2025_06_22_125654_add_indexes_to_projects_table', 1),
(107, '2025_06_22_125654_add_indexes_to_skills_table', 1),
(108, '2025_06_27_140849_add_file_upload_support_to_tables', 2),
(109, '2026_02_08_162259_add_is_admin_to_users_table', 3),
(110, '2026_02_08_170000_create_profiles_table', 4),
(111, '2026_02_09_000000_add_user_id_to_tables', 5),
(112, '2026_02_09_030636_create_projects_table', 6),
(113, '2026_02_09_030636_create_skills_table', 6),
(114, '2026_02_09_030637_create_contacts_table', 6),
(115, '2026_02_09_030637_create_educations_table', 6),
(116, '2026_02_09_030638_create_profiles_table', 6),
(117, '2026_02_09_180435_add_profile_fields_to_users_table', 7),
(118, '2026_02_09_182459_modify_status_in_projects_table', 8),
(119, '2026_02_09_182844_change_translatable_columns_to_json_in_projects_table', 9),
(120, '2026_02_09_183641_add_gallery_to_projects_table', 10),
(121, '2026_02_09_190958_change_translatable_columns_to_json_in_educations_table', 11),
(122, '2026_02_09_191749_modify_enums_in_educations_table', 12),
(123, '2026_02_10_023347_add_cv_to_users_table', 13),
(124, '2026_02_10_025309_convert_profile_fields_to_json', 14),
(125, '2026_02_15_000001_add_certificate_image_to_educations_table', 15),
(126, '2026_02_15_000002_add_facebook_to_users_table', 16),
(127, '2026_02_15_000003_backfill_skills_sort_order', 17),
(128, '2026_02_15_000010_add_portfolio_views_to_users_table', 18),
(129, '2026_02_15_010000_create_portfolio_view_stats_table', 19);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_index` (`tokenable_type`),
  KEY `personal_access_tokens_tokenable_id_index` (`tokenable_id`),
  KEY `personal_access_tokens_last_used_at_index` (`last_used_at`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 2, 'portfolio-api', 'd545b13857316e63116525ad95eba702e9c76aaf8be5f48fd326bf4a028083af', '[\"*\"]', NULL, NULL, '2025-06-25 09:33:21', '2025-06-25 09:33:21'),
(3, 'App\\Models\\User', 1, 'portfolio-api', '581028c7e8528131aab1937bdac538fd0eb7150902603ef71910bb7a65f5538e', '[\"*\"]', '2025-06-25 09:47:06', NULL, '2025-06-25 09:46:43', '2025-06-25 09:47:06'),
(4, 'App\\Models\\User', 3, 'portfolio-api', '566430488df5751cf2921dcc0190e7eebcfae4bf05358d1963c92cbe49d4fbe6', '[\"*\"]', '2025-06-26 06:39:29', NULL, '2025-06-25 11:01:44', '2025-06-26 06:39:29'),
(5, 'App\\Models\\User', 4, 'portfolio-api', 'e23d85e5ce068165eb696fada4ad5ac5fbc63bd9cb3084629b0e02d4466d4293', '[\"*\"]', '2025-06-26 08:49:44', NULL, '2025-06-26 06:42:37', '2025-06-26 08:49:44'),
(6, 'App\\Models\\User', 5, 'portfolio-api', 'eeab16f57be0415901636b99830a0fa0ce18a564f016dfbfd64a975f18ea0653', '[\"*\"]', NULL, NULL, '2025-06-26 13:50:56', '2025-06-26 13:50:56');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio_view_stats`
--

DROP TABLE IF EXISTS `portfolio_view_stats`;
CREATE TABLE IF NOT EXISTS `portfolio_view_stats` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `year` smallint UNSIGNED NOT NULL,
  `month` tinyint UNSIGNED NOT NULL,
  `views` bigint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `portfolio_view_stats_year_month_unique` (`year`,`month`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `portfolio_view_stats`
--

INSERT INTO `portfolio_view_stats` (`id`, `year`, `month`, `views`, `created_at`, `updated_at`) VALUES
(1, 2026, 2, 38, '2026-02-15 06:05:40', '2026-02-18 10:58:04');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `demo_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'completed',
  `is_published` tinyint(1) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `challenges` text COLLATE utf8mb4_unicode_ci,
  `solutions` text COLLATE utf8mb4_unicode_ci,
  `views_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_slug_unique` (`slug`),
  KEY `projects_status_index` (`status`),
  KEY `projects_category_index` (`category`),
  KEY `projects_featured_index` (`is_featured`),
  KEY `projects_sort_order_index` (`sort_order`),
  KEY `projects_status_featured_index` (`status`,`is_featured`),
  KEY `projects_start_date_end_date_index` (`start_date`,`end_date`),
  KEY `projects_views_count_index` (`views_count`),
  KEY `projects_user_id_foreign` (`user_id`)
) ;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `slug`, `short_description`, `description`, `image`, `gallery`, `technologies`, `category`, `client`, `project_url`, `github_url`, `demo_url`, `start_date`, `end_date`, `status`, `is_published`, `is_featured`, `sort_order`, `features`, `challenges`, `solutions`, `views_count`, `created_at`, `updated_at`, `user_id`) VALUES
(5, '{\"ar\":\"\\u0632\\u0627\\u0646\",\"en\":\"Zan \\u2013 Ecommerce\"}', 'zan-ecommerce', '{\"ar\":\"\\u0646\\u0638\\u0627\\u0645 \\u0645\\u062a\\u0639\\u062f\\u062f \\u0627\\u0644\\u0645\\u0646\\u0635\\u0627\\u062a (\\u0648\\u064a\\u0628 \\u0648\\u062c\\u0648\\u0627\\u0644) \\u0644\\u0628\\u064a\\u0639 \\u0627\\u0644\\u0623\\u062b\\u0627\\u062b \\u0648\\u062a\\u0623\\u062c\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0639\\u062f\\u0627\\u062a \\u0648\\u0637\\u0644\\u0628 \\u0627\\u0644\\u062d\\u0631\\u0641\\u064a\\u064a\\u0646 \\u0639\\u0628\\u0631 \\u062e\\u062f\\u0645\\u0629 \\u062a\\u0639\\u062a\\u0645\\u062f \\u0639\\u0644\\u0649 \\u0627\\u0644\\u062e\\u0631\\u0627\\u0626\\u0637. \\u064a\\u062a\\u0636\\u0645\\u0646 \\u0644\\u0648\\u062d\\u0629 \\u062a\\u062d\\u0643\\u0645 \\u0625\\u062f\\u0627\\u0631\\u064a\\u0629\\u060c \\u0648\\u0648\\u0627\\u062c\\u0647\\u0627\\u062a \\u0648\\u064a\\u0628 \\u0644\\u0644\\u0645\\u0633\\u062a\\u062e\\u062f\\u0645\\u064a\\u0646 \\u0648\\u0627\\u0644\\u062d\\u0631\\u0641\\u064a\\u064a\\u0646\\u060c \\u0648\\u0631\\u0648\\u0628\\u0648\\u062a \\u062f\\u0631\\u062f\\u0634\\u0629 \\u0645\\u062f\\u0639\\u0648\\u0645 \\u0628\\u0627\\u0644\\u0630\\u0643\\u0627\\u0621 \\u0627\\u0644\\u0627\\u0635\\u0637\\u0646\\u0627\\u0639\\u064a \\u0644\\u062a\\u0642\\u062f\\u064a\\u0645 \\u062f\\u0639\\u0645 \\u0630\\u0643\\u064a \\u0644\\u0644\\u0639\\u0645\\u0644\\u0627\\u0621.\",\"en\":\"A multi-platform system (web and mobile) for selling furniture, renting equipment, and requesting craftsmen via a map-based service. Includes an admin dashboard, user and craftsman web interfaces, and an AI-powered chatbot for smart customer support.\"}', '{\"ar\":\"\\u0632\\u0627\\u0646 \\u0646\\u0638\\u0627\\u0645 \\u0634\\u0627\\u0645\\u0644 \\u0645\\u062a\\u0639\\u062f\\u062f \\u0627\\u0644\\u0645\\u0646\\u0635\\u0627\\u062a (\\u0648\\u064a\\u0628 \\u0648\\u062a\\u0637\\u0628\\u064a\\u0642 \\u062c\\u0648\\u0627\\u0644) \\u0645\\u0635\\u0645\\u0645 \\u0644\\u062a\\u0642\\u062f\\u064a\\u0645 \\u062d\\u0644 \\u0645\\u062a\\u0643\\u0627\\u0645\\u0644 \\u0644\\u0628\\u064a\\u0639 \\u0627\\u0644\\u0623\\u062b\\u0627\\u062b\\u060c \\u0648\\u062a\\u0623\\u062c\\u064a\\u0631 \\u0627\\u0644\\u0645\\u0639\\u062f\\u0627\\u062a\\u060c \\u0648\\u062e\\u062f\\u0645\\u0627\\u062a \\u0627\\u0644\\u062d\\u0631\\u0641\\u064a\\u064a\\u0646 \\u0639\\u0646\\u062f \\u0627\\u0644\\u0637\\u0644\\u0628. \\u062a\\u0631\\u0628\\u0637 \\u0627\\u0644\\u0645\\u0646\\u0635\\u0629 \\u0627\\u0644\\u0639\\u0645\\u0644\\u0627\\u0621 \\u0628\\u0645\\u0646\\u062a\\u062c\\u0627\\u062a \\u0627\\u0644\\u0623\\u062b\\u0627\\u062b\\u060c \\u0648\\u0645\\u0639\\u062f\\u0627\\u062a \\u0627\\u0644\\u062a\\u0623\\u062c\\u064a\\u0631\\u060c \\u0648\\u0627\\u0644\\u0639\\u0645\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0647\\u0631\\u0629 \\u0645\\u0646 \\u062e\\u0644\\u0627\\u0644 \\u0628\\u064a\\u0626\\u0629 \\u0631\\u0642\\u0645\\u064a\\u0629 \\u0630\\u0643\\u064a\\u0629 \\u0648\\u0633\\u0647\\u0644\\u0629 \\u0627\\u0644\\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645.\\r\\n\\r\\n\\u062a\\u0645 \\u0628\\u0646\\u0627\\u0621 \\u0627\\u0644\\u0646\\u0638\\u0627\\u0645 \\u0628\\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645 Laravel \\u0644\\u0628\\u0646\\u064a\\u0629 \\u0627\\u0644\\u0648\\u0627\\u062c\\u0647\\u0629 \\u0627\\u0644\\u062e\\u0644\\u0641\\u064a\\u0629\\u060c \\u0645\\u0645\\u0627 \\u064a\\u0648\\u0641\\u0631 \\u0648\\u0627\\u062c\\u0647\\u0627\\u062a \\u0628\\u0631\\u0645\\u062c\\u0629 \\u062a\\u0637\\u0628\\u064a\\u0642\\u0627\\u062a RESTful \\u0622\\u0645\\u0646\\u0629 \\u062a\\u062f\\u0639\\u0645 \\u0643\\u0644\\u0627\\u064b \\u0645\\u0646 \\u0645\\u0646\\u0635\\u0629 \\u0627\\u0644\\u0648\\u064a\\u0628 \\u0648\\u062a\\u0637\\u0628\\u064a\\u0642\\u0627\\u062a \\u0627\\u0644\\u062c\\u0648\\u0627\\u0644.\",\"en\":\"Zan is a comprehensive multi-platform system (Web & Mobile) designed to provide an all-in-one solution for furniture sales, equipment rentals, and on-demand craftsmen services. The platform connects customers with furniture products, rental equipment, and skilled workers through a smart and user-friendly digital ecosystem.\\r\\n\\r\\nThe system was built using Laravel for the backend architecture, providing secure RESTful APIs that power both the web platform and mobile applications.\"}', 'projects/home-2026-02-15-01-12-26-JONsglKS.png', '[\"projects\\/gallery\\/1-2026-02-15-01-12-26-zpboY2g7.png\",\"projects\\/gallery\\/2-2026-02-15-01-12-26-GflnfCNb.png\",\"projects\\/gallery\\/3-2026-02-15-01-12-26-xTqJNs6F.png\",\"projects\\/gallery\\/4-2026-02-15-01-12-26-9cRXVZSK.png\",\"projects\\/gallery\\/5-2026-02-15-01-12-26-ZP89pyDw.png\",\"projects\\/gallery\\/6-2026-02-15-01-12-26-oljjeVnQ.png\",\"projects\\/gallery\\/7-2026-02-15-01-12-26-ZjPGgvuq.png\",\"projects\\/gallery\\/8-2026-02-15-01-12-26-iMjob6t1.png\",\"projects\\/gallery\\/9-2026-02-15-01-12-26-jdOqGyGn.png\",\"projects\\/gallery\\/10-2026-02-15-01-12-26-wFiwnwpi.png\"]', '[\"Laravel RESTful APIs\",\"Role-based authentication & authorization\",\"Real-time service request handling\",\"Scalable architecture for web & mobile integration\",\"Clean dashboard UI with structured data management\"]', 'web', 'Graduation project', NULL, 'https://github.com/Samuaeladel/zan_ecommerce', NULL, '2024-11-01', '2025-05-01', 'completed', 1, 1, 1, '[\"Furniture E-Commerce Module\",\"Users can browse, search, and purchase furniture products through a structured catalog with categories, images, pricing, and product details.\",\"\",\"Equipment Rental System\",\"Customers can rent tools and equipment with flexible rental periods, availability tracking, and order management.\",\"\",\"On-Demand Craftsmen Service (Uber-like System)\",\"Users can request craftsmen (carpenters, technicians, etc.) via a map-based system similar to ride-hailing apps. The system supports location tracking, request management, and real-time service handling.\",\"\",\"AI-Powered Chatbot\",\"Integrated AI chatbot to assist users with product recommendations, service inquiries, and customer support.\",\"\",\"Multi-Role System\",\"\",\"Admin Dashboard (Full control & management)\",\"\",\"Customer Web Interface\",\"\",\"Craftsman Web Interface\",\"\",\"Mobile Application Integration\",\"\",\"Advanced Admin Dashboard\",\"\",\"Manage users and craftsmen\",\"\",\"Manage products and rentals\",\"\",\"Track orders and service requests\",\"\",\"Financial monitoring and reports\",\"\",\"Content and system management\"]', NULL, NULL, 2, '2026-02-15 01:12:26', '2026-02-15 05:27:16', 7),
(6, '{\"ar\":\"\\u0631\\u064a\\u0646\\u062a\\u0648\",\"en\":\"Rento\"}', 'rento', '{\"ar\":\"\\u0645\\u0646\\u0635\\u0629 \\u062a\\u0623\\u062c\\u064a\\u0631 \\u0627\\u0644\\u0639\\u0642\\u0627\\u0631\\u0627\\u062a\",\"en\":\"Real Estate Rental Platform\"}', '{\"ar\":\"\\u0631\\u064a\\u0646\\u062a\\u0648 \\u0645\\u0646\\u0635\\u0629 \\u062d\\u062f\\u064a\\u062b\\u0629 \\u0644\\u062a\\u0623\\u062c\\u064a\\u0631 \\u0627\\u0644\\u0639\\u0642\\u0627\\u0631\\u0627\\u062a\\u060c \\u0645\\u0635\\u0645\\u0645\\u0629 \\u0644\\u062a\\u0628\\u0633\\u064a\\u0637 \\u0639\\u0645\\u0644\\u064a\\u0629 \\u0639\\u0631\\u0636 \\u0627\\u0644\\u0639\\u0642\\u0627\\u0631\\u0627\\u062a \\u0648\\u062a\\u0635\\u0641\\u062d\\u0647\\u0627 \\u0648\\u062a\\u0623\\u062c\\u064a\\u0631\\u0647\\u0627 \\u0639\\u0628\\u0631 \\u062a\\u0637\\u0628\\u064a\\u0642 \\u062c\\u0648\\u0627\\u0644. \\u064a\\u0631\\u0628\\u0637 \\u0627\\u0644\\u0646\\u0638\\u0627\\u0645 \\u0628\\u064a\\u0646 \\u0645\\u0627\\u0644\\u0643\\u064a \\u0627\\u0644\\u0639\\u0642\\u0627\\u0631\\u0627\\u062a \\u0648\\u0627\\u0644\\u0645\\u0633\\u062a\\u0623\\u062c\\u0631\\u064a\\u0646 \\u0641\\u064a \\u0628\\u064a\\u0626\\u0629 \\u0631\\u0642\\u0645\\u064a\\u0629 \\u0633\\u0644\\u0633\\u0629\\u060c \\u0645\\u062f\\u0639\\u0648\\u0645\\u0629 \\u0628\\u0646\\u0638\\u0627\\u0645 \\u062e\\u0644\\u0641\\u064a \\u0642\\u0648\\u064a \\u0645\\u0628\\u0646\\u064a \\u0639\\u0644\\u0649 Laravel \\u0648\\u0644\\u0648\\u062d\\u0629 \\u062a\\u062d\\u0643\\u0645 \\u0645\\u0631\\u0643\\u0632\\u064a\\u0629.\\r\\n\\r\\n\\u062a\\u0645 \\u062a\\u0637\\u0648\\u064a\\u0631 \\u0628\\u0646\\u064a\\u0629 \\u0627\\u0644\\u0646\\u0638\\u0627\\u0645 \\u0627\\u0644\\u062e\\u0644\\u0641\\u064a \\u0628\\u0627\\u0644\\u0643\\u0627\\u0645\\u0644 \\u0628\\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645 \\u0648\\u0627\\u062c\\u0647\\u0627\\u062a \\u0628\\u0631\\u0645\\u062c\\u0629 \\u062a\\u0637\\u0628\\u064a\\u0642\\u0627\\u062a RESTful \\u0627\\u0644\\u062e\\u0627\\u0635\\u0629 \\u0628\\u0640 Laravel \\u0644\\u062e\\u062f\\u0645\\u0629 \\u062a\\u0637\\u0628\\u064a\\u0642 \\u0627\\u0644\\u062c\\u0648\\u0627\\u0644\\u060c \\u0645\\u0645\\u0627 \\u064a\\u0636\\u0645\\u0646 \\u0645\\u0639\\u0627\\u0644\\u062c\\u0629 \\u0627\\u0644\\u0628\\u064a\\u0627\\u0646\\u0627\\u062a \\u0628\\u0634\\u0643\\u0644 \\u0622\\u0645\\u0646\\u060c \\u0648\\u0642\\u0627\\u0628\\u0644\\u064a\\u0629 \\u0627\\u0644\\u062a\\u0648\\u0633\\u0639\\u060c \\u0648\\u0623\\u062f\\u0627\\u0621\\u064b \\u0641\\u0639\\u0627\\u0644\\u0627\\u064b.\",\"en\":\"Rento is a modern real estate rental platform designed to simplify the process of listing, browsing, and renting properties through a mobile application. The system connects property owners and tenants in a seamless digital environment, supported by a powerful Laravel-based backend and a centralized admin dashboard.\\r\\n\\r\\nThe backend architecture was fully developed using Laravel RESTful APIs to serve the mobile application, ensuring secure data handling, scalability, and efficient performance.\"}', 'projects/main-2026-02-15-01-33-40-RzIKd737.png', '[\"projects\\/gallery\\/1-2026-02-15-01-33-40-2MTrYVWs.png\",\"projects\\/gallery\\/2-2026-02-15-01-33-40-ROrJYXzu.png\",\"projects\\/gallery\\/3-2026-02-15-01-33-40-KCMN6aSf.png\",\"projects\\/gallery\\/4-2026-02-15-01-33-40-OVedl8dz.png\",\"projects\\/gallery\\/5-2026-02-15-01-33-40-DQ6KUOE4.png\",\"projects\\/gallery\\/6-2026-02-15-01-33-40-UHDi4ObK.png\",\"projects\\/gallery\\/7-2026-02-15-01-33-40-w7HZz0ES.png\",\"projects\\/gallery\\/8-2026-02-15-01-33-40-ViBFfqre.png\",\"projects\\/gallery\\/9-2026-02-15-01-33-40-VUKsqHfD.png\",\"projects\\/gallery\\/10-2026-02-15-01-33-40-FWJr9VW7.png\"]', '[\"Laravel RESTful API Architecture\",\"Token-based authentication (API-based)\",\"Role & Permission system\",\"Structured database design for scalable property management\",\"Secure and optimized backend performance\",\"Separation between API logic and admin panel\"]', 'web', 'Real Estate Company', NULL, NULL, NULL, '2025-10-15', '2025-11-15', 'completed', 1, 1, 3, '[\"Property Listing & Management\",\"Property owners can list apartments, rooms, and various real estate units with detailed descriptions, pricing, images, and location data.\",\"\",\"Advanced Search & Filtering\",\"Users can search for properties based on location, price range, property type, and availability.\",\"\",\"User Authentication & Roles\",\"Secure authentication system with role-based access control for admins, property owners, and tenants.\",\"\",\"Booking & Rental Management\",\"Manage rental requests, approvals, and property availability tracking.\",\"\",\"Mobile App Integration\",\"The backend APIs power the mobile application, ensuring smooth communication between the database and the mobile frontend.\"]', NULL, NULL, 3, '2026-02-15 01:33:40', '2026-02-15 05:29:36', 7),
(7, '{\"ar\":\"\\u0646\\u0638\\u0627\\u0645 \\u0634\\u0631\\u0643\\u0629 \\u0627\\u0644\\u0645\\u062a\\u0642\\u0628\\u0644\",\"en\":\"Future Company System\"}', 'future-company-system', '{\"ar\":\"\\u0634\\u0631\\u0643\\u0629 \\u0627\\u0644\\u0645\\u0633\\u062a\\u0642\\u0628\\u0644 - \\u0646\\u0638\\u0627\\u0645 \\u0625\\u062f\\u0627\\u0631\\u0629 \\u0627\\u0644\\u0625\\u0646\\u0634\\u0627\\u0621\\u0627\\u062a \\u0648\\u0627\\u0644\\u0646\\u0638\\u0627\\u0645 \\u0627\\u0644\\u0645\\u0627\\u0644\\u064a (Laravel).\",\"en\":\"Future Company \\u2013 Construction Management & Financial System (Laravel).\"}', '{\"ar\":\"\\u0634\\u0631\\u0643\\u0629 \\u0641\\u064a\\u0648\\u062a\\u0634\\u0631 \\u0647\\u064a \\u0646\\u0638\\u0627\\u0645 \\u0634\\u0627\\u0645\\u0644 \\u0644\\u0625\\u062f\\u0627\\u0631\\u0629 \\u0645\\u0634\\u0627\\u0631\\u064a\\u0639 \\u0627\\u0644\\u0628\\u0646\\u0627\\u0621 \\u0639\\u0628\\u0631 \\u0627\\u0644\\u0625\\u0646\\u062a\\u0631\\u0646\\u062a\\u060c \\u062a\\u0645 \\u062a\\u0637\\u0648\\u064a\\u0631\\u0647 \\u0628\\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645 \\u0625\\u0637\\u0627\\u0631 \\u0639\\u0645\\u0644 Laravel. \\u0635\\u064f\\u0645\\u0645\\u062a \\u0647\\u0630\\u0647 \\u0627\\u0644\\u0645\\u0646\\u0635\\u0629 \\u0644\\u0645\\u0633\\u0627\\u0639\\u062f\\u0629 \\u0634\\u0631\\u0643\\u0627\\u062a \\u0627\\u0644\\u0628\\u0646\\u0627\\u0621 \\u0639\\u0644\\u0649 \\u0625\\u062f\\u0627\\u0631\\u0629 \\u0627\\u0644\\u0645\\u0634\\u0627\\u0631\\u064a\\u0639 \\u0648\\u0627\\u0644\\u0639\\u0645\\u0644\\u0627\\u0621 \\u0648\\u0627\\u0644\\u0645\\u0642\\u0627\\u0648\\u0644\\u064a\\u0646 \\u0648\\u0627\\u0644\\u0639\\u0645\\u0644\\u064a\\u0627\\u062a \\u0627\\u0644\\u0645\\u0627\\u0644\\u064a\\u0629 \\u0628\\u0643\\u0641\\u0627\\u0621\\u0629 \\u0639\\u0627\\u0644\\u064a\\u0629 \\u0645\\u0646 \\u062e\\u0644\\u0627\\u0644 \\u0644\\u0648\\u062d\\u0629 \\u062a\\u062d\\u0643\\u0645 \\u0631\\u0642\\u0645\\u064a\\u0629 \\u0645\\u0631\\u0643\\u0632\\u064a\\u0629.\\r\\n\\r\\n\\u064a\\u0648\\u0641\\u0631 \\u0627\\u0644\\u0646\\u0638\\u0627\\u0645 \\u0628\\u064a\\u0626\\u0629 \\u0645\\u0646\\u0638\\u0645\\u0629 \\u0644\\u062a\\u0646\\u0638\\u064a\\u0645 \\u0633\\u064a\\u0631 \\u0627\\u0644\\u0639\\u0645\\u0644 \\u0641\\u064a \\u0627\\u0644\\u0634\\u0631\\u0643\\u0629\\u060c \\u0648\\u0645\\u0631\\u0627\\u0642\\u0628\\u0629 \\u062a\\u0642\\u062f\\u0645 \\u0627\\u0644\\u0645\\u0634\\u0627\\u0631\\u064a\\u0639\\u060c \\u0648\\u062a\\u062a\\u0628\\u0639 \\u0627\\u0644\\u0623\\u062f\\u0627\\u0621 \\u0627\\u0644\\u0645\\u0627\\u0644\\u064a \\u0628\\u062f\\u0642\\u0629 \\u0648\\u0634\\u0641\\u0627\\u0641\\u064a\\u0629.\",\"en\":\"Future Company is a comprehensive web-based construction management system developed using Laravel. The platform is designed to help construction companies efficiently manage projects, clients, contractors, and financial operations through a centralized digital dashboard.\\r\\n\\r\\nThe system provides a structured environment to organize company workflow, monitor project progress, and track financial performance with accuracy and transparency.\"}', 'projects/home-2026-02-15-01-52-05-pGpKKCqf.png', '[\"projects\\/gallery\\/1-2026-02-15-01-52-05-HYghepv9.png\",\"projects\\/gallery\\/2-2026-02-15-01-52-05-8LBr40rP.png\",\"projects\\/gallery\\/3-2026-02-15-01-52-05-jSOw6OTX.png\",\"projects\\/gallery\\/4-2026-02-15-01-52-05-yyHqr0lk.png\",\"projects\\/gallery\\/5-2026-02-15-01-52-05-Mp8tp3g5.png\",\"projects\\/gallery\\/6-2026-02-15-01-52-05-ZePcprBR.png\",\"projects\\/gallery\\/7-2026-02-15-01-52-05-mG3D6SEp.png\",\"projects\\/gallery\\/8-2026-02-15-01-52-05-7wq6SS5p.png\",\"projects\\/gallery\\/9-2026-02-15-01-52-05-FbdfUfT7.png\",\"projects\\/gallery\\/10-2026-02-15-01-52-05-KijW4WLK.png\"]', '[\"Laravel MVC Architecture\",\"RESTful structure (Web & API ready)\",\"Role-based authentication & authorization\",\"Advanced filtering and reporting system\",\"Clean database design for financial accuracy\",\"Structured Blade components with reusable UI elements\"]', 'web', 'Future Company', NULL, NULL, NULL, '2025-07-01', '2025-08-15', 'completed', 1, 1, 2, '[\"Project Management System\",\"Add, edit, and monitor construction projects with detailed project data, budgets, timelines, and financial tracking.\",\"\",\"Client Management\",\"Store and manage client information, contracts, and project associations in an organized structure.\",\"\",\"Contractor & Workforce Management\",\"Manage contractors, track payments, and monitor financial transactions related to each project.\",\"\",\"Financial Management Module\",\"A complete company account system including:\",\"\",\"Bank account management\",\"\",\"Revenue and expense tracking\",\"\",\"Deposits and withdrawals\",\"\",\"Transaction history\",\"\",\"Balance calculation\",\"\",\"Unified Financial Reporting\",\"Generate financial summaries and reports to calculate overall profit and monitor company performance.\"]', NULL, NULL, 4, '2026-02-15 01:52:05', '2026-02-15 05:30:25', 7),
(8, '{\"ar\":\"Easy Trip\",\"en\":\"Easy Trip\"}', 'easy-trip', '{\"ar\":\"\\u0646\\u0638\\u0627\\u0645 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0627\\u0644\\u0625\\u0644\\u0643\\u062a\\u0631\\u0648\\u0646\\u064a\",\"en\":\"Online Booking & Reservation System\"}', '{\"ar\":\"\\u0625\\u064a\\u0632\\u064a \\u062a\\u0631\\u064a\\u0628 \\u0647\\u0648 \\u0646\\u0638\\u0627\\u0645 \\u0625\\u0644\\u0643\\u062a\\u0631\\u0648\\u0646\\u064a \\u0644\\u0625\\u062f\\u0627\\u0631\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0648\\u0632\\u0627\\u062a \\u0648\\u0627\\u0644\\u0639\\u0631\\u0648\\u0636 \\u062a\\u0645 \\u062a\\u0637\\u0648\\u064a\\u0631\\u0647 \\u0628\\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645 \\u0625\\u0637\\u0627\\u0631 \\u0639\\u0645\\u0644 \\u0644\\u0627\\u0631\\u0627\\u0641\\u064a\\u0644. \\u0635\\u064f\\u0645\\u0645\\u062a \\u0627\\u0644\\u0645\\u0646\\u0635\\u0629 \\u0644\\u062a\\u0628\\u0633\\u064a\\u0637 \\u0639\\u0645\\u0644\\u064a\\u0629 \\u0625\\u062f\\u0627\\u0631\\u0629 \\u062d\\u062c\\u0648\\u0632\\u0627\\u062a \\u0627\\u0644\\u062e\\u062f\\u0645\\u0627\\u062a \\u0648\\u0627\\u0644\\u062c\\u0648\\u0644\\u0627\\u062a \\u0627\\u0644\\u0633\\u064a\\u0627\\u062d\\u064a\\u0629 \\u0648\\u0627\\u0644\\u0639\\u0642\\u0627\\u0631\\u0627\\u062a \\u0645\\u0646 \\u062e\\u0644\\u0627\\u0644 \\u0646\\u0638\\u0627\\u0645 \\u0645\\u0646\\u0638\\u0645 \\u0648\\u0633\\u0647\\u0644 \\u0627\\u0644\\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645.\",\"en\":\"Easy Trip a web-based booking and reservation management system developed using Laravel. The platform is designed to simplify the process of managing reservations for services, tours, or properties through a structured and user-friendly system.\"}', 'projects/home-2026-02-15-02-37-37-ZTY0n2jj.png', '[\"projects\\/gallery\\/1-2026-02-15-02-37-37-pdEOkWCF.png\",\"projects\\/gallery\\/2-2026-02-15-02-37-37-B7V9Q3OU.png\",\"projects\\/gallery\\/3-2026-02-15-02-37-37-19SfwdP2.png\",\"projects\\/gallery\\/4-2026-02-15-02-37-37-ORsqKisS.png\",\"projects\\/gallery\\/5-2026-02-15-02-37-37-hTGd3a4e.png\",\"projects\\/gallery\\/6-2026-02-15-02-37-37-J5XM3aLU.png\",\"projects\\/gallery\\/7-2026-02-15-02-37-37-czBkhvUT.png\",\"projects\\/gallery\\/8-2026-02-15-02-37-37-xqFP5Jer.png\",\"projects\\/gallery\\/9-2026-02-15-02-37-37-bl1N4oqM.png\",\"projects\\/gallery\\/10-2026-02-15-02-37-37-Wyn6eovm.png\"]', '[\"Laravel MVC Architecture\",\"Structured database design\",\"Form validation & secure data handling\",\"REST-ready architecture\",\"Clean and organized Blade templates\"]', 'web', 'Mena Morris', 'https://easytripsegypt.com/', NULL, 'https://easytripsegypt.com/', '2025-11-15', '2025-12-15', 'completed', 1, 1, 4, '[\"Online Booking Management\",\"Users can submit booking requests with detailed information such as contact data, service selection, date, and additional notes.\",\"\",\"Reservation Tracking\",\"Admins can review, confirm, cancel, or update bookings while tracking their current status.\",\"\",\"Customer Management\",\"Store and manage customer data, booking history, and communication details.\",\"\",\"Scheduling & Availability Control\",\"Manage availability, control booking capacity, and avoid scheduling conflicts.\",\"\",\"Notifications & Updates\",\"Automated status updates and booking management workflow.\"]', NULL, NULL, 1, '2026-02-15 02:37:37', '2026-02-15 05:30:31', 7);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `portfolio_views` bigint UNSIGNED NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `first_name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `last_name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `bio` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cv` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `role`, `is_active`, `portfolio_views`, `remember_token`, `created_at`, `updated_at`, `first_name`, `last_name`, `title`, `bio`, `avatar`, `cv`, `location`, `website`, `linkedin`, `github`, `facebook`, `twitter`, `phone`, `date_of_birth`) VALUES
(7, 'mahmoud Elsayed‬‏ Khiralla', '220210046@fa-hists.edu.eg', NULL, '$2y$12$AUspg4LTa2n8y08XrilOmuZ8YzLSOpB2tnXTIQ7bav0AeCxvshU2e', 1, 'user', 1, 38, '76JHi1sEh0Ne5zI2x5blg6CU23zPF9ci0EuBf8QpMzbWnfeqC6A7DHErmCia', '2026-02-08 14:28:01', '2026-02-18 10:58:04', '{\"en\":\"mahmoud\",\"ar\":\"\\u0645\\u062d\\u0645\\u0648\\u062f\"}', '{\"en\":\"Elsayed\\u202c\\u200f Khiralla\",\"ar\":\"\\u0627\\u0644\\u0633\\u064a\\u062f \\u062e\\u064a\\u0631\\u0627\\u0644\\u0644\\u0647\"}', '{\"en\":\"Backend Laravel Developer\",\"ar\":\"\\u0645\\u0637\\u0648\\u0631 \\u0628\\u0631\\u0645\\u062c\\u064a\\u0627\\u062a \\u0628\\u0627\\u0643 \\u0627\\u0646\\u062f \\u0644\\u0627\\u0631\\u0641\\u064a\\u0644\"}', '{\"en\":\"Backend developer specializing in PHP and Laravel with strong skills in REST API development and database management to build robust, scalable applications. Experienced in utilizing MySQL, Git, and frontend technologies like Vue and Bootstrap to enhance full-stack project delivery. Focused on driving innovation and optimizing system performance to support business growth and technical excellence.\",\"ar\":\"\\u0645\\u0637\\u0648\\u0631 \\u0628\\u0631\\u0645\\u062c\\u064a\\u0627\\u062a \\u062e\\u0644\\u0641\\u064a\\u0629 \\u0645\\u062a\\u062e\\u0635\\u0635 \\u0641\\u064a PHP \\u0648 Laravel\\u060c \\u064a\\u062a\\u0645\\u062a\\u0639 \\u0628\\u0645\\u0647\\u0627\\u0631\\u0627\\u062a \\u0639\\u0627\\u0644\\u064a\\u0629 \\u0641\\u064a \\u062a\\u0637\\u0648\\u064a\\u0631 \\u0648\\u0627\\u062c\\u0647\\u0627\\u062a \\u0628\\u0631\\u0645\\u062c\\u0629 \\u062a\\u0637\\u0628\\u064a\\u0642\\u0627\\u062a REST \\u0648\\u0625\\u062f\\u0627\\u0631\\u0629 \\u0642\\u0648\\u0627\\u0639\\u062f \\u0627\\u0644\\u0628\\u064a\\u0627\\u0646\\u0627\\u062a \\u0644\\u0628\\u0646\\u0627\\u0621 \\u062a\\u0637\\u0628\\u064a\\u0642\\u0627\\u062a \\u0642\\u0648\\u064a\\u0629 \\u0648\\u0642\\u0627\\u0628\\u0644\\u0629 \\u0644\\u0644\\u062a\\u0648\\u0633\\u0639. \\u0644\\u062f\\u064a\\u0647 \\u062e\\u0628\\u0631\\u0629 \\u0641\\u064a \\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645 MySQL \\u0648 Git \\u0648\\u062a\\u0642\\u0646\\u064a\\u0627\\u062a \\u0627\\u0644\\u0648\\u0627\\u062c\\u0647\\u0629 \\u0627\\u0644\\u0623\\u0645\\u0627\\u0645\\u064a\\u0629 \\u0645\\u062b\\u0644 Vue \\u0648 Bootstrap \\u0644\\u062a\\u062d\\u0633\\u064a\\u0646 \\u062a\\u0633\\u0644\\u064a\\u0645 \\u0627\\u0644\\u0645\\u0634\\u0627\\u0631\\u064a\\u0639 \\u0627\\u0644\\u0645\\u062a\\u0643\\u0627\\u0645\\u0644\\u0629. \\u064a\\u0631\\u0643\\u0632 \\u0639\\u0644\\u0649 \\u062f\\u0641\\u0639 \\u0639\\u062c\\u0644\\u0629 \\u0627\\u0644\\u0627\\u0628\\u062a\\u0643\\u0627\\u0631 \\u0648\\u062a\\u062d\\u0633\\u064a\\u0646 \\u0623\\u062f\\u0627\\u0621 \\u0627\\u0644\\u0646\\u0638\\u0627\\u0645 \\u0644\\u062f\\u0639\\u0645 \\u0646\\u0645\\u0648 \\u0627\\u0644\\u0623\\u0639\\u0645\\u0627\\u0644 \\u0648\\u0627\\u0644\\u062a\\u0645\\u064a\\u0632 \\u0627\\u0644\\u062a\\u0642\\u0646\\u064a.\"}', 'avatars/whatsapp-image-2025-07-25-at-164542-46265261-2026-02-13-03-21-52-ziKB62vP.jpg', 'cvs/mahmoud-elsayedcv-2026-02-15-00-55-49-sFkl4lM8.pdf', '{\"en\":\"10th of Ramadan City\",\"ar\":\"\\u0627\\u0644\\u0639\\u0627\\u0634\\u0631 \\u0645\\u0646 \\u0631\\u0645\\u0636\\u0627\\u0646\"}', 'https://darkslateblue-fox-964937.hostingersite.com', 'https://www.linkedin.com/in/mahmoud-elsayed-6a5862243/', 'https://github.com/mahmoud2213/', 'https://www.facebook.com/rane.mero.3/', 'https://www.facebook.com/rane.mero.3/', '01024805915', '2003-09-18');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
