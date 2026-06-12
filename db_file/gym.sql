-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 29, 2024 at 08:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gym`
--

-- --------------------------------------------------------

--
-- Table structure for table `app_settings`
--

CREATE TABLE `app_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `site_email` varchar(255) DEFAULT NULL,
  `site_description` longtext DEFAULT NULL,
  `site_copyright` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `language_option` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`language_option`)),
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_number` varchar(255) DEFAULT NULL,
  `help_support_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_settings`
--

INSERT INTO `app_settings` (`id`, `site_name`, `site_email`, `site_description`, `site_copyright`, `facebook_url`, `instagram_url`, `twitter_url`, `linkedin_url`, `language_option`, `contact_email`, `contact_number`, `help_support_url`, `created_at`, `updated_at`) VALUES
(1, 'ALL TIME FITNESS', NULL, 'All Time Fitness is a best gym in bhubaneswar offering best in class gym facilities for fitness conscious people of all age groups.', NULL, NULL, NULL, NULL, NULL, '[\"en\"]', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `assign_diets`
--

CREATE TABLE `assign_diets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `diet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assign_workouts`
--

CREATE TABLE `assign_workouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `workout_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `body_parts`
--

CREATE TABLE `body_parts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `body_parts`
--

INSERT INTO `body_parts` (`id`, `title`, `status`, `created_at`, `updated_at`) VALUES
(1, 'abs', 'active', '2024-03-12 07:28:09', '2024-03-12 07:28:09'),
(2, 'upper body', 'active', '2024-03-12 07:38:54', '2024-03-12 07:38:54'),
(3, 'Arms', 'active', '2024-03-19 10:29:45', '2024-03-19 10:29:45');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category_diets`
--

CREATE TABLE `category_diets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `diets`
--

CREATE TABLE `diets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `categorydiet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `calories` varchar(255) DEFAULT NULL,
  `carbs` varchar(255) DEFAULT NULL,
  `protein` varchar(255) DEFAULT NULL,
  `fat` varchar(255) DEFAULT NULL,
  `servings` varchar(255) DEFAULT NULL,
  `total_time` varchar(255) DEFAULT NULL,
  `is_featured` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `ingredients` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_premium` tinyint(1) DEFAULT 0 COMMENT '0-free, 1-premium',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `title`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Dumbell', 'active', '2024-03-12 07:41:28', '2024-03-12 07:41:28'),
(2, 'Bar rod', 'active', '2024-03-12 07:41:53', '2024-03-12 07:41:53'),
(3, 'zigzag bar', 'active', '2024-03-19 06:31:57', '2024-03-19 06:31:57');

-- --------------------------------------------------------

--
-- Table structure for table `exercises`
--

CREATE TABLE `exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `instruction` text DEFAULT NULL,
  `tips` text DEFAULT NULL,
  `video_type` varchar(255) DEFAULT NULL,
  `video_url` text DEFAULT NULL,
  `bodypart_ids` text DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `based` varchar(255) DEFAULT NULL COMMENT 'reps, time',
  `type` varchar(255) DEFAULT NULL COMMENT 'sets, duration',
  `equipment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `level_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sets` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sets`)),
  `status` varchar(255) DEFAULT 'active',
  `is_premium` tinyint(1) DEFAULT 0 COMMENT '0-free, 1-premium',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gyms`
--

CREATE TABLE `gyms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `type` int(11) NOT NULL DEFAULT 1,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gyms`
--

INSERT INTO `gyms` (`id`, `title`, `mobile`, `address`, `type`, `status`, `created_at`, `updated_at`) VALUES
(6, 'avi', '9977488938', 'test 123', 1, 'active', '2024-04-08 15:52:05', '2024-04-08 15:52:05'),
(7, 'light', '08899889988', '123456sdfghjkl', 2, 'active', '2024-04-08 15:52:28', '2024-04-08 16:26:34'),
(8, 'wwwg', '9009009000', NULL, 1, 'active', '2024-04-08 16:11:27', '2024-04-08 16:27:02');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `rate` bigint(20) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `title`, `rate`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Biggner', 1, 'active', '2024-03-12 07:44:13', '2024-03-12 07:44:13');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `conversions_disk` varchar(255) DEFAULT NULL,
  `size` bigint(20) UNSIGNED NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`manipulations`)),
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`custom_properties`)),
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`generated_conversions`)),
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`responsive_images`)),
  `order_column` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `model_type`, `model_id`, `uuid`, `collection_name`, `name`, `file_name`, `mime_type`, `disk`, `conversions_disk`, `size`, `manipulations`, `custom_properties`, `generated_conversions`, `responsive_images`, `order_column`, `created_at`, `updated_at`) VALUES
