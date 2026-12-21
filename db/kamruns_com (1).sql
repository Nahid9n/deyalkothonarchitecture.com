-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 04:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kamruns.com`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_settings`
--

CREATE TABLE `about_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hero_eyebrow` varchar(255) DEFAULT NULL,
  `hero_title` varchar(255) DEFAULT NULL,
  `hero_description` text DEFAULT NULL,
  `hero_image` text DEFAULT NULL,
  `story_image` text DEFAULT NULL,
  `story_eyebrow` varchar(255) DEFAULT NULL,
  `story_title` varchar(255) DEFAULT NULL,
  `story_description_1` text DEFAULT NULL,
  `story_description_2` text DEFAULT NULL,
  `story_feature_1` varchar(255) DEFAULT NULL,
  `story_feature_2` varchar(255) DEFAULT NULL,
  `story_feature_3` varchar(255) DEFAULT NULL,
  `story_feature_4` varchar(255) DEFAULT NULL,
  `vision_text` text DEFAULT NULL,
  `mission_text` text DEFAULT NULL,
  `metric_count_1` varchar(255) DEFAULT NULL,
  `metric_title_1` varchar(255) DEFAULT NULL,
  `metric_count_2` varchar(255) DEFAULT NULL,
  `metric_title_2` varchar(255) DEFAULT NULL,
  `metric_count_3` varchar(255) DEFAULT NULL,
  `metric_title_3` varchar(255) DEFAULT NULL,
  `metric_count_4` varchar(255) DEFAULT NULL,
  `metric_title_4` varchar(255) DEFAULT NULL,
  `value_title_1` varchar(255) DEFAULT NULL,
  `value_desc_1` text DEFAULT NULL,
  `value_title_2` varchar(255) DEFAULT NULL,
  `value_desc_2` text DEFAULT NULL,
  `value_title_3` varchar(255) DEFAULT NULL,
  `value_desc_3` text DEFAULT NULL,
  `cta_title` varchar(255) DEFAULT NULL,
  `cta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `about_settings`
--

INSERT INTO `about_settings` (`id`, `hero_eyebrow`, `hero_title`, `hero_description`, `hero_image`, `story_image`, `story_eyebrow`, `story_title`, `story_description_1`, `story_description_2`, `story_feature_1`, `story_feature_2`, `story_feature_3`, `story_feature_4`, `vision_text`, `mission_text`, `metric_count_1`, `metric_title_1`, `metric_count_2`, `metric_title_2`, `metric_count_3`, `metric_title_3`, `metric_count_4`, `metric_title_4`, `value_title_1`, `value_desc_1`, `value_title_2`, `value_desc_2`, `value_title_3`, `value_desc_3`, `cta_title`, `cta_description`, `created_at`, `updated_at`) VALUES
(1, 'Elite Craftsmanship', 'Engineering Trust Through Quality & Innovation', 'We don\'t just build technical systems; we deliver exceptional architectural wellness infrastructures designed to create long-term value for smart residential and modern workspace environments.', 'uploads/settings/JwSFP4nRh5_1782323753.webp', 'uploads/settings/xvRTgjAlch_1782323753.webp', 'Who We Are', 'Dedicated To Absolute Excellence Since Day One', 'Our enterprise provides high-precision technical integration and premium-quality architectural setups designed to improve everyday spatial life. We lock focus onto customer satisfaction, structural reliability, and long-term diagnostic calibration.', 'Backed by years of field experience and a highly synchronized engineering crew, we continuously deliver outstanding results while holding the line on global technical compliance benchmarks.', 'Elite Engineering Crew', 'Premium Quality Logs', '100% Assurance Rate', 'Real-Time Calibration', 'To scale as the most trusted leader in our specialized technical industry by consistently setting terms with innovative, high-efficiency, and sustainable solutions that exceed core architectural parameters.', 'To provision premium certified setups and integrated engineering modules while fostering unbreakable strategic relationships with our consumers, technical teams, and ecosystem partners.', '10+', 'Years Active', '500+', 'Deployments Managed', '1000+', 'Corporate Clients', '50+', 'System Engineers', 'Elite System Operations', 'Every calibration, deployment, and structural setup follows rigid global verification protocols.', NULL, 'Our technicians receive deep tactical training on dynamic infrastructure mechanics before hitting your floor.', 'Unbreakable Trust', 'We build transparent operational data pipelines so you know exactly what is configured and why.', 'Ready To Deploy Exceptional Infrastructure?', 'Let\'s map out your next system configuration, scale requirements, and customized quote blueprints together.', '2026-06-22 15:34:47', '2026-06-24 11:55:53');

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `summary` text NOT NULL,
  `content` longtext NOT NULL,
  `read_time` int(11) NOT NULL DEFAULT 5,
  `seo_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `category_id`, `image`, `summary`, `content`, `read_time`, `seo_title`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Top 10 Essential House Cleaning Tips for a Spotless Home', 'test', 1, 'uploads/article/g5z0lOdUbs_1782243418.webp', 'Discover the ultimate secrets to keeping your home fresh and tidy with our top 10 expert cleaning tips.', '<h4 data-path-to-node=\"5\">Introduction</h4><p data-path-to-node=\"6\">A clean home is essential for physical health and mental peace. However, regular daily dusting often misses the deep-seated grime, allergens, and bacteria that accumulate over time. Deep cleaning requires a systematic approach to ensure no corner is left untouched.</p><h4 data-path-to-node=\"7\">Part 1: Kitchen Deep Cleaning Strategy</h4><p data-path-to-node=\"8\">The kitchen is the heart of the home but also a breeding ground for bacteria. Start by emptying your refrigerator and wiping down all shelves with a mixture of warm water and mild dish soap. For the oven and stove, apply a paste of baking soda and water, let it sit overnight, and scrub away grease effortlessly the next morning. Don\'t forget to disinfect the sink, as it can harbor more germs than a toilet seat.</p><h4 data-path-to-node=\"9\">Part 2: Bathroom Sanitation</h4><p data-path-to-node=\"10\">Bathrooms require heavy disinfection to eliminate mold and mildew. Apply a targeted bathroom cleaner to the toilet, tub, and tiles, allowing it to sit for 10–15 minutes to kill bacteria effectively. Use an old toothbrush to scrub the grout lines between tiles. Wipe mirrors with a microfiber cloth and vinegar solution for a streak-free shine.</p><h4 data-path-to-node=\"11\">Part 3: Living Room &amp; Bedroom Allergen Removal</h4><p data-path-to-node=\"12\">Dust always travels from top to bottom. Start by cleaning ceiling fans, light fixtures, and window blinds. Vacuum all mattresses and upholstery using a HEPA-filter vacuum cleaner to trap dust mites and pet dander. Wash all bed linens and curtains in hot water to ensure a completely allergen-free sleeping environment.</p>', 5, NULL, NULL, 1, '2026-06-23 13:36:58', '2026-06-24 09:34:03'),
(3, 'Residential Electrical Safety: Critical Signs Your Home Needs an Upgrad', 'residential-electrical-safety-critical-signs-your-home-needs-an-upgrad', 1, 'uploads/article/iYOfy6ZFGD_1782315345.webp', 'Protect your family and property. Discover the warning signs of a failing electrical system and why timely upgrades prevent severe hazards.', '<h4 data-path-to-node=\"20\">Introduction</h4><p data-path-to-node=\"21\">Electricity powers our modern lives, but an outdated or faulty electrical system poses severe dangers, including electrical shocks and devastating house fires. Recognizing the early warning signs of electrical failure can save lives and protect your valuable appliances.</p><h4 data-path-to-node=\"22\">Part 1: Recognizing the Warning Signs</h4><p data-path-to-node=\"23\">Your home will often alert you before a major electrical failure occurs. Pay close attention to lights that flicker or dim randomly when you turn on a major appliance. If your circuit breakers trip frequently, it means your system is overloaded and struggling to handle your household demand.</p><h4 data-path-to-node=\"24\">Part 2: Hidden Dangers: Warm Outlets and Burning Smells</h4><p data-path-to-node=\"25\">If any wall outlet or switch feels warm to the touch, or if you notice a faint, fishy, or burning odor near electrical fixtures, turn off your main power immediately. These are critical signs of arcing wires or melting plastic insulation behind your walls, which can ignite a fire at any moment.</p><h4 data-path-to-node=\"26\">Part 3: The Importance of Upgrading Your Panel</h4><p data-path-to-node=\"27\">Older homes were built for low-power consumption. Today’s high-wattage smart devices, air conditioners, and modern kitchen appliances can easily overwhelm an outdated 60-amp or 100-amp electrical panel. Upgrading to a modern 200-amp panel with modern circuit breakers ensures safety, stability, and future-proofs your home.</p>', 6, NULL, NULL, 1, '2026-06-24 09:35:45', '2026-06-24 09:35:45'),
(4, 'Proactive Appliance Maintenance: How to Extend the Lifespan of Your Machines', 'proactive-appliance-maintenance-how-to-extend-the-lifespan-of-your-machines', 1, 'uploads/article/qIBhYjodb9_1782315423.webp', 'Stop wasting money on sudden breakdowns. Read our comprehensive maintenance guide to keep your refrigerator, AC, and washing machine running like new.', '<h4 data-path-to-node=\"35\">Introduction</h4><p data-path-to-node=\"36\">Major home appliances are expensive investments. While wear and tear are natural over time, premature breakdowns are almost always caused by a lack of basic maintenance. A few simple habits can add years to your appliances\' lifespans and drastically reduce your monthly energy bills.</p><h4 data-path-to-node=\"37\">Part 1: Refrigerator Efficiency Tips</h4><p data-path-to-node=\"38\">A refrigerator runs 24/7, making it one of the hardest-working appliances in your home. To keep it operating efficiently, vacuum the condenser coils located at the back or bottom of the unit at least twice a year. Dirt and dust accumulation force the compressor to work twice as hard, leading to overheating and high power bills. Also, regularly check the rubber door seals to prevent cool air from escaping.</p><h4 data-path-to-node=\"39\">Part 2: Air Conditioner Care for Peak Performance</h4><p data-path-to-node=\"40\">Air conditioners are highly prone to breakdown during peak summer seasons due to heavy loads. Clean or replace the air filters every 30 days to maintain optimal airflow and prevent ice buildup on the coils. Additionally, ensure that the outdoor condenser unit is clear of leaves, debris, and dirt to allow proper heat dissipation.</p><h4 data-path-to-node=\"41\">Part 3: Washing Machine Care and Deodorizing</h4><p data-path-to-node=\"42\">Washing machines are vulnerable to mold growth and detergent buildup. To prevent foul odors and drum damage, always leave the washing machine door open slightly after a cycle to let the moisture dry out. Run a monthly maintenance cycle by filling the drum with hot water, adding two cups of white vinegar or a dedicated machine cleaner, and running a normal wash cycle to dissolve soap scum.</p>', 8, NULL, NULL, 1, '2026-06-24 09:37:04', '2026-06-24 09:37:04'),
(5, 'Eveniet placeat mo', 'eveniet-placeat-mo', 1, 'uploads/article/9ZC11PorWp_1782412263.webp', 'Accusantium animi esad asda', 'Est laborum. Dolor e. asd&nbsp;', 92, NULL, NULL, 1, '2026-06-25 12:31:03', '2026-06-25 12:31:03');

-- --------------------------------------------------------

--
-- Table structure for table `article_categories`
--

CREATE TABLE `article_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_categories`
--

