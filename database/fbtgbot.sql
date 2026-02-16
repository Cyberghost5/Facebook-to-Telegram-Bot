-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 16, 2026 at 04:26 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fbtgbot`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2024_01_01_000001_create_telegram_messages_table', 1),
(2, '2024_01_01_000002_create_publish_logs_table', 1),
(3, '2024_01_01_000003_create_settings_table', 1),
(4, '2024_01_01_000000_create_sessions_table', 2),
(5, '2024_01_01_000004_create_cache_table', 2),
(6, '2024_01_01_000005_create_jobs_table', 2),
(7, '2025_12_10_143834_add_media_group_id_to_telegram_messages_table', 3),
(8, '2025_12_10_152820_add_instagram_support_to_telegram_messages_table', 4);

-- --------------------------------------------------------

--
-- Table structure for table `publish_logs`
--

CREATE TABLE `publish_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `telegram_message_id` bigint UNSIGNED NOT NULL,
  `facebook_post_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('success','failed','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `response_data` json DEFAULT NULL,
  `attempted_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `publish_logs`
--

INSERT INTO `publish_logs` (`id`, `telegram_message_id`, `facebook_post_id`, `status`, `error_message`, `response_data`, `attempted_at`, `created_at`, `updated_at`) VALUES
(2, 7, NULL, 'success', NULL, '{\"post_id\": null, \"success\": true}', '2025-12-10 14:06:30', '2025-12-10 14:06:30', '2025-12-10 14:07:10'),
(3, 8, NULL, 'pending', NULL, NULL, '2025-12-10 14:07:10', '2025-12-10 14:07:10', '2025-12-10 14:07:10'),
(4, 8, NULL, 'success', NULL, '{\"post_id\": null, \"success\": true}', '2025-12-10 14:12:55', '2025-12-10 14:12:55', '2025-12-10 14:19:50'),
(5, 9, NULL, 'success', NULL, '{\"post_id\": null, \"success\": true}', '2025-12-10 14:21:25', '2025-12-10 14:21:25', '2025-12-10 14:21:34');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('imVsXpE1NqXKXt4pHwvdrDMLAv0sCeeewtC1JL95', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0VRWGpFNFJUMEJyRFFJaDM2b0lEek9LcU16cmQwSURPbnMzVDA2YyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765385567);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, 'auto_publish_enabled', '1', 'boolean', NULL, '2025-12-10 11:37:48', '2025-12-10 14:02:09'),
(2, 'auto_publish_interval', '5', 'integer', NULL, '2025-12-10 11:37:48', '2025-12-10 13:14:53'),
(3, 'max_publish_per_run', '10', 'integer', 'Maximum number of messages to publish in one auto-publish run', '2025-12-10 11:37:48', '2025-12-10 11:37:48');

-- --------------------------------------------------------

--
-- Table structure for table `telegram_messages`
--

CREATE TABLE `telegram_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `telegram_message_id` bigint NOT NULL,
  `channel_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `media_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media_files` json DEFAULT NULL,
  `media_group_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `views` int NOT NULL DEFAULT '0',
  `telegram_date` timestamp NOT NULL,
  `status` enum('pending','approved','rejected','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `auto_publish` tinyint(1) NOT NULL DEFAULT '0',
  `post_to_instagram` tinyint(1) NOT NULL DEFAULT '0',
  `published_at` timestamp NULL DEFAULT NULL,
  `facebook_post_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_post_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `telegram_messages`
--

INSERT INTO `telegram_messages` (`id`, `telegram_message_id`, `channel_id`, `content`, `media_type`, `media_files`, `media_group_id`, `views`, `telegram_date`, `status`, `auto_publish`, `post_to_instagram`, `published_at`, `facebook_post_id`, `instagram_post_id`, `created_at`, `updated_at`) VALUES
(7, 238, '-1001438073785', 'Avaliable for sale', 'photo', '[\"AgACAgEAAx0CVbdDuQAD7mk5hgWtiMmNjHKS2VKguxMoJMDDAALeC2sbmGOpRTKeRroIVsJpAQADAgADeQADNgQ\"]', '14123020334494716', 0, '2025-12-10 13:39:02', 'published', 0, 0, '2025-12-10 14:07:09', NULL, NULL, '2025-12-10 13:48:36', '2025-12-10 14:12:18'),
(8, 239, '-1001438073785', 'Assalomu alaykum azizlar.\n\nILTIMOSNOMA !\nehsoniga qo’shilibg\n\nIslamic center of Maineville,Oh,usa.\n\nShayh Muhammad Sodiq\nMuhammad Yusuf   hazrat nomli qurilayotgan masjid 👇👇👇\n\nBinoni e’lektr ishlari uchun\n👇👇👇👇👇\nJami $400,000 kerak.\n👇👇👇👇👇Tushgan pullar\n-$60 000 =$340,000 yana kerak\n👆👆👆\nE’hson uchun  Zelle: 513-316-6760\nLinkni bosin visa cart orqalik\nbarcha davlatdan pul otkazish\nmumkin👇👇👇👇👇\nhttps://secure-api.net/give/v3/icmoh\nguruhimizga qo’shiling👇👇👇\nhttps://t.me/icmoh2024\n\nAlloh rozi bo’lsin', 'video', '[\"BAACAgEAAx0CVbdDuQAD72k5iHqJjseXzdZDF64MzGg_ssIXAAIaBgACdhd4RXRjVSt-OZg8NgQ\"]', NULL, 0, '2025-12-10 13:49:30', 'published', 1, 0, '2025-12-10 14:19:50', NULL, NULL, '2025-12-10 13:49:33', '2025-12-10 14:20:23'),
(9, 241, '-1001438073785', NULL, 'photo', '[\"AgACAgIAAx0CVbdDuQAD8Wk5iK20YNBDQw7KQzG80xBNjFCuAAICFGsbZ3lQSa09OIK9nIKRAQADAgADeQADNgQ\"]', '14123025775488876', 0, '2025-12-10 13:50:22', 'published', 1, 0, '2025-12-10 14:21:34', NULL, NULL, '2025-12-10 13:50:26', '2025-12-10 14:23:27'),
(10, 242, '-1001438073785', 'Hello World', NULL, NULL, NULL, 0, '2025-12-10 14:23:47', 'approved', 0, 0, NULL, NULL, NULL, '2025-12-10 14:24:02', '2025-12-10 14:24:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `publish_logs`
--
ALTER TABLE `publish_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `publish_logs_telegram_message_id_foreign` (`telegram_message_id`),
  ADD KEY `publish_logs_status_index` (`status`),
  ADD KEY `publish_logs_attempted_at_index` (`attempted_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `telegram_messages`
--
ALTER TABLE `telegram_messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `telegram_messages_telegram_message_id_unique` (`telegram_message_id`),
  ADD KEY `telegram_messages_status_index` (`status`),
  ADD KEY `telegram_messages_telegram_date_index` (`telegram_date`),
  ADD KEY `telegram_messages_media_group_id_index` (`media_group_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `publish_logs`
--
ALTER TABLE `publish_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `telegram_messages`
--
ALTER TABLE `telegram_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `publish_logs`
--
ALTER TABLE `publish_logs`
  ADD CONSTRAINT `publish_logs_telegram_message_id_foreign` FOREIGN KEY (`telegram_message_id`) REFERENCES `telegram_messages` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