(15, 'App\\Models\\BodyPart', 1, 'fb599641-718d-4dfb-abd1-87c9957e1f88', 'bodypart_image', 'hqdefault', 'hqdefault.jpg', 'image/jpeg', 'public', 'public', 20981, '[]', '[]', '[]', '[]', 1, '2024-03-12 07:28:09', '2024-03-12 07:28:09'),
(16, 'App\\Models\\BodyPart', 2, '11f4545f-262a-424f-9e4e-0f2895c1679e', 'bodypart_image', 'hpb-equipment-003-1581099030', 'hpb-equipment-003-1581099030.jpg', 'image/jpeg', 'public', 'public', 264106, '[]', '[]', '[]', '[]', 2, '2024-03-12 07:38:54', '2024-03-12 07:38:54'),
(19, 'App\\Models\\Level', 1, 'e2521b82-d834-4160-a408-aeb1feab7808', 'level_image', 'trening-1_1_1', 'trening-1_1_1.jpg', 'image/jpeg', 'public', 'public', 48318, '[]', '[]', '[]', '[]', 5, '2024-03-12 07:44:13', '2024-03-12 07:44:13'),
(20, 'App\\Models\\WorkoutType', 1, '9579afdd-f711-4e90-9108-02799fec8f39', 'workouttype_image', 'trening-1_1_1', 'trening-1_1_1.jpg', 'image/jpeg', 'public', 'public', 48318, '[]', '[]', '[]', '[]', 6, '2024-03-12 07:45:29', '2024-03-12 07:45:29'),
(21, 'App\\Models\\Workout', 1, 'a8489d4d-4add-438b-a7ba-ab5abb532c26', 'workout_image', 'trening-1_1_1', 'trening-1_1_1.jpg', 'image/jpeg', 'public', 'public', 48318, '[]', '[]', '[]', '[]', 7, '2024-03-12 07:46:55', '2024-03-12 07:46:55'),
(22, 'App\\Models\\Equipment', 2, '3cb51926-7051-4b3b-898b-c18bb99c918b', 'equipment_image', 'olympic-zig-zag-rod', 'olympic-zig-zag-rod.jpg', 'image/jpeg', 'public', 'public', 23540, '[]', '[]', '[]', '[]', 8, '2024-03-13 05:01:44', '2024-03-13 05:01:44'),
(23, 'App\\Models\\Equipment', 1, 'ec963e0a-db63-4783-9f5f-c190d8e96619', 'equipment_image', '41DjOVQUP-L._AC_UF894,1000_QL80_', '41DjOVQUP-L._AC_UF894,1000_QL80_.jpg', 'image/jpeg', 'public', 'public', 58406, '[]', '[]', '[]', '[]', 9, '2024-03-13 05:02:07', '2024-03-13 05:02:07'),
(25, 'App\\Models\\ProductCategory', 1, 'ed7a4a99-49d6-4551-ae1b-50995051eb1a', 'productcategory_image', 'Zusammengelegte_Handtücher', 'Zusammengelegte_Handtücher.jpg', 'image/jpeg', 'public', 'public', 1062899, '[]', '[]', '[]', '[]', 10, '2024-03-14 15:20:12', '2024-03-14 15:20:12'),
(26, 'App\\Models\\Product', 1, '9ea7158b-f3e5-44b5-9204-540a4b4de2bc', 'product_image', 'Zusammengelegte_Handtücher', 'Zusammengelegte_Handtücher.jpg', 'image/jpeg', 'public', 'public', 1062899, '[]', '[]', '[]', '[]', 11, '2024-03-14 15:21:09', '2024-03-14 15:21:09'),
(27, 'App\\Models\\Equipment', 3, '5d33de4e-f7c5-4552-8713-c361ba50ea1e', 'equipment_image', 'olympic-zig-zag-rod', 'olympic-zig-zag-rod.jpg', 'image/jpeg', 'public', 'public', 23540, '[]', '[]', '[]', '[]', 12, '2024-03-19 06:31:57', '2024-03-19 06:31:57'),
(28, 'App\\Models\\BodyPart', 3, 'd5b0d844-1b2e-4467-8f61-ed0446ffe2f2', 'bodypart_image', '13546', '13546.jpg', 'image/jpeg', 'public', 'public', 874616, '[]', '[]', '[]', '[]', 13, '2024-03-19 10:29:45', '2024-03-19 10:29:45'),
(29, 'App\\Models\\Gym', 4, '150620b2-bd89-4656-bc90-d16292445d3e', 'gym_image', 'Screenshot from 2024-03-05 11-14-29', 'Screenshot-from-2024-03-05-11-14-29.png', 'image/png', 'public', 'public', 222251, '[]', '[]', '[]', '[]', 14, '2024-04-08 13:12:35', '2024-04-08 13:12:35'),
(30, 'App\\Models\\Gym', 5, '4528020c-bb76-4082-981d-b4260f643e2d', 'gym_image', 'confirm', 'confirm.png', 'image/png', 'public', 'public', 62491, '[]', '[]', '[]', '[]', 15, '2024-04-08 15:49:32', '2024-04-08 15:49:32'),
(31, 'App\\Models\\Gym', 6, '7c4fc057-2a70-418a-9fd4-46cb76ab7cf3', 'gym_image', 'confirm', 'confirm.png', 'image/png', 'public', 'public', 62491, '[]', '[]', '[]', '[]', 16, '2024-04-08 15:52:05', '2024-04-08 15:52:05'),
(32, 'App\\Models\\Gym', 7, 'af4107bb-0329-4564-bdd8-479a2413e14b', 'gym_image', 'Screenshot from 2024-03-05 11-14-29', 'Screenshot-from-2024-03-05-11-14-29.png', 'image/png', 'public', 'public', 222251, '[]', '[]', '[]', '[]', 17, '2024-04-08 15:52:28', '2024-04-08 15:52:28'),
(34, 'App\\Models\\Gym', 8, '9d6c3141-1db0-40af-894f-44c6e91ab0f3', 'gym_image', 'march-2', 'march-2.png', 'image/png', 'public', 'public', 65991, '[]', '[]', '[]', '[]', 18, '2024-04-08 16:27:02', '2024-04-08 16:27:02');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2021_11_09_064224_create_user_profiles_table', 1),
(6, '2021_11_11_110731_create_permission_tables', 1),
(7, '2021_11_16_114009_create_media_table', 1),
(8, '2023_04_04_122206_create_equipment_table', 1),
(9, '2023_04_07_094031_create_workout_types_table', 1),
(10, '2023_04_07_114407_create_category_diets_table', 1),
(11, '2023_04_08_065211_create_diets_table', 1),
(12, '2023_04_12_051628_create_categories_table', 1),
(13, '2023_04_12_104633_create_levels_table', 1),
(14, '2023_04_13_092859_create_tags_table', 1),
(15, '2023_04_13_101848_create_app_settings_table', 1),
(16, '2023_04_13_124827_create_settings_table', 1),
(17, '2023_04_17_104726_create_body_parts_table', 1),
(18, '2023_04_17_111217_create_exercises_table', 1),
(19, '2023_04_17_115034_create_workouts_table', 1),
(20, '2023_04_21_052358_create_workout_days_table', 1),
(21, '2023_04_21_071141_create_workout_day_exercises_table', 1),
(22, '2023_04_22_042750_create_posts_table', 1),
(23, '2023_04_22_082012_create_user_favourite_diets_table', 1),
(24, '2023_05_01_105045_create_user_favourite_workouts_table', 1),
(25, '2023_05_05_062357_create_product_categories_table', 1),
(26, '2023_05_05_062432_create_products_table', 1),
(27, '2023_05_09_042923_create_assign_diets_table', 1),
(28, '2023_05_12_065812_create_assign_workouts_table', 1),
(29, '2023_07_08_063653_create_user_graphs_table', 1),
(30, '2023_08_18_101137_create_payment_gateways_table', 1),
(31, '2023_08_19_090449_create_notifications_table', 1),
(32, '2023_08_19_090739_create_push_notifications_table', 1),
(33, '2023_08_23_110759_create_packages_table', 1),
(34, '2023_08_26_043829_create_subscriptions_table', 1),
(35, '2023_10_14_065617_create_quotes_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, '2024-04-29 18:06:41', NULL),
(9, 'App\\Models\\User', 32, '2024-04-29 12:39:57', '2024-04-29 12:39:57'),
(9, 'App\\Models\\User', 33, '2024-04-29 12:40:59', '2024-04-29 12:40:59'),
(10, 'App\\Models\\User', 31, '2024-04-29 12:37:08', '2024-04-29 12:37:08'),
(11, 'App\\Models\\User', 36, '2024-04-29 18:26:19', NULL),
(11, 'App\\Models\\User', 37, '2024-04-29 18:29:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `packages`
--

CREATE TABLE `packages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `duration_unit` varchar(255) DEFAULT NULL,
  `duration` bigint(20) UNSIGNED DEFAULT NULL,
  `price` double DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('linkankumarsahoo1@gmail.com', '$2y$10$z8nnU/mc4qZ7F2nXsvCWlOlZauh87rypsV4dubsRm6/duDgTs8gI2', '2024-03-21 10:12:18');

-- --------------------------------------------------------

--
-- Table structure for table `payment_gateways`
--

CREATE TABLE `payment_gateways` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1 COMMENT '0- InActive, 1- Active',
  `is_test` tinyint(4) DEFAULT 1 COMMENT '0-  No, 1- Yes',
  `test_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`test_value`)),
  `live_value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`live_value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `title`, `guard_name`, `parent_id`, `created_at`, `updated_at`) VALUES