INSERT INTO `article_categories` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Electrical Work', 'electrical-work', 1, '2026-06-23 12:17:54', '2026-06-23 12:21:03');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `is_image` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `name`, `slug`, `status`, `is_image`, `created_at`, `updated_at`) VALUES
(1, 'Size', 'size', NULL, 0, '2025-11-22 10:53:11', '2025-11-22 10:56:25'),
(2, 'Color', 'color', NULL, 1, '2025-11-22 10:56:44', '2025-11-22 10:56:44');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_items`
--

CREATE TABLE `attribute_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_items`
--

INSERT INTO `attribute_items` (`id`, `attribute_id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'M', 'm', NULL, '2025-11-22 10:53:44', '2025-11-22 10:53:44'),
(2, 1, 'L', 'l', NULL, '2025-11-22 10:53:50', '2025-11-22 10:53:50'),
(3, 1, 'XL', 'xl', NULL, '2025-11-22 10:56:03', '2025-11-22 10:56:03'),
(4, 2, 'Red', 'red', NULL, '2025-11-22 10:56:55', '2025-11-22 10:56:55'),
(5, 2, 'Green', 'green', NULL, '2025-11-22 10:57:03', '2025-11-22 10:57:03'),
(6, 2, 'White', 'white', NULL, '2025-11-22 10:57:13', '2025-11-22 10:57:13'),
(7, 2, 'Yellow', 'yellow', NULL, '2025-11-22 10:57:20', '2025-11-22 10:57:20'),
(10, 1, 's', NULL, NULL, '2025-11-24 11:56:27', '2025-11-24 11:56:27');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `is_show_home` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `slug`, `category_name`, `file_url`, `is_show_home`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'mens', 'Men\'s', 'uploads/category/1763826402_64eca91652a74-square.jpg', 0, 1, '2025-11-22 09:46:42', '2025-11-22 12:06:23'),
(2, 1, 'half-sleeve-t-shirt', 'Half Sleeve T-shirt', NULL, 0, 1, '2025-11-22 09:48:13', '2025-11-22 09:48:13'),
(3, 1, 'full-sleeve-t-shirt', 'Full Sleeve T-shirt', NULL, 0, 1, '2025-11-22 09:48:31', '2025-11-22 09:48:31'),
(4, 1, 'drop-shoulder-t-shirt', 'Drop Shoulder T-shirt', NULL, 0, 1, '2025-11-22 09:48:44', '2025-11-22 09:48:44'),
(5, 1, 'sports-t-shirt', 'Sports T-shirt', NULL, 0, 1, '2025-11-22 09:48:58', '2025-11-22 09:48:58'),
(6, 1, 'shirt', 'Shirt', NULL, 0, 1, '2025-11-22 09:49:10', '2025-11-22 09:49:10'),
(7, 1, 'underwear', 'Underwear', NULL, 0, 1, '2025-11-22 09:49:23', '2025-11-22 09:49:23'),
(8, 1, 'panjabi', 'Panjabi', NULL, 0, 1, '2025-11-22 09:49:34', '2025-11-22 09:49:34'),
(9, 1, 'denim-jeans', 'Denim Jeans', NULL, 0, 1, '2025-11-22 09:49:51', '2025-11-22 09:49:51'),
(10, 1, 'comfy-trouser', 'Comfy Trouser', NULL, 0, 1, '2025-11-22 09:50:05', '2025-11-22 09:50:05'),
(11, 1, 'sports-trouser', 'Sports Trouser', NULL, 0, 1, '2025-11-22 09:50:24', '2025-11-22 09:50:24'),
(12, 1, 'joggers', 'Joggers', NULL, 0, 1, '2025-11-22 09:50:37', '2025-11-22 09:50:37'),
(13, 1, 'hoodie', 'Hoodie', NULL, 0, 1, '2025-11-22 09:50:51', '2025-11-22 09:50:51'),
(14, 1, 'jacket', 'Jacket', NULL, 0, 1, '2025-11-22 09:51:07', '2025-11-22 09:51:07'),
(15, 1, 'shorts', 'Shorts', NULL, 0, 1, '2025-11-22 09:51:18', '2025-11-22 09:51:18'),
(16, NULL, 'womens', 'Womens', 'uploads/category/1763826721_Teen\'s Premium Tops - Zivara.webp', 0, 1, '2025-11-22 09:52:01', '2025-11-22 09:52:01'),
(17, 16, 'kurti-tunic-tops', 'Kurti, Tunic & Tops', NULL, 0, 1, '2025-11-22 09:52:16', '2025-11-22 09:52:16'),
(18, 16, 'teens-kurti-tunic-tops', 'Teens Kurti, Tunic & Tops', NULL, 0, 1, '2025-11-22 09:52:32', '2025-11-22 09:52:32'),
(19, 16, 't-shirt', 'T-Shirt', NULL, 0, 1, '2025-11-22 09:52:50', '2025-11-22 09:52:50'),
(20, 16, 'designer-pajamas', 'Designer Pajamas', NULL, 0, 1, '2025-11-22 09:53:08', '2025-11-22 09:53:08'),
(21, 16, 'pants', 'Pants', NULL, 0, 1, '2025-11-22 09:53:27', '2025-11-22 09:53:27'),
(22, 16, 'comfy-trouser-women', 'Comfy Trouser', NULL, 0, 1, '2025-11-22 09:55:18', '2025-11-22 09:55:18');

-- --------------------------------------------------------

--
-- Table structure for table `category_products`
--

CREATE TABLE `category_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_products`
--

INSERT INTO `category_products` (`id`, `category_id`, `product_id`) VALUES
(1, 1, 3),
(2, 16, 3);

-- --------------------------------------------------------

--
-- Table structure for table `click_logs`
--

CREATE TABLE `click_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `url` varchar(255) NOT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT 'Unknown',
  `device` varchar(255) DEFAULT NULL,
  `browser` varchar(255) DEFAULT NULL,
  `referrer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `click_logs`
--