(1, 'role', 'Role', 'web', NULL, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(2, 'role-add', 'Role Add', 'web', 1, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(3, 'role-list', 'Role List', 'web', 1, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(4, 'permission', 'Permission', 'web', NULL, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(5, 'permission-add', 'Permission Add', 'web', 4, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(6, 'permission-list', 'Permission List', 'web', 4, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(7, 'user', 'User', 'web', NULL, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(8, 'user-list', 'User List', 'web', 7, '2023-10-11 01:42:50', '2023-10-11 01:42:50'),
(9, 'user-add', 'User Add', 'web', 7, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(10, 'user-edit', 'User Edit', 'web', 7, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(11, 'user-delete', 'User Delete', 'web', 7, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(12, 'user-show', 'User Show', 'web', 7, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(13, 'equipment', 'Equipment', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(14, 'equipment-list', 'Equipment List', 'web', 13, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(15, 'equipment-add', 'Equipment Add', 'web', 13, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(16, 'equipment-edit', 'Equipment Edit', 'web', 13, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(17, 'equipment-delete', 'Equipment Delete', 'web', 13, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(18, 'categorydiet', 'Categorydiet', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(19, 'categorydiet-list', 'Categorydiet List', 'web', 18, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(20, 'categorydiet-add', 'Categorydiet Add', 'web', 18, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(21, 'categorydiet-edit', 'Categorydiet Edit', 'web', 18, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(22, 'categorydiet-delete', 'Categorydiet Delete', 'web', 18, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(23, 'workouttype', 'Workouttype', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(24, 'workouttype-list', 'Workouttype List', 'web', 23, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(25, 'workouttype-add', 'Workouttype Add', 'web', 23, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(26, 'workouttype-edit', 'Workouttype Edit', 'web', 23, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(27, 'workouttype-delete', 'Workouttype Delete', 'web', 23, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(28, 'diet', 'Diet', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(29, 'diet-list', 'Diet List', 'web', 28, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(30, 'diet-add', 'Diet Add', 'web', 28, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(31, 'diet-edit', 'Diet Edit', 'web', 28, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(32, 'diet-delete', 'Diet Delete', 'web', 28, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(33, 'level', 'Level', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(34, 'level-list', 'Level List', 'web', 33, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(35, 'level-add', 'Level Add', 'web', 33, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(36, 'level-edit', 'Level Edit', 'web', 33, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(37, 'level-delete', 'Level Delete', 'web', 33, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(38, 'bodyparts', 'Bodyparts', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(39, 'bodyparts-list', 'Bodyparts List', 'web', 38, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(40, 'bodyparts-add', 'Bodyparts Add', 'web', 38, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(41, 'bodyparts-edit', 'Bodyparts Edit', 'web', 38, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(42, 'bodyparts-delete', 'Bodyparts Delete', 'web', 38, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(43, 'category', 'Category', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(44, 'category-list', 'Category List', 'web', 43, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(45, 'category-add', 'Category Add', 'web', 43, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(46, 'category-edit', 'Category Edit', 'web', 43, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(47, 'category-delete', 'Category Delete', 'web', 43, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(48, 'tags', 'Tags', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(49, 'tags-list', 'Tags List', 'web', 48, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(50, 'tags-add', 'Tags Add', 'web', 48, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(51, 'tags-edit', 'Tags Edit', 'web', 48, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(52, 'tags-delete', 'Tags Delete', 'web', 48, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(53, 'exercise', 'Exercise', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(54, 'exercise-list', 'Exercise List', 'web', 53, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(55, 'exercise-add', 'Exercise Add', 'web', 53, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(56, 'exercise-edit', 'Exercise Edit', 'web', 53, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(57, 'exercise-delete', 'Exercise Delete', 'web', 53, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(58, 'workout', 'Workout', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(59, 'workout-list', 'Workout List', 'web', 58, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(60, 'workout-add', 'Workout Add', 'web', 58, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(61, 'workout-edit', 'Workout Edit', 'web', 58, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(62, 'workout-delete', 'Workout Delete', 'web', 58, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(63, 'pages', 'Pages', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(64, 'terms-condition', 'Terms Condition', 'web', 63, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(65, 'privacy-policy', 'Privacy Policy', 'web', 63, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(66, 'post', 'Post', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(67, 'post-list', 'Post List', 'web', 66, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(68, 'post-add', 'Post Add', 'web', 66, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(69, 'post-edit', 'Post Edit', 'web', 66, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(70, 'post-delete', 'Post Delete', 'web', 66, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(71, 'productcategory', 'Productcategory', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(72, 'productcategory-list', 'Productcategory List', 'web', 71, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(73, 'productcategory-add', 'Productcategory Add', 'web', 71, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(74, 'productcategory-edit', 'Productcategory Edit', 'web', 71, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(75, 'productcategory-delete', 'Productcategory Delete', 'web', 71, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(76, 'product', 'Product', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(77, 'product-list', 'Product List', 'web', 76, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(78, 'product-add', 'Product Add', 'web', 76, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(79, 'product-edit', 'Product Edit', 'web', 76, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(80, 'product-delete', 'Product Delete', 'web', 76, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(81, 'package', 'Package', 'web', NULL, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(82, 'package-list', 'Package List', 'web', 81, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(83, 'package-add', 'Package Add', 'web', 81, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(84, 'package-edit', 'Package Edit', 'web', 81, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(85, 'package-delete', 'Package Delete', 'web', 81, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(86, 'pushnotification', 'Pushnotification', 'web', NULL, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(87, 'pushnotification-list', 'Pushnotification List', 'web', 86, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(88, 'pushnotification-add', 'Pushnotification Add', 'web', 86, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(89, 'pushnotification-delete', 'Pushnotification Delete', 'web', 86, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(90, 'subscription', 'Subscription', 'web', NULL, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(91, 'subscription-list', 'Subscription List', 'web', 90, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(92, 'quotes', 'Quotes', 'web', NULL, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(93, 'quotes-list', 'Quotes List', 'web', 92, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(94, 'quotes-add', 'Quotes Add', 'web', 92, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(95, 'quotes-edit', 'Quotes Edit', 'web', 92, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(96, 'quotes-delete', 'Quotes Delete', 'web', 92, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(97, 'gym', 'Gym', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(98, 'gym-list', 'Gym List', 'web', 97, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(99, 'gym-add', 'Gym Add', 'web', 97, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(100, 'gym-edit', 'Gym Edit', 'web', 97, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(101, 'gym-delete', 'Gym Delete', 'web', 97, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(103, 'branch', 'Branch', 'web', NULL, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(104, 'branch-list', 'Branch-List', 'web', 103, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(105, 'branch-add', 'Branch-Add', 'web', 103, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(106, 'branch-edit', 'Branch-Edit', 'web', 103, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(107, 'branch-delete', 'Branch-Delete', 'web', 103, '2023-10-11 01:42:51', '2023-10-11 01:42:51'),
(113, 'admin', 'Admin', 'web', NULL, '2024-04-29 10:34:32', '2024-04-29 10:34:32'),
(114, 'admin-list', 'Admin List', 'web', 113, '2024-04-29 10:35:12', '2024-04-29 10:35:12'),
(115, 'admin-add', 'Admin Add', 'web', 113, '2024-04-29 10:35:45', '2024-04-29 10:35:45'),
(116, 'admin-edit', 'Admin Edit', 'web', 113, '2024-04-29 10:36:05', '2024-04-29 10:36:05'),
(117, 'admin-delete', 'Admin Delete', 'web', 113, '2024-04-29 10:36:36', '2024-04-29 10:36:36');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `created_at`, `updated_at`) VALUES
(2, 'App\\Models\\User', 3, 'auth_token', '04a9c3f11e30832efe62a02f656563b5c96002c05fb1e811b7741337894da933', '[\"*\"]', '2024-03-12 10:48:46', '2024-03-12 07:36:27', '2024-03-12 10:48:46'),
(3, 'App\\Models\\User', 4, 'auth_token', '5fcd9495e2e23f4c5bf19afe5e28b05a3a8a016979d06f3c56b7a2a36b73b517', '[\"*\"]', '2024-03-12 18:33:22', '2024-03-12 18:29:47', '2024-03-12 18:33:22'),
(5, 'App\\Models\\User', 5, 'auth_token', '773f4f1be8cdd1aa8c6f5933e1a404c2885c2898926e1717af07590804aaffe4', '[\"*\"]', '2024-03-14 15:24:16', '2024-03-14 15:24:14', '2024-03-14 15:24:16'),
(6, 'App\\Models\\User', 6, 'auth_token', 'a029de7c1b87e3044a0932bead873903e30e5e579ac814a72660246068af5646', '[\"*\"]', '2024-03-19 09:35:37', '2024-03-19 09:30:47', '2024-03-19 09:35:37'),
(8, 'App\\Models\\User', 8, 'auth_token', '87afaf0837017fea17c639b8cf926dab908ee8ff324e6276f7d43b457554e664', '[\"*\"]', '2024-03-19 10:27:24', '2024-03-19 10:26:34', '2024-03-19 10:27:24'),
(11, 'App\\Models\\User', 7, 'auth_token', '84a9fdc46c61e4ef267fe9b63f985fc09cc4d7ebc2c3f4580c19d3bf68f4aa5e', '[\"*\"]', '2024-03-20 04:18:15', '2024-03-20 04:16:42', '2024-03-20 04:18:15');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `tags_id` text DEFAULT NULL,
  `category_ids` text DEFAULT NULL,
  `datetime` datetime DEFAULT NULL,
  `status` varchar(255) DEFAULT 'draft',
  `is_featured` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `affiliate_link` text DEFAULT NULL,
  `price` double DEFAULT NULL,
  `productcategory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `featured` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `description`, `affiliate_link`, `price`, `productcategory_id`, `featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Tawel', '<p>dnwefbfefbehfbehbf</p>', 'https://gym.nbbcservices.com/', 200, 1, 'yes', 'active', '2024-03-14 15:21:09', '2024-03-14 15:21:09');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `title`, `created_at`, `updated_at`) VALUES
(1, 'Tawel', '2024-03-14 15:20:12', '2024-03-14 15:20:12');

-- --------------------------------------------------------

--
-- Table structure for table `push_notifications`
--

CREATE TABLE `push_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotes`
--

CREATE TABLE `quotes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` longtext DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `title`, `guard_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'Super Admin', 'web', 1, '2023-10-11 01:42:52', '2023-10-11 01:42:52'),
(9, 'Branch', 'Branch', 'web', 1, '2024-04-11 14:20:56', '2024-04-11 14:20:56'),
(10, 'Admin', 'Admin', 'web', 1, '2024-04-29 11:17:49', '2024-04-29 11:17:49'),
(11, 'User', 'User', 'web', 1, '2024-04-29 11:19:41', '2024-04-29 11:19:41');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(2, 1),
(3, 1),
(5, 1),
(6, 1),
(8, 1),
(8, 9),
(8, 10),
(9, 1),
(9, 9),
(9, 10),
(10, 1),
(10, 9),
(10, 10),
(11, 1),
(11, 9),
(11, 10),
(12, 1),
(12, 9),
(12, 10),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(64, 1),
(65, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(82, 1),
(83, 1),
(84, 1),
(85, 1),
(87, 1),
(88, 1),
(89, 1),
(91, 1),
(93, 1),
(94, 1),
(95, 1),
(96, 1),
(98, 1),
(99, 1),
(100, 1),
(101, 1),
(104, 1),
(104, 10),
(105, 1),
(105, 10),
(106, 1),
(106, 10),
(107, 1),
(107, 10),
(114, 1),
(115, 1),
(116, 1),
(117, 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `type`, `value`) VALUES
(1, 'CURRENCY_CODE', 'CURRENCY', 'INR'),
(2, 'CURRENCY_POSITION', 'CURRENCY', 'left'),
(3, 'ONESIGNAL_APP_ID', 'ONESIGNAL', NULL),
(4, 'ONESIGNAL_REST_API_KEY', 'ONESIGNAL', NULL),
(5, 'ADMOB_BannerId', 'ADMOB', NULL),
(6, 'ADMOB_InterstitialId', 'ADMOB', NULL),
(7, 'ADMOB_BannerIdIos', 'ADMOB', NULL),
(8, 'ADMOB_InterstitialIdIos', 'ADMOB', NULL),
(9, 'CHATGPT_API_KEY', 'CHATGPT', NULL),
(10, 'QUOTE_TIME', 'QUOTE', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `package_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` double DEFAULT 0,
  `payment_type` varchar(255) DEFAULT 'cash',
  `txn_id` varchar(255) DEFAULT NULL,
  `transaction_detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`transaction_detail`)),
  `payment_status` varchar(255) DEFAULT 'pending' COMMENT 'pending, paid, failed',
  `subscription_start_date` datetime DEFAULT NULL,
  `subscription_end_date` datetime DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL COMMENT 'active, inactive',
  `package_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`package_data`)),
  `callback` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT 'user',
  `password` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `login_type` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `display_name` varchar(255) DEFAULT NULL,
  `player_id` varchar(255) DEFAULT NULL,
  `is_subscribe` tinyint(4) DEFAULT 0,
  `last_notification_seen` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `parent_id`, `username`, `first_name`, `last_name`, `email`, `phone_number`, `email_verified_at`, `user_type`, `password`, `status`, `login_type`, `gender`, `display_name`, `player_id`, `is_subscribe`, `last_notification_seen`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'systemadmin', 'System', 'Admin', 'superadmin@admin.com', NULL, '2023-10-11 01:42:53', 'superadmin', '$2y$10$cCKqmGW.uFrliw8aYY0DpOhGYe4y1VSz8hRQ7c9R5t2sgVtCH.o9.', 'active', NULL, NULL, 'System Admin', NULL, 0, NULL, NULL, '2023-10-11 01:42:53', '2023-10-11 01:42:53'),
(31, NULL, 'admin123', 'admin', 'admin', 'admin@mailinator.com', '09977488935', NULL, 'Admin', '$2y$10$bZppnVXKHpsuW.Jzr1AF6.OWqMhxFUnC6CN/vV9jhiogx6PKUSjwu', 'active', NULL, 'male', 'admin admin', NULL, 0, NULL, NULL, '2024-04-29 12:37:08', '2024-04-29 12:37:08'),
(32, 31, 'branch123', 'branch 1', 'by super admin', 'branch@mailinator.com', '9988778899', NULL, 'Branch', '$2y$10$iWKuSEBOF2KhNQOl5OGWRele3ttH2h/ADNCuudQSLrO.KAHqzba0m', 'active', NULL, 'male', 'branch by super admin', NULL, 0, NULL, NULL, '2024-04-29 12:39:57', '2024-04-29 12:39:57'),
(33, 31, 'branch2222', 'branch 2', 'by admin', 'branch2@mailinator.com', '6787687675', NULL, 'Branch', '$2y$10$ZqyvXtSsoMDTEhhax9Mjb.gU67c4bz.LlVmoMJTt4mFu.E0Z8JLCi', 'active', NULL, 'male', 'branch by admin', NULL, 0, NULL, NULL, '2024-04-29 12:40:59', '2024-04-29 12:40:59'),
(36, 32, 'customer123', 'cutomer', 'by 32', 'customer@gmail.com', '5675678767', NULL, 'User', '$2y$10$xArU6GFXYwTuhqEitv31juT9IPS6yV.hc7d5VclfLP8a1W0N2Ixme', 'active', NULL, 'male', 'cutomer by 32', NULL, 0, NULL, NULL, '2024-04-29 12:56:19', '2024-04-29 12:56:19'),
(37, 33, 'cust123', 'customer', 'by 33', 'cu33@mailinator.com', '567567567', NULL, 'User', '$2y$10$53bIk0fL2IJmz/7/tr1rBumY.eZexpBElmJk.vTdkn2qGj7/Qph7W', 'active', NULL, 'male', 'customer by 33', NULL, 0, NULL, NULL, '2024-04-29 12:57:50', '2024-04-29 12:59:42');

-- --------------------------------------------------------

--
-- Table structure for table `user_favourite_diets`
--

CREATE TABLE `user_favourite_diets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `diet_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_favourite_workouts`
--

CREATE TABLE `user_favourite_workouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `workout_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_graphs`
--

CREATE TABLE `user_graphs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `value` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `age` varchar(255) DEFAULT NULL,
  `weight` varchar(255) DEFAULT NULL,
  `weight_unit` varchar(255) DEFAULT NULL,
  `height` varchar(255) DEFAULT NULL,
  `height_unit` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_profiles`
--

INSERT INTO `user_profiles` (`id`, `age`, `weight`, `weight_unit`, `height`, `height_unit`, `address`, `user_id`, `created_at`, `updated_at`) VALUES
(1, '11', '50', 'kg', '4', 'feet', NULL, 3, '2024-03-12 07:20:00', '2024-03-12 07:20:00'),
(2, '24', '74', 'kg', '5.4', 'cm', NULL, 4, '2024-03-12 18:29:47', '2024-03-12 18:29:47'),
(3, '11', '60', 'kg', '5.3', 'feet', NULL, 5, '2024-03-14 11:23:56', '2024-03-14 11:23:56'),
(4, '24', '60', 'kg', '5.4', 'feet', NULL, 6, '2024-03-19 09:30:47', '2024-03-19 09:30:47'),
(5, '24', '59', 'kg', '5.3', 'feet', NULL, 7, '2024-03-19 10:18:40', '2024-03-19 10:18:40');

-- --------------------------------------------------------

--
-- Table structure for table `workouts`
--

CREATE TABLE `workouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `level_id` bigint(20) UNSIGNED DEFAULT NULL,
  `workout_type_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `is_premium` tinyint(1) DEFAULT 0 COMMENT '0-free, 1-premium',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `workouts`
--

INSERT INTO `workouts` (`id`, `title`, `description`, `level_id`, `workout_type_id`, `status`, `is_premium`, `created_at`, `updated_at`) VALUES
(1, 'belly', '<p>wbcwhbjhwbcbw</p>', 1, 1, 'active', 0, '2024-03-12 07:46:55', '2024-03-12 07:46:55');

-- --------------------------------------------------------

--
-- Table structure for table `workout_days`
--

CREATE TABLE `workout_days` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `workout_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sequence` bigint(20) DEFAULT NULL,
  `is_rest` tinyint(1) DEFAULT 0 COMMENT '0-no,1-yes',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `workout_days`
--

INSERT INTO `workout_days` (`id`, `workout_id`, `sequence`, `is_rest`, `created_at`, `updated_at`) VALUES
(1, 1, 0, 0, '2024-03-12 07:46:55', '2024-03-12 07:46:55');

-- --------------------------------------------------------

--
-- Table structure for table `workout_day_exercises`
--

CREATE TABLE `workout_day_exercises` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `workout_id` bigint(20) UNSIGNED DEFAULT NULL,
  `workout_day_id` bigint(20) UNSIGNED DEFAULT NULL,
  `exercise_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sets` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sets`)),
  `sequence` bigint(20) UNSIGNED DEFAULT NULL,
  `duration` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `workout_types`
--

CREATE TABLE `workout_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `workout_types`
--

INSERT INTO `workout_types` (`id`, `title`, `status`, `created_at`, `updated_at`) VALUES
(1, 'upper body', 'active', '2024-03-12 07:45:29', '2024-03-12 07:45:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_settings`
--
ALTER TABLE `app_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assign_diets`
--
ALTER TABLE `assign_diets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assign_workouts`
--
ALTER TABLE `assign_workouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `body_parts`
--
ALTER TABLE `body_parts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_diets`
--
ALTER TABLE `category_diets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diets`
--
ALTER TABLE `diets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `diets_categorydiet_id_foreign` (`categorydiet_id`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercises`
--
ALTER TABLE `exercises`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gyms`
--
ALTER TABLE `gyms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_uuid_unique` (`uuid`),
  ADD KEY `media_model_type_model_id_index` (`model_type`,`model_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `packages`
--
ALTER TABLE `packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_productcategory_id_foreign` (`productcategory_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `push_notifications`
--
ALTER TABLE `push_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotes`
--
ALTER TABLE `quotes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_user_id_foreign` (`user_id`),
  ADD KEY `subscriptions_package_id_foreign` (`package_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_favourite_diets`
--
ALTER TABLE `user_favourite_diets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_favourite_diets_user_id_foreign` (`user_id`),
  ADD KEY `user_favourite_diets_diet_id_foreign` (`diet_id`);

--
-- Indexes for table `user_favourite_workouts`
--
ALTER TABLE `user_favourite_workouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_favourite_workouts_user_id_foreign` (`user_id`),
  ADD KEY `user_favourite_workouts_workout_id_foreign` (`workout_id`);

--
-- Indexes for table `user_graphs`
--
ALTER TABLE `user_graphs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workouts`
--
ALTER TABLE `workouts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workouts_level_id_foreign` (`level_id`),
  ADD KEY `workouts_workout_type_id_foreign` (`workout_type_id`);

--
-- Indexes for table `workout_days`
--
ALTER TABLE `workout_days`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workout_days_workout_id_foreign` (`workout_id`);

--
-- Indexes for table `workout_day_exercises`
--
ALTER TABLE `workout_day_exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `workout_day_exercises_workout_id_foreign` (`workout_id`),
  ADD KEY `workout_day_exercises_workout_day_id_foreign` (`workout_day_id`);

--
-- Indexes for table `workout_types`
--
ALTER TABLE `workout_types`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `app_settings`
--
ALTER TABLE `app_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `assign_diets`
--
ALTER TABLE `assign_diets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assign_workouts`
--
ALTER TABLE `assign_workouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `body_parts`
--
ALTER TABLE `body_parts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `category_diets`
--
ALTER TABLE `category_diets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `diets`
--
ALTER TABLE `diets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exercises`
--
ALTER TABLE `exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gyms`
--
ALTER TABLE `gyms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `packages`
--
ALTER TABLE `packages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_gateways`
--
ALTER TABLE `payment_gateways`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `push_notifications`
--
ALTER TABLE `push_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotes`
--
ALTER TABLE `quotes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `user_favourite_diets`
--
ALTER TABLE `user_favourite_diets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_favourite_workouts`
--
ALTER TABLE `user_favourite_workouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_graphs`
--
ALTER TABLE `user_graphs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_profiles`
--
ALTER TABLE `user_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `workouts`
--
ALTER TABLE `workouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `workout_days`
--
ALTER TABLE `workout_days`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `workout_day_exercises`
--
ALTER TABLE `workout_day_exercises`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workout_types`
--
ALTER TABLE `workout_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `diets`
--
ALTER TABLE `diets`
  ADD CONSTRAINT `diets_categorydiet_id_foreign` FOREIGN KEY (`categorydiet_id`) REFERENCES `category_diets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_productcategory_id_foreign` FOREIGN KEY (`productcategory_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_favourite_diets`
--
ALTER TABLE `user_favourite_diets`
  ADD CONSTRAINT `user_favourite_diets_diet_id_foreign` FOREIGN KEY (`diet_id`) REFERENCES `diets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_favourite_diets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_favourite_workouts`
--
ALTER TABLE `user_favourite_workouts`
  ADD CONSTRAINT `user_favourite_workouts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_favourite_workouts_workout_id_foreign` FOREIGN KEY (`workout_id`) REFERENCES `workouts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workouts`
--
ALTER TABLE `workouts`
  ADD CONSTRAINT `workouts_level_id_foreign` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workouts_workout_type_id_foreign` FOREIGN KEY (`workout_type_id`) REFERENCES `workout_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workout_days`
--
ALTER TABLE `workout_days`
  ADD CONSTRAINT `workout_days_workout_id_foreign` FOREIGN KEY (`workout_id`) REFERENCES `workouts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `workout_day_exercises`
--
ALTER TABLE `workout_day_exercises`
  ADD CONSTRAINT `workout_day_exercises_workout_day_id_foreign` FOREIGN KEY (`workout_day_id`) REFERENCES `workout_days` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `workout_day_exercises_workout_id_foreign` FOREIGN KEY (`workout_id`) REFERENCES `workouts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