INSERT INTO `click_logs` (`id`, `url`, `ip_address`, `country`, `device`, `browser`, `referrer`, `created_at`, `updated_at`) VALUES
(1, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:06:04', '2026-06-25 12:06:04'),
(2, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:06:10', '2026-06-25 12:06:10'),
(3, 'http://127.0.0.1:8000/about-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:06:14', '2026-06-25 12:06:14'),
(4, 'http://127.0.0.1:8000/project-gallery', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:06:20', '2026-06-25 12:06:20'),
(5, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:06:21', '2026-06-25 12:06:21'),
(6, 'http://127.0.0.1:8000/article/residential-electrical-safety-critical-signs-your-home-needs-an-upgrad', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:06:23', '2026-06-25 12:06:23'),
(7, 'http://127.0.0.1:8000/article/residential-electrical-safety-critical-signs-your-home-needs-an-upgrad', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:06:27', '2026-06-25 12:06:27'),
(8, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:10:22', '2026-06-25 12:10:22'),
(9, 'http://127.0.0.1:8000/project-gallery', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:16:24', '2026-06-25 12:16:24'),
(10, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:16:29', '2026-06-25 12:16:29'),
(11, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:17:02', '2026-06-25 12:17:02'),
(12, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:20:53', '2026-06-25 12:20:53'),
(13, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:21:03', '2026-06-25 12:21:03'),
(14, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:21:06', '2026-06-25 12:21:06'),
(15, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:21:25', '2026-06-25 12:21:25'),
(16, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:21:37', '2026-06-25 12:21:37'),
(17, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:21:53', '2026-06-25 12:21:53'),
(18, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-25 12:21:57', '2026-06-25 12:21:57'),
(19, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Mobile', 'Chrome', '127.0.0.1', '2026-06-25 12:22:19', '2026-06-25 12:22:19'),
(20, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-25 12:22:20', '2026-06-25 12:22:20'),
(21, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Mobile', 'Chrome', '127.0.0.1', '2026-06-25 12:23:54', '2026-06-25 12:23:54'),
(22, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-25 12:23:55', '2026-06-25 12:23:55'),
(23, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:24:09', '2026-06-25 12:24:09'),
(24, 'http://127.0.0.1:8000/article/test', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:24:15', '2026-06-25 12:24:15'),
(25, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:24:18', '2026-06-25 12:24:18'),
(26, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:25:50', '2026-06-25 12:25:50'),
(27, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:25:54', '2026-06-25 12:25:54'),
(28, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:26:50', '2026-06-25 12:26:50'),
(29, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:27:15', '2026-06-25 12:27:15'),
(30, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-25 12:27:21', '2026-06-25 12:27:21'),
(31, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:29:28', '2026-06-25 12:29:28'),
(32, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:29:39', '2026-06-25 12:29:39'),
(33, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:30:10', '2026-06-25 12:30:10'),
(34, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:30:12', '2026-06-25 12:30:12'),
(35, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:31:07', '2026-06-25 12:31:07'),
(36, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:31:38', '2026-06-25 12:31:38'),
(37, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:31:45', '2026-06-25 12:31:45'),
(38, 'http://127.0.0.1:8000/project-gallery', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:31:46', '2026-06-25 12:31:46'),
(39, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:32:09', '2026-06-25 12:32:09'),
(40, 'http://127.0.0.1:8000/about-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:32:10', '2026-06-25 12:32:10'),
(41, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:32:11', '2026-06-25 12:32:11'),
(42, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:36:24', '2026-06-25 12:36:24'),
(43, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:37:01', '2026-06-25 12:37:01'),
(44, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:37:33', '2026-06-25 12:37:33'),
(45, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:37:46', '2026-06-25 12:37:46'),
(46, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:38:30', '2026-06-25 12:38:30'),
(47, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:38:44', '2026-06-25 12:38:44'),
(48, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-25 12:47:21', '2026-06-25 12:47:21'),
(49, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-26 11:34:59', '2026-06-26 11:34:59'),
(50, 'http://127.0.0.1:8000/service/office-cleaning-service-for-client', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 11:35:07', '2026-06-26 11:35:07'),
(51, 'http://127.0.0.1:8000/service/office-cleaning-service-for-client', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 11:35:16', '2026-06-26 11:35:16'),
(52, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 11:35:38', '2026-06-26 11:35:38'),
(53, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 11:44:53', '2026-06-26 11:44:53'),
(54, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 11:45:02', '2026-06-26 11:45:02'),
(55, 'http://127.0.0.1:8000/_ignition/health-check', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:10:13', '2026-06-26 12:10:13'),
(56, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:10:55', '2026-06-26 12:10:55'),
(57, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:10:55', '2026-06-26 12:10:55'),
(58, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:11:24', '2026-06-26 12:11:24'),
(59, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:11:24', '2026-06-26 12:11:24'),
(60, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:11:37', '2026-06-26 12:11:37'),
(61, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:11:38', '2026-06-26 12:11:38'),
(62, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:14:46', '2026-06-26 12:14:46'),
(63, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:14:47', '2026-06-26 12:14:47'),
(64, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:16:08', '2026-06-26 12:16:08'),
(65, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:16:08', '2026-06-26 12:16:08'),
(66, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:16:17', '2026-06-26 12:16:17'),
(67, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-26 12:16:19', '2026-06-26 12:16:19'),
(68, 'http://127.0.0.1:8000/assets/images/default.jpg', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:16:19', '2026-06-26 12:16:19'),
(69, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:16:22', '2026-06-26 12:16:22'),
(70, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:16:27', '2026-06-26 12:16:27'),
(71, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:17:25', '2026-06-26 12:17:25'),
(72, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:17:50', '2026-06-26 12:17:50'),
(73, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:17:56', '2026-06-26 12:17:56'),
(74, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:07', '2026-06-26 12:18:07'),
(75, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:22', '2026-06-26 12:18:22'),
(76, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:23', '2026-06-26 12:18:23'),
(77, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:23', '2026-06-26 12:18:23'),
(78, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:24', '2026-06-26 12:18:24'),
(79, 'http://127.0.0.1:8000/sitemap.xml', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-26 12:18:25', '2026-06-26 12:18:25'),
(80, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:52', '2026-06-26 12:18:52'),
(81, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:53', '2026-06-26 12:18:53'),
(82, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:55', '2026-06-26 12:18:55'),
(83, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:55', '2026-06-26 12:18:55'),
(84, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:59', '2026-06-26 12:18:59'),
(85, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:18:59', '2026-06-26 12:18:59'),
(86, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:19:26', '2026-06-26 12:19:26'),
(87, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:19:26', '2026-06-26 12:19:26'),
(88, 'http://127.0.0.1:8000/_ignition/health-check', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:21:56', '2026-06-26 12:21:56'),
(89, 'http://127.0.0.1:8000/_ignition/health-check', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:21:58', '2026-06-26 12:21:58'),
(90, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:26:38', '2026-06-26 12:26:38'),
(91, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:26:38', '2026-06-26 12:26:38'),
(92, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:27:03', '2026-06-26 12:27:03'),
(93, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:27:03', '2026-06-26 12:27:03'),
(94, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:28:11', '2026-06-26 12:28:11'),
(95, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:28:11', '2026-06-26 12:28:11'),
(96, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:28:15', '2026-06-26 12:28:15'),
(97, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:28:16', '2026-06-26 12:28:16'),
(98, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:38:10', '2026-06-26 12:38:10'),
(99, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:38:12', '2026-06-26 12:38:12'),
(100, 'http://127.0.0.1:8000/service/tatiana-lamb', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:39:18', '2026-06-26 12:39:18'),
(101, 'http://127.0.0.1:8000/service/home-appliance-service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:39:21', '2026-06-26 12:39:21'),
(102, 'http://127.0.0.1:8000/service/bradley-fox', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:11', '2026-06-26 12:40:11'),
(103, 'http://127.0.0.1:8000/service/naida-flowers', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:14', '2026-06-26 12:40:14'),
(104, 'http://127.0.0.1:8000/service/office-cleaning-service-for-client', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:18', '2026-06-26 12:40:18'),
(105, 'http://127.0.0.1:8000/service/home-appliance-service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:20', '2026-06-26 12:40:20'),
(106, 'http://127.0.0.1:8000/service/electronics-service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:21', '2026-06-26 12:40:21'),
(107, 'http://127.0.0.1:8000/service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:23', '2026-06-26 12:40:23'),
(108, 'http://127.0.0.1:8000/service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:25', '2026-06-26 12:40:25'),
(109, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:26', '2026-06-26 12:40:26'),
(110, 'http://127.0.0.1:8000/service/office-cleaning-service-for-client', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:31', '2026-06-26 12:40:31'),
(111, 'http://127.0.0.1:8000/service/home-appliance-service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:43', '2026-06-26 12:40:43'),
(112, 'http://127.0.0.1:8000/service/electronics-service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:40:44', '2026-06-26 12:40:44'),
(113, 'http://127.0.0.1:8000/about-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:41:03', '2026-06-26 12:41:03'),
(114, 'http://127.0.0.1:8000/service/naida-flowers', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:41:17', '2026-06-26 12:41:17'),
(115, 'http://127.0.0.1:8000/service/naida-flowers', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 12:41:19', '2026-06-26 12:41:19'),
(116, 'http://127.0.0.1:8000/_ignition/health-check', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 14:08:53', '2026-06-26 14:08:53'),
(117, 'http://127.0.0.1:8000/_ignition/health-check', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 14:10:14', '2026-06-26 14:10:14'),
(118, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-26 14:11:51', '2026-06-26 14:11:51'),
(119, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:17:55', '2026-06-28 09:17:55'),
(120, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:18:00', '2026-06-28 09:18:00'),
(121, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:18:04', '2026-06-28 09:18:04'),
(122, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:18:08', '2026-06-28 09:18:08'),
(123, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:20:33', '2026-06-28 09:20:33'),
(124, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:20:35', '2026-06-28 09:20:35'),
(125, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:20:38', '2026-06-28 09:20:38'),
(126, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:21:01', '2026-06-28 09:21:01'),
(127, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:22:20', '2026-06-28 09:22:20'),
(128, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:22:23', '2026-06-28 09:22:23'),
(129, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:22:38', '2026-06-28 09:22:38'),
(130, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:31:08', '2026-06-28 09:31:08'),
(131, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:31:15', '2026-06-28 09:31:15'),
(132, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:31:17', '2026-06-28 09:31:17'),
(133, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:31:41', '2026-06-28 09:31:41'),
(134, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:33:43', '2026-06-28 09:33:43'),
(135, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:34:59', '2026-06-28 09:34:59'),
(136, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:35:35', '2026-06-28 09:35:35'),
(137, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:35:44', '2026-06-28 09:35:44'),
(138, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:35:58', '2026-06-28 09:35:58'),
(139, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:37:08', '2026-06-28 09:37:08'),
(140, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:37:37', '2026-06-28 09:37:37'),
(141, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:39:39', '2026-06-28 09:39:39'),
(142, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:39:42', '2026-06-28 09:39:42'),
(143, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:43:52', '2026-06-28 09:43:52'),
(144, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:44:02', '2026-06-28 09:44:02'),
(145, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:44:04', '2026-06-28 09:44:04'),
(146, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:46:28', '2026-06-28 09:46:28'),
(147, 'http://127.0.0.1:8000/about-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:46:45', '2026-06-28 09:46:45'),
(148, 'http://127.0.0.1:8000/project-gallery', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:46:48', '2026-06-28 09:46:48'),
(149, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:46:51', '2026-06-28 09:46:51'),
(150, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:46:56', '2026-06-28 09:46:56'),
(151, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:47:49', '2026-06-28 09:47:49'),
(152, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:48:18', '2026-06-28 09:48:18'),
(153, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:48:21', '2026-06-28 09:48:21'),
(154, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:48:25', '2026-06-28 09:48:25'),
(155, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:48:57', '2026-06-28 09:48:57'),
(156, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:10', '2026-06-28 09:49:10'),
(157, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:17', '2026-06-28 09:49:17'),
(158, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:20', '2026-06-28 09:49:20'),
(159, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:21', '2026-06-28 09:49:21'),
(160, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:24', '2026-06-28 09:49:24'),
(161, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:43', '2026-06-28 09:49:43'),
(162, 'http://127.0.0.1:8000/project-gallery', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:47', '2026-06-28 09:49:47'),
(163, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:48', '2026-06-28 09:49:48'),
(164, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:49:48', '2026-06-28 09:49:48'),
(165, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:50:06', '2026-06-28 09:50:06'),
(166, 'http://127.0.0.1:8000/contact-us', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:50:15', '2026-06-28 09:50:15'),
(167, 'http://127.0.0.1:8000/article', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:50:31', '2026-06-28 09:50:31'),
(168, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:50:32', '2026-06-28 09:50:32'),
(169, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:50:37', '2026-06-28 09:50:37'),
(170, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:50:59', '2026-06-28 09:50:59'),
(171, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Mobile', 'Safari', '127.0.0.1', '2026-06-28 09:51:11', '2026-06-28 09:51:11'),
(172, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:51:20', '2026-06-28 09:51:20'),
(173, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:51:26', '2026-06-28 09:51:26'),
(174, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:51:30', '2026-06-28 09:51:30'),
(175, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:52:00', '2026-06-28 09:52:00'),
(176, 'http://127.0.0.1:8000/.well-known/appspecific/com.chrome.devtools.json', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-06-28 09:52:01', '2026-06-28 09:52:01'),
(177, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:52:15', '2026-06-28 09:52:15'),
(178, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:52:23', '2026-06-28 09:52:23'),
(179, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:53:24', '2026-06-28 09:53:24'),
(180, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:54:25', '2026-06-28 09:54:25'),
(181, 'http://127.0.0.1:8000/request-quote', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-06-28 09:54:27', '2026-06-28 09:54:27'),
(182, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-07-20 09:40:30', '2026-07-20 09:40:30'),
(183, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', 'Direct Visit', '2026-07-24 09:41:32', '2026-07-24 09:41:32'),
(184, 'http://127.0.0.1:8000/service/home-appliance-service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-07-24 09:41:40', '2026-07-24 09:41:40'),
(185, 'http://127.0.0.1:8000/service/electronics-service', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-07-24 09:41:45', '2026-07-24 09:41:45'),
(186, 'http://127.0.0.1:8000', '127.0.0.1', 'Bangladesh', 'Desktop', 'Chrome', '127.0.0.1', '2026-07-24 09:41:48', '2026-07-24 09:41:48');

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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `is_show_home` tinyint(1) DEFAULT NULL,
  `question` varchar(255) DEFAULT NULL,
  `answer` longtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `is_show_home`, `question`, `answer`, `status`, `created_at`, `updated_at`) VALUES
(2, 1, 'What types of home appliances do you repair?', 'We repair a wide range of home appliances, including refrigerators, washing machines, air conditioners, ovens, and water purifiers of almost all major brands.', 1, '2026-06-22 13:49:32', '2026-06-22 13:57:51'),
(3, 1, 'Do you provide home service, or do I need to bring the appliance to your center?', 'We provide convenient doorstep services. Our certified technicians will visit your home to inspect and repair the appliances directly on-site.', 1, '2026-06-22 13:58:05', '2026-06-22 13:58:05'),
(4, 1, 'Is there a warranty on your repair services and replaced parts?', 'Yes, we provide a 30-day service warranty on our workmanship. Any spare parts replaced by our technicians come with the respective manufacturer\'s official warranty.', 1, '2026-06-22 13:58:18', '2026-06-22 13:58:18'),
(5, 1, 'Can we schedule office cleaning after regular business hours?', 'Absolutely. To avoid disrupting your daily business operations, we offer flexible scheduling options, including late evenings, nights, and weekend shifts.', 1, '2026-06-22 14:01:10', '2026-06-22 14:01:10'),
(6, 1, 'What is included in your standard office cleaning package?', 'Our standard package includes dusting and wiping of workstations, floor mopping/vacuuming, trash disposal, restroom sanitization, and cleaning of common areas like cafeterias or conference rooms.', 1, '2026-06-22 14:01:32', '2026-06-22 14:01:32'),
(7, 1, 'Do you bring your own cleaning supplies and equipment?', 'Yes, our cleaning team comes fully equipped with professional-grade eco-friendly cleaning chemicals, vacuum cleaners, mops, and all necessary safety gear.', 1, '2026-06-22 14:02:27', '2026-06-22 14:02:27'),
(8, 1, 'Are your cleaning staff background-checked and insured?', 'Yes, for your office’s security, all our cleaning personnel undergo strict background verification and are fully insured against any accidental liabilities.', 1, '2026-06-22 14:02:51', '2026-06-22 14:02:51'),
(9, 1, 'Do you handle emergency electrical issues, and how fast can you respond?', 'Yes, we offer emergency electrical troubleshooting for short circuits, power outages, and burning smells. Our team usually reaches your location within 60 to 90 minutes of booking confirmation.', 1, '2026-06-22 14:03:19', '2026-06-22 14:03:19'),
(10, 1, 'Can your team help with full office or home rewiring?', 'Yes, our licensed electricians are highly experienced in handling complete building electrical layouts, rewiring projects, DB board installations, and load upgrades.', 1, '2026-06-22 14:03:43', '2026-06-22 14:03:43'),
(11, 1, 'How do you charge for electrical repairs—hourly or fixed rate?', 'We offer a transparent fixed-rate pricing structure based on the specific job (e.g., per switchboard, per fan installation, or per fault inspection) so you know the exact cost before work begins.', 1, '2026-06-22 14:04:39', '2026-06-22 14:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `serial` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `alt_text`, `image`, `serial`, `status`, `created_at`, `updated_at`) VALUES
(8, NULL, 'uploads/gallery/E6oOtK6K5b_1782156710.webp', NULL, 1, '2026-06-22 13:31:50', '2026-06-22 13:31:50'),
(9, NULL, 'uploads/gallery/jyI1D0dVe6_1782156710.webp', NULL, 1, '2026-06-22 13:31:50', '2026-06-22 13:31:50'),
(10, NULL, 'uploads/gallery/3womWtIpr6_1782156710.webp', NULL, 1, '2026-06-22 13:31:50', '2026-06-22 13:31:50'),
(11, NULL, 'uploads/gallery/SjPr8pUMf5_1782156710.webp', NULL, 1, '2026-06-22 13:31:50', '2026-06-22 13:31:50'),
(12, NULL, 'uploads/gallery/ftJ97pil7y_1782156710.webp', NULL, 1, '2026-06-22 13:31:50', '2026-06-22 13:31:50'),
(13, NULL, 'uploads/gallery/7AFf8YKyHS_1782156710.webp', NULL, 1, '2026-06-22 13:31:50', '2026-06-22 13:31:50'),
(14, NULL, 'uploads/gallery/42CEy1tAEu_1782156710.webp', NULL, 1, '2026-06-22 13:31:51', '2026-06-22 13:31:51'),
(15, NULL, 'uploads/gallery/JbuK4z4hLd_1782156711.webp', NULL, 1, '2026-06-22 13:31:51', '2026-06-22 13:31:51'),
(16, NULL, 'uploads/gallery/jn3QbcIwTf_1782156711.webp', NULL, 1, '2026-06-22 13:31:51', '2026-06-22 13:31:51'),
(17, NULL, 'uploads/gallery/4WUdYDa2YM_1782156711.webp', NULL, 1, '2026-06-22 13:31:51', '2026-06-22 13:31:51');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT '0' COMMENT '1=800x800, 2=180x180, 3=1110x280',
  `file_original_name` varchar(255) DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `type`, `file_original_name`, `file_url`, `user_id`, `created_at`, `updated_at`) VALUES
(29, '1', 'Girl Premium Frock - Merina', 'uploads/products/692496851533a_1000x1000.webp', 1, '2025-11-24 11:31:49', '2025-11-24 11:31:49'),
(30, '1', 'Girl Premium Frock - Anzarna', 'uploads/products/6924968579d73_1000x1000.webp', 1, '2025-11-24 11:31:49', '2025-11-24 11:31:49'),
(31, '1', 'Girl Premium Frock - Merina', 'uploads/products/69249685d7d3b_1000x1000.webp', 1, '2025-11-24 11:31:50', '2025-11-24 11:31:50'),
(32, '1', 'Kids Premium Jacket - Playard', 'uploads/products/692496864a7df_1000x1000.webp', 1, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(33, '1', 'Girl Premium Frock - Merina', 'uploads/products/6924968736293_1000x1000.webp', 1, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(34, '1', 'Kids Premium Jacket - Playard', 'uploads/products/6924968797d96_1000x1000.webp', 1, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(35, '1', 'Girl Premium Frock - Merina', 'uploads/products/692496887c820_1000x1000.webp', 1, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(36, '1', 'Kids Premium Jacket - Playard', 'uploads/products/69249688db8dd_1000x1000.webp', 1, '2025-11-24 11:31:53', '2025-11-24 11:31:53'),
(37, '1', 'Girl Premium Frock - Merina', 'uploads/products/69249689bc846_1000x1000.webp', 1, '2025-11-24 11:31:54', '2025-11-24 11:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `interest` varchar(255) DEFAULT NULL,
  `zip_code` varchar(255) DEFAULT NULL,
  `street_address` varchar(255) DEFAULT NULL,
  `apartment` varchar(255) DEFAULT NULL,
  `frequency` varchar(255) DEFAULT NULL,
  `sms_opt_in` tinyint(1) NOT NULL DEFAULT 0,
  `message` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `interest`, `zip_code`, `street_address`, `apartment`, `frequency`, `sms_opt_in`, `message`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sysnex Solutions', 'sysnexsoft@gmail.com', '01310993183', '3', '1229', 'ASd sdas dwa', 'sad sad da', 'One-Time', 0, 'ASD sad wa dawd', 0, '2026-06-28 09:32:06', '2026-06-28 09:32:06'),
(2, 'Miranda Allison', 'kunaj@mailinator.com', '+1 (124) 996-8898', '7', '10353', 'Facilis quia id iur', 'Est dolore explicabo', 'One-Time', 0, 'Culpa ducimus vita', 0, '2026-06-28 09:33:48', '2026-06-28 09:33:48'),
(3, 'Sysnex Solutions', 'sysnexsoft@gmail.com', '+1 (553) 697-6657', '4', '13056', 'Neque provident qui', 'Minima sed aut simil', 'One-Time', 0, 'Modi distinctio Mag', 1, '2026-06-28 09:34:05', '2026-06-28 09:46:07');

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
(13, '2014_10_12_000000_create_users_table', 1),
(14, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(15, '2019_08_19_000000_create_failed_jobs_table', 1),
(16, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(17, '2025_11_17_180450_create_permission_tables', 1),
(18, '2025_11_18_155218_create_web_settings_table', 1),
(20, '2025_11_22_074100_create_categories_table', 2),
(21, '2025_11_22_163245_create_attributes_table', 3),
(22, '2025_11_22_163341_create_attribute_items_table', 3),
(23, '2025_11_22_073157_create_products_table', 4),
(24, '2025_11_23_175823_create_media_table', 5),
(25, '2025_11_24_170750_create_product_variants_table', 6),
(26, '2025_11_24_170846_create_product_variant_items_table', 6),
(27, '2025_11_24_173056_create_category_products_table', 7),
(36, '2026_06_20_185104_create_services_table', 9),
(37, '2026_06_20_190540_create_service_items_table', 9),
(38, '2026_06_20_190554_create_service_pricings_table', 9),
(39, '2026_06_20_190605_create_service_galleries_table', 9),
(40, '2026_06_21_155557_create_testimonials_table', 10),
(41, '2026_06_21_164816_create_galleries_table', 11),
(42, '2026_06_22_193822_create_faqs_table', 12),
(43, '2026_06_22_200933_create_sliders_table', 13),
(45, '2026_06_22_205618_create_about_settings_table', 14),
(46, '2026_06_22_212249_create_seo_management_table', 15),
(47, '2026_06_22_212503_create_seo_globals_table', 15),
(48, '2026_06_23_175539_create_article_categories_table', 16),
(49, '2026_06_23_175545_create_articles_table', 16),
(50, '2026_06_24_155311_create_newsletters_table', 17),
(51, '2026_06_19_123641_create_click_logs_table', 18),
(52, '2026_06_18_181856_create_messages_table', 19);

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
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Table structure for table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newsletters`
--

INSERT INTO `newsletters` (`id`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 'sysnexsoft@gmail.com', 1, '2026-06-24 09:59:18', '2026-06-24 09:59:18');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'dashboard', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(2, 'role.permission', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(3, 'role.permission.create', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(4, 'role.permission.store', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(5, 'role.permission.edit', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(6, 'role.permission.update', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(7, 'role.permission.delete', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(8, 'profile', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(9, 'setting', 'web', '2025-11-19 11:29:58', '2025-11-19 11:29:58'),
(10, 'reset.password', 'web', '2025-11-19 11:29:58', '2025-11-19 11:29:58'),
(11, 'user.list', 'web', '2025-11-19 11:29:58', '2025-11-19 11:29:58'),
(12, 'user.store', 'web', '2025-11-19 11:29:58', '2025-11-19 11:29:58'),
(13, 'user.update', 'web', '2025-11-19 11:29:58', '2025-11-19 11:29:58'),
(14, 'user.delete', 'web', '2025-11-19 11:29:58', '2025-11-19 11:29:58'),
(15, 'category.index', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(16, 'category.store', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(17, 'category.update', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(18, 'category.delete', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(19, 'product.index', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(20, 'product.create', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(21, 'product.store', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(22, 'product.edit', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(23, 'product.update', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(24, 'product.delete', 'web', '2025-11-22 09:45:20', '2025-11-22 09:45:20'),
(25, 'attribute.index', 'web', '2025-11-22 10:50:31', '2025-11-22 10:50:31'),
(26, 'attribute.store', 'web', '2025-11-22 10:50:31', '2025-11-22 10:50:31'),
(27, 'attribute.update', 'web', '2025-11-22 10:50:31', '2025-11-22 10:50:31'),
(28, 'attribute.delete', 'web', '2025-11-22 10:50:31', '2025-11-22 10:50:31'),
(29, 'attribute.item.store', 'web', '2025-11-22 10:50:31', '2025-11-22 10:50:31'),
(30, 'attribute.item.update', 'web', '2025-11-22 10:50:31', '2025-11-22 10:50:31'),
(31, 'attribute.item.delete', 'web', '2025-11-22 10:50:31', '2025-11-22 10:50:31'),
(32, 'service.list', 'web', '2026-06-20 12:49:10', '2026-06-20 12:49:10'),
(33, 'service.store', 'web', '2026-06-20 12:49:10', '2026-06-20 12:49:10'),
(34, 'service.update', 'web', '2026-06-20 12:49:10', '2026-06-20 12:49:10'),
(35, 'service.delete', 'web', '2026-06-20 12:49:10', '2026-06-20 12:49:10'),
(36, 'testimonial.list', 'web', '2026-06-21 09:59:18', '2026-06-21 09:59:18'),
(37, 'testimonial.store', 'web', '2026-06-21 09:59:18', '2026-06-21 09:59:18'),
(38, 'testimonial.update', 'web', '2026-06-21 09:59:18', '2026-06-21 09:59:18'),
(39, 'testimonial.delete', 'web', '2026-06-21 09:59:18', '2026-06-21 09:59:18'),
(40, 'gallery.list', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(41, 'gallery.store', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(42, 'gallery.update', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(43, 'gallery.delete', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(44, 'faq.list', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(45, 'faq.store', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(46, 'faq.update', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(47, 'faq.delete', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(48, 'slider.list', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(49, 'slider.store', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(50, 'slider.update', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(51, 'slider.delete', 'web', '2026-06-21 10:47:40', '2026-06-21 10:47:40'),
(52, 'setting.general', 'web', '2026-06-22 14:46:52', '2026-06-22 14:46:52'),
(53, 'setting.seo.management', 'web', '2026-06-22 14:46:52', '2026-06-22 14:46:52'),
(54, 'article.list', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(55, 'article.store', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(56, 'article.update', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(57, 'article.delete', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(58, 'article.category.list', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(59, 'article.category.store', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(60, 'article.category.update', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(61, 'article.category.delete', 'web', '2026-06-23 12:10:27', '2026-06-23 12:10:27'),
(62, 'seo.list', 'web', '2026-06-24 14:36:55', '2026-06-24 14:36:55'),
(63, 'seo.store', 'web', '2026-06-24 14:36:55', '2026-06-24 14:36:55'),
(64, 'seo.update', 'web', '2026-06-24 14:36:55', '2026-06-24 14:36:55'),
(65, 'seo.delete', 'web', '2026-06-24 14:36:55', '2026-06-24 14:36:55');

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
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `thumb` int(11) DEFAULT NULL,
  `image` int(11) DEFAULT NULL,
  `gallery_images` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `description` longtext DEFAULT NULL,
  `regular_price` decimal(10,2) DEFAULT 0.00,
  `sale_price` decimal(10,2) DEFAULT 0.00,
  `purchase_price` decimal(10,2) DEFAULT 0.00,
  `is_package` int(11) DEFAULT NULL,
  `package_qty` int(11) DEFAULT NULL,
  `has_variant` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `related_products` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `sku`, `thumb`, `image`, `gallery_images`, `stock`, `description`, `regular_price`, `sale_price`, `purchase_price`, `is_package`, `package_qty`, `has_variant`, `status`, `related_products`, `created_at`, `updated_at`) VALUES
(3, 'Kids', 'kids', '1254875', 29, 29, '30,31', 60, NULL, 500.00, 400.00, 600.00, 0, 1, 1, 1, NULL, '2025-11-24 11:31:50', '2025-12-15 11:34:10');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `variant` text DEFAULT NULL,
  `purchase_price` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `regular_price` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `sale_price` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `stock` bigint(20) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `variant`, `purchase_price`, `regular_price`, `sale_price`, `stock`, `created_at`, `updated_at`) VALUES
(4, 3, '1254875-m-red', '1-4', 600.0000, 500.0000, 400.0000, 10, '2025-11-24 11:31:50', '2025-11-24 11:31:50'),
(5, 3, '1254875-m-white', '1-6', 600.0000, 500.0000, 400.0000, 10, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(6, 3, '1254875-l-red', '2-4', 600.0000, 500.0000, 400.0000, 10, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(7, 3, '1254875-l-white', '2-6', 600.0000, 500.0000, 400.0000, 10, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(8, 3, '1254875-xl-red', '3-4', 600.0000, 500.0000, 400.0000, 10, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(9, 3, '1254875-xl-white', '3-6', 600.0000, 500.0000, 400.0000, 10, '2025-11-24 11:31:53', '2025-11-24 11:31:53');

-- --------------------------------------------------------

--
-- Table structure for table `product_variant_items`
--

CREATE TABLE `product_variant_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attribute_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variant_items`
--

INSERT INTO `product_variant_items` (`id`, `product_variant_id`, `attribute_id`, `attribute_item_id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(7, 4, 1, 1, 'M', NULL, '2025-11-24 11:31:50', '2025-11-24 11:31:50'),
(8, 4, 2, 4, 'Red', 32, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(9, 5, 1, 1, 'M', NULL, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(10, 5, 2, 6, 'White', 33, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(11, 6, 1, 2, 'L', NULL, '2025-11-24 11:31:51', '2025-11-24 11:31:51'),
(12, 6, 2, 4, 'Red', 34, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(13, 7, 1, 2, 'L', NULL, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(14, 7, 2, 6, 'White', 35, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(15, 8, 1, 3, 'XL', NULL, '2025-11-24 11:31:52', '2025-11-24 11:31:52'),
(16, 8, 2, 4, 'Red', 36, '2025-11-24 11:31:53', '2025-11-24 11:31:53'),
(17, 9, 1, 3, 'XL', NULL, '2025-11-24 11:31:53', '2025-11-24 11:31:53'),
(18, 9, 2, 6, 'White', 37, '2025-11-24 11:31:54', '2025-11-24 11:31:54');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super-admin', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(2, 'admin', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(3, 'manager', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39'),
(4, 'user', 'web', '2025-11-18 10:08:39', '2025-11-18 10:08:39');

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
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 1),
(5, 2),
(6, 1),
(6, 2),
(7, 1),
(8, 1),
(8, 2),
(9, 1),
(9, 2),
(10, 1),
(11, 1),
(11, 2),
(12, 1),
(12, 2),
(13, 1),
(13, 2),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1);

-- --------------------------------------------------------

--
-- Table structure for table `seo_globals`
--

CREATE TABLE `seo_globals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `robots_txt` longtext DEFAULT NULL,
  `header_scripts` longtext DEFAULT NULL,
  `footer_scripts` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seo_globals`
--

INSERT INTO `seo_globals` (`id`, `robots_txt`, `header_scripts`, `footer_scripts`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, NULL, '2026-06-22 15:35:43', '2026-06-22 15:35:43');

-- --------------------------------------------------------

--
-- Table structure for table `seo_management`
--

CREATE TABLE `seo_management` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_name` varchar(255) NOT NULL,
  `page_slug` varchar(255) DEFAULT NULL,
  `model_type` varchar(255) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `meta_robots` enum('index, follow','noindex, nofollow','index, nofollow') NOT NULL DEFAULT 'index, follow',
  `schema_script` longtext DEFAULT NULL,
  `datalayer_json` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seo_management`
--

INSERT INTO `seo_management` (`id`, `page_name`, `page_slug`, `model_type`, `model_id`, `meta_title`, `meta_description`, `meta_keywords`, `meta_image`, `canonical_url`, `meta_robots`, `schema_script`, `datalayer_json`, `created_at`, `updated_at`) VALUES
(1, 'About Us', 'about-us', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', NULL, NULL, '2026-06-23 11:24:05', '2026-06-23 11:24:05'),
(3, 'Top 10 Essential House Cleaning Tips for a Spotless Home - Article Page', 'article/test', 'App\\Models\\Article', 2, 'Complete Home Deep Cleaning Guide | Expert Housekeeping Tips', 'Ready for a spotless home? Dive into our ultimate step-by-step deep cleaning guide. Learn expert strategies to sanitize your kitchen, bathroom, and living space', 'Ready for a spotless home? Dive into our ultimate step-by-step deep cleaning guide. Learn expert strategies to sanitize your kitchen, bathroom, and living space', '/uploads/article/g5z0lOdUbs_1782243418.webp', 'http://127.0.0.1:8000/article/test', 'index, follow', '<script type=\"application/ld+json\">\r\n{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@type\": \"BlogPosting\",\r\n  \"mainEntityOfPage\": {\r\n    \"@type\": \"WebPage\",\r\n    \"@id\": \"http://127.0.0.1:8000/article/test\"\r\n  },\r\n  \"headline\": \"Top 10 Essential House Cleaning Tips for a Spotless Home\",\r\n  \"description\": \"Discover the ultimate secrets to keeping your home fresh and tidy with our top 10 expert cleaning tips.\",\r\n  \"image\": \"/uploads/article/g5z0lOdUbs_1782243418.webp\",\r\n  \"author\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  },\r\n  \"publisher\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  }\r\n}\r\n</script>', '{\r\n    \"event\": \"view_item\",\r\n    \"page_type\": \"article_detail\",\r\n    \"ecommerce\": {\r\n        \"items\": [\r\n            {\r\n                \"item_name\": \"Top 10 Essential House Cleaning Tips for a Spotless Home\",\r\n                \"item_category\": \"Electrical Work\",\r\n                \"item_author\": \"Admin\"\r\n            }\r\n        ]\r\n    }\r\n}', '2026-06-23 13:36:58', '2026-06-24 14:34:53'),
(4, 'Office Cleaning Service for client - Service Page', 'service/office-cleaning-service-for-client', 'App\\Models\\Service', 4, 'Office Cleaning Service', 'Maintain a clean, healthy, and productive workplace with our professional office cleaning services.', NULL, 'http://127.0.0.1:8000/default.jpg', 'http://127.0.0.1:8000/service/office-cleaning-service-for-client', 'index, follow', '<script type=\"application/ld+json\">\r\n{\r\n    \"@context\": \"https://schema.org\",\r\n    \"@type\": \"Service\",\r\n    \"name\": \"Office Cleaning Service for client\",\r\n    \"description\": \"Maintain a clean, healthy, and productive workplace with our professional office cleaning services.\",\r\n    \"logo\": \"/uploads/settings/1935751212.jpg\",\r\n    \"image\": \"http://127.0.0.1:8000/default.jpg\",\r\n    \"serviceType\": \"Office Cleaning Service for client\",\r\n    \"areaServed\": [\r\n        {\r\n            \"@type\": \"Country\",\r\n            \"name\": \"USA\"\r\n        }\r\n    ],\r\n    \"provider\": {\r\n        \"@type\": \"LocalBusiness\",\r\n        \"name\": \"Kamal\'s Service\",\r\n        \"url\": \"http://127.0.0.1:8000\",\r\n        \"priceRange\": \"$$\"\r\n    }\r\n}\r\n</script>', '{\r\n    \"event\": \"view_item\",\r\n    \"page_type\": \"service_detail\",\r\n    \"ecommerce\": {\r\n        \"currency\": \"BDT\",\r\n        \"value\": 0,\r\n        \"items\": [\r\n            {\r\n                \"item_name\": \"Office Cleaning Service for client\",\r\n                \"item_category\": \"Services\",\r\n                \"item_id\": \"4\"\r\n            }\r\n        ]\r\n    }\r\n}', '2026-06-23 13:54:34', '2026-06-26 14:11:39'),
(5, 'Residential Electrical Safety: Critical Signs Your Home Needs an Upgrad - Article Page', 'article/residential-electrical-safety-critical-signs-your-home-needs-an-upgrad', 'App\\Models\\Article', 3, 'Warning Signs of Dangerous Home Wiring | Electrical Upgrade', 'Don\'t ignore flickering lights or tripping breakers! Learn the critical warning signs of faulty residential electrical wiring. Discover how upgrading your elect', 'Discover how upgrading your electrical', '/uploads/article/iYOfy6ZFGD_1782315345.webp', 'http://127.0.0.1:8000/article/residential-electrical-safety-critical-signs-your-home-needs-an-upgrad', 'index, follow', '<script type=\"application/ld+json\">\r\n{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@type\": \"BlogPosting\",\r\n  \"mainEntityOfPage\": {\r\n    \"@type\": \"WebPage\",\r\n    \"@id\": \"http://127.0.0.1:8000/article/residential-electrical-safety-critical-signs-your-home-needs-an-upgrad\"\r\n  },\r\n  \"headline\": \"Residential Electrical Safety: Critical Signs Your Home Needs an Upgrad\",\r\n  \"description\": \"Protect your family and property. Discover the warning signs of a failing electrical system and why timely upgrades prevent severe hazards.\",\r\n  \"image\": \"/uploads/article/iYOfy6ZFGD_1782315345.webp\",\r\n  \"author\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  },\r\n  \"publisher\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  }\r\n}\r\n</script>', '{\r\n    \"event\": \"view_item\",\r\n    \"page_type\": \"article_detail\",\r\n    \"ecommerce\": {\r\n        \"items\": [\r\n            {\r\n                \"item_name\": \"Residential Electrical Safety: Critical Signs Your Home Needs an Upgrad\",\r\n                \"item_category\": \"Electrical Work\",\r\n                \"item_author\": \"Admin\"\r\n            }\r\n        ]\r\n    }\r\n}', '2026-06-24 09:35:45', '2026-06-24 14:34:49'),
(6, 'Proactive Appliance Maintenance: How to Extend the Lifespan of Your Machines - Article Page', 'article/proactive-appliance-maintenance-how-to-extend-the-lifespan-of-your-machines', 'App\\Models\\Article', 4, 'Major Home Appliance Care Guide | Extend Appliance Lifespan', 'Save thousands on appliance repairs and energy bills. Read our expert, part-by-part maintenance guide detailing how to properly care for your refrigerator, AC u', 'Save thousands on appliance repairs and energy bills.', '/uploads/article/qIBhYjodb9_1782315423.webp', 'http://127.0.0.1:8000/article/proactive-appliance-maintenance-how-to-extend-the-lifespan-of-your-machines', 'index, follow', '<script type=\"application/ld+json\">\r\n{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@type\": \"BlogPosting\",\r\n  \"mainEntityOfPage\": {\r\n    \"@type\": \"WebPage\",\r\n    \"@id\": \"http://127.0.0.1:8000/article/proactive-appliance-maintenance-how-to-extend-the-lifespan-of-your-machines\"\r\n  },\r\n  \"headline\": \"Proactive Appliance Maintenance: How to Extend the Lifespan of Your Machines\",\r\n  \"description\": \"Stop wasting money on sudden breakdowns. Read our comprehensive maintenance guide to keep your refrigerator, AC, and washing machine running like new.\",\r\n  \"image\": \"/uploads/article/qIBhYjodb9_1782315423.webp\",\r\n  \"author\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  },\r\n  \"publisher\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  }\r\n}\r\n</script>', '{\r\n    \"event\": \"view_item\",\r\n    \"page_type\": \"article_detail\",\r\n    \"ecommerce\": {\r\n        \"items\": [\r\n            {\r\n                \"item_name\": \"Proactive Appliance Maintenance: How to Extend the Lifespan of Your Machines\",\r\n                \"item_category\": \"Electrical Work\",\r\n                \"item_author\": \"Admin\"\r\n            }\r\n        ]\r\n    }\r\n}', '2026-06-24 09:37:04', '2026-06-24 14:34:44'),
(7, 'home', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', NULL, NULL, '2026-06-24 13:51:40', '2026-06-24 13:51:40'),
(8, 'home', 'home', NULL, NULL, 'Kamals Service', 'Kamals Service Kamals Service Kamals Service Kamals Service', 'Kamals Service, Kamals Service', 'uploads/seo/2lWhCNInWC_1782330909.webp', NULL, 'index, follow', '<script type=\"application/ld+json\">\r\n{\r\n  \"@context\": \"https://schema.org\",\r\n  \"@type\": \"BlogPosting\",\r\n  \"mainEntityOfPage\": {\r\n    \"@type\": \"WebPage\",\r\n    \"@id\": \"http://127.0.0.1:8000/article/proactive-appliance-maintenance-how-to-extend-the-lifespan-of-your-machines\"\r\n  },\r\n  \"headline\": \"Proactive Appliance Maintenance: How to Extend the Lifespan of Your Machines\",\r\n  \"description\": \"Stop wasting money on sudden breakdowns. Read our comprehensive maintenance guide to keep your refrigerator, AC, and washing machine running like new.\",\r\n  \"image\": \"/uploads/article/qIBhYjodb9_1782315423.webp\",\r\n  \"author\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  },\r\n  \"publisher\": {\r\n    \"@type\": \"Organization\",\r\n    \"name\": \"AquaNova Wellness\"\r\n  }\r\n}\r\n</script>', '{\r\n    \"event\": \"view_item\",\r\n    \"page_type\": \"article_detail\",\r\n    \"ecommerce\": {\r\n        \"items\": [\r\n            {\r\n                \"item_name\": \"Proactive Appliance Maintenance: How to Extend the Lifespan of Your Machines\",\r\n                \"item_category\": \"Electrical Work\",\r\n                \"item_author\": \"Admin\"\r\n            }\r\n        ]\r\n    }\r\n}', '2026-06-24 13:53:51', '2026-06-24 13:55:52'),
(9, 'Contact Us - Custom Page', 'contact-us', NULL, NULL, 'Contact Us', 'Contact Us - Explore more details on our official website.', 'Contact Us, Explore more details, on our official website', 'http://127.0.0.1:8000/assets/images/default.jpg', 'http://127.0.0.1:8000/contact-us', 'index, follow', '<script type=\"application/ld+json\">\r\n{\r\n    \"@context\": \"https://schema.org\",\r\n    \"@type\": \"WebPage\",\r\n    \"name\": \"Contact Us\",\r\n    \"url\": \"http://127.0.0.1:8000/contact-us\",\r\n    \"description\": \"Contact Us page of Kamal\'s Service\",\r\n    \"publisher\": {\r\n        \"@type\": \"Organization\",\r\n        \"name\": \"Kamal\'s Service\",\r\n        \"url\": \"http://127.0.0.1:8000\"\r\n    }\r\n}\r\n</script>', '{\r\n    \"event\": \"view_item\",\r\n    \"page_type\": \"custom_page\",\r\n    \"page_title\": \"Contact Us\"\r\n}', '2026-06-24 14:38:03', '2026-06-24 14:39:52'),
(10, 'Hayfa Cochran - Service Page', 'hayfa-cochran', 'App\\Models\\Service', 5, 'Repudiandae sunt neq', 'Hic eaque provident', NULL, NULL, NULL, 'index, follow', NULL, NULL, '2026-06-25 12:30:08', '2026-06-25 12:30:08'),
(11, 'Article: Eveniet placeat mo', 'eveniet-placeat-mo', 'App\\Models\\Article', 5, 'Ab enim sint eos ratione suscipit saepe qui expedita nobis o', 'Hic dignissimos enim ipsum itaque recusandae Iure ad omnis in enim duis ipsam tempor nulla vel labore', 'Esse est nostrum i', '/uploads/article/9ZC11PorWp_1782412263.webp', 'https://www.jedifuwoci.com', 'index, follow', '<script type=\"application/ld+json\">\n{\n  \"@context\": \"https://schema.org\",\n  \"@type\": \"BlogPosting\",\n  \"mainEntityOfPage\": {\n    \"@type\": \"WebPage\",\n    \"@id\": \"http://127.0.0.1:8000/article/eveniet-placeat-mo\"\n  },\n  \"headline\": \"Eveniet placeat mo\",\n  \"description\": \"Accusantium animi esad asda\",\n  \"image\": \"/uploads/article/9ZC11PorWp_1782412263.webp\",\n  \"author\": {\n    \"@type\": \"Organization\",\n    \"name\": \"AquaNova Wellness\"\n  },\n  \"publisher\": {\n    \"@type\": \"Organization\",\n    \"name\": \"AquaNova Wellness\"\n  }\n}\n</script>', '{\n    \"event\": \"view_item\",\n    \"page_type\": \"article_detail\",\n    \"ecommerce\": {\n        \"items\": [\n            {\n                \"item_name\": \"Eveniet placeat mo\",\n                \"item_category\": \"Electrical Work\",\n                \"item_author\": \"Admin\"\n            }\n        ]\n    }\n}', '2026-06-25 12:31:03', '2026-06-25 12:31:03'),
(12, 'Naida Flowers - Service Page', 'service/naida-flowers', 'App\\Models\\Service', 6, 'Voluptatem Exceptur', 'Dolore sint repelle', NULL, 'http://127.0.0.1:8000/default.jpg', 'http://127.0.0.1:8000/service/naida-flowers', 'index, follow', '<script type=\"application/ld+json\">\n{\n    \"@context\": \"https://schema.org\",\n    \"@type\": \"Service\",\n    \"name\": \"Naida Flowers\",\n    \"description\": \"Molestias quia nisi\",\n    \"logo\": \"/uploads/settings/1935751212.jpg\",\n    \"image\": \"http://127.0.0.1:8000/default.jpg\",\n    \"serviceType\": \"Naida Flowers\",\n    \"areaServed\": [\n        {\n            \"@type\": \"Country\",\n            \"name\": \"USA\"\n        },\n        {\n            \"@type\": \"AdministrativeArea\",\n            \"name\": \"New York\"\n        }\n    ],\n    \"provider\": {\n        \"@type\": \"LocalBusiness\",\n        \"name\": \"Kamal\'s Service\",\n        \"url\": \"http://127.0.0.1:8000\",\n        \"logo\": \"/uploads/settings/1935751212.jpg\",\n        \"telephone\": \"+1 (362) 993-6154\",\n        \"priceRange\": \"$$\"\n    }\n}\n</script>', '{\n    \"event\": \"view_item\",\n    \"page_type\": \"service_detail\",\n    \"ecommerce\": {\n        \"currency\": \"USD\",\n        \"value\": 0,\n        \"items\": [\n            {\n                \"item_name\": \"Naida Flowers\",\n                \"item_category\": \"Services\",\n                \"item_id\": \"6\"\n            }\n        ]\n    }\n}', '2026-06-26 11:35:37', '2026-06-26 12:34:54'),
(13, 'Bradley Fox - Service Page', 'service/bradley-fox', 'App\\Models\\Service', 7, 'Iste excepturi simil', 'Itaque sint minim s', NULL, 'http://127.0.0.1:8000/default.jpg', 'http://127.0.0.1:8000/service/bradley-fox', 'index, follow', '<script type=\"application/ld+json\">\n{\n    \"@context\": \"https://schema.org\",\n    \"@type\": \"Service\",\n    \"name\": \"Bradley Fox\",\n    \"description\": \"Velit nihil perspici\",\n    \"logo\": \"/uploads/settings/1935751212.jpg\",\n    \"image\": \"http://127.0.0.1:8000/default.jpg\",\n    \"serviceType\": \"Bradley Fox\",\n    \"areaServed\": [\n        {\n            \"@type\": \"Country\",\n            \"name\": \"USA\"\n        },\n        {\n            \"@type\": \"AdministrativeArea\",\n            \"name\": \"USA\"\n        },\n        {\n            \"@type\": \"AdministrativeArea\",\n            \"name\": \"NEW YORK\"\n        },\n        {\n            \"@type\": \"AdministrativeArea\",\n            \"name\": \"BROKLYN\"\n        }\n    ],\n    \"provider\": {\n        \"@type\": \"LocalBusiness\",\n        \"name\": \"Kamal\'s Service\",\n        \"url\": \"http://127.0.0.1:8000\",\n        \"logo\": \"/uploads/settings/1935751212.jpg\",\n        \"telephone\": \"+1 (813) 282-1923\",\n        \"priceRange\": \"$$\"\n    }\n}\n</script>', '{\n    \"event\": \"view_item\",\n    \"page_type\": \"service_detail\",\n    \"ecommerce\": {\n        \"currency\": \"USD\",\n        \"value\": 0,\n        \"items\": [\n            {\n                \"item_name\": \"Bradley Fox\",\n                \"item_category\": \"Services\",\n                \"item_id\": \"7\"\n            }\n        ]\n    }\n}', '2026-06-26 12:10:54', '2026-06-26 12:10:54'),
(14, 'Tatiana Lamb - Service Page', 'service/tatiana-lamb', 'App\\Models\\Service', 8, 'Dicta dolore similiq', 'Minima expedita est', 'Exercitationem labor,Your , New', 'http://127.0.0.1:8000/default.jpg', 'http://127.0.0.1:8000/service/tatiana-lamb', 'index, follow', '<script type=\"application/ld+json\">\n{\n    \"@context\": \"https://schema.org\",\n    \"@type\": \"Service\",\n    \"name\": \"Tatiana Lamb\",\n    \"description\": \"Eius voluptas et con\",\n    \"logo\": \"/uploads/settings/1935751212.jpg\",\n    \"image\": \"http://127.0.0.1:8000/default.jpg\",\n    \"serviceType\": \"Tatiana Lamb\",\n    \"areaServed\": [\n        {\n            \"@type\": \"Country\",\n            \"name\": \"USA\"\n        },\n        {\n            \"@type\": \"AdministrativeArea\",\n            \"name\": \"New York\"\n        },\n        {\n            \"@type\": \"AdministrativeArea\",\n            \"name\": \"USA\"\n        },\n        {\n            \"@type\": \"AdministrativeArea\",\n            \"name\": \"Alaba\"\n        }\n    ],\n    \"provider\": {\n        \"@type\": \"LocalBusiness\",\n        \"name\": \"Kamal\'s Service\",\n        \"url\": \"http://127.0.0.1:8000\",\n        \"logo\": \"/uploads/settings/1935751212.jpg\",\n        \"telephone\": \"+1 (732) 189-1903\",\n        \"priceRange\": \"$$\"\n    }\n}\n</script>', '{\n    \"event\": \"view_item\",\n    \"page_type\": \"service_detail\",\n    \"ecommerce\": {\n        \"currency\": \"USD\",\n        \"value\": 0,\n        \"items\": [\n            {\n                \"item_name\": \"Tatiana Lamb\",\n                \"item_category\": \"Services\",\n                \"item_id\": \"8\"\n            }\n        ]\n    }\n}', '2026-06-26 12:14:46', '2026-06-26 12:14:46');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon_class` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsApp` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `hero_image` varchar(255) DEFAULT NULL,
  `page_title` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `long_description` longtext DEFAULT NULL,
  `features_title` varchar(255) DEFAULT NULL,
  `pricing_title` varchar(255) DEFAULT NULL,
  `gallery_title` varchar(255) DEFAULT NULL,
  `faq_title` varchar(255) DEFAULT NULL,
  `faqs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`faqs`)),
  `cta_title` varchar(255) DEFAULT NULL,
  `cta_subtitle` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `target_city` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `parent_id`, `name`, `slug`, `icon_class`, `phone`, `whatsApp`, `status`, `hero_image`, `page_title`, `short_description`, `long_description`, `features_title`, `pricing_title`, `gallery_title`, `faq_title`, `faqs`, `cta_title`, `cta_subtitle`, `meta_title`, `meta_description`, `meta_keywords`, `target_city`, `created_at`, `updated_at`) VALUES
(2, NULL, 'Electronics Service', 'electronics-service', 'fa fa-solid', '+1 (877) 843-5295', '01310993183', 1, 'uploads/service/cover/dT7hx50I4Z_1782013056.webp', 'Professional Electronics Repair & Maintenance Services', 'We provide fast, reliable, and affordable electronics repair services for homes and businesses. Our certified technicians ensure quality workmanship and customer satisfaction.', '<p data-start=\"53\" data-end=\"525\">At our company, we understand how important electronic devices are in everyday life. From entertainment systems at home to essential equipment in offices, electronics play a vital role in maintaining comfort, productivity, and convenience. When these devices malfunction, they can disrupt daily activities and create unnecessary stress. That\'s why we offer comprehensive Electronics Repair and Maintenance Services designed to restore your devices quickly and efficiently.</p><p data-start=\"527\" data-end=\"913\">Our team of highly trained and experienced technicians specializes in diagnosing, repairing, and maintaining a wide variety of electronic equipment. Whether you are experiencing issues with televisions, sound systems, amplifiers, home theater systems, surveillance systems, gaming consoles, or office electronics, we have the expertise and tools necessary to provide reliable solutions.</p><p data-start=\"915\" data-end=\"1330\">We begin every service with a detailed diagnostic assessment to accurately identify the root cause of the problem. Once the issue is identified, our technicians explain the repair process and provide transparent recommendations before any work begins. We use advanced diagnostic equipment and high-quality replacement components to ensure every repair meets industry standards and delivers long-lasting performance.</p><p data-start=\"1332\" data-end=\"1707\">Preventive maintenance is another essential part of our service. Regular maintenance helps extend the lifespan of electronic devices, improve efficiency, and reduce the likelihood of unexpected failures. Our maintenance programs include cleaning internal components, checking electrical connections, updating firmware where applicable, and testing overall system performance.</p><p>\r\n\r\n\r\n\r\n</p><p data-start=\"1709\" data-end=\"2029\">Customer satisfaction is our highest priority. We are committed to delivering fast turnaround times, affordable pricing, and professional service that you can trust. Whether you need a one-time repair or ongoing maintenance support, our Electronics Service ensures your valuable devices continue operating at their best.</p>', 'What\'s Included', 'Pricing', 'Our Works Gallery', 'FAQs', '[{\"question\":\"What electronic devices do you repair?\",\"answer\":\"We repair TVs, sound systems, home appliances, office electronics, and many other devices.\"},{\"question\":\"Do you provide warranty on repairs?\",\"answer\":\"Yes, we provide warranty coverage on selected repair services.\"},{\"question\":\"How long does the repair take?\",\"answer\":\"Most repairs are completed within 24 to 72 hours.\"}]', 'Hire Now', 'Contact Us Today', 'Electronics Service', 'We provide fast, reliable, and affordable electronics repair services for homes and businesses. Our certified technicians ensure quality workmanship and customer satisfaction.', NULL, NULL, '2026-06-20 21:37:36', '2026-06-21 09:32:22'),
(3, NULL, 'Home Appliance Service', 'home-appliance-service', 'fa-solid fa-bolt', '+1 (948) 168-4568', '01310993183', 1, 'uploads/service/cover/2XXzyIuvdR_1782056461.webp', 'Reliable Home Appliance Repair & Maintenance Services', 'We offer expert repair and maintenance services for all major household appliances, ensuring smooth and efficient operation.', '<p data-start=\"2092\" data-end=\"2619\">Modern households rely heavily on home appliances to perform everyday tasks efficiently. Appliances such as refrigerators, washing machines, air conditioners, ovens, microwaves, dishwashers, and water heaters are essential for maintaining comfort and convenience in daily life. When these appliances stop working properly, they can significantly disrupt your routine. Our Home Appliance Repair and Maintenance Service is designed to provide fast, dependable, and cost-effective solutions for all your household appliance needs.</p><p data-start=\"2621\" data-end=\"2984\">Our experienced technicians are trained to diagnose and repair a wide range of appliance brands and models. Whether your refrigerator is not cooling, your washing machine is making unusual noises, your air conditioner is not performing efficiently, or your microwave has stopped functioning, we have the expertise to resolve the issue promptly and professionally.</p><p data-start=\"2986\" data-end=\"3333\">Every service begins with a comprehensive inspection and diagnostic process. Our specialists carefully assess the appliance, identify underlying problems, and recommend the most suitable repair solutions. We believe in transparency, which is why we clearly explain the issue, estimated costs, and expected repair timeline before starting any work.</p><p data-start=\"3335\" data-end=\"3712\">To ensure lasting results, we use high-quality and genuine replacement parts whenever possible. In addition to repairs, we offer preventive maintenance services that help homeowners avoid costly breakdowns and extend the lifespan of their appliances. Regular servicing can improve energy efficiency, reduce operating costs, and maintain optimal performance throughout the year.</p><p>\r\n\r\n\r\n\r\n</p><p data-start=\"3714\" data-end=\"4051\">Our commitment to quality workmanship, timely service, and customer satisfaction has made us a trusted provider of home appliance services. Whether you require emergency repairs, routine maintenance, or professional advice regarding appliance performance, our dedicated team is ready to assist you with reliable and affordable solutions.</p>', 'What\'s Included', 'Pricing', 'Work Portfolio Gallery', 'FAQs', '[{\"question\":\"Which appliances do you service?\",\"answer\":\"We service refrigerators, washing machines, air conditioners, microwaves, ovens, and more.\"},{\"question\":\"Do you offer emergency repairs?\",\"answer\":\"Yes, emergency repair services are available.\"},{\"question\":\"Are original spare parts used?\",\"answer\":\"Yes, we use genuine and high-quality replacement parts whenever possible.\"}]', 'Hire Now', 'Contact Us', 'Home Appliance Service', 'We offer expert repair and maintenance services for all major household appliances, ensuring smooth and efficient operation.', NULL, NULL, '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(4, NULL, 'Office Cleaning Service for client', 'office-cleaning-service-for-client', NULL, '+1 (948) 168-4568', '01310993183', 1, 'uploads/service/cover/aDsZAOWPYv_1782056757.webp', 'Professional Office Cleaning Services for a Healthier Workplace', 'Maintain a clean, healthy, and productive workplace with our professional office cleaning services.', '<p data-start=\"4115\" data-end=\"4509\">A clean and organized workplace is essential for maintaining employee productivity, creating a positive impression on visitors, and promoting a healthy working environment. Our Professional Office Cleaning Service provides comprehensive cleaning solutions tailored to meet the unique requirements of businesses, corporate offices, commercial buildings, and professional workspaces of all sizes.</p><p data-start=\"4511\" data-end=\"4888\">We understand that every office environment has different cleaning needs. Therefore, we offer customized cleaning plans designed to fit your schedule, budget, and operational requirements. Whether you require daily cleaning, weekly maintenance, monthly deep cleaning, or specialized sanitation services, our experienced cleaning team is equipped to deliver exceptional results.</p><p data-start=\"4890\" data-end=\"5246\">Our office cleaning services cover every area of your workplace, including workstations, conference rooms, reception areas, kitchens, restrooms, hallways, and common spaces. We perform thorough dusting, vacuuming, floor cleaning, waste disposal, restroom sanitization, glass cleaning, and surface disinfection to ensure a spotless and hygienic environment.</p><p data-start=\"5248\" data-end=\"5632\">Health and safety are among our top priorities. We use modern cleaning equipment and environmentally friendly cleaning products that effectively remove dirt, bacteria, allergens, and harmful germs while minimizing environmental impact. Regular professional cleaning helps reduce employee absenteeism, improve indoor air quality, and create a more comfortable and productive workspace.</p><p>\r\n\r\n\r\n\r\n</p><p data-start=\"5634\" data-end=\"6089\" data-is-last-node=\"\" data-is-only-node=\"\">Our highly trained and trustworthy cleaning professionals pay close attention to detail and consistently maintain the highest standards of cleanliness. We strive to provide reliable, flexible, and efficient cleaning services with minimal disruption to your business operations. Whether you manage a small office or a large corporate facility, our Office Cleaning Service ensures that your workplace remains clean, professional, and welcoming at all times.</p>', 'What\'s Included', 'Pricing', 'Our Latest Projects', 'FAQs', '[{\"question\":\"How often can office cleaning be scheduled?\",\"answer\":\"Services can be scheduled daily, weekly, or monthly based on your needs\"},{\"question\":\"Are eco-friendly cleaning products used?\",\"answer\":\"Yes, we prioritize environmentally friendly cleaning products.\"},{\"question\":\"Do you provide after-hours cleaning?\",\"answer\":\"Yes, we offer flexible cleaning schedules, including evenings and weekends.\"}]', 'Ready To Get Started', 'Contact us today for free consultation', 'Office Cleaning Service', NULL, NULL, NULL, '2026-06-21 09:45:57', '2026-06-24 14:18:37'),
(5, NULL, 'Hayfa Cochran', 'hayfa-cochran', 'fa-solid fa-bolt', '+1 (372) 721-5964', '395', 0, 'uploads/service/cover/Zb6Rnrf2Xn_1782412208.webp', 'Omnis alias et natus', 'Sit eum ut quo repr', NULL, 'Est in sapiente sim', 'Eum eu cupidatat qua', 'Deserunt non proiden', 'Accusantium mollitia', '[{\"question\":\"Quia non fugiat volu\",\"answer\":\"Tempore labore aut\"}]', 'Cupiditate mollitia', 'In dolorem voluptas', 'Repudiandae sunt neq', 'Hic eaque provident', NULL, NULL, '2026-06-25 12:30:08', '2026-06-25 12:30:08'),
(6, 2, 'Naida Flowers', 'naida-flowers', NULL, '+1 (362) 993-6154', '368', 1, NULL, 'Ut sit non obcaecati', 'Molestias quia nisi', NULL, 'Velit incididunt inv', 'Lorem cupiditate ill', 'Autem repellendus C', 'Exercitationem volup', '[{\"question\":\"Lorem qui deleniti l\",\"answer\":\"Nesciunt et cum nes\"}]', 'Quis dolore dolor al', 'Aliqua Molestiae es', 'Voluptatem Exceptur', 'Dolore sint repelle', NULL, NULL, '2026-06-26 11:35:37', '2026-06-26 12:34:54'),
(7, 2, 'Bradley Fox', 'bradley-fox', NULL, '+1 (813) 282-1923', '750', 1, NULL, 'Quae odio quia do et', 'Velit nihil perspici', NULL, 'Nihil non earum numq', 'Placeat corrupti d', 'Qui odio quo velit s', 'Reprehenderit provid', '[{\"question\":\"Deserunt mollit lore\",\"answer\":\"Mollit reiciendis en\"}]', 'Expedita non aute es', 'Pariatur Aute elit', 'Iste excepturi simil', 'Itaque sint minim s', NULL, 'USA , NEW YORK , BROKLYN', '2026-06-26 12:10:54', '2026-06-26 12:34:49'),
(8, 4, 'Tatiana Lamb', 'tatiana-lamb', NULL, '+1 (732) 189-1903', '616', 1, NULL, 'Consectetur odio ut', 'Eius voluptas et con', NULL, 'Minus dolore minim m', 'Non quidem qui aliqu', 'Dignissimos sed tene', 'Nemo quos modi culpa', '[{\"question\":\"Vero ex cumque conse\",\"answer\":\"Voluptas nihil id re\"}]', 'Nisi pariatur Volup', 'Officiis illo laboru', 'Dicta dolore similiq', 'Minima expedita est', 'Exercitationem labor,Your , New', 'New York , USA , Alaba', '2026-06-26 12:14:46', '2026-06-26 12:28:10');

-- --------------------------------------------------------

--
-- Table structure for table `service_galleries`
--

CREATE TABLE `service_galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_galleries`
--

INSERT INTO `service_galleries` (`id`, `service_id`, `image_path`, `caption`, `created_at`, `updated_at`) VALUES
(4, 2, 'uploads/service/gallery/cIcI66dI2Y_1782014491.webp', NULL, '2026-06-20 22:01:31', '2026-06-20 22:01:31'),
(5, 2, 'uploads/service/gallery/Dk4bcEhEW6_1782014491.webp', NULL, '2026-06-20 22:01:31', '2026-06-20 22:01:31'),
(6, 2, 'uploads/service/gallery/WwanYDMcAL_1782014491.webp', NULL, '2026-06-20 22:01:31', '2026-06-20 22:01:31'),
(7, 2, 'uploads/service/gallery/55D7AAB2xa_1782014491.webp', NULL, '2026-06-20 22:01:31', '2026-06-20 22:01:31'),
(8, 3, 'uploads/service/gallery/X7AE1QptHZ_1782056462.webp', NULL, '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(9, 3, 'uploads/service/gallery/XOsdrIRMZU_1782056462.webp', NULL, '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(10, 4, 'uploads/service/gallery/dGYGwYrS1G_1782322103.webp', NULL, '2026-06-24 11:28:25', '2026-06-24 11:28:25'),
(11, 4, 'uploads/service/gallery/O6xoajUeT2_1782322105.webp', NULL, '2026-06-24 11:28:25', '2026-06-24 11:28:25'),
(12, 4, 'uploads/service/gallery/erbg5vkt6Z_1782322105.webp', NULL, '2026-06-24 11:28:25', '2026-06-24 11:28:25'),
(13, 4, 'uploads/service/gallery/sBcgj443Ts_1782322105.webp', NULL, '2026-06-24 11:28:25', '2026-06-24 11:28:25'),
(14, 4, 'uploads/service/gallery/LYWwrL54hS_1782322105.webp', NULL, '2026-06-24 11:28:25', '2026-06-24 11:28:25');

-- --------------------------------------------------------

--
-- Table structure for table `service_items`
--

CREATE TABLE `service_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_items`
--

INSERT INTO `service_items` (`id`, `service_id`, `title`, `description`, `created_at`, `updated_at`) VALUES
(4, 2, 'Device Diagnosis', 'Complete inspection and troubleshooting of electronic devices.', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(5, 2, 'Repair Service', 'Professional repair for faulty electronic equipment.', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(6, 2, 'Parts Replacement', 'Genuine replacement parts for damaged components.', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(7, 2, 'Maintenance Service', 'Regular maintenance to improve device lifespan.', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(8, 2, 'Performance Testing', 'Thorough testing to ensure optimal performance.', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(9, 3, 'Appliance Inspection', 'Detailed assessment of appliance issues.', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(10, 3, 'Repair Solutions', 'Professional repair for all major appliances.', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(11, 3, 'Component Replacement', 'Replacement of defective parts using quality components.', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(12, 3, 'Preventive Maintenance', 'Scheduled servicing to prevent future breakdowns.', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(13, 3, 'Safety Check', 'Comprehensive safety and performance inspection.', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(84, 4, 'Workspace Cleaning', 'Cleaning desks, workstations, and office furniture.', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(85, 4, 'Floor Cleaning', 'Vacuuming, mopping, and floor polishing services.', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(86, 4, 'Restroom Sanitization', 'Deep cleaning and sanitization of restrooms.', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(87, 4, 'Waste Management', 'Daily waste collection and disposal.', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(88, 4, 'Glass Cleaning', 'Interior glass and window cleaning services.', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(89, 5, 'Atque id soluta exp', 'Dolores velit ad min', '2026-06-25 12:30:08', '2026-06-25 12:30:08'),
(94, 8, 'Laborum Maiores ass', 'Culpa aliquam labor', '2026-06-26 12:28:10', '2026-06-26 12:28:10'),
(95, 7, 'Dignissimos Nam labo', 'Itaque reprehenderit', '2026-06-26 12:34:49', '2026-06-26 12:34:49'),
(96, 6, 'Rerum aspernatur dol', 'Exercitationem quibu', '2026-06-26 12:34:54', '2026-06-26 12:34:54');

-- --------------------------------------------------------

--
-- Table structure for table `service_pricings`
--

CREATE TABLE `service_pricings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `scope_name` varchar(255) NOT NULL,
  `estimated_rate` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_pricings`
--

INSERT INTO `service_pricings` (`id`, `service_id`, `scope_name`, `estimated_rate`, `created_at`, `updated_at`) VALUES
(6, 2, 'Basic Diagnosis', '$20 - $40', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(7, 2, 'Standard Repair', '$50 - $120', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(8, 2, 'Advanced Repair', '$100 - $250', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(9, 2, 'Annual Maintenance', '$150 - $300', '2026-06-21 09:32:22', '2026-06-21 09:32:22'),
(10, 3, 'Inspection Service', '$25 - $45', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(11, 3, 'Refrigerator Repair', '$60 - $180', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(12, 3, 'Washing Machine Repair', '$50 - $150', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(13, 3, 'AC Maintenance', '$80 - $200', '2026-06-21 09:41:02', '2026-06-21 09:41:02'),
(70, 4, 'Small Office Cleaning', '$50 - $100', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(71, 4, 'Medium Office Cleaning', '$100 - $250', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(72, 4, 'Large Office Cleaning', '$250 - $500', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(73, 4, 'Deep Cleaning Service', '$300 - $700', '2026-06-24 14:53:23', '2026-06-24 14:53:23'),
(74, 5, 'Adipisicing obcaecat', '238', '2026-06-25 12:30:08', '2026-06-25 12:30:08'),
(79, 8, 'In similique reicien', '421', '2026-06-26 12:28:10', '2026-06-26 12:28:10'),
(80, 7, 'Irure voluptas esse', '664', '2026-06-26 12:34:49', '2026-06-26 12:34:49'),
(81, 6, 'Ullamco earum autem', '251', '2026-06-26 12:34:54', '2026-06-26 12:34:54');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` text DEFAULT NULL,
  `heading_top` varchar(255) DEFAULT NULL,
  `heading_one` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `button_one` varchar(255) DEFAULT NULL,
  `button_one_url` text DEFAULT NULL,
  `button_two` varchar(255) DEFAULT NULL,
  `button_two_url` text DEFAULT NULL,
  `serial` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `image`, `heading_top`, `heading_one`, `description`, `button_one`, `button_one_url`, `button_two`, `button_two_url`, `serial`, `status`, `created_at`, `updated_at`) VALUES
(1, 'uploads/sliders/aLipPwDwyz_1782160562.webp', 'Corporate Sanitization', 'Premium Corporate Office Cleaning', 'Hospital-grade disinfection, high-frequency deep sanitization, and eco-conscious cleaning protocols mapped out for corporate spaces.', 'Book Now', NULL, 'Custom Contract', 'http://127.0.0.1:8000/contact-us', 1, 1, '2026-06-22 14:29:17', '2026-06-22 14:36:02'),
(2, 'uploads/sliders/552znVOaCk_1782160998.webp', 'Certified Grid Lines', 'Certified Electrical  Engineering & Faults', 'Emergency diagnostic trip monitoring, distribution control board installations, and smart load-balancing setups backed by safety codes.', 'Request Electrician', NULL, 'Safety Audit Setup', 'http://127.0.0.1:8000/contact-us', 2, 1, '2026-06-22 14:43:19', '2026-06-22 14:43:19');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `designation`, `company_name`, `review`, `rating`, `image`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Anika Rahman', 'Chief Operating Officer', 'Chief Operating Officer', 'Working with this team was an absolute pleasure. They delivered our platform ahead of schedule and the code quality is top-notch. Their attention to detail in UX/UI design completely transformed our user engagement. Highly recommended for any scalable web project!', 5, 'uploads/testimonial/7fs2OGi1c3_1782059530.webp', 1, '2026-06-21 10:32:10', '2026-06-21 10:32:10'),
(3, 'David Miller', 'Founder & CEO', 'Trendify Retail LLC', 'Exceptional service and support! We migrated our entire inventory management system to their custom platform, and the transition was seamless. The automation features have already saved us countless hours of manual work.', 5, 'uploads/testimonial/5Df7I06lZc_1782059589.webp', 1, '2026-06-21 10:33:09', '2026-06-21 10:33:09'),
(4, 'Sarah Jenkins', 'Head of Marketing', 'Horizon Digital Media', 'Their strategic approach to our digital infrastructure helped us scale our ad operations significantly. Communications were smooth, and they were always quick to resolve any issues. Will definitely collaborate again on future campaigns.', 5, 'uploads/testimonial/i5NSViRVpD_1782059620.webp', 1, '2026-06-21 10:33:41', '2026-06-21 10:33:41'),
(5, 'Carla Acosta', 'Ut laboriosam in in', 'Clay Campbell Traders', 'Totam quis consectet', 2, NULL, 1, '2026-06-23 14:16:11', '2026-06-23 14:27:12'),
(6, 'Katelyn Lancaster', 'Rerum ipsum aliquip', 'Downs and Carney Associates', 'Voluptas adipisci au', 5, NULL, 1, '2026-06-23 14:16:15', '2026-06-23 14:16:15'),
(7, 'Zenia Irwin', 'Et minim sit non qua', 'Bartlett Maddox Trading', 'Dolor sint lorem aut', 5, NULL, 1, '2026-06-23 14:16:19', '2026-06-23 14:16:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@gmail.com', NULL, NULL, '$2y$10$pE8arh.OWm7wuqPGxZ.pze53Yebj7UWjrnVNzy/GesXIadH.8kD3S', 'uploads/profile/943454803.webp', 'fXbW4bNN5a9Rvm23Z8ItBaDmLaPmrpcg8tgTbuwacpRQd1qIp5JUKFvMCrn9', '2025-11-18 10:08:39', '2026-06-16 08:12:58'),
(3, 'Admin', 'test@gmail.com', '01761070654', NULL, '$2y$10$A/fUao2WQt9P255pvfDptuosZ015lkMz.WSqxP0aOiHa5h6Q8/G7y', 'uploads/profile/1761476359.jpg', 'cqOpV2aHLFyJSV09tmamJr10vZHIIVdTaFEHx2q2tY5s2AbBMJwnPRjc1KXp', '2025-11-19 11:27:27', '2025-11-19 12:12:56');

-- --------------------------------------------------------

--
-- Table structure for table `web_settings`
--

CREATE TABLE `web_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `company_title` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_2` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `phone_2` varchar(255) DEFAULT NULL,
  `header_logo` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `favicon_logo` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `advantage_title` varchar(255) DEFAULT NULL,
  `advantage_description` text DEFAULT NULL,
  `feature_1_title` varchar(255) DEFAULT NULL,
  `feature_1_desc` text DEFAULT NULL,
  `feature_2_title` varchar(255) DEFAULT NULL,
  `feature_2_desc` text DEFAULT NULL,
  `advantage_image` varchar(255) DEFAULT NULL,
  `metric_1_title` varchar(255) DEFAULT NULL,
  `metric_1_desc` varchar(255) DEFAULT NULL,
  `metric_2_title` varchar(255) DEFAULT NULL,
  `metric_2_desc` varchar(255) DEFAULT NULL,
  `metric_3_title` varchar(255) DEFAULT NULL,
  `metric_3_desc` varchar(255) DEFAULT NULL,
  `metric_4_title` varchar(255) DEFAULT NULL,
  `metric_4_desc` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `messenger` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `google_map` text DEFAULT NULL,
  `header_top_text` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `web_settings`
--

INSERT INTO `web_settings` (`id`, `company_name`, `company_title`, `email`, `email_2`, `phone`, `phone_2`, `header_logo`, `footer_logo`, `favicon_logo`, `address`, `advantage_title`, `advantage_description`, `feature_1_title`, `feature_1_desc`, `feature_2_title`, `feature_2_desc`, `advantage_image`, `metric_1_title`, `metric_1_desc`, `metric_2_title`, `metric_2_desc`, `metric_3_title`, `metric_3_desc`, `metric_4_title`, `metric_4_desc`, `facebook`, `whatsapp`, `messenger`, `twitter`, `linkedin`, `youtube`, `google_map`, `header_top_text`, `created_at`, `updated_at`) VALUES
(1, 'KAMALS SERVICE', 'Best Service In the World', 'test@gmail.com', 'ecommerce@gmail.com', '+8801310993183', '014124585474', 'uploads/settings/1935751212.jpg', 'uploads/settings/380789046.png', 'uploads/settings/1434990033.png', 'Dubarchar Dokkhin , Kamarer Char , Dubarchar - 2100 , Sherpur sadar Sherpur', 'Why High-End Properties Rely on AquaNova', 'We don\'t do quick fixes. We deploy a comprehensive operational infrastructure tracking framework. Every electrician, technician, and cleaning supervisor is rigorously certified, background-checked, and monitored under stringent SLA standards.', 'Smart Scheduling', 'Book and monitor field crew metrics directly from our integrated live app portal.', 'Full Coverage Insurance', 'Book and monitor field crew metrics directly from our integrated live app portal.', 'uploads/settings/1940661283.webp', 'Certified Engineers', 'Vetted elite technicians', '2-Hour Dispatch', 'Instant emergency response', '100% Transparent', 'No hidden fees structural logs', 'SLA Guaranteed', 'Strict compliance management', 'https://www.facebook.com/', 'https://www.linkedin.com/', 'https://www.linkedin.com/', 'https://www.linkedin.com/', 'https://www.linkedin.com/', 'https://www.linkedin.com/', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d786528.0308529!2d-101.63882558888223!3d39.641271568429026!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sUnited%20States!5e0!3m2!1sen!2sbd!4v1782405740253!5m2!1sen!2sbd\" width=\"800\" height=\"600\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"strict-origin-when-cross-origin\"></iframe>', '🔥 Welcome to KAMALS SERVICE! We provide premium solutions for your needs. Check out our latest services and articles. Contact us today for special offers! 🌟', '2025-11-18 10:08:39', '2026-06-25 12:36:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_settings`
--
ALTER TABLE `about_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_category_id_foreign` (`category_id`);

--
-- Indexes for table `article_categories`
--
ALTER TABLE `article_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article_categories_slug_unique` (`slug`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attribute_items`
--
ALTER TABLE `attribute_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `category_products`
--
ALTER TABLE `category_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `click_logs`
--
ALTER TABLE `click_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletters_email_unique` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_variant_items`
--
ALTER TABLE `product_variant_items`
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
-- Indexes for table `seo_globals`
--
ALTER TABLE `seo_globals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seo_management`
--
ALTER TABLE `seo_management`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `seo_management_page_slug_unique` (`page_slug`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`);

--
-- Indexes for table `service_galleries`
--
ALTER TABLE `service_galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_galleries_service_id_foreign` (`service_id`);

--
-- Indexes for table `service_items`
--
ALTER TABLE `service_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_items_service_id_foreign` (`service_id`);

--
-- Indexes for table `service_pricings`
--
ALTER TABLE `service_pricings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_pricings_service_id_foreign` (`service_id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `web_settings`
--
ALTER TABLE `web_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_settings`
--
ALTER TABLE `about_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `article_categories`
--
ALTER TABLE `article_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attribute_items`
--
ALTER TABLE `attribute_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `category_products`
--
ALTER TABLE `category_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `click_logs`
--
ALTER TABLE `click_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=187;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `product_variant_items`
--
ALTER TABLE `product_variant_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `seo_globals`
--
ALTER TABLE `seo_globals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `seo_management`
--
ALTER TABLE `seo_management`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `service_galleries`
--
ALTER TABLE `service_galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `service_items`
--
ALTER TABLE `service_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `service_pricings`
--
ALTER TABLE `service_pricings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `web_settings`
--
ALTER TABLE `web_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_galleries`
--
ALTER TABLE `service_galleries`
  ADD CONSTRAINT `service_galleries_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_items`
--
ALTER TABLE `service_items`
  ADD CONSTRAINT `service_items_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_pricings`
--
ALTER TABLE `service_pricings`
  ADD CONSTRAINT `service_pricings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
